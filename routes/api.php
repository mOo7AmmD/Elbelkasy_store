<?php

use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SupportPostController;
use App\Http\Controllers\AddressesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cart_itemsController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ClintController;
use App\Http\Controllers\OfferController as ClientOfferController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupportCommentController;
use App\Http\Controllers\SupportPostController as ClientSupportPostController;
use App\Http\Controllers\userController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/
Route::post('register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login');

/*
|--------------------------------------------------------------------------
| Admin routes (JWT + admin middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:api', 'admin'])->group(function () {
    Route::apiResource('category', CategoriesController::class);
    // Products are never deleted (order history), so destroy is excluded.
    Route::apiResource('Product', ProductController::class)->except('destroy');
    Route::apiResource('user', userController::class);
    Route::apiResource('offer', OfferController::class);
    Route::apiResource('project', ProjectController::class);
    Route::apiResource('supportPostsAdmin', SupportPostController::class);

    Route::post('UpdateOrder/{order_number}', [OrdersController::class, 'UpdateOrder']);

    // Invoices
    Route::get('invoices', [InvoiceController::class, 'index']);
    Route::post('invoices', [InvoiceController::class, 'store']);
    Route::get('invoices/{invoice}', [InvoiceController::class, 'show']);
    Route::patch('invoices/{invoice}/status', [InvoiceController::class, 'updateStatus']);
    Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
    Route::get('invoices/{invoice}/download', [InvoiceController::class, 'download'])->name('invoices.download');
    Route::post('orders/{order}/invoice', [InvoiceController::class, 'fromOrder']);
});

/*
|--------------------------------------------------------------------------
| Authenticated user routes (JWT)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {
    // Account
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);

    // Browsing
    Route::get('UserCategory', [ClintController::class, 'get_all_category']);
    Route::get('UserCategory/{slug}', [ClintController::class, 'show_cat_with_products']);
    Route::get('get_all_products', [ClintController::class, 'get_all_products']);
    Route::get('show_one_product/{slug}', [ClintController::class, 'show_one_product']);
    Route::apiResource('clint_offer', ClientOfferController::class);

    // Cart & addresses
    Route::apiResource('cart', Cart_itemsController::class);
    Route::apiResource('address', AddressesController::class);

    // Orders
    Route::get('order', [OrdersController::class, 'index']);
    Route::get('order/{OrderNumper}', [OrdersController::class, 'show']);
    Route::post('CheckOute', [OrdersController::class, 'checkout']);
    // Cancelling changes state, so PATCH is the correct method.
    // GET is kept temporarily so the existing React app keeps working;
    // remove 'get' once the frontend is updated.
    Route::match(['get', 'patch'], 'cancele/{order_number}', [OrdersController::class, 'cancele']);

    // Support posts & comments
    Route::apiResource('supportPosts', ClientSupportPostController::class);
    Route::get('postComments/{id}', [SupportCommentController::class, 'show']);
    Route::post('postComments/{id}', [SupportCommentController::class, 'edit']);
    Route::put('postComments/{id}', [SupportCommentController::class, 'update']);
});
