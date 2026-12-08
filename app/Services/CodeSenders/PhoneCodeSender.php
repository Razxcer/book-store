<?php

namespace App\Services\CodeSenders;

use App\Contracts\CodeSenderInterface;
use Illuminate\Support\Facades\Log;

class PhoneCodeSender implements CodeSenderInterface
{
    public function send(string $recipient, string $code): void
    {
        Log::info("SMS verification code for {$recipient}: {$code}");
    }
}
