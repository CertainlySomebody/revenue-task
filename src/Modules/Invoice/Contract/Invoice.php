<?php

namespace App\Modules\Invoice\Contract;

final readonly class Invoice implements \JsonSerializable
{
    public function __construct(
        private string $id,
        private Money $gross,
        private string $number,
    ) {
    }

    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'gross' => $this->gross,
            'number' => $this->number,
        ];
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
