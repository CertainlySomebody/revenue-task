<?php

declare(strict_types=1);

namespace App\Tests;

use App\Modules\Invoice\Application\Command\PaymentImport;
use App\Modules\Invoice\Domain\Entity\Payment;
use App\Modules\Invoice\Domain\Service\PaymentValidator;
use PHPUnit\Framework\TestCase;
use Doctrine\ORM\EntityManagerInterface;
use App\Modules\Invoice\Application\Handler\PaymentImportHandler;

class PaymentImportHandlerTest extends TestCase
{
    public function testHandlerPersistsRecords(): void
    {
        $em = $this->createMock(EntityManagerInterface::class);
        $validator = $this->createMock(PaymentValidator::class);

        $validator->method('isValid')->willReturn(true);

        $em->expects($this->atLeastOnce())
            ->method('persist')
            ->with($this->isInstanceOf(Payment::class));

        $em->expects($this->atLeastOnce())
            ->method('flush');

        $handler = new PaymentImportHandler($em, $validator);

        $data = [
            [
                'customer_id' => 'CUSTOMER2132',
                'amount' => '100.00',
                'currency' => 'EUR',
            ]
        ];

        $handler(new PaymentImport($data));
    }
}