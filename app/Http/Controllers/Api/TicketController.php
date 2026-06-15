<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Attachment;
use App\Services\TelegramService;
use App\Traits\NotifiesUsers;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class TicketController extends Controller
{
    use NotifiesUsers;
    /**
     * Display a listing of tickets.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Ticket::with(['assignee', 'creator']);

        // Special filter: Tickets delegated by current user
        if ($request->filled('delegated_by_me')) {
            $query->delegatedBy(auth()->id());
        } 
        // Special filter: Tickets delegated to current user
        elseif ($request->filled('delegated_to_me')) {
            $query->delegatedTo(auth()->id());
        }
        // Regular filter: Tickets assigned to current user
        elseif ($request->filled('my_tickets')) {
            $query->assignedTo(auth()->id());
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filters
        if ($request->filled('status')) {
            $query->status($request->status);
        }

        if ($request->filled('priority')) {
            $query->priority($request->priority);
        }

        if ($request->filled('channel')) {
            $query->channel($request->channel);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Sorting
        $sortField = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        $query->orderBy($sortField, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $tickets = $query->paginate($perPage);

        return response()->json($tickets);
    }

    /**
     * Store a newly created ticket.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'channel' => 'required|string',
            'product' => 'nullable|string',
            'category' => 'nullable|string',
            'biller' => 'nullable|string',
            'transaction_type' => 'nullable|string',
            'pemohon' => 'required|string|max:255',
            'lembaga' => 'required|string|max:255',
            'permasalahan' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical',
            'assigned_to' => 'nullable|exists:users,id',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = Ticket::STATUS_OPEN;

        $ticket = Ticket::create($validated);

        // Handle attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $index => $file) {
                try {
                    // Upload to Cloudinary
                    $uploadedFile = Cloudinary::upload($file->getRealPath(), [
                        'folder' => 'ticket_attachments',
                        'public_id' => uniqid('ticket_' . $ticket->id . '_'),
                    ]);

                    // Save attachment record
                    Attachment::create([
                        'ticket_id' => $ticket->id,
                        'user_id' => auth()->id(),
                        'filename' => $file->hashName(),
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize(),
                        'cloudinary_id' => $uploadedFile->getPublicId(),
                        'url' => $uploadedFile->getSecurePath(),
                        'path' => null, // Not used for Cloudinary
                    ]);
                } catch (\Exception $e) {
                    // Log error but continue with other attachments
                    \Log::error('Cloudinary upload failed: ' . $e->getMessage());
                }
            }
        }

        return response()->json([
            'message' => 'Ticket created successfully',
            'ticket' => $ticket->load(['assignee', 'creator']),
        ], 201);
    }

    /**
     * Display the specified ticket.
     */
    public function show(Ticket $ticket): JsonResponse
    {
        $ticket->load(['assignee', 'creator', 'notes.user', 'attachments', 'activities.user']);

        return response()->json($ticket);
    }

    /**
     * Update the specified ticket.
     */
    public function update(Request $request, Ticket $ticket): JsonResponse
    {
        $validated = $request->validate([
            'channel' => 'sometimes|string',
            'product' => 'nullable|string',
            'category' => 'nullable|string',
            'biller' => 'nullable|string',
            'transaction_type' => 'nullable|string',
            'pemohon' => 'sometimes|string|max:255',
            'lembaga' => 'sometimes|string|max:255',
            'permasalahan' => 'sometimes|string',
            'solution' => 'nullable|string',
            'priority' => 'sometimes|in:low,medium,high,critical',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $oldStatus = $ticket->status;
        $oldAssignedTo = $ticket->assigned_to;

        $ticket->update($validated);

        // Send notifications
        $this->sendUpdateNotifications($ticket, $oldStatus, $oldAssignedTo);

        return response()->json([
            'message' => 'Ticket updated successfully',
            'ticket' => $ticket->fresh(['assignee', 'creator']),
        ]);
    }

    /**
     * Send notifications for ticket update
     */
    private function sendUpdateNotifications(Ticket $ticket, string $oldStatus, ?int $oldAssignedTo): void
    {
        $newAssignedTo = $ticket->assigned_to;
        $isAssigned = $newAssignedTo && $oldAssignedTo !== $newAssignedTo;
        
        // Status changed notification
        if ($oldStatus !== $ticket->status) {
            // If also assigning, only notify creator (assignee will get assignment notification)
            $notifyAssignee = !$isAssigned;
            $this->sendStatusUpdateNotification($ticket, $oldStatus, $notifyAssignee, true);
        }
        
        // Assignment notification - only send if assignee is being changed
        if ($isAssigned) {
            $this->sendAssignmentNotification($ticket, $newAssignedTo);
        }
    }

    /**
     * Update ticket status.
     */
    public function updateStatus(Request $request, Ticket $ticket): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:open,assigned,on_progress,pending,delegated,resolved',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $oldStatus = $ticket->status;
        $oldAssignedTo = $ticket->assigned_to;

        $ticket->updateStatus(
            $validated['status'],
            $validated['assigned_to'] ?? null,
            auth()->id()
        );

        // Send notifications
        $this->sendUpdateNotifications($ticket, $oldStatus, $oldAssignedTo);

        return response()->json([
            'message' => 'Status updated successfully',
            'status' => $ticket->status,
            'assigned_to' => $ticket->assigned_to,
            'assigned_to_name' => $ticket->assignee?->name,
        ]);
    }

    /**
     * Get ticket attachments.
     */
    public function attachments(Ticket $ticket): JsonResponse
    {
        $attachments = $ticket->attachments;

        return response()->json($attachments);
    }

    /**
     * Get ticket timeline/activities with pagination.
     */
    public function timeline(Request $request, Ticket $ticket): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $page = $request->get('page', 1);
        
        $totalActivities = $ticket->activities()->count();
        $activities = $ticket->activities()
            ->with('user')
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'activities' => $activities,
            'page' => $page,
            'per_page' => $perPage,
            'total' => $totalActivities,
            'has_more' => ($page * $perPage) < $totalActivities,
        ]);
    }

    /**
     * Delegate ticket to another user (Admin only).
     */
    public function delegate(Request $request, Ticket $ticket): JsonResponse
    {
        // Admin check
        if (!auth()->user()->is_admin) {
            return response()->json(['message' => 'Unauthorized. Admin privileges required.'], 403);
        }

        $validated = $request->validate([
            'to_user_id' => 'required|exists:users,id',
            'reason' => 'required|string|min:10',
        ]);

        // Cannot delegate to self
        if ($validated['to_user_id'] == auth()->id()) {
            return response()->json([
                'message' => 'Cannot delegate ticket to yourself',
            ], 400);
        }

        // Cannot delegate to same user
        if ($validated['to_user_id'] == $ticket->assigned_to) {
            return response()->json([
                'message' => 'Ticket is already assigned to this user',
            ], 400);
        }

        $oldAssignedTo = $ticket->assigned_to;
        $oldStatus = $ticket->status;
        $newAssignee = User::find($validated['to_user_id']);
        $oldAssignee = $oldAssignedTo ? User::find($oldAssignedTo) : null;

        // Update ticket
        $ticket->update([
            'assigned_to' => $validated['to_user_id'],
            'status' => Ticket::STATUS_DELEGATED,
        ]);

        // Get delegator (who clicked the button)
        $clickedBy = auth()->user();

        // Create activity log
        \App\Models\TicketActivity::create([
            'ticket_id' => $ticket->id,
            'user_id' => $clickedBy->id,
            'type' => 'delegation',
            'description' => "Tiket didelegasikan dari " . ($oldAssignee?->name ?? 'Unassigned') . " ke " . $newAssignee->name,
            'metadata' => [
                'from_user_id' => $oldAssignedTo, // ✅ FIX: Track previous owner, not who clicked
                'from_user_name' => $oldAssignee?->name ?? 'Unassigned',
                'to_user_id' => $newAssignee->id,
                'to_user_name' => $newAssignee->name,
                'reason' => $validated['reason'],
                'delegated_at' => now()->toIso8601String(),
                'clicked_by' => $clickedBy->id, // Track who actually clicked (admin/bayu)
            ],
        ]);

        // Create internal note
        \App\Models\Note::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'note' => "[DELEGASI] {$delegator->name} → {$newAssignee->name}\n\nReason: {$validated['reason']}",
            'is_internal' => true,
        ]);

        // Send Telegram notification to delegatee
        try {
            $telegramService = app(\App\Services\TelegramService::class);
            $message = "🔄 *Tiket Didelegasikan ke Anda*\n\n";
            $message .= "Ticket: #{$ticket->ticket_number}\n";
            $message .= "Dari: {$delegator->name}\n";
            $message .= "Pemohon: {$ticket->pemohon}\n";
            $message .= "Lembaga: {$ticket->lembaga}\n\n";
            $message .= "*Reason:*\n{$validated['reason']}\n\n";
            $message .= "Silakan cek dan lanjutkan penanganan tiket ini.";
            
            if ($newAssignee->telegram_chat_id) {
                $telegramService->sendMessage($newAssignee->telegram_chat_id, $message);
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send delegation notification: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Ticket delegated successfully',
            'ticket' => $ticket->fresh(['assignee', 'creator']),
        ]);
    }
}
