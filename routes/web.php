<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoreController;
use App\Http\Controllers\CarouselController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SearchController;

/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [MainController::class, "index"])->name("index");
Route::get('/category/{id}', [MainController::class, 'categoryProducts'])->name('category.products');
Route::get('/cart', [MainController::class, "cart"])->name("cart");
Route::get('/orders', [MainController::class, 'orders'])->name('orders');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/search', [SearchController::class, 'search'])->name('search');
/*
|--------------------------------------------------------------------------
| USER ROUTES (Middleware bilan)
|--------------------------------------------------------------------------
*/
// LOGIN




/*
|--------------------------------------------------------------------------
| ADMIN LOGIN ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminController::class, 'loginPage'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login');

/*
|--------------------------------------------------------------------------
| ADMIN PANEL ROUTES (Admin middleware bilan)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    /*
    | Categories
    */
    Route::get("/categories", [CategoreController::class, "index"])->name("admin.categories.index");
    Route::get("/categories/create", [CategoreController::class, "create"])->name("admin.categories.create");
    Route::post("/categories/store", [CategoreController::class, "store"])->name("admin.categories.store");
    Route::get("/categories/{id}/edit", [CategoreController::class, "edit"])->name("admin.categories.edit");
    Route::put("/categories/{id}/update", [CategoreController::class, "update"])->name("admin.categories.update");
    Route::delete("/categories/{id}/delete", [CategoreController::class, "delete"])->name("admin.categories.delete");

    /*
    | Products
    */
    Route::get("/product", [ProductController::class, "index"])->name("admin.product.index");
    Route::get("/product/create", [ProductController::class, "create"])->name("admin.product.create");
    Route::post("/product/store", [ProductController::class, "store"])->name("admin.product.store");
    Route::get("/product/{product}/edit", [ProductController::class, "edit"])->name("admin.product.edit");
    Route::put("/product/{product}/update", [ProductController::class, "update"])->name("admin.product.update");
    Route::delete("/product/{product}/delete", [ProductController::class, "delete"])->name("admin.product.delete");

    /*
    | Carousel
    */
    Route::get("/carousel", [CarouselController::class, "index"])->name("admin.carousel.index");
    Route::get("/carousel/create", [CarouselController::class, "create"])->name("admin.carousel.create");
    Route::post("/carousel/store", [CarouselController::class, "store"])->name("admin.carousel.store");
    Route::get("/carousel/{id}/edit", [CarouselController::class, "edit"])->name("admin.carousel.edit");
    Route::put("/carousel/{id}/update", [CarouselController::class, "update"])->name("admin.carousel.update");
    Route::delete("/carousel/{id}/delete", [CarouselController::class, "delete"])->name("admin.carousel.delete");

    /*
    | Video
    */
    Route::get('/video', [VideoController::class, 'index'])->name('admin.video.index');
    Route::get('/video/create', [VideoController::class, 'create'])->name('admin.video.create');
    Route::post('/video', [VideoController::class, 'store'])->name('admin.video.store');
    Route::get('/video/{video}/edit', [VideoController::class, 'edit'])->name('admin.video.edit');
    Route::put('/video/{video}', [VideoController::class, 'update'])->name('admin.video.update');
    Route::delete('/video/{video}', [VideoController::class, 'delete'])->name('admin.video.delete');

    /*
    | Users (Admin panel orqali ko‘rish)
    */

    /*
    | Orders
    */
    Route::get('/orders', [OrderController::class, 'indexAdmin'])->name('admin.orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'showAdmin'])->name('admin.orders.show');
    Route::delete('/orders/{id}', [OrderController::class, 'deleteAdmin'])->name('admin.orders.delete');

});
