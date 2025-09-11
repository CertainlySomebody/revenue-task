<?php

declare(strict_types=1);

namespace App\SharedKernel\Infrastructure\Bus;

use App\SharedKernel\Domain\Bus\AsyncCommand;
use App\SharedKernel\Domain\Bus\Command;
use App\SharedKernel\Domain\Bus\CommandBus;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

final readonly class MessengerCommandBus implements CommandBus
{
	public function __construct(
		private MessageBusInterface $commandBus
	) {
	}

	public function dispatch(Command|AsyncCommand $command): void
	{
		$envelope = new Envelope($command);

		$this->commandBus->dispatch($envelope);
	}
}
