<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Default route: serve Vue SPA
Route::view('/', 'spa');

// Legacy Blade routes removed; Vue SPA handles UI. Only API routes remain in routes/api.php.

// Catch‑all non-API routes to Vue SPA
Route::get('/{any?}', function () {
    return view('spa');
})->where('any', '^(?!api).*$');
