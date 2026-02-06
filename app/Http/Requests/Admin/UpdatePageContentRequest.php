<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePageContentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'banner_image' => ['nullable', 'image', 'max:2048'],
            'banner_text' => ['nullable', 'string', 'max:500'],
            'content_blocks' => ['nullable', 'array'],
            'content_blocks.*.type' => ['required_with:content_blocks', 'string', 'in:text,image,html'],
            'content_blocks.*.content' => ['nullable', 'string'],
            'content_blocks.*.image_file' => ['nullable', 'image', 'max:2048'],
            'content_blocks.*.order' => ['nullable', 'integer', 'min:0'],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['nullable'],
            'sections_current' => ['nullable', 'array'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
