<?php
declare(strict_types=1);

namespace App\Security;

readonly class TurnstileVerifier
{
    public function __construct(
        private string $secretKey,
    )
    {}

    public function verify(string $token): bool {
        if($token === '' || $this->secretKey === '') {
            return false;
        }

        $curl = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        if($curl === false) {
            return false;
        }

        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'secret' => $this->secretKey,
                'response' => $token,
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_FAILONERROR => true,
        ]);


        $response = curl_exec($curl);

        if(!is_string($response)) {
            return false;
        }

        $result = json_decode($response, true);

        return is_array($result) && ($result['success'] ?? false) === true;

    }
}