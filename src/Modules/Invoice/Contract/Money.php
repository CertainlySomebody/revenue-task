<?php

namespace App\Modules\Invoice\Contract;

final class Money implements \JsonSerializable
{
    public function __construct(
        private readonly string $amount,
        private readonly string $currency,
    ) {
    }

    public function jsonSerialize(): array
    {
        return [
            'amount' => $this->amount,
            'currency' => $this->currency,
        ];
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
