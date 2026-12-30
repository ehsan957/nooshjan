<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('orders:auto-cancel')->everyMinute();
Schedule::command('menu:maintain')->everyFifteenMinutes();
Schedule::command('orders:auto-complete')->hourly();
