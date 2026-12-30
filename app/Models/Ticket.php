<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['number', 'user_id', 'order_id', 'subject', 'category', 'status', 'priority'])]
class Ticket extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['last_reply_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function messages(): HasMany
    {
        return $this->messagesRelation();
    }

    public function messagesRelation(): HasMany
    {
        return $this->hasMany(TicketMessage::class)->oldest();
    }

    public function categoryLabel(): string
    {
        return config("nooshjan.ticket_categories.$this->category", $this->category);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'open' => 'در انتظار پاسخ',
            'answered' => 'پاسخ داده شد',
            'closed' => 'بسته شد',
            default => $this->status,
        };
    }
}
