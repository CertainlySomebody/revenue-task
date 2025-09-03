<?php

namespace App\Modules\Invoice\Contract;

final class Money
{
    public function __construct(
        private readonly string $amount,
        private readonly string $currency,
    ) {
    }

    public function getAmount(): string
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }
}
