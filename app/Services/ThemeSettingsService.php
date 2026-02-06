<?php

namespace App\Services;

use App\Models\Theme;
use App\Models\Website;

class ThemeSettingsService
{
    /**
     * Get theme-wide settings (header, footer) for a website.
     */
    public function getThemeSettings(Website $website): array
    {
        $theme = $website->theme;
        if (!$theme) {
            return [];
        }
        
        $settings = $website->settings;
        $generalSettings = $settings->general_settings ?? [];
        
        // Get theme-specific settings
        $methodName = 'get' . ucfirst($theme->category_slug) . ucfirst($theme->slug) . 'ThemeSettings';
        
        if (method_exists($this, $methodName)) {
            return $this->$methodName($generalSettings);
        }
        
        return $this->getDefaultThemeSettings($generalSettings);
    }
    
    /**
     * Get Chime theme settings.
     */
    protected function getBankChimeThemeSettings(array $generalSettings): array
    {
        return [
            'header' => [
                'logo_text' => $generalSettings['logo_text'] ?? 'chime',
                'logo_image' => $generalSettings['logo_image'] ?? null,
                'login_button_text' => $generalSettings['login_button_text'] ?? 'Log in',
                'get_started_button_text' => $generalSettings['get_started_button_text'] ?? 'Get started',
                'header_center_label' => $generalSettings['header_center_label'] ?? '',
                'header_center_label_color' => $generalSettings['header_center_label_color'] ?? '#1f2937',
                'header_background_color' => $generalSettings['header_background_color'] ?? '#ffffff',
                'header_text_color' => $generalSettings['header_text_color'] ?? '#1f2937',
                'header_primary_color' => $generalSettings['header_primary_color'] ?? '#00D9FF',
            ],
            'footer' => [
                'footer_background_color' => $generalSettings['footer_background_color'] ?? '#1f2937',
                'footer_text_color' => $generalSettings['footer_text_color'] ?? '#ffffff',
                'footer_copyright' => $generalSettings['footer_copyright'] ?? '© 2024 Chime. All rights reserved.',
                'footer_link_1_text' => $generalSettings['footer_link_1_text'] ?? 'About',
                'footer_link_1_url' => $generalSettings['footer_link_1_url'] ?? '#',
                'footer_link_2_text' => $generalSettings['footer_link_2_text'] ?? 'Privacy',
                'footer_link_2_url' => $generalSettings['footer_link_2_url'] ?? '#',
                'footer_link_3_text' => $generalSettings['footer_link_3_text'] ?? 'Terms',
                'footer_link_3_url' => $generalSettings['footer_link_3_url'] ?? '#',
            ],
        ];
    }
    
    /**
     * Get default theme settings.
     */
    protected function getDefaultThemeSettings(array $generalSettings): array
    {
        return [
            'header' => [
                'logo_text' => $generalSettings['logo_text'] ?? null,
                'logo_image' => $generalSettings['logo_image'] ?? null,
            ],
            'footer' => [
                'footer_copyright' => $generalSettings['footer_copyright'] ?? null,
            ],
        ];
    }
    
    /**
     * Get website branding (logo, favicon).
     */
    public function getWebsiteBranding(Website $website): array
    {
        $settings = $website->settings;
        $generalSettings = $settings->general_settings ?? [];
        
        return [
            'logo_text' => $generalSettings['logo_text'] ?? $website->name ?? 'Website',
            'logo_image' => $generalSettings['logo_image'] ?? null,
            'favicon' => $generalSettings['favicon'] ?? null,
        ];
    }
}
