<?php

namespace App\Services;

use App\Models\CookProfile;
use App\Models\MenuItem;
use App\Support\Jalali;
use Carbon\Carbon;

class MenuService
{
    /** Create today's concrete menu items from recurring templates (one per template per weekday). */
    public function publishRecurring(?CookProfile $cook = null, ?Carbon $date = null): int
    {
        $date ??= today();
        $weekday = Jalali::dayIndex($date);
        $created = 0;

        $templates = MenuItem::query()->where('is_recurring', true)->when($cook, fn ($q) => $q->where('cook_id', $cook->id))->with('dish')->get();

        foreach ($templates as $template) {
            if (! in_array($weekday, $template->repeat_days ?? [], true)) {
                continue;
            }

            $exists = MenuItem::query()->where('cook_id', $template->cook_id)->where('dish_id', $template->dish_id)
                ->where('is_recurring', false)->whereDate('serve_date', $date->toDateString())
                ->whereTime('ready_from', $template->ready_from)->exists();
            if ($exists) {
                continue;
            }

            MenuItem::query()->create([
                'cook_id' => $template->cook_id,
                'dish_id' => $template->dish_id,
                'serve_date' => $date->toDateString(),
                'ready_from' => $template->ready_from,
                'ready_until' => $template->ready_until,
                'portions_total' => $template->portions_total,
                'price' => $template->price,
                'photo' => $template->photo,
                'note' => $template->note,
                'status' => 'available',
                'is_recurring' => false,
            ]);
            $created++;
        }

        return $created;
    }

    /** Close menu items whose ordering window has passed. */
    public function expirePassed(): int
    {
        return MenuItem::query()->where('is_recurring', false)->where('status', 'available')
            ->where(function ($q) {
                $q->whereDate('serve_date', '<', today()->toDateString())
                    ->orWhere(function ($q2) {
                        $q2->whereDate('serve_date', today()->toDateString())->whereTime('ready_until', '<', now()->format('H:i:s'));
                    });
            })
            ->update(['status' => 'ended']);
    }
}
