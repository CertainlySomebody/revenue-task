<?php

namespace App\Modules\Invoice\Domain\Service;

use Symfony\Component\Intl\Currencies;
use Symfony\Component\Validator\Constraints\Currency;
use Symfony\Component\Validator\Validation;

class PaymentValidator
{
    /**
     * @param array{amount: string|int|float, currency: string, customer_id: string} $data
     */
    public function isValid(array $data): bool
    {
        return $this->hasRequiredKeys($data)
            && $this->isAmountValid($data['amount'])
            && $this->isCurrencyValid($data['currency']);
    }

    private function hasRequiredKeys(array $data): bool
    {
        return isset($data['amount'], $data['currency'], $data['customer_id']);
    }

    private function isAmountValid(string|int|float $amount): bool
    {
        return filter_var($amount, FILTER_VALIDATE_FLOAT) !== false
            && (float) $amount >= 0;
    }

    private function isCurrencyValid(string $currency): bool
    {
        $validator = Validation::createValidator();
        $violations = $validator->validate($currency, new Currency());

        return $violations->count() === 0;
    }
}
