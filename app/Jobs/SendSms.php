<?php

namespace App\Jobs;

use App\Services\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendSms implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public string $mobile, public string $text) {}

    public function handle(): void
    {
        SmsService::deliver($this->mobile, $this->text);
    }
}
