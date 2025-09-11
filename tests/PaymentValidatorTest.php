<?php

declare(strict_types=1);

namespace App\Tests;

use App\Modules\Invoice\Domain\Service\PaymentValidator;
use PHPUnit\Framework\TestCase;

class PaymentValidatorTest extends TestCase
{
    public function testIfPaymentDataIsValid(): void
    {
        $validator = new PaymentValidator();

        $valid = $validator->isValid([
            'amount' => '100.68',
            'currency' => 'USD',
            'customer_id' => 'CUSTOMER123'
        ]);

        $this->assertTrue($valid);
    }

    public function testInvalidCurrency(): void
    {
        $validator = new PaymentValidator();
        $invalid = $validator->isValid([
            'amount' => '-100',
            'currency' => 'EUR',
            'customer_id' => 'CUSTOMER4331'
        ]);

        $this->assertFalse($invalid);
    }

    public function testNegativeAmount(): void
    {
        $validator = new PaymentValidator();

        $invalid = $validator->isValid([
            'amount' => '-99',
            'currency' => 'PLN',
            'customer_id' => 'CUSTOMER1233'
        ]);

        $this->assertFalse($invalid);
    }
}