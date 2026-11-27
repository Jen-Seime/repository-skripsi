<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AiSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'has_api_key' => ! is_null($this->api_key),
            'base_url' => $this->base_url,
            'text_model' => $this->text_model,
            'embedding_model' => $this->embedding_model,
            'embedding_dimensions' => $this->embedding_dimensions,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
