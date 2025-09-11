<?php

namespace App\Modules\Invoice\Domain\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;
use Symfony\Component\Validator\Constraints as Assert;

#[Entity]
#[Table(name: 'payment')]
class Payment
{
	#[Id]
    #[ORM\GeneratedValue(strategy: "CUSTOM")]
    #[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
	#[Column(name: "id", type: "string", length: 36, nullable: false, options: ["fixed" => true])]
	private string $id;

    public function __construct(
        #[Column(name: "customer_id", type: "string", length: 36, nullable: false, options: ["fixed" => true])]
        private readonly string $customerId,
        #[Column(name: "amount", type: "string", length: 255, nullable: false)]
        private readonly string $amount,
        #[Column(name: "currency", type: "string", length: 3, nullable: false)]
        #[Assert\Currency(message: "Currency code is invalid {{ value }}")]
        private readonly string $currency
    ) {}
}
