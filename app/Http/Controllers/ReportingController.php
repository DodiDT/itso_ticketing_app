<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportingController extends Controller
{
    /**
     * Display the reporting dashboard.
     */
    public function index(): View
    {
        return view('reporting.index');
    }

    /**
     * Get KPI metrics.
     */
    public function getKpiMetrics(Request $request): JsonResponse
    {
        $startDate = $this->getStartDate($request);
        $endDate = $this->getEndDate($request);

        // Current period stats
        $currentStats = $this->calculateStats($startDate, $endDate);
        
        // Previous period stats (for comparison)
        $duration = $startDate->diffInDays($endDate);
        $prevStartDate = $startDate->copy()->subDays($duration);
        $prevEndDate = $startDate->copy()->subDay();
        $prevStats = $this->calculateStats($prevStartDate, $prevEndDate);

        // Calculate KPIs
        $kpis = [
            'resolution_rate' => [
                'label' => 'Tingkat Resolusi',
                'value' => $currentStats['total'] > 0 ? round(($currentStats['resolved'] / $currentStats['total']) * 100, 1) : 0,
                'target' => 85,
                'unit' => '%',
                'previous' => $prevStats['total'] > 0 ? round(($prevStats['resolved'] / $prevStats['total']) * 100, 1) : 0,
            ],
            'avg_resolution_time' => [
                'label' => 'Rata-rata Waktu Resolusi',
                'value' => $currentStats['resolved'] > 0 ? round($currentStats['total_resolution_days'] / $currentStats['resolved'], 1) : 0,
                'target' => 3,
                'unit' => 'hari',
                'previous' => $prevStats['resolved'] > 0 ? round($prevStats['total_resolution_days'] / $prevStats['resolved'], 1) : 0,
                'lower_is_better' => true,
            ],
            'total_tickets' => [
                'label' => 'Total Tiket',
                'value' => $currentStats['total'],
                'target' => null,
                'unit' => '',
                'previous' => $prevStats['total'],
            ],
            'open_tickets' => [
                'label' => 'Tiket Terbuka',
                'value' => $currentStats['open'],
                'target' => 10,
                'unit' => '',
                'previous' => $prevStats['open'],
                'lower_is_better' => true,
            ],
        ];

        return response()->json($kpis);
    }

    /**
     * Get ticket trends data.
     */
    public function getTicketTrends(Request $request): JsonResponse
    {
        $startDate = $this->getStartDate($request);
        $endDate = $this->getEndDate($request);

        // Group by day
        $trends = Ticket::whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Fill missing dates
        $dates = [];
        $counts = [];
        $current = $startDate->copy();
        
        while ($current <= $endDate) {
            $dateStr = $current->format('Y-m-d');
            $dates[] = $current->format('M d');
            
            $found = $trends->firstWhere('date', $dateStr);
            $counts[] = $found ? $found->count : 0;
            
            $current->addDay();
        }

        return response()->json([
            'labels' => $dates,
            'data' => $counts,
        ]);
    }

    /**
     * Get agent performance data.
     */
    public function getAgentPerformance(Request $request): JsonResponse
    {
        $startDate = $this->getStartDate($request);
        $endDate = $this->getEndDate($request);

        // Get all users (including admins who might handle tickets)
        $agents = User::all()
            ->map(function ($agent) use ($startDate, $endDate) {
                // Count tickets assigned in period
                $ticketsCount = $agent->assignedTickets()
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->count();
                
                // Count tickets resolved in period (based on resolved_at)
                $resolvedCount = $agent->assignedTickets()
                    ->where('status', Ticket::STATUS_RESOLVED)
                    ->whereBetween('resolved_at', [$startDate, $endDate])
                    ->count();
                
                // Calculate resolution rate
                $resolutionRate = $ticketsCount > 0 
                    ? round(($resolvedCount / $ticketsCount) * 100, 1) 
                    : 0;
                
                // Calculate average resolution time for tickets resolved by this agent in period
                $avgTimeHours = $agent->assignedTickets()
                    ->where('status', Ticket::STATUS_RESOLVED)
                    ->whereBetween('resolved_at', [$startDate, $endDate])
                    ->whereNotNull('resolved_at')
                    ->get()
                    ->map(function ($t) {
                        return $t->created_at->diffInHours($t->resolved_at);
                    })
                    ->avg();
                
                $avgTime = $avgTimeHours ? round($avgTimeHours / 24, 1) : 0; // Convert to days

                // Simple KPI score calculation
                $score = ($resolutionRate * 0.6) + ((max(0, 5 - $avgTime) / 5) * 100 * 0.4);
                
                return [
                    'id' => $agent->id,
                    'name' => $agent->name,
                    'tickets' => $ticketsCount,
                    'resolved' => $resolvedCount,
                    'resolution_rate' => $resolutionRate,
                    'avg_time' => $avgTime,
                    'score' => round(min(100, max(0, $score)), 1),
                ];
            })
            ->filter(fn($agent) => $agent['tickets'] > 0) // Only show agents with tickets
            ->sortByDesc('score')
            ->values();

        return response()->json($agents);
    }

    /**
     * Get top issues (products/categories).
     */
    public function getTopIssues(Request $request): JsonResponse
    {
        $startDate = $this->getStartDate($request);
        $endDate = $this->getEndDate($request);

        // Top Products
        $products = Ticket::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('product')
            ->groupBy('product')
            ->select('product', DB::raw('COUNT(*) as count'))
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // Top Categories
        $categories = Ticket::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('category')
            ->groupBy('category')
            ->select('category', DB::raw('COUNT(*) as count'))
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        return response()->json([
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    /**
     * Get status distribution.
     */
    public function getStatusDistribution(Request $request): JsonResponse
    {
        $startDate = $this->getStartDate($request);
        $endDate = $this->getEndDate($request);

        // Get current status distribution of all tickets created up to end date
        $distribution = Ticket::where('created_at', '<=', $endDate)
            ->groupBy('status')
            ->select('status', DB::raw('COUNT(*) as count'))
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        return response()->json($distribution);
    }

    /**
     * Get repeat ticket analysis.
     */
    public function getRepeatTicketAnalysis(Request $request): JsonResponse
    {
        $startDate = $this->getStartDate($request);
        $endDate = $this->getEndDate($request);

        // Find repeated issues (same product + category combination appearing multiple times)
        $repeatedIssues = Ticket::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('product')
            ->whereNotNull('category')
            ->groupBy('product', 'category')
            ->select(
                'product',
                'category',
                DB::raw('COUNT(*) as count'),
                DB::raw('MAX(permasalahan) as latest_issue')
            )
            ->having('count', '>', 1)
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        $totalTickets = Ticket::whereBetween('created_at', [$startDate, $endDate])->count();
        $repeatedTickets = $repeatedIssues->sum('count');
        $repeatRate = $totalTickets > 0 ? round(($repeatedTickets / $totalTickets) * 100, 1) : 0;

        return response()->json([
            'repeat_rate' => $repeatRate,
            'repeated_tickets' => $repeatedTickets,
            'total_tickets' => $totalTickets,
            'top_repeated_issues' => $repeatedIssues,
        ]);
    }

    /**
     * Get volume trend analysis.
     */
    public function getVolumeTrend(Request $request): JsonResponse
    {
        $startDate = $this->getStartDate($request);
        $endDate = $this->getEndDate($request);

        // Current period
        $currentCount = Ticket::whereBetween('created_at', [$startDate, $endDate])->count();
        
        // Previous period (same duration)
        $duration = $startDate->diffInDays($endDate);
        $prevStartDate = $startDate->copy()->subDays($duration);
        $prevEndDate = $startDate->copy()->subDay();
        $prevCount = Ticket::whereBetween('created_at', [$prevStartDate, $prevEndDate])->count();

        // Calculate trend
        $change = $prevCount > 0 ? round((($currentCount - $prevCount) / $prevCount) * 100, 1) : 0;
        $trend = $change > 0 ? 'up' : ($change < 0 ? 'down' : 'stable');

        return response()->json([
            'current' => $currentCount,
            'previous' => $prevCount,
            'change_percent' => $change,
            'trend' => $trend,
        ]);
    }

    /**
     * Get health insights.
     */
    public function getInsights(Request $request): JsonResponse
    {
        $startDate = $this->getStartDate($request);
        $endDate = $this->getEndDate($request);

        $insights = [];

        // 1. Check repeat ticket rate
        $repeatAnalysis = $this->getRepeatTicketAnalysis($request)->getData(true);
        if ($repeatAnalysis['repeat_rate'] > 5) {
            $topIssue = $repeatAnalysis['top_repeated_issues'][0] ?? null;
            if ($topIssue) {
                $insights[] = [
                    'type' => 'warning',
                    'icon' => '⚠️',
                    'title' => 'Tingkat Tiket Berulang Tinggi',
                    'message' => "{$repeatAnalysis['repeat_rate']}% tiket adalah masalah berulang. Top issue: {$topIssue['product']} - {$topIssue['category']} ({$topIssue['count']} kali). Investigasi akar masalah.",
                ];
            }
        }

        // 2. Check volume trend
        $volumeTrend = $this->getVolumeTrend($request)->getData(true);
        if ($volumeTrend['trend'] === 'up' && $volumeTrend['change_percent'] > 20) {
            $insights[] = [
                'type' => 'warning',
                'icon' => '📈',
                'title' => 'Volume Tiket Meningkat',
                'message' => "Volume tiket meningkat {$volumeTrend['change_percent']}% dari periode sebelumnya. Cek rilis terbaru atau masalah sistemik.",
            ];
        } elseif ($volumeTrend['trend'] === 'down') {
            $insights[] = [
                'type' => 'success',
                'icon' => '✅',
                'title' => 'Volume Tiket Menurun',
                'message' => "Volume tiket menurun " . abs($volumeTrend['change_percent']) . "% dari periode sebelumnya. Bagus!",
            ];
        }

        // 3. Check resolution rate
        $stats = $this->calculateStats($startDate, $endDate);
        $resolutionRate = $stats['total'] > 0 ? ($stats['resolved'] / $stats['total']) * 100 : 0;
        if ($resolutionRate < 85 && $stats['total'] > 0) {
            $insights[] = [
                'type' => 'warning',
                'icon' => '⏱️',
                'title' => 'Tingkat Resolusi Rendah',
                'message' => "Hanya {$resolutionRate}% tiket yang di-resolve (target: 85%). Masih ada {$stats['open']} tiket terbuka.",
            ];
        } elseif ($resolutionRate >= 85) {
            $insights[] = [
                'type' => 'success',
                'icon' => '🎯',
                'title' => 'Tingkat Resolusi Bagus',
                'message' => "{$resolutionRate}% tiket berhasil di-resolve. Memenuhi target 85%!",
            ];
        }

        // 4. Check top product issues
        $topProducts = Ticket::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('product')
            ->groupBy('product')
            ->select('product', DB::raw('COUNT(*) as count'))
            ->orderByDesc('count')
            ->first();
        
        if ($topProducts && $stats['total'] > 0) {
            $productPercent = round(($topProducts->count / $stats['total']) * 100, 1);
            if ($productPercent > 30) {
                $insights[] = [
                    'type' => 'warning',
                    'icon' => '🔍',
                    'title' => 'Konsentrasi Produk',
                    'message' => "Produk '{$topProducts->product}' memiliki {$productPercent}% dari semua tiket ({$topProducts->count} tiket). Pertimbangkan investigasi khusus.",
                ];
            }
        }

        // 5. Check average resolution time
        $avgTime = $stats['resolved'] > 0 ? $stats['total_resolution_days'] / $stats['resolved'] : 0;
        if ($avgTime > 3 && $stats['resolved'] > 0) {
            $avgTimeFormatted = $avgTime < 1 ? round($avgTime * 24, 1) . ' jam' : round($avgTime, 1) . ' hari';
            $insights[] = [
                'type' => 'warning',
                'icon' => '⏰',
                'title' => 'Waktu Resolusi Lambat',
                'message' => "Rata-rata waktu resolusi adalah {$avgTimeFormatted} (target: 3 hari). Pertimbangkan perbaikan proses.",
            ];
        } elseif ($avgTime <= 3 && $stats['resolved'] > 0) {
            $avgTimeFormatted = $avgTime < 1 ? round($avgTime * 24, 1) . ' jam' : round($avgTime, 1) . ' hari';
            $insights[] = [
                'type' => 'success',
                'icon' => '⚡',
                'title' => 'Resolusi Cepat',
                'message' => "Rata-rata waktu resolusi adalah {$avgTimeFormatted}. Memenuhi target!",
            ];
        }

        return response()->json($insights);
    }

    /**
     * Helper: Get start date from request.
     */
    protected function getStartDate(Request $request): Carbon
    {
        return $request->get('start_date') 
            ? Carbon::parse($request->get('start_date')) 
            : Carbon::now()->subDays(30);
    }

    /**
     * Helper: Get end date from request.
     */
    protected function getEndDate(Request $request): Carbon
    {
        return $request->get('end_date') 
            ? Carbon::parse($request->get('end_date')) 
            : Carbon::now();
    }

    /**
     * Helper: Calculate stats for a period.
     */
    protected function calculateStats(Carbon $start, Carbon $end): array
    {
        // Total tickets created in period
        $totalCreated = Ticket::whereBetween('created_at', [$start, $end])->count();
        
        // Tickets resolved in period (regardless of when created)
        $resolvedInPeriod = Ticket::where('status', Ticket::STATUS_RESOLVED)
            ->whereBetween('resolved_at', [$start, $end])
            ->count();
        
        // Currently open tickets (as of end date)
        $currentlyOpen = Ticket::where('status', Ticket::STATUS_OPEN)
            ->where('created_at', '<=', $end)
            ->count();
        
        // Total resolution time for tickets resolved in period
        $totalResolutionDays = Ticket::where('status', Ticket::STATUS_RESOLVED)
            ->whereBetween('resolved_at', [$start, $end])
            ->whereNotNull('resolved_at')
            ->get()
            ->sum(function ($t) {
                return $t->created_at->diffInDays($t->resolved_at);
            });

        return [
            'total' => $totalCreated,
            'resolved' => $resolvedInPeriod,
            'open' => $currentlyOpen,
            'total_resolution_days' => $totalResolutionDays,
        ];
    }

    /**
     * Helper: Get average critical response time in hours.
     */
    protected function getAvgCriticalResponseTime(Carbon $start, Carbon $end): float
    {
        // This requires tracking assignment time or first response time
        // For now, we'll estimate based on created_at vs updated_at for critical tickets
        // In a real app, you'd have a 'first_response_at' column
        
        $criticalTickets = Ticket::whereBetween('created_at', [$start, $end])
            ->where('priority', Ticket::PRIORITY_CRITICAL)
            ->whereNotNull('assigned_to')
            ->get();

        if ($criticalTickets->isEmpty()) {
            return 0;
        }

        $totalHours = $criticalTickets->sum(function ($t) {
            // Estimate: time from creation to first status change or assignment
            // Using updated_at as proxy if no better data available
            return max(0.5, $t->created_at->diffInHours($t->updated_at)); 
        });

        return round($totalHours / $criticalTickets->count(), 1);
    }
}
