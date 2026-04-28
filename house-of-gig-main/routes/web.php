<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\ListableSectionController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\VendorRegisterController;
use App\Http\Controllers\Vendor\ProfileController;
use App\Http\Controllers\Vendor\PackageController;
use App\Http\Controllers\Vendor\ServiceController;
use App\Http\Controllers\Vendor\VendorAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\VendorController;
use App\Http\Controllers\Admin\VendorController as AdminVendorController;
use App\Http\Controllers\User\UserController as UserUserController;
use App\Http\Controllers\User\UserOrderController;
use App\Http\Controllers\User\UserProfileController;
use App\Http\Controllers\Vendor\OrderController as VendorOrderController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Front\EventController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\MembershipController;
use App\Http\Controllers\Admin\VendorCategoryController;
use App\Http\Controllers\Front\NewsletterController;
use App\Http\Controllers\Admin\NewsletterController as AdminNewsletterController;
use App\Http\Controllers\Admin\ServiceManageController;
use App\Http\Controllers\Admin\ServiceReviewController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\VendorApprovalController;
use App\Http\Controllers\Admin\VendorSubCategoryController;
use App\Http\Controllers\Front\ReviewController;
use App\Http\Controllers\Subscription;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\User\SubscriptionController as UserSubscriptionController;
use App\Http\Controllers\Vendor\VendorServiceReviewController;
use App\Models\User;

Route::prefix('/')->name('front.')->group(function () {
    Route::get('/', [FrontController::class, 'index'])->name('index');
    Route::get('/how-it-works', [FrontController::class, 'howItWorks'])->name('how-it-works');
    Route::get('/detail/{id?}', [FrontController::class, 'detail'])->name('detail');
    Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
    Route::get('/about', [FrontController::class, 'about'])->name('about');
    //  Route::get('/pricing', [FrontController::class, 'pricing'])->name('pricing');
     Route::get('/membership', [FrontController::class, 'membership'])->name('membership');
    Route::get('/vendors', [FrontController::class, 'vendors'])->name('vendors');
    Route::get('/vendor-privacy-policy', [FrontController::class, 'vendorPrivacyPolicy'])->name('vendor-privacy-policy');
    Route::get('/client-privacy-policy', [FrontController::class, 'clientPrivacyPolicy'])->name('client-privacy-policy');
    Route::get('/client-booking', [FrontController::class, 'clientBooking'])->name('client-booking');
    Route::get('/vendor-listing', [FrontController::class, 'vendorListing'])->name('vendor-listing')->middleware('auth');
    Route::get('/vendor-sign', [FrontController::class, 'vendorSign'])->name('vendor-sign');
    Route::post('front/{page}/sections/{section}/items', [ListableSectionController::class, 'frontStoreItem'])->name('pages.sections.items.store');
    Route::get('search/service', [FrontController::class, 'searchService'])->name('search.service');
    Route::post('search/vendor/service', [FrontController::class, 'searchService1'])->name('search.vendor.service');
    Route::post('/get-locations', [FrontController::class, 'getLocation'])->name('get.location');
    Route::get('/category/{id?}/services', [FrontController::class, 'byCategory'])->name('category.services')->middleware('auth');
    Route::get('/vendor/{id}/services', [FrontController::class, 'showVendorServices'])->name('vendor.services');
    Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show')->middleware('auth');;
    Route::get('/services/{id}', [ServiceController::class, 'detail'])->name('service.detail');
    Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
    //Route::post('/subscription/{id}', [SubscriptionController::class, 'subscription'])->name('subscription');
    Route::get('/subscription/{id}', [SubscriptionController::class, 'showForm'])->name('subscription');
    Route::post('/addUserDetails', [SubscriptionController::class, 'addUserDetails'])->name('addUserDetails');
    Route::post('/subscription/{id}', [SubscriptionController::class, 'processSubscription'])->name('subscription.process');
    Route::get('/subscription/payment/{subscription}', [SubscriptionController::class, 'showPaymentForm'])->name('subscription.payment');
    Route::get('/subscription-success', [SubscriptionController::class, 'successPaymentForm'])->name('subscription-success');
    Route::post('/subscription/payment/{subscription}', [SubscriptionController::class, 'processPayment'])->name('subscription.payment.process');
});


Route::post('/service/{service}/contact', [ServiceController::class, 'contactVendor'])
    ->name('service.contact.vendor');

Route::post('/reviews/{service}', [ReviewController::class, 'store'])->name('front.reviews.store')->middleware('auth');

