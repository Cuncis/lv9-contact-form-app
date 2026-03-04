<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $table = 'contact_messages';
    protected $fillable = [
        'name',
        'email',
        'subject',
        'body',
        'ip_address',
        'user_agent',
        'read',
        'read_at',
        'status',
        'admin_note',
        'attachment_path',
        'attachment_original_name',
    ];

    protected $casts = [
        'read' => 'boolean',
        'read_at' => 'datetime',
    ];

    // ── Status constants ──────────────────────────────────────────────────────

    const STATUS_NEW         = 'new';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_RESOLVED    = 'resolved';
    const STATUS_ARCHIVED    = 'archived';

    const STATUSES = [
        self::STATUS_NEW         => 'New',
        self::STATUS_IN_PROGRESS => 'In Progress',
        self::STATUS_RESOLVED    => 'Resolved',
        self::STATUS_ARCHIVED    => 'Archived',
    ];

    const STATUS_COLORS = [
        self::STATUS_NEW         => 'blue',
        self::STATUS_IN_PROGRESS => 'yellow',
        self::STATUS_RESOLVED    => 'green',
        self::STATUS_ARCHIVED    => 'slate',
    ];

    public function scopeUnread($query)
    {
        return $query->where('read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('read', true);
    }

    public function scopeByStatus($query, ?string $status)
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! $term) return $query;
        return $query->where(function ($q) use ($term) {
            $q->where('name',    'like', "%{$term}%")
                ->orWhere('email',   'like', "%{$term}%")
                ->orWhere('subject', 'like', "%{$term}%")
                ->orWhere('body',    'like', "%{$term}%");
        });
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    // Mark as read — sets read = true and stamps read_at
    public function markAsRead(): void
    {
        if (! $this->read) {
            $this->update([
                'read'    => true,
                'read_at' => now(),
            ]);
        }
    }

    public function markAsUnread(): void
    {
        $this->update(['read' => false, 'read_at' => null]);
    }

    // Human label for status
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusColor(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'slate';
    }
}
