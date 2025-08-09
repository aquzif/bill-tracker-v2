<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('refresh:currencies', function () {
    \App\Utils\CurrencyUtils::insertNewCurrencies();
})->describe('Refresh the currency rates')
    ->dailyAt('13:00');
