<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TelegramGetChatIdCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'telegram:get-chat-id {--user=} {--link}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get Telegram Chat ID by interacting with the bot. Use --user={id} to link to a specific user, or --link to select from a list.';

    protected TelegramService $telegramService;

    public function __construct(TelegramService $telegramService)
    {
        parent::__construct();
        $this->telegramService = $telegramService;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $botToken = env('TELEGRAM_BOT_TOKEN');
        
        if (!$botToken) {
            $this->error('TELEGRAM_BOT_TOKEN not configured in .env file.');
            $this->info('Please create a Telegram bot via @BotFather and add the token to your .env file.');
            return Command::FAILURE;
        }

        // Test connection first
        if (!$this->telegramService->testConnection()) {
            $this->error('Failed to connect to Telegram API. Please check your TELEGRAM_BOT_TOKEN.');
            return Command::FAILURE;
        }

        $this->info('✅ Connected to Telegram Bot API');
        $this->newLine();

        // If --user option is provided, link directly
        if ($userId = $this->option('user')) {
            return $this->linkToUser($userId);
        }

        // If --link option is provided, show user selection
        if ($this->option('link')) {
            return $this->linkToUserInteractive();
        }

        // Default: Just show chat ID instructions
        return $this->showChatIdInstructions();
    }

    /**
     * Link chat ID to a specific user
     */
    protected function linkToUser(string $userId): int
    {
        $user = User::find($userId);
        
        if (!$user) {
            $this->error("User with ID {$userId} not found.");
            return Command::FAILURE;
        }

        $this->info("📱 Linking Telegram for: {$user->name} ({$user->email})");
        $this->newLine();
        
        if ($user->telegram_chat_id) {
            $this->warn("Current Chat ID: {$user->telegram_chat_id}");
            if (!$this->confirm('Do you want to update it?')) {
                return Command::SUCCESS;
            }
        }

        $this->info('Please send any message to the bot within the next 60 seconds...');
        $this->info('Bot username: https://t.me/' . $this->getBotUsername());
        $this->newLine();

        $chatId = $this->waitForUpdate();
        
        if ($chatId) {
            $user->update(['telegram_chat_id' => $chatId]);
            $this->info("✅ Chat ID {$chatId} linked to {$user->name}");
            
            // Send confirmation message
            $this->telegramService->sendMessage($chatId, 
                "✅ <b>Telegram Linked Successfully!</b>\n\n" .
                "Hi {$user->name},\n\n" .
                "You will now receive ticket notifications via Telegram for:\n" .
                "• Tickets assigned to you\n" .
                "• Status updates on your tickets\n" .
                "• New notes on your tickets\n\n" .
                "🎫 Ticket System"
            );
            
            return Command::SUCCESS;
        }

        $this->error('No message received. Please try again.');
        return Command::FAILURE;
    }

    /**
     * Interactive user selection
     */
    protected function linkToUserInteractive(): int
    {
        $users = User::where('is_active', true)
            ->orderBy('name')
            ->get();

        if ($users->isEmpty()) {
            $this->error('No active users found.');
            return Command::FAILURE;
        }

        $userList = $users->map(function ($user, $index) {
            $linked = $user->telegram_chat_id ? '✅' : '❌';
            return "[$index] {$linked} {$user->name} ({$user->email})";
        });

        $this->info('Select a user to link Telegram:');
        $this->newLine();
        
        $choice = $this->choice('Choose user:', $userList, 0);
        $selectedIndex = array_search($choice, $userList);
        $user = $users[$selectedIndex];

        return $this->linkToUser($user->id);
    }

    /**
     * Show instructions for getting chat ID manually
     */
    protected function showChatIdInstructions(): int
    {
        $this->info('📱 How to get your Telegram Chat ID:');
        $this->newLine();
        
        $this->line('1. Start a chat with the bot: https://t.me/' . $this->getBotUsername());
        $this->line('2. Send any message to the bot (e.g., "/start")');
        $this->line('3. Run this command with --link option:');
        $this->newLine();
        $this->info('   php artisan telegram:get-chat-id --link');
        $this->newLine();
        $this->line('Or link directly to a user:');
        $this->info('   php artisan telegram:get-chat-id --user={user_id}');
        
        return Command::SUCCESS;
    }

    /**
     * Wait for Telegram update and extract chat ID
     */
    protected function waitForUpdate(): ?string
    {
        $botToken = env('TELEGRAM_BOT_TOKEN');
        $maxAttempts = 60; // 60 seconds
        $attempt = 0;

        while ($attempt < $maxAttempts) {
            $response = Http::get("https://api.telegram.org/bot{$botToken}/getUpdates");
            
            if ($response->successful()) {
                $data = $response->json();
                $results = $data['result'] ?? [];
                
                if (!empty($results)) {
                    // Get the latest update
                    $latestUpdate = end($results);
                    $chatId = $latestUpdate['message']['chat']['id'] ?? null;
                    
                    if ($chatId) {
                        // Delete the update to avoid processing it again
                        $updateId = $latestUpdate['update_id'] ?? null;
                        if ($updateId) {
                            Http::post("https://api.telegram.org/bot{$botToken}/getUpdates", [
                                'offset' => $updateId + 1,
                            ]);
                        }
                        
                        return (string) $chatId;
                    }
                }
            }
            
            sleep(1);
            $attempt++;
            
            if ($attempt % 10 === 0) {
                $this->info("Waiting... ({$attempt}s)");
            }
        }

        return null;
    }

    /**
     * Get bot username from API
     */
    protected function getBotUsername(): string
    {
        $botToken = env('TELEGRAM_BOT_TOKEN');
        $response = Http::get("https://api.telegram.org/bot{$botToken}/getMe");
        
        if ($response->successful()) {
            return $response->json()['result']['username'] ?? '';
        }
        
        return 'your_bot';
    }
}
