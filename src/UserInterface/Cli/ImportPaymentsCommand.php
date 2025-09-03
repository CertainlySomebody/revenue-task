<?php

namespace App\UserInterface\Cli;

final class ImportPaymentsCommand extends AbstractImportCommand
{
	protected static $defaultName = 'import:payments';

	protected function processFile(string $csvPath): void
	{
		// TODO: Implement processFile($csvPath) method.
	}
}
