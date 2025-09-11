<?php

namespace App\Modules\Invoice\Application\Handler;

use App\Modules\Invoice\Application\Command\PaymentImport;
use App\Modules\Invoice\Domain\Entity\Payment;
use App\Modules\Invoice\Domain\Service\PaymentValidator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class PaymentImportHandler
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly PaymentValidator $paymentValidator,
    ) {}

    public function __invoke(PaymentImport $command): void
    {
        $batch = 20;
        $i = 0;

        foreach ($command->data as $record) {
            if (!is_array($record) || $record === []) {
                continue;
            }

            if (!$this->paymentValidator->isValid($record)) {
                continue;
            }

            $payment = new Payment(
                customerId: $record["customer_id"],
                amount: $record["amount"],
                currency: $record["currency"],
            );

            $this->em->persist($payment);

            if ($i++ % $batch === 0) {
                $this->em->flush();
                $this->em->clear();
            }
        }

        if ($i % $batch !== 0) {
            $this->em->flush();
            $this->em->clear();
        }

    }
}
