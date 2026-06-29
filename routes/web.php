<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Employee\EmployeeController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\Shop\ShopController;
use Illuminate\Support\Facades\Route;

// Public Shop Routes
Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/produtos', [ShopController::class, 'products'])->name('products');
Route::get('/categoria/{slug}', [ShopController::class, 'category'])->name('category');
Route::get('/produto/{slug}', [ShopController::class, 'product'])->name('product');

// Cart Routes
Route::prefix('carrinho')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/adicionar/{product}', [CartController::class, 'add'])->name('add');
    Route::patch('/atualizar/{key}', [CartController::class, 'update'])->name('update');
    Route::delete('/remover/{key}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/limpar', [CartController::class, 'clear'])->name('clear');
    Route::get('/count', [CartController::class, 'count'])->name('count');
});
Route::get('/carrinho', [CartController::class, 'index'])->name('cart');

// Customer Order Routes
Route::middleware('auth')->prefix('pedidos')->name('orders.')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/', [OrderController::class, 'store'])->name('store');
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/{order}', [OrderController::class, 'show'])->name('show');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pedidos', [AdminController::class, 'orders'])->name('orders');
    Route::patch('/pedidos/{order}/status/{status}', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    Route::get('/produtos', [AdminController::class, 'products'])->name('products');
    Route::get('/clientes', [AdminController::class, 'customers'])->name('customers');
    Route::get('/financeiro', [AdminController::class, 'financial'])->name('financial');
});

// Employee Routes
Route::middleware(['auth', 'employee'])->prefix('funcionarios')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('dashboard');
    Route::get('/atendimento', [EmployeeController::class, 'atendimento'])->name('atendimento');
    Route::patch('/atendimento/{order}/confirmar', [EmployeeController::class, 'confirmOrder'])->name('confirm');
    Route::get('/producao', [EmployeeController::class, 'producao'])->name('producao');
    Route::patch('/producao/{order}/iniciar', [EmployeeController::class, 'startProduction'])->name('start-production');
    Route::patch('/producao/{order}/finalizar', [EmployeeController::class, 'finishProduction'])->name('finish-production');
    Route::get('/entrega', [EmployeeController::class, 'entrega'])->name('entrega');
    Route::patch('/entrega/{order}/despachar', [EmployeeController::class, 'dispatchOrder'])->name('dispatch');
    Route::patch('/entrega/{order}/entregar', [EmployeeController::class, 'deliverOrder'])->name('deliver');
    Route::get('/financeiro', [EmployeeController::class, 'financeiro'])->name('financeiro');
    Route::patch('/financeiro/{payment}/aprovar', [EmployeeController::class, 'approvePayment'])->name('approve-payment');
});

// Auth Routes
require __DIR__ . '/auth.php';
