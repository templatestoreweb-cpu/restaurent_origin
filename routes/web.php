<?php

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MenuController;
use App\Http\Controllers\Public\CartController;
use App\Http\Controllers\Public\ReservationController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\GalleryController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\ReviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ContactMessageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['web'])->group(function () {

    // Home
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/faq', [HomeController::class, 'faq'])->name('faq');

    // Menu
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('menu.show');
    Route::post('/menu/{slug}/reviews', [ReviewController::class, 'store'])->middleware('auth')->name('menu.reviews.store');

    // Cart
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add', [CartController::class, 'add'])->name('add');
        Route::patch('/update', [CartController::class, 'update'])->name('update');
        Route::delete('/remove', [CartController::class, 'remove'])->name('remove');
        Route::post('/coupon', [CartController::class, 'applyCoupon'])->name('coupon');
        Route::get('/count', [CartController::class, 'count'])->name('count');
        Route::get('/data', [CartController::class, 'data'])->name('data');
    });

    // Reservations
    Route::prefix('reservation')->name('reservation.')->group(function () {
        Route::get('/', [ReservationController::class, 'index'])->name('index');
        Route::get('/slots', [ReservationController::class, 'getSlots'])->name('slots');
        Route::post('/', [ReservationController::class, 'store'])->middleware('throttle:5,1')->name('store');
        Route::get('/confirmation/{number}', [ReservationController::class, 'confirmation'])->name('confirmation');
    });

    // Blog
    Route::prefix('blog')->name('blog.')->group(function () {
        Route::get('/', [BlogController::class, 'index'])->name('index');
        Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
    });

    // Gallery
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

    // Contact
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact.index');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:3,1')->name('contact.store');
    Route::post('/newsletter', [ContactController::class, 'newsletter'])->middleware('throttle:3,1')->name('newsletter.subscribe');

    // Events
    Route::get('/events', fn() => view('public.events.index', [
        'events' => \App\Models\Event::upcoming()->orderBy('start_date')->paginate(9),
        'seo'    => app(\App\Services\SeoService::class)->generate(['title' => 'Events']),
    ]))->name('events.index');
    Route::get('/events/{slug}', fn(string $slug) => view('public.events.show', [
        'event' => \App\Models\Event::where('slug', $slug)->firstOrFail(),
        'seo'   => app(\App\Services\SeoService::class)->generate(['title' => '']),
    ]))->name('events.show');

    // Sitemap
    Route::get('/sitemap.xml', fn() => response()->view('sitemap')->header('Content-Type', 'text/xml'));
    Route::get('/robots.txt', fn() => response()->view('robots')->header('Content-Type', 'text/plain'));
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin|super-admin'])
    ->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Menu management
    Route::prefix('menu')->name('menu.')->group(function () {
        Route::get('/', [AdminMenuController::class, 'index'])->name('index');
        Route::get('/create', [AdminMenuController::class, 'create'])->name('create');
        Route::post('/', [AdminMenuController::class, 'store'])->name('store');
        Route::get('/{menuItem}/edit', [AdminMenuController::class, 'edit'])->name('edit');
        Route::put('/{menuItem}', [AdminMenuController::class, 'update'])->name('update');
        Route::post('/{menuItem}/update', [AdminMenuController::class, 'update'])->name('update.post');
        Route::delete('/{menuItem}', [AdminMenuController::class, 'destroy'])->name('destroy');
        Route::patch('/{menuItem}/toggle', [AdminMenuController::class, 'toggleAvailability'])->name('toggle');

        // Categories
        Route::get('/categories', [AdminMenuController::class, 'categories'])->name('categories');
        Route::post('/categories', [AdminMenuController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{category}', [AdminMenuController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [AdminMenuController::class, 'destroyCategory'])->name('categories.destroy');
    });

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::patch('/{order}/status', [OrderController::class, 'updateStatus'])->name('status');
        Route::delete('/{order}', [OrderController::class, 'destroy'])->name('destroy');
    });

    // Reservations
    Route::prefix('reservations')->name('reservations.')->group(function () {
        Route::get('/', fn() => view('admin.reservations.index', ['reservations' => \App\Models\Reservation::with('branch')->latest()->paginate(20)]))->name('index');
        Route::get('/{reservation}', fn(\App\Models\Reservation $reservation) => view('admin.reservations.show', compact('reservation')))->name('show');
        Route::patch('/{reservation}/status', function(\Illuminate\Http\Request $req, \App\Models\Reservation $reservation) {
            $req->validate(['status' => 'required|in:confirmed,seated,completed,cancelled,no_show']);
            $reservation->update(['status' => $req->status]);
            return back()->with('success', 'Status updated.');
        })->name('status');
    });

    // Customers
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/',                       [CustomerController::class, 'index'])->name('index');
        Route::get('/{user}',                 [CustomerController::class, 'show'])->name('show');
        Route::patch('/{user}/ban',           [CustomerController::class, 'ban'])->name('ban');
        Route::patch('/{user}/unban',         [CustomerController::class, 'unban'])->name('unban');
        Route::patch('/{user}/deactivate',    [CustomerController::class, 'deactivate'])->name('deactivate');
        Route::patch('/{user}/make-admin',    [CustomerController::class, 'makeAdmin'])->name('make-admin');
        Route::patch('/{user}/make-manager',  [CustomerController::class, 'makeManager'])->name('make-manager');
        Route::patch('/{user}/make-customer', [CustomerController::class, 'makeCustomer'])->name('make-customer');
        Route::patch('/{user}/notes',         [CustomerController::class, 'updateNotes'])->name('notes');
        Route::delete('/{user}',              [CustomerController::class, 'destroy'])->name('destroy');
    });

    // Reviews
    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/', fn() => view('admin.reviews.index', ['reviews' => \App\Models\Review::with('user','menuItem')->latest()->paginate(20)]))->name('index');
        Route::patch('/{review}/approve', function(\App\Models\Review $review) {
            $review->update(['status' => 'approved']);
            return back()->with('success', 'Review approved.');
        })->name('approve');
        Route::patch('/{review}/reject', function(\App\Models\Review $review) {
            $review->update(['status' => 'rejected']);
            return back()->with('success', 'Review rejected.');
        })->name('reject');
        Route::delete('/{review}', function(\App\Models\Review $review) {
            $review->delete();
            return back()->with('success', 'Review deleted.');
        })->name('destroy');
    });

    // Blog
    Route::resource('blog', \App\Http\Controllers\Admin\BlogController::class)->names('blog');

    // Events
    Route::resource('events', \App\Http\Controllers\Admin\EventController::class)->names('events');

    // Gallery
    Route::resource('gallery', \App\Http\Controllers\Admin\GalleryController::class)->names('gallery');

    // Coupons
    Route::resource('coupons', \App\Http\Controllers\Admin\CouponController::class)->names('coupons');

    // Contact Messages
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/',                              [ContactMessageController::class, 'index'])->name('index');
        Route::get('/{message}',                     [ContactMessageController::class, 'show'])->name('show');
        Route::post('/{message}/reply',              [ContactMessageController::class, 'reply'])->name('reply');
        Route::patch('/{message}/status',            [ContactMessageController::class, 'updateStatus'])->name('status');
        Route::delete('/{message}',                  [ContactMessageController::class, 'destroy'])->name('destroy');
    });

    // Settings
    Route::get('/settings/{group?}', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/{group}', [SettingsController::class, 'update'])->name('settings.update');

    // Mail Test (admin only — remove in production after confirming email works)
    Route::get('/mail-test', function (\Illuminate\Http\Request $request) {
        $to  = $request->get('to', config('mail.from.address'));
        $out = [];
        $out[] = '<h2 style="font-family:monospace">Mail Config Test</h2>';
        $out[] = '<pre style="font-family:monospace;background:#f1f5f9;padding:16px;border-radius:8px">';
        $out[] = 'MAIL_MAILER   = ' . config('mail.default');
        $out[] = 'MAIL_HOST     = ' . config('mail.mailers.smtp.host');
        $out[] = 'MAIL_PORT     = ' . config('mail.mailers.smtp.port');
        $out[] = 'MAIL_USERNAME = ' . (config('mail.mailers.smtp.username') ?: '(empty)');
        $out[] = 'MAIL_PASSWORD = ' . (config('mail.mailers.smtp.password') ? '******* (set)' : '(EMPTY — NOT SET!)');
        $out[] = 'MAIL_ENCRYPT  = ' . config('mail.mailers.smtp.encryption');
        $out[] = 'FROM_ADDRESS  = ' . config('mail.from.address');
        $out[] = '</pre>';
        $out[] = '<p style="font-family:monospace">Sending test email to: <strong>' . e($to) . '</strong></p>';
        try {
            \Illuminate\Support\Facades\Mail::raw(
                "Test email from " . config('app.name') . " admin panel.\nSent at: " . now(),
                fn($m) => $m->to($to)->subject('Mail Test — ' . config('app.name'))
            );
            $out[] = '<p style="color:green;font-family:monospace;font-size:18px">✅ SUCCESS — Email sent! Check inbox (and spam).</p>';
        } catch (\Exception $e) {
            $out[] = '<p style="color:red;font-family:monospace;font-size:16px">❌ FAILED: ' . e($e->getMessage()) . '</p>';
            $out[] = '<pre style="color:red;font-family:monospace;background:#fff1f1;padding:12px;border-radius:8px">';
            $out[] = 'Fix: Set MAIL_PASSWORD to your Gmail App Password (not your login password).';
            $out[] = 'Generate at: https://myaccount.google.com/apppasswords';
            $out[] = 'Wrap in quotes in .env: MAIL_PASSWORD="xxxx xxxx xxxx xxxx"';
            $out[] = 'Then run: php artisan config:clear';
            $out[] = '</pre>';
        }
        $out[] = '<br><p style="font-family:monospace">Add ?to=other@email.com to send to a different address.</p>';
        return implode("\n", $out);
    })->name('admin.mail-test');
});

/*
|--------------------------------------------------------------------------
| Stripe Webhook
|--------------------------------------------------------------------------
*/
Route::post('/webhook/stripe', [\App\Http\Controllers\Api\StripeWebhookController::class, 'handle'])
    ->middleware('throttle:60,1')
    ->name('webhook.stripe');
