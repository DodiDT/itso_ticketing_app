<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $botToken;
    protected string $adminChatId;
    protected string $apiUrl;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token') ?? env('TELEGRAM_BOT_TOKEN');
        $this->adminChatId = config('services.telegram.admin_chat_id') ?? env('TELEGRAM_ADMIN_CHAT_ID');
        $this->apiUrl = "https://api.telegram.org/bot{$this->botToken}";
    }

    /**
     * Send message to a specific chat ID
     */
    public function sendMessage(string $chatId, string $message, array $options = []): bool
    {
        if (!$this->botToken || !$chatId) {
            Log::warning('Telegram bot token or chat ID not configured', [
                'bot_token_set' => !empty($this->botToken),
                'chat_id' => $chatId,
            ]);
            return false;
        }

        try {
            $response = Http::timeout(30)
                ->withOptions([
                    'verify' => false, // Disable SSL verification for local development
                ])
                ->post("{$this->apiUrl}/sendMessage", array_merge([
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => 'HTML',
                ], $options));

            if ($response->successful()) {
                Log::info('Telegram message sent successfully', ['chat_id' => $chatId]);
                return true;
            }

            Log::error('Failed to send Telegram message', [
                'chat_id' => $chatId,
                'status' => $response->status(),
                'error' => $response->json(),
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('Telegram API error', [
                'chat_id' => $chatId,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Send message to admin group/chat
     */
    public function sendToAdmin(string $message, array $options = []): bool
    {
        return $this->sendMessage($this->adminChatId, $message, $options);
    }

    /**
     * Send message with inline keyboard buttons
     */
    public function sendMessageWithKeyboard(string $chatId, string $message, array $keyboard): bool
    {
        return $this->sendMessage($chatId, $message, [
            'reply_markup' => json_encode([
                'inline_keyboard' => $keyboard,
            ]),
        ]);
    }

    /**
     * Format and send ticket notification
     */
    public function sendTicketNotification(string $chatId, array $ticketData): bool
    {
        $message = $this->formatTicketMessage($ticketData);
        return $this->sendMessage($chatId, $message);
    }

    /**
     * Format ticket data into HTML message
     */
    protected function formatTicketMessage(array $data): string
    {
        $message = sprintf(
            "🎫 <b>Ticket #%s</b>\n\n" .
            "<b>Permasalahan:</b> %s\n" .
            "<b>Pemohon:</b> %s\n" .
            "<b>Lembaga:</b> %s\n" .
            "<b>Channel:</b> %s\n" .
            "<b>Priority:</b> %s\n" .
            "<b>Status:</b> %s\n\n" .
            "<b>Dibuat:</b> %s",
            $data['id'] ?? 'N/A',
            $this->escapeHtml($data['permasalahan'] ?? $data['subject'] ?? 'N/A'),
            $this->escapeHtml($data['pemohon'] ?? 'N/A'),
            $this->escapeHtml($data['lembaga'] ?? 'N/A'),
            $this->escapeHtml($data['channel'] ?? 'N/A'),
            ucfirst($data['priority'] ?? 'Medium'),
            ucfirst(str_replace('_', ' ', $data['status'] ?? 'open')),
            $data['created_at'] ?? now()->format('d M Y, H:i')
        );

        if (!empty($data['ticket_url'])) {
            $message .= "\n\n🔗 <a href=\"{$data['ticket_url']}\">Lihat Ticket</a>";
        }

        return $message;
    }

    /**
     * Send status update notification
     */
    public function sendStatusUpdate(string $chatId, array $data): bool
    {
        $oldStatus = str_replace('_', ' ', $data['old_status'] ?? 'unknown');
        $newStatus = str_replace('_', ' ', $data['new_status'] ?? 'unknown');

        $message = sprintf(
            "📝 <b>Status Ticket #%s Diupdate</b>\n\n" .
            "<b>Ticket:</b> #%s - %s\n" .
            "<b>Dari:</b> %s → <b>Ke:</b> %s\n" .
            "<b>Oleh:</b> %s\n" .
            "<b>Waktu Update:</b> %s\n\n" .
            "📅 <b>Dibuat:</b> %s\n" .
            "🕐 <b>Terakhir Update:</b> %s\n" .
            "👤 <b>Dibuat Oleh:</b> %s\n" .
            "📌 <b>Ditugaskan Kepada:</b> %s",
            $data['ticket_id'] ?? 'N/A',
            $data['ticket_id'] ?? 'N/A',
            $this->escapeHtml($data['permasalahan'] ?? $this->truncate($data['subject'] ?? '', 50)),
            ucfirst($oldStatus),
            ucfirst($newStatus),
            $data['updated_by'] ?? 'System',
            $data['updated_at'] ?? now()->format('d M Y, H:i'),
            $data['created_at'] ?? 'N/A',
            $data['updated_at'] ?? now()->format('d M Y, H:i'),
            $data['created_by_name'] ?? 'System',
            $data['assigned_to_name'] ?? '-'
        );

        if (!empty($data['ticket_url'])) {
            $message .= "\n\n🔗 <a href=\"{$data['ticket_url']}\">Lihat Ticket</a>";
        }

        return $this->sendMessage($chatId, $message);
    }

    /**
     * Send assignment notification
     */
    public function sendAssignmentNotification(string $chatId, array $data): bool
    {
        $message = sprintf(
            "📌 <b>Ticket #%s Ditugaskan Kepada Anda</b>\n\n" .
            "<b>Permasalahan:</b> %s\n" .
            "<b>Pemohon:</b> %s\n" .
            "<b>Lembaga:</b> %s\n" .
            "<b>Channel:</b> %s\n" .
            "<b>Priority:</b> %s\n" .
            "<b>Status:</b> %s\n\n" .
            "📅 <b>Dibuat oleh %s, %s</b>\n" .
            "📌 <b>Ditugaskan oleh:</b> %s",
            $data['id'] ?? 'N/A',
            $this->escapeHtml($data['permasalahan'] ?? 'N/A'),
            $this->escapeHtml($data['pemohon'] ?? 'N/A'),
            $this->escapeHtml($data['lembaga'] ?? 'N/A'),
            $this->escapeHtml($data['channel'] ?? 'N/A'),
            ucfirst($data['priority'] ?? 'Medium'),
            ucfirst(str_replace('_', ' ', $data['status'] ?? 'open')),
            $data['created_by_name'] ?? 'System',
            $data['created_at'] ?? 'N/A',
            $data['assigned_by'] ?? 'System'
        );

        if (!empty($data['ticket_url'])) {
            $message .= "\n\n🔗 <a href=\"{$data['ticket_url']}\">Lihat Ticket</a>";
        }

        return $this->sendMessage($chatId, $message);
    }

    /**
     * Get emoji for assignment icon
     */
    protected function getAssignmentIcon(): string
    {
        return '📌';
    }

    /**
     * Escape HTML special characters
     */
    protected function escapeHtml(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Truncate text
     */
    protected function truncate(string $text, int $length = 100): string
    {
        if (strlen($text) <= $length) {
            return $text;
        }
        return substr($text, 0, $length) . '...';
    }

    /**
     * Test connection to Telegram API
     */
    public function testConnection(): bool
    {
        try {
            $response = Http::timeout(30)
                ->withOptions([
                    'verify' => false, // Disable SSL verification for local development
                ])
                ->get("{$this->apiUrl}/getMe");
            
            if ($response->successful()) {
                Log::info('Telegram connection test successful');
                return true;
            }
            
            Log::error('Telegram connection test failed', ['status' => $response->status()]);
            return false;
        } catch (\Exception $e) {
            Log::error('Telegram connection test failed', ['error' => $e->getMessage()]);
            return false;
        }
    }
}
