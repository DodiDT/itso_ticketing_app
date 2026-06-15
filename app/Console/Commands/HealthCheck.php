<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HealthCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:health-check 
                            {--detailed : Show detailed information}
                            {--json : Output as JSON}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check system health and status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $checks = [];
        $overallStatus = 'healthy';

        // 1. Database Connection
        $checks['database'] = $this->checkDatabase();
        if ($checks['database']['status'] === 'error') {
            $overallStatus = 'critical';
        }

        // 2. Cache System
        $checks['cache'] = $this->checkCache();
        if ($checks['cache']['status'] === 'error') {
            $overallStatus = $overallStatus === 'critical' ? 'critical' : 'warning';
        }

        // 3. Storage
        $checks['storage'] = $this->checkStorage();
        if ($checks['storage']['status'] === 'error') {
            $overallStatus = $overallStatus === 'critical' ? 'critical' : 'warning';
        }

        // 4. Application Status
        $checks['application'] = $this->checkApplication();

        // 5. Ticket Statistics
        $checks['tickets'] = $this->checkTickets();

        // 6. User Statistics
        $checks['users'] = $this->checkUsers();

        // 7. Recent Errors
        $checks['errors'] = $this->checkRecentErrors();
        if ($checks['errors']['count'] > 10) {
            $overallStatus = $overallStatus === 'critical' ? 'critical' : 'warning';
        }

        // Output results
        if ($this->option('json')) {
            $this->outputJson($checks, $overallStatus);
        } else {
            $this->outputTable($checks, $overallStatus);
        }

        return $overallStatus === 'critical' ? 1 : 0;
    }

    /**
     * Check database connection.
     */
    protected function checkDatabase(): array
    {
        try {
            $pdo = DB::connection()->getPdo();
            $database = DB::connection()->getDatabaseName();
            
            return [
                'status' => 'healthy',
                'message' => "Connected to {$database}",
                'driver' => DB::connection()->getDriverName(),
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Check cache system.
     */
    protected function checkCache(): array
    {
        try {
            Cache::put('health_check', true, 10);
            $value = Cache::get('health_check');
            
            return [
                'status' => $value ? 'healthy' : 'error',
                'message' => $value ? 'Cache working' : 'Cache not working',
                'driver' => config('cache.default'),
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Check storage.
     */
    protected function checkStorage(): array
    {
        try {
            // Use basic file operations instead of Storage facade to avoid finfo issues
            $testFile = storage_path('app/health_check.txt');
            $testContent = 'health_check_' . time();
            
            // Try to write
            if (file_put_contents($testFile, $testContent) === false) {
                return [
                    'status' => 'error',
                    'message' => 'Cannot write to storage directory',
                ];
            }
            
            // Try to read
            $content = file_get_contents($testFile);
            
            // Try to delete
            @unlink($testFile);
            
            $status = ($content === $testContent) ? 'healthy' : 'warning';
            
            return [
                'status' => $status,
                'message' => $status === 'healthy' ? 'Storage working' : 'Storage partially working',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Check application status.
     */
    protected function checkApplication(): array
    {
        return [
            'status' => 'healthy',
            'message' => 'Application running',
            'env' => config('app.env'),
            'debug' => config('app.debug') ? 'true' : 'false',
            'version' => config('app.version', '1.0.0'),
        ];
    }

    /**
     * Check ticket statistics.
     */
    protected function checkTickets(): array
    {
        return [
            'status' => 'healthy',
            'total' => Ticket::count(),
            'open' => Ticket::where('status', 'open')->count(),
            'on_progress' => Ticket::where('status', 'on_progress')->count(),
            'resolved' => Ticket::where('status', 'resolved')->count(),
            'today' => Ticket::whereDate('created_at', today())->count(),
        ];
    }

    /**
     * Check user statistics.
     */
    protected function checkUsers(): array
    {
        return [
            'status' => 'healthy',
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'admins' => User::where('is_admin', true)->count(),
        ];
    }

    /**
     * Check recent errors.
     */
    protected function checkRecentErrors(): array
    {
        try {
            $logFile = storage_path('logs/laravel.log');
            
            if (!file_exists($logFile)) {
                return [
                    'status' => 'healthy',
                    'count' => 0,
                    'message' => 'No log file found',
                ];
            }

            $content = file_get_contents($logFile);
            $errorCount = substr_count($content, 'local.ERROR');
            
            return [
                'status' => $errorCount > 10 ? 'warning' : 'healthy',
                'count' => $errorCount,
                'message' => "{$errorCount} errors in log",
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'count' => 0,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Output results as table.
     */
    protected function outputTable(array $checks, string $overallStatus): void
    {
        $this->line('');
        $this->info('╔══════════════════════════════════════════════════════════╗');
        $this->info('║           ITSO v2 - System Health Check                  ║');
        $this->info('╚══════════════════════════════════════════════════════════╝');
        $this->line('');

        // Overall status
        $statusColor = match($overallStatus) {
            'healthy' => 'info',
            'warning' => 'comment',
            'critical' => 'error',
            default => 'info',
        };

        $this->{$statusColor}("Overall Status: " . strtoupper($overallStatus));
        $this->line('');

        // Database
        $this->outputCheck('Database', $checks['database']);
        
        // Cache
        $this->outputCheck('Cache', $checks['cache']);
        
        // Storage
        $this->outputCheck('Storage', $checks['storage']);
        
        // Application
        $this->outputCheck('Application', $checks['application']);

        $this->line('');
        $this->info('📊 Statistics:');
        
        // Tickets
        $this->line("   Tickets: {$checks['tickets']['total']} total, {$checks['tickets']['open']} open, {$checks['tickets']['on_progress']} in progress, {$checks['tickets']['resolved']} resolved");
        $this->line("   Today: {$checks['tickets']['today']} new tickets");
        
        // Users
        $this->line("   Users: {$checks['users']['total']} total, {$checks['users']['active']} active, {$checks['users']['admins']} admins");
        
        // Errors
        $this->line("   Errors: {$checks['errors']['count']} in log");

        $this->line('');
    }

    /**
     * Output single check result.
     */
    protected function outputCheck(string $name, array $check): void
    {
        $status = match($check['status']) {
            'healthy' => '✅',
            'warning' => '⚠️',
            'error' => '❌',
            default => '❓',
        };

        $this->line("   {$status} {$name}: {$check['message']}");
    }

    /**
     * Output results as JSON.
     */
    protected function outputJson(array $checks, string $overallStatus): void
    {
        $output = [
            'status' => $overallStatus,
            'timestamp' => now()->toISOString(),
            'checks' => $checks,
        ];

        $this->output->writeln(json_encode($output, JSON_PRETTY_PRINT));
    }
}
