<?php

namespace App\Services;

use Google\Cloud\Translate\V2\TranslateClient;

class TranslateService
{
    private TranslateClient $client;

    public function __construct()
    {
        $this->client = new TranslateClient([
            'key' => config('services.google_translate.key'),
        ]);
    }

    public function translate(string $text, string $targetLocale): string
    {
        if (empty(trim($text))) {
            return '';
        }

        $result = $this->client->translate($text, [
            'target' => $targetLocale,
            'source' => 'ja',
        ]);

        return $result['text'] ?? $text;
    }
}
