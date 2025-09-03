<?php

namespace App\Modules\Invoice\Infrastructure;

use App\Modules\Invoice\Application\CustomerBalanceQuery;

class DoctrineCustomerBalanceQuery implements CustomerBalanceQuery
{
    /** @inheritdoc */
    public function get(array $customerIds): array
    {
        // TODO: Implement get($customerId) method.
    }
}
