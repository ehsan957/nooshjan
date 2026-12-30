<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CookController as AdminCookController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\DishController as AdminDishController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PayoutController as AdminPayoutController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Cook\DashboardController as CookDashboard;
use App\Http\Controllers\Cook\DishController as CookDishController;
use App\Http\Controllers\Cook\MenuItemController as CookMenuItemController;
use App\Http\Controllers\Cook\OrderController as CookOrderController;
use App\Http\Controllers\Cook\PayoutController as CookPayoutController;
use App\Http\Controllers\Cook\ProfileController as CookProfileController;
use App\Http\Controllers\Cook\ReviewController as CookReviewController;
use App\Http\Controllers\Courier\DashboardController as CourierDashboard;
use App\Http\Controllers\Courier\OrderController as CourierOrderController;
use App\Http\Controllers\Customer\AddressController;
use App\Http\Controllers\Customer\BecomeController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\CookController;
use App\Http\Controllers\Customer\DishController;
use App\Http\Controllers\Customer\ExploreController;
use App\Http\Controllers\Customer\FavoriteController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\NotificationController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\PageController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Customer\PostController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\ReportController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\Customer\TicketController;
use App\Http\Controllers\Customer\WalletController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public storefront
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/explore', [ExploreController::class, 'index'])->name('explore');
Route::get('/dishes/{dish:slug}', [DishController::class, 'show'])->name('dishes.show');
Route::get('/cooks/{cook:slug}', [CookController::class, 'show'])->name('cooks.show');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/pages/{page}', [PageController::class, 'show'])->name('pages.show');

/*
|--------------------------------------------------------------------------
| Authentication (mobile + password, or mobile + one-time code)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/login/code', [AuthController::class, 'showOtpLogin'])->name('login.otp');
    Route::post('/login/code', [AuthController::class, 'sendOtpLogin'])->name('login.otp.send');
    Route::get('/login/code/verify', [AuthController::class, 'showVerifyOtpLogin'])->name('login.otp.verify');
    Route::post('/login/code/verify', [AuthController::class, 'verifyOtpLogin'])->name('login.otp.check');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'sendRegisterOtp'])->name('register.send');
    Route::get('/register/verify', [AuthController::class, 'showVerifyRegister'])->name('register.verify');
    Route::post('/register/verify', [AuthController::class, 'verifyRegister'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Shopping (guests can fill a cart; checkout needs an account)
|--------------------------------------------------------------------------
*/
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{payment}/simulate', [PaymentController::class, 'simulate'])->name('payments.simulate');
    Route::get('/payments/callback', [PaymentController::class, 'callback'])->name('payments.callback');
    Route::post('/wallet/topup', [WalletController::class, 'topup'])->name('wallet.topup');
    Route::post('/wallet/convert-points', [WalletController::class, 'convertPoints'])->name('wallet.convert');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/status', [OrderController::class, 'status'])->name('orders.status');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/orders/{order}/reorder', [OrderController::class, 'reorder'])->name('orders.reorder');
    Route::post('/orders/{order}/review', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::post('/addresses/{address}/default', [AddressController::class, 'default'])->name('addresses.default');

    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/cooks/{cook}/follow', [CookController::class, 'follow'])->name('cooks.follow');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');

    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');

    Route::get('/become-a-cook', [BecomeController::class, 'showCook'])->name('become-cook');
    Route::post('/become-a-cook', [BecomeController::class, 'storeCook'])->name('become-cook.store');
    Route::get('/become-a-courier', [BecomeController::class, 'showCourier'])->name('become-courier');
    Route::post('/become-a-courier', [BecomeController::class, 'storeCourier'])->name('become-courier.store');
    Route::get('/cook/pending', fn () => app(BecomeController::class)->pending('cook'))->name('cook.pending');
    Route::get('/courier/pending', fn () => app(BecomeController::class)->pending('courier'))->name('courier.pending');
});

