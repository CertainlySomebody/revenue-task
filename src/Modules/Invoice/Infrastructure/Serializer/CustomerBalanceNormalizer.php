<?php

namespace App\Modules\Invoice\Infrastructure\Serializer;

use App\Modules\Invoice\Contract\CustomerBalance;
use App\Modules\Invoice\Contract\Invoice;
use App\Modules\Invoice\Contract\Money;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class CustomerBalanceNormalizer implements NormalizerInterface
{
    /** @param CustomerBalance $topic */
    public function normalize($topic, ?string $format = null, array $context = []): array
    {
        $data = [];

        $data['customerId'] = $topic->getCustomerId();
        $data['balances'] = array_map(
            fn (Money $money) => ['amount' => $money->getAmount(), 'currency' => $money->getCurrency()],
            $topic->getBalances()
        );
        $data['invoices'] = array_map(
            fn (Invoice $invoice) => [
                'id' => $invoice->getId(),
                'gross' => ['amount' => $invoice->getGross()->getAmount(), 'currency' => $invoice->getGross()->getCurrency()],
                'number' => $invoice->getNumber(),
            ],
            $topic->getInvoices()
        );

        return $data;
    }

    public function supportsNormalization($data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof CustomerBalance;
    }
}
