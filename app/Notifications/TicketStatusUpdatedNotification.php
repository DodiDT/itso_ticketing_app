<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Services\TelegramService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TicketStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Ticket $ticket;
    protected string $oldStatus;
    protected $updatedBy;

    public function __construct(Ticket $ticket, string $oldStatus, $updatedBy = null)
    {
        $this->ticket = $ticket;
        $this->oldStatus = $oldStatus;
        $this->updatedBy = $updatedBy;
    }

    public function via($notifiable): array
    {
        return ['telegram'];
    }

    public function toTelegram($notifiable): array
    {
        $telegramService = app(TelegramService::class);
        
        $chatIds = [];
        
        // Notify assigned user if exists
        if ($this->ticket->assigned_to) {
            $assignee = \App\Models\User::find($this->ticket->assigned_to);
            if ($assignee && $assignee->telegram_chat_id) {
                $chatIds[] = $assignee->telegram_chat_id;
            }
        }

        // Notify ticket creator if status changed to resolved
        if ($this->ticket->status === 'resolved' && $this->ticket->created_by) {
            $creator = \App\Models\User::find($this->ticket->created_by);
            if ($creator && $creator->telegram_chat_id) {
                $chatIds[] = $creator->telegram_chat_id;
            }
        }

        if (empty($chatIds)) {
            return ['sent_to' => [], 'success' => false];
        }

        $data = [
            'ticket_id' => $this->ticket->id,
            'old_status' => $this->oldStatus,
            'new_status' => $this->ticket->status,
            'updated_by' => $this->updatedBy ?? 'System',
            'updated_at' => now()->format('d M Y, H:i'),
            'ticket_url' => url('/tickets/' . $this->ticket->id),
        ];

        $results = [];
        foreach ($chatIds as $chatId) {
            $results[] = $telegramService->sendStatusUpdate($chatId, $data);
        }

        return [
            'sent_to' => $chatIds,
            'success' => !empty(array_filter($results)),
        ];
    }
}
