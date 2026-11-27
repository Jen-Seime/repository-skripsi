<?php

namespace App\Services;

use App\Models\AiSetting;
use Laravel\Ai\Ai;
use Laravel\Ai\Providers\Provider;
use RuntimeException;

class AiProviderService
{
    public function make(): Provider
    {
        $setting = AiSetting::current();

        if (! $setting) {
            throw new RuntimeException('Tidak ada konfigurasi AiSetting. Tambahkan data melalui API atau seeder.');
        }

        $options = [
            'driver' => 'openai-compatible',
            'url' => rtrim($setting->base_url, '/'),
            'key' => $setting->api_key,
            'models' => [
                'text' => [
                    'default' => $setting->text_model,
                ],
            ],
        ];

        if ($setting->embedding_model) {
            $options['models']['embeddings'] = [
                'default' => $setting->embedding_model,
                'dimensions' => $setting->embedding_dimensions,
            ];
        }

        return Ai::build($options);
    }
}
