<?php

namespace App\Jobs;

use App\Models\Domain;
use App\Models\DomainCheck;
use App\Models\Log;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DomainCheckJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected DomainCheck $check)
    {}

    public function handle(): void
    {
        Domain::where('status', true)->each(function (Domain $domain) {
            try {
                $response = Http::timeout($this->check->timeout_seconds)
                    ->send($this->check->method, $domain->domain);

                $domain->update([
                    'last_checked_at' => now()
                ]);

                if ($response->successful()) {
                    $this->logged(
                        array_merge($this->logInfoValue(), ['status' => 'UP']),
                        [],
                        $response->status(),
                        $response->requestTimeout()
                    );
                } else {
                    $this->logged(
                        array_merge($this->logInfoValue(), ['status' => 'DOWN']),
                        $response->json(),
                        $response->status(),
                        $response->requestTimeout()
                    );
                }

            } catch (Exception $e) {
                $this->logged(
                    array_merge($this->logInfoValue(), ['status' => 'ERROR']),
                    [
                        'message' => $e->getMessage(),
                    ],
                    500,
                    now(),
                );
            }
        }, 10);
    }

    protected function logged(
        array $info,
        array $errors,
        int $response_code,
        $response_time,
    ): void
    {
        Log::create([
            'info' => $info,
            'errors' => $errors,
            'response_code' => $response_code,
            'response_time' => $response_time,
        ]);
    }

    protected function logInfoValue(): array
    {
        return [
            'name' => $this->check->name,
            'method' => $this->check->method,
        ];
     }
}
