<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();

        // Get statistics
        $stats = [
            'total' => Ticket::count(),
            'open' => Ticket::where('status', Ticket::STATUS_OPEN)->count(),
            'on_progress' => Ticket::where('status', Ticket::STATUS_ON_PROGRESS)->count(),
            'resolved' => Ticket::where('status', Ticket::STATUS_RESOLVED)->count(),
            'my_tickets' => $user->assignedTickets()->count(),
            'pending' => Ticket::where('status', Ticket::STATUS_PENDING)->count(),
            'overdue' => Ticket::where('status', '!=', Ticket::STATUS_RESOLVED)
                ->where('updated_at', '<', now()->subDays(7))
                ->count(),
        ];

        // Get recent tickets
        $recentTickets = Ticket::with(['assignee'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recentTickets'));
    }
}
