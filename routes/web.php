<?php

use Illuminate\Support\Facades\Route;
use Laravel\WorkOS\Http\Middleware\ValidateSessionWithWorkOS;



\Livewire\Volt\Volt::route('/', 'views.front')
    ->name('front');

ROute::view('/test','test')
    ->name('test');

Route::middleware([
    'auth',
    ValidateSessionWithWorkOS::class,
])->group(function () {
    \Livewire\Volt\Volt::route('/dashboard', 'views.dashboard')
        ->name('dashboard');
    \Livewire\Volt\Volt::route('/settings', 'views.dashboard-settings')
        ->name('dashboard.settings');
    \Livewire\Volt\Volt::route('/settings/categories', 'views.dashboard-settings-categories')
        ->name('dashboard.settings.categories');
    \Livewire\Volt\Volt::route('/settings/categories/create', 'views.dashboard-settings-categories-edit')
        ->name('dashboard.settings.categories.create');
    \Livewire\Volt\Volt::route('/settings/categories/{id}', 'views.dashboard-settings-categories-edit')
        ->name('dashboard.settings.categories.edit');
    \Livewire\Volt\Volt::route('/settings/accounts', 'views.dashboard-settings-accounts')
        ->name('dashboard.settings.accounts');
    \Livewire\Volt\Volt::route('/settings/accounts/create', 'views.dashboard-settings-accounts-edit')
        ->name('dashboard.settings.accounts.create');
    \Livewire\Volt\Volt::route('/settings/accounts/{id}', 'views.dashboard-settings-accounts-edit')
        ->name('dashboard.settings.accounts.edit');
});

require __DIR__.'/auth.php';


