<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTranslationRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'locale' => 'sometimes|string|max:10',
            'key' => [
                'sometimes',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('translations')->where(function ($query) {
                    return $query->where('locale', $this->locale ?? $this->route('translation')->locale);
                })->ignore($this->route('translation')->id),
            ],
            'content' => 'sometimes|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ];
    }
}
