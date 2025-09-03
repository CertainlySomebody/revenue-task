<?php

namespace App\Modules\Invoice\Contract;

final class Invoice
{
    public function __construct(
        private readonly string $id,
        private readonly Money $gross,
        private readonly string $number,
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getGross(): Money
    {
        return $this->gross;
    }

    public function getNumber(): string
    {
        return $this->number;
    }
}
