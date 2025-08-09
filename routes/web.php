<?php

use Illuminate\Support\Facades\Route;
use Laravel\WorkOS\Http\Middleware\ValidateSessionWithWorkOS;



\Livewire\Volt\Volt::route('/', 'views.front')
    ->name('front');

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
    \Livewire\Volt\Volt::route('/settings/categories/{id}', 'views.dashboard-settings-categories-edit')
        ->name('dashboard.settings.categories.edit');
    \Livewire\Volt\Volt::route('/settings/accounts', 'views.dashboard-settings-accounts')
        ->name('dashboard.settings.accounts');
});

require __DIR__.'/auth.php';


