<?php

namespace BTP\ToggleIt\Commands;

use Illuminate\Console\Command;

class ToggleItCommand extends Command
{
    public $signature = 'toggle-it';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
