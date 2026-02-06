<?php

if (!function_exists('render_safe_html')) {
    /**
     * Render HTML content with only allowed tags.
     * 
     * @param string $content
     * @param array $allowedTags
     * @return string
     */
    function render_safe_html($content, $allowedTags = ['br', 'strong', 'em', 'u', 'p', 'span', 'a', 'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'])
    {
        if (empty($content)) {
            return '';
        }
        
        // Convert allowed tags to format for strip_tags
        $allowedTagsString = '<' . implode('><', $allowedTags) . '>';
        
        // Strip all tags except allowed ones
        $cleaned = strip_tags($content, $allowedTagsString);
        
        return $cleaned;
    }
}
