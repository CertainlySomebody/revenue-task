<?php

namespace App\Modules\Invoice\Domain\Service;

use Symfony\Component\Intl\Currencies;

class PaymentValidator
{
    public function isValid(array $data): bool
    {
        if (!isset($data['amount']) || !is_numeric($data['amount']) || $data['amount'] < 0) {
            return false;
        }

        if (!isset($data['currency']) || !preg_match('/^[A-Z]{3}$/', $data['currency'])) {
            return false;
        }

        // ISO 4217 validation
        if (!in_array($data['currency'], Currencies::getCurrencyCodes())) {
            return false;
        }

        // if currency exists in Intl\Currencies
        if (!Currencies::exists($data['currency'])) {
            return false;
        }

        return true;
    }
}
