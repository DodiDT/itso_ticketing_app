<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Biller;
use App\Models\TransactionType;
use App\Traits\NotifiesUsers;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    use NotifiesUsers;
    /**
     * Display a listing of tickets.
     */
    public function index(Request $request): View
    {
        $query = Ticket::with(['assignee', 'creator']);

        // Smart filter: Today show all, older show only non-resolved
        $today = now()->startOfDay();
        $query->where(function($q) use ($today) {
            // Show all tickets created today (any status)
            $q->whereDate('created_at', '>=', $today)
              // OR older tickets that are not resolved
              ->orWhere(function($q2) use ($today) {
                  $q2->whereDate('created_at', '<', $today)
                     ->where('status', '!=', 'resolved');
              });
        });

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('channel')) {
            $query->where('channel', $request->channel);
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
        $tickets = $query->paginate($perPage)->withQueryString();

        return view('tickets.index', [
            'tickets' => $tickets,
            'filters' => $request->only(['search', 'status', 'priority', 'channel', 'date_from', 'date_to']),
            'sort' => ['field' => $sortField, 'order' => $sortOrder],
            'myTickets' => false,
        ]);
    }

    /**
     * Export tickets to CSV.
     */
    public function export(Request $request)
    {
        $query = Ticket::with(['assignee', 'creator']);

        // Apply same smart filter
        $today = now()->startOfDay();
        $query->where(function($q) use ($today) {
            $q->whereDate('created_at', '>=', $today)
              ->orWhere(function($q2) use ($today) {
                  $q2->whereDate('created_at', '<', $today)
                     ->where('status', '!=', 'resolved');
              });
        });

        // Apply filters
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('channel')) {
            $query->where('channel', $request->channel);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $tickets = $query->get();

        return $this->downloadCsv($tickets, 'all_tickets_report');
    }

    /**
     * Show tickets assigned to the current user.
     */
    public function myTickets(Request $request): View
    {
        $userId = auth()->id();
        $query = Ticket::with(['assignee', 'creator'])
            ->where('assigned_to', $userId);

        // Smart filter: Today show all, older show only non-resolved
        $today = now()->startOfDay();
        $query->where(function($q) use ($today) {
            $q->whereDate('created_at', '>=', $today)
              ->orWhere(function($q2) use ($today) {
                  $q2->whereDate('created_at', '<', $today)
                     ->where('status', '!=', 'resolved');
              });
        });

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('channel')) {
            $query->where('channel', $request->channel);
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
        $tickets = $query->paginate($perPage)->withQueryString();

        return view('tickets.index', [
            'tickets' => $tickets,
            'filters' => $request->only(['search', 'status', 'priority', 'channel', 'date_from', 'date_to']),
            'sort' => ['field' => $sortField, 'order' => $sortOrder],
            'myTickets' => true,
        ]);
    }

    /**
     * Export my tickets to CSV.
     */
    public function exportMyTickets(Request $request)
    {
        $userId = auth()->id();
        $query = Ticket::with(['assignee', 'creator'])
            ->where('assigned_to', $userId);

        // Apply same smart filter
        $today = now()->startOfDay();
        $query->where(function($q) use ($today) {
            $q->whereDate('created_at', '>=', $today)
              ->orWhere(function($q2) use ($today) {
                  $q2->whereDate('created_at', '<', $today)
                     ->where('status', '!=', 'resolved');
              });
        });

        // Apply filters
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('channel')) {
            $query->where('channel', $request->channel);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $tickets = $query->get();

        return $this->downloadCsv($tickets, 'my_tickets_report_' . date('Y-m-d'));
    }

    /**
     * Download CSV helper method.
     */
    private function downloadCsv($tickets, $filename)
    {
        $csvData = "ID,Ticket Code,Channel,Product,Category,Biller,Transaction Type,Requester,Organization,Priority,Status,Assigned To,Created By,Solution,Created At,Updated At\n";

        foreach ($tickets as $ticket) {
            // Escape solution text for CSV (handle commas and quotes)
            $solution = $ticket->solution ?? '';
            $solution = '"' . str_replace('"', '""', $solution) . '"';
            
            $csvData .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s\n",
                $ticket->id,
                $ticket->ticket_code ?? $ticket->ticket_number ?? '',
                $ticket->channel,
                $ticket->product ?? '',
                $ticket->category ?? '',
                $ticket->biller ?? '',
                $ticket->transaction_type ?? '',
                $ticket->pemohon,
                $ticket->lembaga,
                $ticket->priority,
                $ticket->status,
                $ticket->assignee?->name ?? '',
                $ticket->creator?->name ?? '',
                $solution,
                $ticket->created_at->format('Y-m-d H:i:s'),
                $ticket->updated_at->format('Y-m-d H:i:s')
            );
        }

        $response = response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '_' . date('Y-m-d_His') . '.csv"');

        return $response;
    }

    /**
     * Show the form for creating a new ticket.
     */
    public function create(): View
    {
        return view('tickets.create');
    }

    /**
     * Store a newly created ticket.
     */
    public function store(Request $request): RedirectResponse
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
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = Ticket::STATUS_OPEN;

        $ticket = Ticket::create($validated);

        // Send notifications
        $this->sendTicketCreatedNotification($ticket, $validated['assigned_to'] ?? null);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket created successfully.');
    }

    /**
     * Display the specified ticket.
     */
    public function show(Ticket $ticket): View
    {
        $ticket->load(['assignee', 'creator', 'attachments']);
        $ticket->creator_name = $ticket->creator?->name ?? null;
        $users = User::where('is_active', true)->get();
        
        // Load initial batch with limits
        $notes = $ticket->notes()->with('user')->latest()->take(10)->get();
        $notesTotal = $ticket->notes()->count();
        $notesHasMore = $notesTotal > 10;
        
        $timeline = $ticket->activities()->with('user')->latest()->take(15)->get();
        $timelineTotal = $ticket->activities()->count();
        $timelineHasMore = $timelineTotal > 15;
        
        $attachments = $ticket->attachments;

        return view('tickets.detail', compact(
            'ticket', 
            'users', 
            'notes', 
            'notesTotal',
            'notesHasMore',
            'timeline', 
            'timelineTotal',
            'timelineHasMore',
            'attachments'
        ));
    }

    /**
     * Store a note for the ticket.
     */
    public function storeNote(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'note' => 'required|string',
            'is_internal' => 'boolean',
        ]);

        $note = $ticket->notes()->create([
            'user_id' => auth()->id(),
            'note' => $validated['note'],
            'is_internal' => $validated['is_internal'] ?? false,
        ]);

        // Send notifications
        $this->sendNoteNotification($ticket, $validated['note'], $validated['is_internal'] ?? false);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Note added successfully.');
    }

    /**
     * Truncate text helper.
     */
    private function truncate(string $text, int $length = 100): string
    {
        if (strlen($text) <= $length) {
            return $text;
        }
        return substr($text, 0, $length) . '...';
    }

    /**
     * Show the form for editing the specified ticket.
     */
    public function edit(Ticket $ticket): View
    {
        $users = User::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();
        $categories = Category::where('is_active', true)->get();
        $billers = Biller::where('is_active', true)->get();
        $transactionTypes = TransactionType::where('is_active', true)->get();

        return view('tickets.edit', compact('ticket', 'users', 'products', 'categories', 'billers', 'transactionTypes'));
    }

    /**
     * Update the specified ticket.
     */
    public function update(Request $request, Ticket $ticket): RedirectResponse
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
            'priority' => 'sometimes|in:low,medium,high,critical',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $oldStatus = $ticket->status;
        $oldAssignedTo = $ticket->assigned_to;

        $ticket->update($validated);

        // Send notifications
        $this->sendUpdateNotifications($ticket, $oldStatus, $oldAssignedTo);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket updated successfully.');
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
}
