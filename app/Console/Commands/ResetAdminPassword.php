<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:reset-password 
                            {user? : Username or ID of the admin user}
                            {--password= : New password (will be generated if not provided)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Safely reset admin user password';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔐 Admin Password Reset Tool');
        $this->line('');

        // Get user
        $userId = $this->argument('user');
        
        if (!$userId) {
            // Show list of admin users
            $admins = User::where('is_admin', true)->get(['id', 'username', 'name', 'is_active']);
            
            if ($admins->isEmpty()) {
                $this->error('No admin users found in the system!');
                return 1;
            }

            $this->info('Available admin users:');
            $this->table(
                ['ID', 'Username', 'Name', 'Active'],
                $admins->map(fn($user) => [
                    $user->id,
                    $user->username,
                    $user->name,
                    $user->is_active ? 'Yes' : 'No'
                ])
            );

            $userId = $this->ask('Enter admin username or ID to reset password');
        }

        // Find user
        $user = is_numeric($userId) 
            ? User::find($userId)
            : User::where('username', $userId)->first();

        if (!$user) {
            $this->error("User '{$userId}' not found!");
            return 1;
        }

        if (!$user->is_admin) {
            $this->warn("⚠️  User '{$user->username}' is not an admin!");
            if (!$this->confirm('Do you want to continue anyway?')) {
                return 1;
            }
        }

        // Get or generate password
        $password = $this->option('password');
        
        if (!$password) {
            $password = $this->generateSecurePassword();
            $this->info("✨ Generated secure password: {$password}");
        } else {
            if (strlen($password) < 8) {
                $this->error('Password must be at least 8 characters!');
                return 1;
            }
        }

        // Confirm reset
        $this->line('');
        $this->info('Password reset details:');
        $this->table(
            ['Field', 'Value'],
            [
                ['User ID', $user->id],
                ['Username', $user->username],
                ['Name', $user->name],
                ['Is Admin', $user->is_admin ? 'Yes' : 'No'],
                ['Is Active', $user->is_active ? 'Yes' : 'No'],
            ]
        );

        if (!$this->confirm('Are you sure you want to reset this password?')) {
            $this->info('❌ Password reset cancelled.');
            return 0;
        }

        // Reset password
        $oldPassword = $user->password;
        $user->password = Hash::make($password);
        $user->save();

        $this->line('');
        $this->info('✅ Password reset successful!');
        $this->line('');
        $this->info('📋 Login Credentials:');
        $this->table(
            ['Field', 'Value'],
            [
                ['Username', $user->username],
                ['Password', $password],
                ['Login URL', url('/login')],
            ]
        );

        $this->warn('⚠️  IMPORTANT: Share these credentials securely and change password after first login!');
        
        // Log the action
        \Log::warning('Admin password reset via CLI', [
            'user_id' => $user->id,
            'username' => $user->username,
            'reset_by' => get_current_user(),
            'timestamp' => now(),
        ]);

        $this->line('');
        $this->info('📝 Action logged to storage/logs/laravel.log');

        return 0;
    }

    /**
     * Generate a secure random password.
     */
    protected function generateSecurePassword(int $length = 16): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%';
        $password = '';
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
        
        return $password;
    }
}