Route::post('/event/store', [EventController::class, 'store'])->name('event.store');
Route::get('/vendor-signup', [VendorRegisterController::class, 'showForm']);
Route::post('/vendor-signup', [VendorRegisterController::class, 'register'])->name('vendor.register');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'loginView'])->name('loginView');
    Route::post('/login', [AdminController::class, 'login'])->name('login');


    Route::prefix('newsletters')->name('newsletters.')->group(function () {
        Route::get('/', [AdminNewsletterController::class, 'index'])->name('index');
        Route::delete('/{newsletter}', [AdminNewsletterController::class, 'destroy'])
            ->name('destroy');
    });

    Route::middleware(['auth:web', 'IsAdmin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/logout', [AdminController::class, 'adminLogout'])->name('logout');
        Route::get('/calendar', [AdminController::class, 'calendar'])->name('calendar');

        Route::post('/vendors/{id}/approve', [VendorApprovalController::class, 'approveVendor'])->name('vendors.approve');
        Route::post('/vendors/{id}/reject', [VendorController::class, 'reject'])->name('vendors.reject');
        // Route::post('/vendors/{id}/suspend', [VendorController::class, 'suspend'])->name('vendors.suspend');
        Route::post('/vendors/{id}/activate', [VendorController::class, 'activate'])->name('vendors.activate');

        Route::get('profile-settings', [AdminProfileController::class, 'edit'])->name('profile.settings');
        Route::post('profile-settings', [AdminProfileController::class, 'update'])->name('profile.settings.update');

        Route::get('/vendors/pending', [VendorApprovalController::class, 'pendingVendors'])
            ->name('vendors.pending');

        Route::get('/vendors/{id}/approve', [VendorApprovalController::class, 'approveVendor'])
            ->name('vendors.approve');

        Route::post('/vendors/{id}/reject', [VendorApprovalController::class, 'rejectVendor'])
            ->name('vendors.reject');

        Route::get('/services', [ServiceManageController::class, 'index'])
            ->name('services.index');

        Route::get('/services/create', [ServiceManageController::class, 'create'])
            ->name('services.create');

        Route::post('/services', [ServiceManageController::class, 'store'])
            ->name('services.store');

        Route::get('/services/{service}/edit', [ServiceManageController::class, 'edit'])
            ->name('services.edit');

        Route::put('/services/{service}', [ServiceManageController::class, 'update'])
            ->name('services.update');

        Route::delete('/services/{service}', [ServiceManageController::class, 'destroy'])
            ->name('services.destroy');

        Route::get('/services/{service}', [ServiceManageController::class, 'show'])
            ->name('services.show');

        Route::get('reviews', [ServiceReviewController::class, 'index'])->name('reviews.index');
        Route::delete('reviews/{id}', [ServiceReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::prefix('cms-builder')->name('cms-builder.')->group(function () {
            Route::resource('pages', PageController::class);
            Route::get('cms-pages/{page}/view', [CmsPageController::class, 'show'])->name('page.view');
            Route::put('cms-pages/{page}/update-data', [CmsPageController::class, 'updatePageData'])->name('pages.update-data');
            Route::get('/{page}/listable-sections', [ListableSectionController::class, 'index'])->name('pages.listable-sections.index');
            Route::get('/{page}/sections/{section}/items/create', [ListableSectionController::class, 'createItem'])->name('pages.sections.items.create');
            Route::post('/{page}/sections/{section}/items', [ListableSectionController::class, 'storeItem'])->name('pages.sections.items.store');
            Route::get('/{page}/sections/{section}/items/{item}/edit', [ListableSectionController::class, 'editItem'])->name('pages.sections.items.edit');
            Route::put('/{page}/sections/{section}/items/{item}', [ListableSectionController::class, 'updateItem'])->name('pages.sections.items.update');
            Route::delete('/{page}/sections/{section}/items/{item}', [ListableSectionController::class, 'destroyItem'])->name('pages.sections.items.destroy');
        });

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->name('index');
            Route::get('/create', [CategoryController::class, 'create'])->name('create');
            Route::post('/', [CategoryController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-action', [CategoryController::class, 'bulkAction'])->name('bulk.action');
            Route::post('/check-slug', [CategoryController::class, 'checkSlug'])->name('check.slug');
        });

        Route::prefix('memberships')->name('memberships.')->group(function () {
            Route::get('/', [MembershipController::class, 'index'])->name('index');
            Route::get('/create', [MembershipController::class, 'create'])->name('create');
            Route::post('/', [MembershipController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [MembershipController::class, 'edit'])->name('edit');
            Route::put('/{category}', [MembershipController::class, 'update'])->name('update');
            Route::delete('/{category}', [MembershipController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('subscription')->name('subscriptions.')->group(function () {
            Route::get('/', [AdminSubscriptionController::class, 'index'])->name('index');
            Route::get('/create', [AdminSubscriptionController::class, 'create'])->name('create');
            Route::post('/', [AdminSubscriptionController::class, 'store'])->name('store');
            Route::get('/{subscription}/show', [AdminSubscriptionController::class, 'show'])->name('show');
            Route::put('/{subscription}', [AdminSubscriptionController::class, 'update'])->name('update');
            Route::post('/{subscription}', [AdminSubscriptionController::class, 'cancelSubscription'])->name('cancel');
        });

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'store'])->name('settings.store');

        Route::get('/logout', [AdminController::class, 'adminLogout'])->name('logout');
        Route::resource('permissions', PermissionController::class);
        Route::resource('roles', RoleController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('permissions', PermissionController::class)->except(['show']);
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

        Route::get('/vendor/listing', [AdminVendorController::class, 'index'])->name('vendors.index');
        Route::get('/vendors/{vendor}', [AdminVendorController::class, 'show'])->name('vendors.show');
        Route::delete('/vendors/{vendor}', [AdminVendorController::class, 'destroy'])->name('vendors.destroy');

        Route::get('/events', [AdminEventController::class, 'index'])->name('events.index');
        // Route::get('/events/rs', [AdminEventController::class, 'show'])->name('events.show');
        Route::get('/events/{event}', [AdminEventController::class, 'show'])->name('events.show');

        // Route::get('/vendorcategories', [VendorCategoryController::class, 'index'])->name('vendorcategories.index');
        // Route::post('/vendorcategories', [VendorCategoryController::class, 'store'])->name('vendorcategories.store');
        // Route::delete('/vendorcategories/{id}', [VendorCategoryController::class, 'destroy'])->name('vendorcategories.delete');
        Route::get('vendorcategories', [VendorCategoryController::class, 'index'])->name('vendorcategories.index');
        Route::get('vendorcategories/create', [VendorCategoryController::class, 'create'])->name('vendorcategories.create');
        Route::post('vendorcategories', [VendorCategoryController::class, 'store'])->name('vendorcategories.store');
        Route::get('vendorcategories/{id}/edit', [VendorCategoryController::class, 'edit'])->name('vendorcategories.edit');
        Route::put('vendorcategories/{id}', [VendorCategoryController::class, 'update'])->name('vendorcategories.update');
        Route::delete('vendorcategories/{id}', [VendorCategoryController::class, 'destroy'])->name('vendorcategories.destroy');

        // Route::resource('vendorsubcategories', VendorSubCategoryController::class);

        Route::delete('/events/{id}', [AdminEventController::class, 'destroy'])->name('events.delete');
    });
});
Route::get('vendor/login', [VendorAuthController::class, 'loginView'])->name('vendor.login');
Route::post('vendor/login', [VendorAuthController::class, 'login'])->name('vendor.login');

Route::prefix('vendor')->name('vendor.')->middleware(['auth', 'vendor.approved'])->group(function () {
    Route::get('/logout', [VendorAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [VendorAuthController::class, 'dashboard'])->name('dashboard');

    // Route::get('/service/{id}', [ServiceController::class, 'detail'])
    //     ->name('service.detail');

    Route::get('reviews', [VendorServiceReviewController::class, 'index'])
        ->name('reviews.index');

    Route::delete('reviews/{id}', [VendorServiceReviewController::class, 'destroy'])
        ->name('reviews.destroy');


    Route::resource('services', ServiceController::class);
    Route::resource('packages', PackageController::class);
    //
    //    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    //    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    //    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Route::get('/dashboard', fn() => view('vendor.dashboard'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/vendor/{id}', [VendorController::class, 'show'])->name('show');

    Route::get('orders', [VendorOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [VendorOrderController::class, 'show'])->name('orders.show');
});

Route::prefix('user')->name('user.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [UserUserController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [UserProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    // Route::post('/login', [UserUserController::class, 'login'])->name('login');
    // Route::get('/logout', [UserUserController::class, 'logout'])->name('logout');

    //     Route::post('/user/login', [UserUserController::class, 'login']);
    // Route::get('/user/logout', [UserUserController::class, 'logout'])->name('logout');


    Route::prefix('subscription')->name('subscriptions.')->group(function () {
        Route::get('/', [UserSubscriptionController::class, 'index'])->name('index');
        Route::get('/create', [UserSubscriptionController::class, 'create'])->name('create');
        Route::post('/', [UserSubscriptionController::class, 'store'])->name('store');
        Route::get('/{subscription}/show', [UserSubscriptionController::class, 'show'])->name('show');
        Route::put('/{subscription}', [UserSubscriptionController::class, 'update'])->name('update');
        Route::post('/{subscription}', [UserSubscriptionController::class, 'cancelSubscription'])->name('cancel');
    });

    Route::get('/orders', [UserOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [UserOrderController::class, 'show'])->name('orders.show');
    Route::delete('/orders/{order}', [UserOrderController::class, 'destroy'])->name('orders.destroy');

    Route::post('/subscription/{order}/cancel', [UserOrderController::class, 'cancelSubscription'])
        ->name('subscription.cancel');
});

Route::get('/pricing/{package}', [CheckoutController::class, 'pricing'])->name('pricing.index');
Route::get('/checkout/{pricing}', [CheckoutController::class, 'checkout'])->name('checkout.index');
Route::post('/checkout/{pricing}/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::post('/payment/process', [CheckoutController::class, 'pay'])->name('checkout.pay');
Route::get('/thank-you', [CheckoutController::class, 'success'])->name('checkout.success');
