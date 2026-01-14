<?php

namespace App\UserInterface\Cli\Dev;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

final class DevCommand extends Command
{
	protected static $defaultName = 'dev:test';

	public function __construct(
		private readonly string $appEnv,
	) {
		parent::__construct(self::$defaultName);
	}

	protected function configure(): void
	{
	}

	#[\Override]
    public function isEnabled(): bool
	{
		return 'dev' === $this->appEnv;
	}

	protected function execute(InputInterface $input, OutputInterface $output): int
	{
		if (!$this->isEnabled()) {
			$output->writeln('This command is only available in `dev` environment.');
			exit(1);
		}

		return Command::SUCCESS;
	}
}
