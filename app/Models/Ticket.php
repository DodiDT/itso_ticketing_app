<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'channel',
        'product',
        'category',
        'biller',
        'transaction_type',
        'pemohon',
        'lembaga',
        'permasalahan',
        'solution',
        'priority',
        'status',
        'assigned_to',
        'created_by',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    // Status constants
    const STATUS_OPEN = 'open';
    const STATUS_ASSIGNED = 'assigned';
    const STATUS_ON_PROGRESS = 'on_progress';
    const STATUS_PENDING = 'pending';
    const STATUS_DELEGATED = 'delegated';
    const STATUS_RESOLVED = 'resolved';

    // Priority constants
    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';
    const PRIORITY_CRITICAL = 'critical';

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (!$ticket->ticket_number) {
                $ticket->ticket_number = 'TKT-' . strtoupper(Str::random(8));
            }
        });

        static::created(function ($ticket) {
            // Log activity
            TicketActivity::create([
                'ticket_id' => $ticket->id,
                'user_id' => $ticket->created_by,
                'type' => 'created',
                'description' => 'Ticket created',
            ]);
        });
    }

    /**
     * Get the user who created the ticket.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user assigned to the ticket.
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get all notes for the ticket.
     */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    /**
     * Get all attachments for the ticket.
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    /**
     * Get all activities for the ticket.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(TicketActivity::class);
    }

    /**
     * Scope a query to only include tickets assigned to a user.
     */
    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    /**
     * Scope a query to only include open tickets.
     */
    public function scopeOpen($query)
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    /**
     * Scope a query to only include resolved tickets.
     */
    public function scopeResolved($query)
    {
        return $query->where('status', self::STATUS_RESOLVED);
    }

    /**
     * Scope a query to only include delegated tickets.
     */
    public function scopeDelegated($query)
    {
        return $query->where('status', self::STATUS_DELEGATED);
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to filter by priority.
     */
    public function scopePriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope a query to filter by channel.
     */
    public function scopeChannel($query, $channel)
    {
        return $query->where('channel', $channel);
    }

    /**
     * Scope a query to search tickets.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('ticket_number', 'like', "%{$search}%")
              ->orWhere('pemohon', 'like', "%{$search}%")
              ->orWhere('lembaga', 'like', "%{$search}%")
              ->orWhere('permasalahan', 'like', "%{$search}%");
        });
    }

    /**
     * Scope a query to only include tickets delegated by a user.
     */
    public function scopeDelegatedBy($query, $userId)
    {
        return $query->whereHas('activities', function ($q) use ($userId) {
            $q->where('type', 'delegation')
              ->whereRaw("JSON_EXTRACT(metadata, '$.from_user_id') = ?", [$userId]);
        });
    }

    /**
     * Get all tickets delegated to a user.
     */
    public function scopeDelegatedTo($query, $userId)
    {
        return $query->whereHas('activities', function ($q) use ($userId) {
            $q->where('type', 'delegation')
              ->whereRaw("JSON_EXTRACT(metadata, '$.to_user_id') = ?", [$userId]);
        });
    }

    /**
     * Update the ticket status and log activity.
     */
    public function updateStatus(string $status, ?int $assignedTo = null, ?int $userId = null)
    {
        $oldStatus = $this->status;
        $this->status = $status;

        if ($assignedTo !== null) {
            $this->assigned_to = $assignedTo;
        }

        if ($status === self::STATUS_RESOLVED) {
            $this->resolved_at = now();
        } elseif ($oldStatus === self::STATUS_RESOLVED) {
            $this->resolved_at = null;
        }

        $this->save();

        // Log activity
        TicketActivity::create([
            'ticket_id' => $this->id,
            'user_id' => $userId ?? auth()->id(),
            'type' => 'status_change',
            'description' => "Status changed from {$oldStatus} to {$status}",
            'metadata' => [
                'old_status' => $oldStatus,
                'new_status' => $status,
                'assigned_to' => $assignedTo,
            ],
        ]);

        return $this;
    }
}
