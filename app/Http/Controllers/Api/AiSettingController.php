<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAiSettingRequest;
use App\Http\Resources\AiSettingResource;
use App\Models\AiSetting;
use App\Services\AiProviderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Ai\Embeddings;

class AiSettingController extends Controller
{
    /**
     * Get the current AI setting.
     */
    public function show(): JsonResponse
    {
        $setting = AiSetting::current();

       

        return response()->json(
            $setting ? new AiSettingResource($setting) : null,
            200
        );
    }

    /**
     * Update the AI setting.
     */
    public function update(UpdateAiSettingRequest $request): JsonResponse
    {
        $data = $request->validated();

        $setting = AiSetting::current();

        // Jika api_key kosong di request dan setting lama ada, jaga key lama
        if (empty($data['api_key']) && $setting) {
            $data['api_key'] = $setting->api_key;
        }

        DB::transaction(function () use ($data, $setting) {
            if ($setting) {
                $setting->update($data);
            } else {
                // Buat setting baru jika belum ada
                AiSetting::create($data);
            }

            // Reset instance agar perubahan terpicu di request berikutnya
            AiSetting::resetInstance();
        });

        return response()->json(['message' => 'Pengaturan AI berhasil diperbarui'], 200);
    }

    /**
     * Test the AI provider connection.
     */
    public function test(): JsonResponse
    {
        try {
            $provider = (new AiProviderService)->make();

            $response = Embeddings::for(['Test connection'])->generate($provider);

            $reply = $response->embeddings[0] ?? null;

            return response()->json([
                'ok' => true,
                'reply' => $reply ? 'Embedding berhasil dihasilkan' : null,
            ], 200);
        } catch (\RuntimeException $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 422);
        }
    }
}
