<?php

namespace App\SharedKernel\Domain\Bus;

use Symfony\Component\Messenger\Stamp\StampInterface;

interface EventBus
{
	public function dispatch(Event|AsyncEvent $event): void;
}
