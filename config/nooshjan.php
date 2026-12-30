<?php

/*
|--------------------------------------------------------------------------
| نوش‌جان – platform configuration
|--------------------------------------------------------------------------
| Static platform definitions. Values that administrators can change at
| runtime live in the `settings` table (see "default_settings" below).
*/

return [

    'name' => 'نوش‌جان',

    'tagline' => 'غذای خانگی، از آشپزخانهٔ همسایه',

    'roles' => [
        'customer' => 'مشتری',
        'cook' => 'آشپز',
        'courier' => 'پیک',
        'admin' => 'مدیر سامانه',
    ],

    // Drivers that are real payment gateways (need an online checkout round-trip).
    'payment_methods' => [
        'cash' => ['label' => 'پرداخت نقدی هنگام تحویل', 'short' => 'نقدی', 'icon' => 'banknotes', 'online' => false],
        'wallet' => ['label' => 'کیف پول نوش‌جان', 'short' => 'کیف پول', 'icon' => 'wallet', 'online' => false],
        'online' => ['label' => 'پرداخت آنلاین (درگاه بانکی)', 'short' => 'آنلاین', 'icon' => 'credit-card', 'online' => true],
    ],

    'delivery_modes' => [
        'pickup' => ['label' => 'تحویل حضوری', 'icon' => 'shopping-bag', 'needs_address' => false],
        'courier' => ['label' => 'ارسال با پیک', 'icon' => 'truck', 'needs_address' => true],
    ],

    'vehicle_types' => [
        'bicycle' => 'دوچرخه',
        'motorcycle' => 'موتور',
        'car' => 'خودرو',
    ],

    'allergens' => ['گلوتن', 'لبنیات', 'آجیل', 'تخم‌مرغ', 'سویا', 'ماهی', 'صدف‌دار', 'کنجد'],

    'dietary' => [
        'vegetarian' => 'گیاهی',
        'vegan' => 'وگان',
        'gluten_free' => 'بدون گلوتن',
        'low_calorie' => 'کم‌کالری',
        'spicy' => 'تند',
        'traditional' => 'سنتی',
        'organic' => 'ارگانیک',
    ],

    'ticket_categories' => [
        'order' => 'مشکل سفارش',
        'payment' => 'پرداخت و بازگشت وجه',
        'account' => 'حساب کاربری',
        'cook' => 'آشپز یا کیفیت غذا',
        'other' => 'سایر موضوعات',
    ],

    'report_reasons' => [
        'inappropriate' => 'محتوای نامناسب',
        'fraud' => 'کلاهبرداری یا اطلاعات غلط',
        'quality' => 'کیفیت پایین غذا',
        'other' => 'سایر',
    ],

    // Platform defaults; administrators override them from /admin/settings.
    'default_settings' => [
        'commission_rate' => 12,            // percent of (subtotal - discount)
        'payment_methods' => ['cash', 'wallet', 'online'],
        'delivery_modes' => ['pickup', 'courier'],
        'delivery_base_fee' => 35000,
        'delivery_per_km_fee' => 5000,
        'free_delivery_min' => 400000,
        'max_delivery_distance_km' => 12,
        'order_auto_cancel_minutes' => 30,
        'min_order_amount' => 0,
        'menu_max_days_ahead' => 7,
        'auto_assign_courier' => false,
        'loyalty_point_per_toman' => 10000,  // one point per 10,000 tomans
        'points_credit_step' => 100,         // every 100 points ...
        'points_credit_value' => 15000,      // ... converts to 15,000 tomans of wallet credit
        'review_requires_approval' => false,
        'auto_complete_hours' => 12,
        'support_phone' => '۰۲۱-۹۱۰۰۰۰۰۰',
        'support_email' => 'support@nooshjan.ir',
        'about_text' => '',
        'terms_text' => '',
        'privacy_text' => '',
    ],

];
