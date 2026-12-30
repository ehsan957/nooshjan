<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['reporter_id', 'subject_type', 'subject_id', 'reason', 'details', 'status', 'resolution_note', 'resolved_by'])]
class Report extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function subject()
    {
        return $this->morphTo('subject');
    }

    public function subjectLabel(): string
    {
        return match ($this->subject_type) {
            Dish::class => 'غذا',
            Review::class => 'نظر',
            CookProfile::class => 'آشپز',
            User::class => 'کاربر',
            Post::class => 'مقاله',
            default => 'مورد',
        };
    }

    public function reasonLabel(): string
    {
        return config("nooshjan.report_reasons.$this->reason", $this->reason);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'open' => 'در انتظار بررسی',
            'resolved' => 'بررسی شد',
            'dismissed' => 'رد شد',
            default => $this->status,
        };
    }
}
