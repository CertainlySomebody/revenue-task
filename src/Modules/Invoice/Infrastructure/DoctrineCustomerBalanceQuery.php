<?php

namespace App\Modules\Invoice\Infrastructure;

use App\Modules\Invoice\Application\CustomerBalanceQuery;
use App\Modules\Invoice\Contract\CustomerBalance;
use App\Modules\Invoice\Contract\Invoice;
use App\Modules\Invoice\Contract\Money;
use App\Modules\Invoice\Domain\Entity\Payment as PaymentEntity;
use App\Modules\Invoice\Domain\Entity\Invoice as InvoiceEntity;

use Doctrine\ORM\EntityManagerInterface;

class DoctrineCustomerBalanceQuery implements CustomerBalanceQuery
{
    public function __construct(
        private readonly EntityManagerInterface $em
    ) {}

    /** @inheritdoc */
    public function get(array $customerIds): array
    {
        // Payments per customer and currency
        $paymentQuery = $this->em->createQueryBuilder()
            ->select('p.customerId, p.currency, SUM(p.amount) as amount')
            ->from(PaymentEntity::class, 'p')
            ->groupBy('p.customerId, p.currency');

        if (!empty($customerIds)) {
            $paymentQuery->where('p.customerId in (:customerIds)')
                ->setParameter('customerIds', $customerIds);
        }

        $paymentsResult = $paymentQuery->getQuery()->getArrayResult();

        // Invoices per customer and currency
        $invoiceQuery = $this->em->createQueryBuilder()
            ->select('i.customerId, i.currency, SUM(i.grossAmount) as amount')
            ->from(InvoiceEntity::class, 'i')
            ->groupBy('i.customerId, i.currency');

        if (!empty($customerIds)) {
            $invoiceQuery->where('i.customerId in (:customerIds)')
                ->setParameter('customerIds', $customerIds);
        }

        $invoicesResult = $invoiceQuery->getQuery()->getArrayResult();

        // Get individual invoice details
        $invoiceDetailsQuery = $this->em->createQueryBuilder()
            ->select('i.id, i.customerId, i.currency, i.grossAmount, i.number')
            ->from(InvoiceEntity::class, 'i');

        if (!empty($customerIds)) {
            $invoiceDetailsQuery->where('i.customerId in (:customerIds)')
                ->setParameter('customerIds', $customerIds);
        }

        $invoiceDetailsResult = $invoiceDetailsQuery->getQuery()->getArrayResult();

        // Group data by customer
        $result = [];
        $customers = [];

        foreach ($paymentsResult as $p) {
            $customers[$p['customerId']]['payments'][$p['currency']] = (float)$p['amount'];
        }

        foreach ($invoicesResult as $i) {
            $customers[$i['customerId']]['invoices'][$i['currency']] = (float)$i['amount'];
        }

        foreach ($invoiceDetailsResult as $d) {
            $customers[$d['customerId']]['invoice_list'][] = new Invoice(
                id: $d['id'],
                gross: new Money(
                    amount: number_format((float)$d['grossAmount'], 2, '.', ''),
                    currency: $d['currency']
                ),
                number: $d['number']
            );
        }

        foreach ($customers as $customerId => $data) {
            $balances = [];
            $currencies = array_unique(array_merge(
                array_keys($data['payments'] ?? []),
                array_keys($data['invoices'] ?? [])
            ));

            foreach ($currencies as $currency) {
                $payment = $data['payments'][$currency] ?? 0.0;
                $invoice = $data['invoices'][$currency] ?? 0.0;

                $balances[] = new Money(
                    amount: number_format($payment - $invoice, 2, '.', ''),
                    currency: $currency,
                );
            }

            $result[] = [new CustomerBalance(
                customerId: $customerId,
                balances: $balances,
                invoices: $data['invoice_list'] ?? [],
            )];
        }

        return $result;
    }
}
