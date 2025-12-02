<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\BankTransactionController;
use App\Http\Controllers\CashTransactionController;
use App\Http\Controllers\FlatController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MonthController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\FloorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientPaymentController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\RentPaymentController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth', 'verified'])->controller(AdminController::class)->group(function () {
    Route::get('dashboard', 'dashboard')->name('dashboard');
    Route::get('/flat-info/{id}','flatInfo')->name('flatinfo');
    Route::get('/client-info/{id}','clientInfo')->name('clientinfo');
    Route::get('/flat-booking','flatBooking')->name('flatBooking');
    Route::get('/get-flats-by-house/{house_id}', 'getFlatsByHouse');
});

Route::middleware('auth')->group(function () {
    Route::get('get_houses', [HouseController::class, 'getHouse']);
    Route::get('get_client', [ClientController::class, 'getClient']);
});


Route::middleware('auth')->controller(HouseController::class)->name('house.')->prefix('house')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});

Route::middleware('auth')->controller(FlatController::class)->name('flat.')->prefix('flat')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('booking','booking')->name('booking');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});

Route::middleware('auth')->controller(ClientController::class)->name('client.')->prefix('client')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
    Route::get('/info/{id}','info')->name('info');
});

Route::middleware('auth')->controller(MonthController::class)->name('month.')->prefix('month')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});

Route::middleware('auth')->controller(TransactionController::class)->name('transaction.')->prefix('transaction')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});

Route::middleware('auth')->controller(FloorController::class)->name('floor.')->prefix('floor')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});

Route::middleware('auth')->controller(CategoryController::class)->name('category.')->prefix('category')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});


Route::middleware('auth')->controller(SettingController::class)->name('setting.')->prefix('setting')->group(function(){
    Route::get('/','index')->name('index');
    Route::post('update','update')->name('update');
});


Route::middleware('auth')->controller(BankAccountController::class)->name('bank.account.')->prefix('bank-account')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});

Route::middleware('auth')->controller(CashTransactionController::class)->name('cash.transaction.')->prefix('cash-transaction')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});

Route::middleware('auth')->controller(BankTransactionController::class)->name('bank.transaction.')->prefix('bank-transaction')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});

Route::middleware('auth')->controller(ClientPaymentController::class)->name('client.payment.')->prefix('client-payment')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});

Route::middleware('auth')->controller(RentPaymentController::class)->name('rent.payment.')->prefix('rent-payment')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});


Route::middleware('auth')->controller(UserController::class)->name('user.')->prefix('user')->group(function(){
    Route::get('/','index')->name('index');
    Route::get('create','create')->name('create');
    Route::get('edit/{id}','edit')->name('edit');
    Route::post('store','store')->name('store');
    Route::post('update/{id}','update')->name('update');
    Route::post('delete','delete')->name('delete');
});



Route::middleware('auth')->controller(ReportsController::class)->name('reports.')->prefix('reports')->group(function(){
    Route::get('/house-ledger','houseLedger')->name('house.ledger');
    Route::get('/customer-ledger','customerLedger')->name('customer.ledger');
    Route::post('/payment-delete', 'paymentDelete')->name('payment.delete');
    Route::get('/get-clients-by-house/{house_id}', 'getClientsByHouse')->name('get.clients.by.house');
});

Route::get('customer_ledger_destroy/{id}', [ReportsController::class, 'customerLedgerDestroy'])->middleware('auth');


Route::middleware('auth')->controller(InvoiceController::class)->name('payment.')->prefix('payment')->group(function(){
    Route::get('/invoice/{id}','paymentInvoice')->name('invoice');
});


