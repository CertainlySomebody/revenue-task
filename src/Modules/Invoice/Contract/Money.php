<?php

namespace App\Modules\Invoice\Contract;

final readonly class Money implements \JsonSerializable
{
    public function __construct(
        private string $amount,
        private string $currency,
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
