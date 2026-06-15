<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Services\TelegramService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TicketAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Ticket $ticket;
    protected $assignedBy;

    public function __construct(Ticket $ticket, $assignedBy = null)
    {
        $this->ticket = $ticket;
        $this->assignedBy = $assignedBy;
    }

    public function via($notifiable): array
    {
        return ['telegram'];
    }

    public function toTelegram($notifiable): array
    {
        $telegramService = app(TelegramService::class);
        
        // Only notify the assigned user
        if (!$this->ticket->assigned_to) {
            return ['sent_to' => [], 'success' => false];
        }

        $assignee = \App\Models\User::find($this->ticket->assigned_to);
        if (!$assignee || !$assignee->telegram_chat_id) {
            return ['sent_to' => [], 'success' => false];
        }

        $data = [
            'ticket_id' => $this->ticket->id,
            'subject' => $this->ticket->permasalahan,
            'pemohon' => $this->ticket->pemohon,
            'priority' => $this->ticket->priority,
            'status' => $this->ticket->status,
            'permasalahan' => $this->ticket->permasalahan,
            'assigned_by' => $this->assignedBy ?? 'System',
            'assigned_at' => now()->format('d M Y, H:i'),
            'ticket_url' => url('/tickets/' . $this->ticket->id),
        ];

        $success = $telegramService->sendAssignmentNotification(
            $assignee->telegram_chat_id,
            $data
        );

        return [
            'sent_to' => [$assignee->telegram_chat_id],
            'success' => $success,
        ];
    }
}
