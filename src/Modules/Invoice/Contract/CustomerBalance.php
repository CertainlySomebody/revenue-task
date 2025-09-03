<?php

namespace App\Modules\Invoice\Contract;

final class CustomerBalance
{
    /**
     * @param array<Money> $balances
     * @param array<Invoice> $invoices
     */
    public function __construct(
        private readonly string $customerId,
        private readonly array $balances,
        private readonly array $invoices,
    ) {
    }

    public function getCustomerId(): string
    {
        return $this->customerId;
    }

    /** @return array<Money> */
    public function getBalances(): array
    {
        return $this->balances;
    }

    /** @return array<Invoice> */
    public function getInvoices(): array
    {
        return $this->invoices;
    }
}
