<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;


class Sms
{
    public static function send(? string $phone, string $message): void
    {
    $user = config('sms.username');
    $key = config('sms.key');

    if (! $phone || ! $user || ! $key) {
        return;
    }

    $host = $user === 'sandbox' ?
    'api.sandbox.africastalking.com' :
    'api.africastalking.com';

            rescue(fn () =>
    Http::asform()->acceptJson()->timeout(10)
    ->withHeaders(['apiKey' => $key])
    ->post("https://{$host}/version1/messaging",[
        'username'=> $user,'to' => $phone,'message' => $message,
    ])->throw());
    }
}