<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class IndiaPostService
{
    private function baseUrl(): string
    {
        return rtrim((string) config('services.indiapost.base_url'), '/');
    }

    private function token(): string
    {
        return Cache::remember('indiapost_token', 3000, function () {
            $username = config('services.indiapost.username');
            $password = config('services.indiapost.password');

            if (!$this->baseUrl() || !$username || !$password) {
                throw new \RuntimeException('India Post settings missing.');
            }

            $res = Http::acceptJson()
                ->timeout(20)
                ->post($this->baseUrl() . '/access/login', [
                    'username' => $username,
                    'password' => $password,
                ]);

            $token = data_get($res->json(), 'data.access_token');

            if ($res->failed() || !is_string($token) || $token === '') {
                throw new \RuntimeException('India Post login failed.');
            }

            return $token;
        });
    }

    public function track(string $trackingNumber): array
    {
        $res = Http::acceptJson()
            ->withToken($this->token())
            ->timeout(30)
            ->get($this->baseUrl() . '/tracking/' . rawurlencode($trackingNumber));

        $body = $res->json();

        if ($res->failed() || empty($body['success']) || !is_array(data_get($body, 'data'))) {
            throw new \RuntimeException('Tracking request failed.');
        }

        return $body['data'];
    }
}