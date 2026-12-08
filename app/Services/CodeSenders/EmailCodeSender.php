<?php

namespace App\Services\CodeSenders;

use App\Contracts\CodeSenderInterface;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Mail;

class EmailCodeSender implements CodeSenderInterface
{
    public function send(string $recipient, string $code): void
    {
        Mail::to($recipient)->send(new VerificationCodeMail($code));
    }
}
