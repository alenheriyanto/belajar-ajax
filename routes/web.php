<?php

use App\Http\Controllers\DemoController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/products');

Route::get('/products/export/xlsx', [ProductController::class, 'exportXlsx'])->name('products.export.xlsx');
Route::get('/products/export/pdf', [ProductController::class, 'exportPdf'])->name('products.export.pdf');
Route::get('/products/data', [ProductController::class, 'data'])->name('products.data');   // data JSON
Route::resource('products', ProductController::class)->except('show', 'create', 'edit');

// Modul 2: form biasa vs AJAX
Route::get('/demo', [DemoController::class, 'index'])->name('demo');
Route::post('/demo/sapa', [DemoController::class, 'sapaNormal']);
Route::post('/demo/sapa-ajax', [DemoController::class, 'sapaAjax']);
