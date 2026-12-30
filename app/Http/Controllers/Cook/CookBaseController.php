<?php

namespace App\Http\Controllers\Cook;

use App\Http\Controllers\Controller;
use App\Models\CookProfile;
use App\Models\Dish;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Gate;

abstract class CookBaseController extends Controller
{
    protected function cook(): CookProfile
    {
        return auth()->user()->cookProfile;
    }

    protected function ownsDish(Dish $dish): void
    {
        Gate::authorize('update', $dish);
    }

    protected function ownsMenuItem(MenuItem $item): void
    {
        Gate::authorize('update', $item);
    }
}
