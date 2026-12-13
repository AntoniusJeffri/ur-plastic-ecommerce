<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications_custom';

    protected $fillable = [
        'user_id', 'title', 'message', 'type',
        'is_read', 'is_starred', 'is_archived', 'related_id',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_starred' => 'boolean',
        'is_archived' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('notifications_custom.user_id', $userId)->orWhereNull('notifications_custom.user_id');
        });
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeInboxFor($query, int $userId)
    {
        // Personal notifications already have their own state. Broadcasts use a row per recipient.
        $messages = self::forUser($userId)
            ->leftJoin('notification_recipient_states as recipient', function ($join) use ($userId) {
                $join->on('recipient.notification_id', '=', 'notifications_custom.id')
                    ->where('recipient.user_id', '=', $userId);
            })
            ->whereRaw('COALESCE(recipient.is_deleted, 0) = 0')
            ->select('notifications_custom.id', 'notifications_custom.user_id', 'title', 'message', 'type',
                'related_id', 'created_at', 'updated_at');

        foreach (['is_read', 'is_starred', 'is_archived'] as $flag) {
            $messages->selectRaw("CASE WHEN notifications_custom.user_id IS NULL
                THEN COALESCE(recipient.{$flag}, 0) ELSE notifications_custom.{$flag} END AS {$flag}");
        }

        return $query->fromSub($messages->toBase(), $this->getTable());
    }

    public function setRecipientState(int $userId, array $state): void
    {
        if ($this->user_id !== null) {
            $this->update($state);

            return;
        }

        DB::table('notification_recipient_states')->upsert(
            ['notification_id' => $this->id, 'user_id' => $userId] + $state,
            ['notification_id', 'user_id'],
            array_keys($state)
        );
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}
