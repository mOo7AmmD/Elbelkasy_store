<?php

use App\Http\Controllers\AddressesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cart_itemsController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ClintController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\OfferController as ControllersOfferController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\Product_ImagesController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\SupportPostController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\SupportCommentController;
use App\Http\Controllers\SupportPostController as ControllersSupportPostController;
use App\Http\Controllers\userController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;


// start jwt
// user
Route::post('register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::apiResource("supportPosts",ControllersSupportPostController::class);
// user


// admin

Route::middleware(['auth:api',"admin"])->group(function(){
    Route::apiResource('category',CategoriesController::class);
    Route::apiResource('Product',ProductController::class);
    Route::post("UpdateOrder/{order_number}",[OrdersController::class, 'UpdateOrder']);
    Route::apiResource("user",userController::class);
    Route::apiResource("offer",OfferController::class);
    Route::apiResource("project",ProjectController::class);
    Route::apiResource("supportPostsAdmin",SupportPostController::class);
    // start invoices
        Route::get('invoices', [InvoiceController::class, 'index']);
    Route::post('invoices', [InvoiceController::class, 'store']);
    Route::get('invoices/{invoice}', [InvoiceController::class, 'show']);
    Route::patch('invoices/{invoice}/status', [InvoiceController::class, 'updateStatus']);
    Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
    Route::get('invoices/{invoice}/download', [InvoiceController::class, 'download'])->name('invoices.download');

    Route::post('orders/{order}/invoice', [InvoiceController::class, 'fromOrder']);
    // end invoices
    });
    // end admin
    Route::middleware('auth:api')->group(function() {
        // start Resource Route
        // user
        Route::PUT("postComments/{id}",[SupportCommentController::class,"update"]);
        Route::get("postComments/{id}",[SupportCommentController::class,"show"]);
        Route::post("postComments/{id}",[SupportCommentController::class,"edit"]);
        Route::apiResource("clint_offer",ControllersOfferController::class);
    Route::apiResource('address',AddressesController::class);
    Route::apiResource('cart',Cart_itemsController::class);
    Route::get("order",[OrdersController::class, 'index']);
    Route::Post("CheckOute",[OrdersController::class, 'checkout']);
    Route::get('cancele/{order_number}',[OrdersController::class,'cancele']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get("UserCategory",[ClintController::class, 'get_all_category']);
    Route::get("UserCategory/{slug}",[ClintController::class, 'show_cat_with_products']);
    Route::get("get_all_products",[ClintController::class, 'get_all_products']);
    Route::get("show_one_product/{slug}",[ClintController::class, 'show_one_product']);
    // user
    //mid
    Route::get("/order/{OrderNumper}",[OrdersController::class, 'show']);
    //mid

});
// end jwt
