<?php

namespace App\Services;

use App\Models\Embedding;
use App\Models\Skripsi;
use App\Services\AiProviderService;
use Laravel\Ai\Embeddings;

class EmbeddingService
{
    protected AiProviderService $aiProvider;

    public function __construct(AiProviderService $aiProvider)
    {
        $this->aiProvider = $aiProvider;
    }

    public function generete(Skripsi $skripsi): Embedding
    {
        return $this->generate($skripsi);
    }

    public function generate(Skripsi $skripsi): Embedding
    {
        $skripsi->loadMissing(['kategori', 'programStudi']);

        $teks = implode("\n", array_filter([
            "Judul: {$skripsi->judul}",
            $skripsi->kategori ? "Kategori: {$skripsi->kategori->nama}" : null,
            $skripsi->programStudi ? "Program Studi: {$skripsi->programStudi->nama}" : null,
            "Kata Kunci: {$skripsi->kata_kunci}",
            "Abstrak: {$skripsi->abstrak}"
        ]));

        $provider = $this->aiProvider->make();

        // taskType dan title hanya valid untuk Gemini
        // Kirim provider ke generate, dan jangan kirim taskType/title untuk provider non-Gemini
        $providerOptions = [];
        $driver = $provider->driver();
        if (! str_contains($driver, 'openai-compatible')) {
            $providerOptions = [
                'taskType' => 'RETRIEVAL_DOCUMENT',
                'title' => $skripsi->judul,
            ];
        }

        $response = Embeddings::for([$teks])
            ->withProviderOptions($providerOptions)
            ->generate($provider);

        $vector = $response->embeddings[0];

        return Embedding::updateOrCreate(
            [
                'skripsi_id' => $skripsi->id,
            ],
            [
                'model' => $response->meta->model ?? 'text-embedding-model',
                'dimension' => count($vector),
                'embedding' => $vector,
            ]
        );
    }
}
