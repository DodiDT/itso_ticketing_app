<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Services\TelegramService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TicketCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Ticket $ticket;
    protected ?int $assignedTo;

    public function __construct(Ticket $ticket, ?int $assignedTo = null)
    {
        $this->ticket = $ticket;
        $this->assignedTo = $assignedTo;
    }

    public function via($notifiable): array
    {
        return ['telegram'];
    }

    public function toTelegram($notifiable): array
    {
        $telegramService = app(TelegramService::class);
        
        $ticketData = [
            'id' => $this->ticket->id,
            'subject' => $this->ticket->permasalahan,
            'pemohon' => $this->ticket->pemohon,
            'lembaga' => $this->ticket->lembaga,
            'channel' => $this->ticket->channel,
            'priority' => $this->ticket->priority,
            'status' => $this->ticket->status,
            'permasalahan' => $this->ticket->permasalahan,
            'created_at' => $this->ticket->created_at->format('d M Y, H:i'),
            'ticket_url' => url('/tickets/' . $this->ticket->id),
        ];

        // Determine who to notify
        $chatIds = [];
        
        // If assigned to a specific user, notify them
        if ($this->assignedTo) {
            $assignee = \App\Models\User::find($this->assignedTo);
            if ($assignee && $assignee->telegram_chat_id) {
                $chatIds[] = $assignee->telegram_chat_id;
            }
        }
        
        // Always notify admin group
        if (env('TELEGRAM_ADMIN_CHAT_ID')) {
            $chatIds[] = env('TELEGRAM_ADMIN_CHAT_ID');
        }

        $results = [];
        foreach ($chatIds as $chatId) {
            $results[] = $telegramService->sendTicketNotification($chatId, $ticketData);
        }

        return [
            'sent_to' => $chatIds,
            'success' => !empty(array_filter($results)),
        ];
    }
}
