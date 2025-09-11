<?php

namespace App\UserInterface\Cli;

use App\Modules\Invoice\Application\Command\PaymentImport;
use League\Csv\Reader;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(
    name: 'import:payments',
    description: 'Import payments from CSV file',
)]
final class ImportPaymentsCommand extends AbstractImportCommand
{
	protected static string $defaultName = 'import:payments';

    public function __construct(
        private readonly MessageBusInterface $bus
    ) {
        parent::__construct();
    }

    protected function processFile(string $csvPath): void
	{
        $csv = Reader::createFromPath($csvPath);

        // consider first line as a header
        $csv->setHeaderOffset(0);
        $records = $csv->getRecords();

        $batch = [];
        $batchSize = 100;

        foreach ($records as $record) {
            $batch[] = $record;

            if (count($batch) > $batchSize) {
                $this->bus->dispatch(new PaymentImport($batch));
                $batch = [];
            }
        }

        if ($batch !== []) {
            $this->bus->dispatch(new PaymentImport($batch));
        }
	}
}
