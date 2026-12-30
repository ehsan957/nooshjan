<?php

namespace App\Providers;

use App\Models\Dish;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Payment;
use App\Policies\DishPolicy;
use App\Policies\MenuItemPolicy;
use App\Policies\OrderPolicy;
use App\Policies\PaymentPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('fa');
        setlocale(LC_TIME, 'fa_IR');

        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Payment::class, PaymentPolicy::class);
        Gate::policy(Dish::class, DishPolicy::class);
        Gate::policy(MenuItem::class, MenuItemPolicy::class);

        Paginator::useTailwind();

        // Persian digit conversion for the default pagination views
        Blade::directive('faNum', fn ($expr) => "<?php echo fa_digits($expr); ?>");

        View::composer('*', function ($view) {
            $view->with('platformName', config('nooshjan.name'));
        });
    }
}
