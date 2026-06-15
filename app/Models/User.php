<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'telegram_chat_id',
        'is_admin',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
        'is_admin' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the tickets created by the user.
     */
    public function createdTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'created_by');
    }

    /**
     * Get the tickets assigned to the user.
     */
    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }

    /**
     * Get the notes written by the user.
     */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    /**
     * Get the activities performed by the user.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(TicketActivity::class);
    }

    /**
     * Scope a query to only include active users.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include admin users.
     */
    public function scopeAdmin($query)
    {
        return $query->where('is_admin', true);
    }

    /**
     * Scope a query to search users by name or username.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('username', 'like', '%' . $search . '%');
        });
    }

    /**
     * Get the user's initials.
     */
    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', $this->name);
        if (count($parts) === 1) {
            return strtoupper(substr($parts[0], 0, 1));
        }
        return strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
    }

    /**
     * Get the count of assigned tickets.
     */
    public function getTicketsCountAttribute(): int
    {
        return $this->assignedTickets()->count();
    }

    /**
     * Get user statistics.
     */
    public function getStats(): array
    {
        return [
            'assigned' => $this->assignedTickets()->count(),
            'in_progress' => $this->assignedTickets()->where('status', Ticket::STATUS_ON_PROGRESS)->count(),
            'resolved' => $this->assignedTickets()->where('status', Ticket::STATUS_RESOLVED)->count(),
            'resolution_rate' => $this->calculateResolutionRate(),
        ];
    }

    /**
     * Calculate the resolution rate.
     */
    private function calculateResolutionRate(): float
    {
        $total = $this->assignedTickets()->count();
        if ($total === 0) {
            return 0;
        }

        $resolved = $this->assignedTickets()->where('status', Ticket::STATUS_RESOLVED)->count();
        return round(($resolved / $total) * 100);
    }

    /**
     * Get default preferences.
     */
    public function getDefaultPreferences(): array
    {
        return [
            'email_notifications' => true,
            'desktop_notifications' => true,
            'auto_refresh' => true,
        ];
    }

    /**
     * Get user preferences.
     */
    public function getPreferences(): array
    {
        return array_merge($this->getDefaultPreferences(), $this->preferences ?? []);
    }

    /**
     * Check if user can receive Telegram notifications.
     */
    public function canReceiveTelegramNotifications(): bool
    {
        return !empty($this->telegram_chat_id);
    }
}
