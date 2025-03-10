<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoodController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\WayForPayController;
use Illuminate\Support\Facades\Route;
use UniSharp\LaravelFilemanager\Lfm;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('test', function (Request $request) {
    return response('success', 200);
});
Route::group(['prefix' => 'way-for-pay', 'middleware' => []], function () {
    Route::post('approved-url', [WayForPayController::class, 'wayForPayApprovedUrl']);
    Route::post('declined-url', [WayForPayController::class, 'wayForPayDeclinedUrl']);
});

Route::get('/', [MainController::class, 'main'])->name('main');
Route::get('blog/{url?}', [MainController::class, 'post'])->name('posts')->middleware('number.view');
Route::get('posts/{url?}', [MainController::class, 'post'])->middleware('number.view');
Route::get('blog/categories/{url?}', [MainController::class, 'postCategory'])->name('categories.blog');
Route::get('shop/categories/{url?}', [MainController::class, 'shopCategory'])->name('categories.shop');
Route::get('shop', [GoodController::class, 'index'])->name('shop');
Route::get('shop/{url}', [GoodController::class, 'show'])->name('good.show')->middleware('number.view');
Route::get('search', [MainController::class, 'search'])->name('search');
Route::get('about', [MainController::class, 'about'])->name('about.index');
Route::get('cleaning', [MainController::class, 'cleaning'])->name('cleaning');
Route::get('running', [MainController::class, 'running'])->name('running');


Route::group(['prefix' => 'cabinet', 'middleware' => ['auth', 'verified']], function () {
    Route::get('my-profile', [CustomerController::class, 'profile'])
        ->name('customer.index');
    Route::get('orders', [CustomerController::class, 'orders'])
        ->name('customer.orders');
    Route::get('favorites', [CustomerController::class, 'favorites'])
        ->name('customer.favorites');
});
Route::get('cart', [CustomerController::class, 'cart'])
    ->name('cart');

Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'verified', 'user.has.role:vanobospace']], function () {
    Route::resources([
        'categories' => CategoryController::class,
        'posts' => PostController::class,
        'goods' => GoodController::class,
    ]);
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');
    Route::get('orders', [DashboardController::class, 'orders'])
        ->name('admin.orders');
});
Route::group(['prefix' => 'ajax', 'middleware' => ['auth', 'verified', 'user.has.role:vanobospace']], function () {
    Route::post('image-load', [AjaxController::class, 'imageLoad']);
    Route::post('image-reload/{id}', [AjaxController::class, 'imageReload']);
});
//Route::group(['prefix' => 'dashboard', 'middleware' => ['auth', 'verified', 'user.has.role:vanobospace']], function () {
//    Route::get('/', [DashboardController::class, 'index'])
//        ->name('dashboard.index');
//});

Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['auth', 'verified', 'user.has.role:vanobospace']], function () {
    Lfm::routes();
});

require __DIR__ . '/auth.php';
