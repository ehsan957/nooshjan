<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\Settings;

class PageController extends Controller
{
    public function show(string $page)
    {
        $titles = ['about' => 'دربارهٔ نوش‌جان', 'terms' => 'قوانین و مقررات', 'privacy' => 'حریم خصوصی'];

        abort_unless(isset($titles[$page]), 404);

        $text = Settings::get($page.'_text', '');

        return view('pages.show', ['title' => $titles[$page], 'text' => $text, 'page' => $page]);
    }
}
