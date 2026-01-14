<?php

namespace App\Modules\Invoice\Application\Command;

class PaymentImport
{
    public function __construct(
        public readonly array $data
    ) {}
}
