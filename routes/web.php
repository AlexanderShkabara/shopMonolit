<?php

use App\Http\Controllers\Admin\Category\CategoryController;
use App\Http\Controllers\Admin\Doctor\DoctorController;
use App\Http\Controllers\Admin\Order\OrderController;
use App\Http\Controllers\Admin\Product\ProductController;
use App\Http\Controllers\Admin\Promocode\PromocodeController;
use App\Http\Controllers\Admin\Role\RoleController;
use App\Http\Controllers\Admin\Transaction\TransactionController;
use App\Http\Controllers\Admin\User\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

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

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});




Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::patch('transactions/{transaction}/status-external-failed', [\App\Http\Controllers\Main\Transaction\TransactionController::class, 'updateStatusExternalFailed']);
Route::patch('transactions/{transaction}/status-success', [\App\Http\Controllers\Main\Transaction\TransactionController::class, 'updateStatusSuccess']);




Route::middleware('auth')->group(function () {
Route::get('/main', [\App\Http\Controllers\Main\Main\IndexController::class, 'index'])->name('main.index');
Route::get('/tournament', [\App\Http\Controllers\Main\Tournament\TournamentController::class, 'index'])->name('tournament.index');
Route::get('/teams', [\App\Http\Controllers\Main\Team\TeamController::class, 'index'])->name('team.index');
Route::get('/teams/{team}', [\App\Http\Controllers\Main\Team\TeamController::class, 'show'])->name('team.show');
Route::get('/games', [\App\Http\Controllers\Main\Game\GameController::class, 'index'])->name('game.index');
Route::get('/games/{game}', [\App\Http\Controllers\Main\Game\GameController::class, 'show'])->name('game.show');
Route::resource('/players', \App\Http\Controllers\Main\Player\PlayerController::class);

});



Route::group([
    'prefix' => 'admin',
    'as' => 'admin.',
    'middleware' => ['auth', 'admin.check'],
], function () {
    Route::get('/', [\App\Http\Controllers\Admin\Main\IndexController::class, 'index'])->name('main.index');

    Route::resource('/players', \App\Http\Controllers\Admin\Player\PlayerController::class);
    Route::resource('/teams', \App\Http\Controllers\Admin\Team\TeamController::class);
    Route::resource('/games', \App\Http\Controllers\Admin\Game\GameController::class);
    Route::get('/games/{game}/edit-details', [\App\Http\Controllers\Admin\Game\GameController::class, 'editDetails'])
        ->name('games.editDetails');
    Route::patch('/games/{game}/update-details', [\App\Http\Controllers\Admin\Game\GameController::class, 'updateDetails'])
        ->name('games.updateDetails');

//    Route::resource('/users', \App\Http\Controllers\Admin\User\UserController::class);
});




Route::group(['middleware' => 'auth'], function () {
    Route::patch('promocodes/update_user', [\App\Http\Controllers\Main\Promocode\PromocodeController::class, 'updateUser']);
    Route::delete('destroy', [\App\Http\Controllers\Main\User\UserController::class, 'destroy']);
    Route::patch('update', [\App\Http\Controllers\Main\User\UserController::class, 'update']);




    Route::get('users/show', [\App\Http\Controllers\Main\User\UserController::class, 'show'])->name('user.show');
    Route::post('users/transactions/debit', [\App\Http\Controllers\Main\User\UserController::class, 'storeTransactionTypeDebit'])->name('user.transaction.debit');

    Route::get('product-to-cart', [\App\Http\Controllers\Main\User\UserController::class, 'indexProductInCart'])->name('user.cart.index');
    Route::post('product-to-cart', [\App\Http\Controllers\Main\User\UserController::class, 'storeProductToCart']);
    Route::patch('product-in-cart', [\App\Http\Controllers\Main\User\UserController::class, 'updateProductInCart']);
    Route::delete('product-from-cart', [\App\Http\Controllers\Main\User\UserController::class, 'destroyProductFromCart']);



    Route::get('orders', [App\Http\Controllers\Main\Order\OrderController::class, 'index']);
    Route::post('orders', [App\Http\Controllers\Main\Order\OrderController::class, 'store']);
    Route::post('orders/{order}/transactions-type-credit', [App\Http\Controllers\Main\Order\OrderController::class, 'storeTransaction']);
    Route::get('orders/{order}', [App\Http\Controllers\Main\Order\OrderController::class, 'show']);
    Route::patch('orders/{order}/status', [App\Http\Controllers\Main\Order\OrderController::class, 'updateStatus']);
    Route::patch('orders/{order}/products', [App\Http\Controllers\Main\Order\OrderController::class, 'updateProducts']);
    Route::delete('orders/{order}/products', [App\Http\Controllers\Main\Order\OrderController::class, 'destroyProducts']);



    Route::get('transactions/create', [\App\Http\Controllers\Main\Transaction\TransactionController::class, 'create'])->name('user.transactions.create');

    Route::get('transactions', [\App\Http\Controllers\Main\Transaction\TransactionController::class, 'index']);
    Route::get('transactions/{transaction}', [\App\Http\Controllers\Main\Transaction\TransactionController::class, 'show']);
    Route::get('products', [\App\Http\Controllers\Product\ProductController::class, 'index'])->name('user.products.index');
    Route::get('products/reference', [\App\Http\Controllers\Product\ProductController::class, 'reference'])->name('user.products.reference');
});







Route::group(['middleware' => ['admin.check'], 'prefix' => 'admin'], function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('doctors', DoctorController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('products', ProductController::class);
    Route::resource('profiles', ProfileController::class);
    Route::resource('promocodes', PromocodeController::class);
    Route::resource('transactions', TransactionController::class)->except('destroy');
    Route::resource('users', UserController::class);
});

Route::get('test', [\App\Http\Controllers\TestController::class, 'index']);





require __DIR__ . '/auth.php';
