<?php

namespace App\Console\Commands;

use App\Services\MenuService;
use Illuminate\Console\Command;

class MaintainMenuCommand extends Command
{
    protected $signature = 'menu:maintain';

    protected $description = 'Publish recurring menu items for today and close items whose window has passed';

    public function handle(MenuService $menus): int
    {
        $created = $menus->publishRecurring();
        $expired = $menus->expirePassed();
        $this->info("Menu: {$created} recurring items published, {$expired} expired.");

        return self::SUCCESS;
    }
}
