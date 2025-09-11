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
        private EntityManagerInterface $em,
        private PaymentValidator $paymentValidator,
    ) {}

    public function __invoke(PaymentImport $command): void
    {
        echo 'Received '. count($command->data) .' records in message'.PHP_EOL;
        $batch = 20;
        $i = 0;

        foreach ($command->data as $record) {
            if (!is_array($record) || empty($record)) {
                continue;
            }

            if (!$this->paymentValidator->isValid($record)) {
                continue;
            }

            $payment = new Payment();
            $payment->setCustomerId($record['customer_id']);
            $payment->setAmount($record['amount']);
            $payment->setCurrency($record['currency']);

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
