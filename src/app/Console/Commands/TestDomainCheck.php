<?php

namespace App\Console\Commands;

use App\Jobs\DomainCheckJob;
use App\Models\DomainCheck;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use JetBrains\PhpStorm\NoReturn;

#[Signature('app:test-domain-check')]
#[Description('Command description')]
class TestDomainCheck extends Command
{
    /**
     * Execute the console command.
     */
    #[NoReturn]
    public function handle()
    {
        DomainCheck::where('enabled', true)->each(function (DomainCheck $check) {
            dd(
                DomainCheckJob::dispatch($check),
                $check->toArray(),
            );
        }, 10);
    }
}
