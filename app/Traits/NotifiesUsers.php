<?php

namespace App\Traits;

use App\Models\User;
use App\Models\Ticket;
use App\Services\TelegramService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Trait for handling Telegram and database notifications
 */
trait NotifiesUsers
{
    /**
     * Send ticket created notification
     */
    protected function sendTicketCreatedNotification(Ticket $ticket, ?int $assignedTo = null): void
    {
        $telegramService = app(TelegramService::class);

        $ticketData = [
            'id' => $ticket->id,
            'permasalahan' => $ticket->permasalahan,
            'pemohon' => $ticket->pemohon,
            'lembaga' => $ticket->lembaga,
            'channel' => $ticket->channel,
            'priority' => $ticket->priority,
            'status' => $ticket->status,
            'created_at' => $ticket->created_at->format('d M Y, H:i'),
            'ticket_url' => url('/tickets/' . $ticket->id),
        ];

        // Notify assignee if directly assigned
        if ($assignedTo) {
            $assignee = User::find($assignedTo);
            if ($assignee && $assignee->telegram_chat_id) {
                $telegramService->sendTicketNotification($assignee->telegram_chat_id, $ticketData);

                $this->createDatabaseNotification(
                    $assignee->id,
                    'ticket_assigned',
                    [
                        'ticket_id' => $ticket->id,
                        'message' => 'Ticket #' . $ticket->id . ' assigned to you',
                        'assigned_by' => auth()->user()->name,
                    ]
                );
            }
        }

        // Notify admin chat
        if (env('TELEGRAM_ADMIN_CHAT_ID')) {
            $telegramService->sendTicketNotification(env('TELEGRAM_ADMIN_CHAT_ID'), $ticketData);
        }
    }

    /**
     * Send status update notification
     */
    protected function sendStatusUpdateNotification(
        Ticket $ticket,
        string $oldStatus,
        bool $notifyAssignee = true,
        bool $notifyCreator = true
    ): void {
        $telegramService = app(TelegramService::class);

        $commonData = [
            'ticket_id' => $ticket->id,
            'permasalahan' => $this->truncate($ticket->permasalahan, 50),
            'created_at' => $ticket->created_at->format('d M Y, H:i'),
            'updated_at' => $ticket->updated_at->format('d M Y, H:i'),
            'created_by_name' => $ticket->creator?->name ?? 'System',
            'assigned_to_name' => $ticket->assignee?->name ?? '-',
            'ticket_url' => url('/tickets/' . $ticket->id),
            'old_status' => $oldStatus,
            'new_status' => $ticket->status,
            'updated_by' => auth()->user()->name,
            'updated_at' => now()->format('d M Y, H:i'),
        ];

        // Notify assignee
        if ($notifyAssignee && $ticket->assigned_to) {
            $assignee = User::find($ticket->assigned_to);
            if ($assignee && $assignee->telegram_chat_id) {
                $telegramService->sendStatusUpdate($assignee->telegram_chat_id, $commonData);

                $this->createDatabaseNotification(
                    $assignee->id,
                    'status_changed',
                    [
                        'ticket_id' => $ticket->id,
                        'message' => 'Status changed from ' . $oldStatus . ' to ' . $ticket->status,
                        'old_status' => $oldStatus,
                        'new_status' => $ticket->status,
                    ]
                );
            }
        }

        // Notify creator (if different from current user)
        if ($notifyCreator && $ticket->created_by && $ticket->created_by !== auth()->id()) {
            $creator = User::find($ticket->created_by);
            if ($creator && $creator->telegram_chat_id) {
                $telegramService->sendStatusUpdate($creator->telegram_chat_id, $commonData);

                $this->createDatabaseNotification(
                    $creator->id,
                    'status_changed',
                    [
                        'ticket_id' => $ticket->id,
                        'message' => 'Status changed from ' . $oldStatus . ' to ' . $ticket->status,
                        'old_status' => $oldStatus,
                        'new_status' => $ticket->status,
                    ]
                );
            }
        }
    }

    /**
     * Send assignment notification
     */
    protected function sendAssignmentNotification(Ticket $ticket, int $newAssigneeId): void
    {
        $telegramService = app(TelegramService::class);

        $assignee = User::find($newAssigneeId);
        if (!$assignee || !$assignee->telegram_chat_id) {
            return;
        }

        $ticketData = [
            'id' => $ticket->id,
            'permasalahan' => $ticket->permasalahan,
            'pemohon' => $ticket->pemohon,
            'lembaga' => $ticket->lembaga,
            'channel' => $ticket->channel,
            'priority' => $ticket->priority,
            'status' => $ticket->status,
            'created_at' => $ticket->created_at->format('d M Y, H:i'),
            'created_by_name' => $ticket->creator?->name ?? 'System',
            'assigned_by' => auth()->user()->name,
            'ticket_url' => url('/tickets/' . $ticket->id),
        ];

        $telegramService->sendAssignmentNotification($assignee->telegram_chat_id, $ticketData);

        $this->createDatabaseNotification(
            $assignee->id,
            'ticket_assigned',
            [
                'ticket_id' => $ticket->id,
                'message' => 'Ticket #' . $ticket->id . ' assigned to you',
            ]
        );
    }

    /**
     * Send note added notification
     */
    protected function sendNoteNotification(Ticket $ticket, string $note, bool $isInternal = false): void
    {
        $telegramService = app(TelegramService::class);

        $message = sprintf(
            "💬 <b>Note Baru di Ticket #%s</b>\n\n" .
            "<b>Oleh:</b> %s\n" .
            "<b>Waktu:</b> %s\n\n" .
            "<b>Catatan:</b>\n%s\n\n" .
            "🔗 <a href=\"%s\">Lihat Ticket</a>",
            $ticket->id,
            auth()->user()->name,
            now()->format('d M Y, H:i'),
            $this->truncate($note, 300),
            url('/tickets/' . $ticket->id)
        );

        $notificationData = [
            'ticket_id' => $ticket->id,
            'message' => 'New note added to ticket #' . $ticket->id,
            'note' => $note,
            'added_by' => auth()->user()->name,
            'added_at' => now()->format('d M Y, H:i'),
            'is_internal' => $isInternal,
        ];

        // Notify assignee
        if ($ticket->assigned_to) {
            $assignee = User::find($ticket->assigned_to);
            if ($assignee && $assignee->telegram_chat_id) {
                $telegramService->sendMessage($assignee->telegram_chat_id, $message);

                $this->createDatabaseNotification(
                    $assignee->id,
                    'note_added',
                    $notificationData
                );
            }
        }

        // Notify creator (if not the one who added the note)
        if ($ticket->created_by && $ticket->created_by !== auth()->id()) {
            $creator = User::find($ticket->created_by);
            if ($creator && $creator->telegram_chat_id) {
                $telegramService->sendMessage($creator->telegram_chat_id, $message);

                $this->createDatabaseNotification(
                    $creator->id,
                    'note_added',
                    $notificationData
                );
            }
        }
    }

    /**
     * Create database notification
     */
    protected function createDatabaseNotification(
        int $userId,
        string $type,
        array $data
    ): void {
        DB::table('notifications')->insert([
            'id' => Str::random(36),
            'notifiable_type' => User::class,
            'notifiable_id' => $userId,
            'type' => $type,
            'data' => json_encode($data),
            'created_at' => now(),
        ]);
    }

    /**
     * Truncate text helper
     */
    protected function truncate(string $text, int $length = 100): string
    {
        if (strlen($text) <= $length) {
            return $text;
        }
        return substr($text, 0, $length) . '...';
    }
}
