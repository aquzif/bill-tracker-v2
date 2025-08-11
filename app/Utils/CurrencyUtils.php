<?php

namespace App\Utils;

use App\Models\Currency;

class CurrencyUtils{

    public static function fetchRatesFromNBP() {
        $url = 'https://api.nbp.pl/api/exchangerates/tables/A?format=json';
        $response = file_get_contents($url);

        if ($response === false) {
            throw new \Exception('Failed to fetch data from NBP API');
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Invalid JSON response from NBP API');
        }

        return $data[0]['rates'] ?? [];
    }

    public static function insertNewCurrencies() {

        $currencies = self::fetchRatesFromNBP();

        $currencies[] = [
            'code' => 'PLN',
            'currency' => 'Polski Złoty',
            'mid' => 1.0, // PLN is the base currency, so its rate is 1
        ];

        foreach ($currencies as $currency) {
            Currency::updateOrCreate(
                ['Code' => $currency['code']],
                [
                    'Name' => $currency['currency'],
                    'CurrentRate' => $currency['mid'],
                    'RateLastDateCheck' => now(),
                ]
            );
        }
    }

    public static function convert($currencyCodeFrom, $currencyCodeTo, $value) {
        $fromCurrency = Currency::where('Code', $currencyCodeFrom)->first();
        $toCurrency = Currency::where('Code', $currencyCodeTo)->first();

        if (!$fromCurrency || !$toCurrency) {
            throw new \Exception('Invalid currency code provided');
        }

        $valueInPLN = $value / $toCurrency->CurrentRate;

        return $valueInPLN * $fromCurrency->CurrentRate;

    }

    public static function formatValue($money)
    {
        if (fmod($money, 1) == 0) {
            // Brak części dziesiętnej – format bez miejsc po przecinku
            return number_format($money, 0, ',', ' ');
        } else {
            // Jest część dziesiętna – format z miejscami po przecinku (max 2)
            return rtrim(number_format($money, 2, ',', ' '), ',');
        }

    }

}
