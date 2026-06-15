<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'note',
        'is_internal',
    ];

    protected $casts = [
        'is_internal' => 'boolean',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($note) {
            // Log activity
            TicketActivity::create([
                'ticket_id' => $note->ticket_id,
                'user_id' => $note->user_id,
                'type' => 'note',
                'description' => 'Note added',
                'metadata' => [
                    'is_internal' => $note->is_internal,
                ],
            ]);
        });
    }

    /**
     * Get the ticket that owns the note.
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Get the user who created the note.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
