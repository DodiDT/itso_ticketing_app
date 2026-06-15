<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ClearAllCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clear-all-cache 
                            {--force : Force clear without confirmation}
                            {--queue : Also restart queue workers}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear all application caches safely';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🧹 Clear All Cache Tool');
        $this->line('');

        if (!$this->option('force')) {
            $this->warn('⚠️  This will clear all caches and may temporarily slow down the application.');
            if (!$this->confirm('Do you want to continue?')) {
                $this->info('❌ Cache clear cancelled.');
                return 0;
            }
        }

        $this->line('');
        $this->info('Clearing caches...');
        $this->line('');

        // 1. Application Cache
        $this->output->write('   Clearing application cache... ');
        Artisan::call('cache:clear');
        $this->info('✅');

        // 2. Config Cache
        $this->output->write('   Clearing config cache... ');
        Artisan::call('config:clear');
        $this->info('✅');

        // 3. Route Cache
        $this->output->write('   Clearing route cache... ');
        Artisan::call('route:clear');
        $this->info('✅');

        // 4. View Cache
        $this->output->write('   Clearing view cache... ');
        Artisan::call('view:clear');
        $this->info('✅');

        // 5. Event Cache
        $this->output->write('   Clearing event cache... ');
        Artisan::call('event:clear');
        $this->info('✅');

        // 6. Compiled Classes
        $this->output->write('   Clearing compiled classes... ');
        Artisan::call('clear-compiled');
        $this->info('✅');

        // 7. Queue Workers (optional)
        if ($this->option('queue')) {
            $this->output->write('   Restarting queue workers... ');
            Artisan::call('queue:restart');
            $this->info('✅');
        }

        $this->line('');
        $this->info('✅ All caches cleared successfully!');
        $this->line('');
        $this->info('📝 Note:');
        $this->line('   - First requests after cache clear may be slower');
        $this->line('   - Cache will rebuild automatically');
        $this->line('   - Consider running: php artisan optimize');

        return 0;
    }
}
