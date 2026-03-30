<?php

namespace App\Console;

use App\Jobs\DomainCheckJob;
use App\Models\DomainCheck;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        DomainCheck::where('enabled', true)->each(function (DomainCheck $check) use ($schedule) {
            $schedule->call(function () use ($check) {
                DomainCheckJob::dispatch($check);
            })->everyMinute(); // Тут требо дописати ще логіку та інтервал, і додати валідатори, щоб час перевірки і тощо працювало вірно і не перетеналось.
        }, 1);
    }
}
