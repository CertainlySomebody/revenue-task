<?php

namespace App\Modules\Invoice\Application;

use App\Modules\Invoice\Contract\CustomerBalance;

interface CustomerBalanceQuery
{
    /**
     * @param array<string> $customerIds
     * @return array<CustomerBalance>
     */
    public function get(array $customerIds): array;
}
