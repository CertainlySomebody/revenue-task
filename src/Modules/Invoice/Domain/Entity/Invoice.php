<?php

namespace App\Modules\Invoice\Domain\Entity;

use DateTimeImmutable;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;
use Symfony\Component\Validator\Constraints as Assert;

#[Entity]
#[Table(name: 'invoice')]
class Invoice
{
	#[Id]
	#[Column(name: "id", type: "string", length: 36, nullable: false, options: ["fixed" => true])]
	private string $id;

	#[Column(name: "type", type: "string", length: 255, nullable: false)]
	private string $type;

	#[Column(name: "customer_id", type: "string", length: 36, nullable: false, options: ["fixed" => true])]
	private string $customerId;

	#[Column(name: "number", type: "string", length: 255, nullable: false)]
	private string $number;

	#[Column(name: "nett_amount", type: "string", length: 255, nullable: false)]
	private string $nettAmount;

	#[Column(name: "gross_amount", type: "string", length: 255, nullable: false)]
	private string $grossAmount;

	#[Column(name: "tax_amount", type: "string", length: 255, nullable: false)]
	private string $taxAmount;

	#[Column(name: "currency", type: "string", length: 3, nullable: false)]
    #[Assert\Currency(message: "Currency code is invalid {{ value }}")]
	private string $currency;

	#[Column(name: "created_at", type: "datetime_immutable", nullable: false)]
	private DateTimeImmutable $createdAt;
}


