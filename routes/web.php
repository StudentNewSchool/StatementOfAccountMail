<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Test Email Preview (DEV ONLY)
|--------------------------------------------------------------------------
*/
Route::get('/test', function () {
    return view('emails.soa', [
        'account' => \App\Models\Account::with('customer')->first()
    ]);
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $totalCustomers = \App\Models\Customer::count();
    $totalAccounts = \App\Models\Account::count();
    $activeAccounts = \App\Models\Account::where('status', 'active')->count();
    $totalPrincipal = \App\Models\Account::sum('principal_amount');
    $totalBalance = \App\Models\Account::sum('balance');
    $recentTransactions = \App\Models\Transaction::with('account.customer')
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalCustomers',
        'totalAccounts',
        'activeAccounts',
        'totalPrincipal',
        'totalBalance',
        'recentTransactions'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Customers
    Route::resource('customers', CustomerController::class);

    // Accounts
    Route::resource('accounts', AccountController::class);

    // Transactions
    Route::resource('transactions', TransactionController::class);

    /*
    |--------------------------------------------------------------------------
    | Statement of Account (SOA)
    |--------------------------------------------------------------------------
    */
    Route::get('/soa', [ManagementController::class, 'soaGeneration'])
        ->name('soa.index');

    Route::post('/soa/generate-all', [ManagementController::class, 'generateAllSOAs'])
        ->name('soa.generateAll');
});

require __DIR__ . '/auth.php';

//Project General Instructions:
// Implement the Statement of Account (SOA) generation module by making
// the Email, View, and Job, use dispatch with a delay of 5 seconds. 
// Use mailtrap for your email testing.

//https://github.com/StudentNewSchool/SOA_UPDATED.git