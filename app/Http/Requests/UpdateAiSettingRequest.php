<?php

namespace App\Http\Requests;

use App\Models\AiSetting;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAiSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $isEmpty = AiSetting::count() === 0;

        return [
            'base_url' => $isEmpty ? 'required|url' : 'nullable|url',
            'api_key' => $isEmpty ? 'required' : 'nullable',
            'text_model' => 'required',
            'embedding_model' => 'nullable',
            'embedding_dimensions' => 'nullable|integer',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Trim base_url to remove trailing slash automatically via rule
    }
}
