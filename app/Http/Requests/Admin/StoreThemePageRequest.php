<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreThemePageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Admin middleware handles authorization
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $themeId = $this->route('theme')->id ?? $this->input('theme_id');
        
        return [
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/', Rule::unique('theme_pages')->where('theme_id', $themeId)],
            'title' => ['required', 'string', 'max:255'],
            'menu_visible' => ['sometimes', 'boolean'],
            'default_order' => ['nullable', 'integer', 'min:0'],
            'page_type' => ['required', 'string', 'in:page,blog,landing'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'slug.regex' => 'Page slug can only contain lowercase letters, numbers, and hyphens.',
            'slug.unique' => 'This page slug already exists for this theme.',
        ];
    }
}