/*
|--------------------------------------------------------------------------
| Cook panel
|--------------------------------------------------------------------------
*/
Route::prefix('/cook')->name('cook.')->middleware(['auth', 'role:cook', 'cook.approved'])->group(function () {
    Route::get('/', [CookDashboard::class, 'index'])->name('dashboard');

    Route::get('/dishes', [CookDishController::class, 'index'])->name('dishes.index');
    Route::get('/dishes/create', [CookDishController::class, 'create'])->name('dishes.create');
    Route::post('/dishes', [CookDishController::class, 'store'])->name('dishes.store');
    Route::get('/dishes/{dish}/edit', [CookDishController::class, 'edit'])->name('dishes.edit');
    Route::put('/dishes/{dish}', [CookDishController::class, 'update'])->name('dishes.update');
    Route::delete('/dishes/{dish}', [CookDishController::class, 'destroy'])->name('dishes.destroy');
    Route::post('/dishes/{dish}/toggle', [CookDishController::class, 'toggle'])->name('dishes.toggle');

    Route::get('/menu', [CookMenuItemController::class, 'index'])->name('menu.index');
    Route::get('/menu/create', [CookMenuItemController::class, 'create'])->name('menu.create');
    Route::post('/menu', [CookMenuItemController::class, 'store'])->name('menu.store');
    Route::get('/menu/{item}/edit', [CookMenuItemController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{item}', [CookMenuItemController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{item}', [CookMenuItemController::class, 'destroy'])->name('menu.destroy');
    Route::post('/menu/{item}/toggle', [CookMenuItemController::class, 'toggle'])->name('menu.toggle');
    Route::post('/menu/{item}/sold-out', [CookMenuItemController::class, 'soldOut'])->name('menu.soldout');

    Route::get('/orders', [CookOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/status', [CookOrderController::class, 'status'])->name('orders.status');
    Route::get('/orders/{order}', [CookOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/transition', [CookOrderController::class, 'transition'])->name('orders.transition');

    Route::get('/profile', [CookProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [CookProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/toggle-open', [CookProfileController::class, 'toggleOpen'])->name('profile.toggleOpen');
    Route::get('/payouts', [CookPayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payouts', [CookPayoutController::class, 'request'])->name('payouts.request');
    Route::get('/reviews', [CookReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/reply', [CookReviewController::class, 'reply'])->name('reviews.reply');
});

/*
|--------------------------------------------------------------------------
| Courier panel
|--------------------------------------------------------------------------
*/
Route::prefix('/courier')->name('courier.')->middleware(['auth', 'role:courier', 'courier.approved'])->group(function () {
    Route::get('/', [CourierDashboard::class, 'index'])->name('dashboard');
    Route::post('/duty', [CourierDashboard::class, 'toggleDuty'])->name('duty');
    Route::post('/location', [CourierDashboard::class, 'updateLocation'])->name('location');
    Route::get('/orders', [CourierOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/accept', [CourierOrderController::class, 'accept'])->name('orders.accept');
    Route::get('/orders/{order}', [CourierOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/transition', [CourierOrderController::class, 'transition'])->name('orders.transition');
});

/*
|--------------------------------------------------------------------------
| Admin back office
|--------------------------------------------------------------------------
*/
Route::prefix('/admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/status', [AdminUserController::class, 'status'])->name('users.status');
    Route::post('/users/{user}/wallet', [AdminUserController::class, 'adjustWallet'])->name('users.wallet');
    Route::post('/users/{user}/role', [AdminUserController::class, 'role'])->name('users.role');

    Route::get('/cooks', [AdminCookController::class, 'index'])->name('cooks.index');
    Route::get('/cooks/{cook}', [AdminCookController::class, 'show'])->name('cooks.show');
    Route::post('/cooks/{cook}/approve', [AdminCookController::class, 'approve'])->name('cooks.approve');
    Route::post('/cooks/{cook}/reject', [AdminCookController::class, 'reject'])->name('cooks.reject');
    Route::post('/cooks/{cook}/suspend', [AdminCookController::class, 'suspend'])->name('cooks.suspend');
    Route::post('/cooks/{cook}/commission', [AdminCookController::class, 'commission'])->name('cooks.commission');
    Route::get('/couriers', [AdminCookController::class, 'couriers'])->name('couriers.index');
    Route::post('/couriers/{courier}/approve', [AdminCookController::class, 'approveCourier'])->name('couriers.approve');
    Route::post('/couriers/{courier}/reject', [AdminCookController::class, 'rejectCourier'])->name('couriers.reject');

    Route::get('/dishes', [AdminDishController::class, 'index'])->name('dishes.index');
    Route::post('/dishes/{dish}/approve', [AdminDishController::class, 'approve'])->name('dishes.approve');
    Route::post('/dishes/{dish}/reject', [AdminDishController::class, 'reject'])->name('dishes.reject');
    Route::post('/dishes/{dish}/toggle', [AdminDishController::class, 'toggle'])->name('dishes.toggle');
    Route::get('/categories', [AdminDishController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminDishController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminDishController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminDishController::class, 'destroyCategory'])->name('categories.destroy');
    Route::get('/cities', [AdminDishController::class, 'cities'])->name('cities.index');
    Route::post('/cities', [AdminDishController::class, 'storeCity'])->name('cities.store');
    Route::put('/cities/{city}', [AdminDishController::class, 'updateCity'])->name('cities.update');
    Route::delete('/cities/{city}', [AdminDishController::class, 'destroyCity'])->name('cities.destroy');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/transition', [AdminOrderController::class, 'transition'])->name('orders.transition');
    Route::post('/orders/{order}/assign', [AdminOrderController::class, 'assign'])->name('orders.assign');
    Route::post('/orders/{order}/cash', [AdminOrderController::class, 'collectCash'])->name('orders.cash');

    Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [AdminCouponController::class, 'store'])->name('coupons.store');
    Route::put('/coupons/{coupon}', [AdminCouponController::class, 'update'])->name('coupons.update');
    Route::delete('/coupons/{coupon}', [AdminCouponController::class, 'destroy'])->name('coupons.destroy');

    Route::get('/posts', [AdminPostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [AdminPostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [AdminPostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [AdminPostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [AdminPostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [AdminPostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/uploads', [AdminPostController::class, 'upload'])->name('uploads');

    Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
    Route::post('/banners', [BannerController::class, 'store'])->name('banners.store');
    Route::put('/banners/{banner}', [BannerController::class, 'update'])->name('banners.update');
    Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');

    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/status', [AdminReviewController::class, 'status'])->name('reviews.status');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/{report}/resolve', [AdminReportController::class, 'resolve'])->name('reports.resolve');
    Route::get('/payouts', [AdminPayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payouts/{payout}/paid', [AdminPayoutController::class, 'markPaid'])->name('payouts.paid');
    Route::post('/payouts/{payout}/reject', [AdminPayoutController::class, 'reject'])->name('payouts.reject');
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [AdminTicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [AdminTicketController::class, 'reply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/close', [AdminTicketController::class, 'close'])->name('tickets.close');

    Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::get('/audits', [AuditLogController::class, 'index'])->name('audits.index');
});
