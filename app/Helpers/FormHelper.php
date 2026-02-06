<?php

if (!function_exists('render_form')) {
    /**
     * Render a form by ID
     */
    function render_form(int $formId): string
    {
        $form = \App\Models\Form::where('id', $formId)
            ->where('is_active', true)
            ->first();

        if (!$form) {
            return '<!-- Form not found or inactive -->';
        }

        return view('components.form', ['form' => $form])->render();
    }
}

if (!function_exists('render_form_by_slug')) {
    /**
     * Render a form by slug
     */
    function render_form_by_slug(string $slug, int $websiteId): string
    {
        $form = \App\Models\Form::where('slug', $slug)
            ->where('website_id', $websiteId)
            ->where('is_active', true)
            ->first();

        if (!$form) {
            return '<!-- Form not found or inactive -->';
        }

        return view('components.form', ['form' => $form])->render();
    }
}
