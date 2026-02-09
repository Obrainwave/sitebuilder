<?php

namespace App\Services;

use App\Models\ThemePage;

class PageSectionService
{
    /**
     * Get sections configuration for a theme page.
     * Each theme can define its own sections.
     */
    public function getPageSections(ThemePage $themePage): array
    {
        $theme = $themePage->theme;
        $pageSlug = $themePage->slug;
        
        // Get theme-specific sections
        $methodName = 'get' . ucfirst($theme->category_slug) . ucfirst($theme->slug) . ucfirst($pageSlug) . 'Sections';
        
        if (method_exists($this, $methodName)) {
            return $this->$methodName();
        }
        
        // Fallback to default sections
        return $this->getDefaultSections();
    }
    
    
    /**
     * Get sections for Celebrity Bruno theme home page.
     */
    protected function getCelebrityBrunoHomeSections(): array
    {
        return [
            [
                'id' => 'tour_store',
                'name' => 'Tour & Store Section',
                'description' => 'First section with two columns for Tour and Store',
                'fields' => [
                    // Tour Column
                    [
                        'key' => 'tour_image',
                        'label' => 'Tour Image',
                        'type' => 'image',
                        'default' => null,
                        'description' => 'Image for the Tour column (left)',
                    ],
                    [
                        'key' => 'tour_title',
                        'label' => 'Tour Title',
                        'type' => 'text',
                        'default' => 'TOUR',
                    ],
                    [
                        'key' => 'tour_btn_text',
                        'label' => 'Tour Button Text',
                        'type' => 'text',
                        'default' => 'TICKETS',
                    ],
                    [
                        'key' => 'tour_btn_url',
                        'label' => 'Tour Button URL',
                        'type' => 'text',
                        'default' => '#tickets',
                    ],
                    // Store Column
                    [
                        'key' => 'store_image',
                        'label' => 'Store Image',
                        'type' => 'image',
                        'default' => null,
                        'description' => 'Image for the Store column (right)',
                    ],
                    [
                        'key' => 'store_title',
                        'label' => 'Store Title',
                        'type' => 'text',
                        'default' => 'STORE',
                    ],
                    [
                        'key' => 'store_btn_text',
                        'label' => 'Store Button Text',
                        'type' => 'text',
                        'default' => 'PRE-ORDER EXCLUSIVE VINYL',
                    ],
                    [
                        'key' => 'store_btn_url',
                        'label' => 'Store Button URL',
                        'type' => 'text',
                        'default' => '#preorder',
                    ],
                ],
            ],
            [
                'id' => 'collection',
                'name' => 'Collection Section',
                'description' => 'Second full-screen section with background image',
                'fields' => [
                    [
                        'key' => 'collection_bg_image',
                        'label' => 'Background Image',
                        'type' => 'media',
                        'default' => null,
                        'description' => 'Full screen background image',
                    ],
                    [
                        'key' => 'collection_left_title',
                        'label' => 'Left Title',
                        'type' => 'text',
                        'default' => 'TOUR (UPDATED)',
                    ],
                    [
                        'key' => 'collection_left_btn_text',
                        'label' => 'Left Button Text',
                        'type' => 'text',
                        'default' => 'GET TICKETS NOW',
                    ],
                    [
                        'key' => 'collection_left_btn_url',
                        'label' => 'Left Button URL',
                        'type' => 'text',
                        'default' => '#tickets-new',
                    ],
                    [
                        'key' => 'collection_right_title',
                        'label' => 'Right Title',
                        'type' => 'text',
                        'default' => 'STORE (UPDATED)',
                    ],
                    [
                        'key' => 'collection_right_btn_text',
                        'label' => 'Right Button Text',
                        'type' => 'text',
                        'default' => 'SHOP NOW',
                    ],
                    [
                        'key' => 'collection_right_btn_url',
                        'label' => 'Right Button URL',
                        'type' => 'text',
                        'default' => '#preorder-new',
                    ],
                ],
            ],
            [
                'id' => 'new_era',
                'name' => 'New Era Section',
                'description' => 'Third full-screen section with background image',
                'fields' => [
                    [
                        'key' => 'new_era_bg_image',
                        'label' => 'Background Image',
                        'type' => 'media',
                        'default' => null,
                        'description' => 'Full screen background image',
                    ],
                    [
                        'key' => 'new_era_title',
                        'label' => 'Main Title',
                        'type' => 'text',
                        'default' => 'A NEW ERA',
                    ],
                    [
                        'key' => 'new_era_btn_text',
                        'label' => 'Button Text',
                        'type' => 'text',
                        'default' => 'LISTEN NOW',
                    ],
                    [
                        'key' => 'new_era_btn_url',
                        'label' => 'Button URL',
                        'type' => 'text',
                        'default' => '#listen',
                    ],
                ],
            ],
        ];
    }
    
    /**
     * Get sections for Chime theme home page.
     */
    protected function getBankChimeHomeSections(): array
    {
        return [
            [
                'id' => 'hero',
                'name' => 'Hero Section',
                'description' => 'Main hero section with heading and image',
                'fields' => [
                    [
                        'key' => 'hero_heading',
                        'label' => 'Hero Heading',
                        'type' => 'textarea',
                        'default' => 'The #1 most loved banking app.',
                        'rows' => 2,
                    ],
                    [
                        'key' => 'hero_background_color',
                        'label' => 'Background Color',
                        'type' => 'color',
                        'default' => '#00D9FF',
                    ],
                    [
                        'key' => 'hero_text_color',
                        'label' => 'Text Color',
                        'type' => 'color',
                        'default' => '#ffffff',
                    ],
                    [
                        'key' => 'hero_image',
                        'label' => 'Hero Media',
                        'type' => 'media',
                        'default' => 'bank/chime-hero-image.webp',
                        'description' => 'Main hero image or video (phone and card)',
                    ],
                ],
            ],
            [
                'id' => 'hero_content',
                'name' => 'Hero Content',
                'description' => 'Content in the hero section',
                'fields' => [
                    [
                        'key' => 'email_placeholder',
                        'label' => 'Email Input Placeholder',
                        'type' => 'text',
                        'default' => 'Enter your email',
                    ],
                    [
                        'key' => 'get_started_button_color',
                        'label' => 'Get Started Button Color',
                        'type' => 'color',
                        'default' => '#006B7D',
                    ],
                    [
                        'key' => 'account_link_text',
                        'label' => 'Account Link Text',
                        'type' => 'text',
                        'default' => 'Already have an account >',
                    ],
                ],
            ],
            [
                'id' => 'features',
                'name' => 'Features Section',
                'description' => 'Key features to showcase',
                'fields' => [
                    [
                        'key' => 'features_heading',
                        'label' => 'Features Heading',
                        'type' => 'text',
                        'default' => 'Banking made simple',
                    ],
                    [
                        'key' => 'features_subheading',
                        'label' => 'Features Subheading',
                        'type' => 'textarea',
                        'default' => 'Everything you need to manage your money, all in one place.',
                        'rows' => 2,
                    ],
                    [
                        'key' => 'features_background_color',
                        'label' => 'Background Color',
                        'type' => 'color',
                        'default' => '#ffffff',
                    ],
                    [
                        'key' => 'features_text_color',
                        'label' => 'Text Color',
                        'type' => 'color',
                        'default' => '#1f2937',
                    ],
                    [
                        'key' => 'feature_1_title',
                        'label' => 'Feature 1 Title',
                        'type' => 'text',
                        'default' => 'No hidden fees',
                    ],
                    [
                        'key' => 'feature_1_description',
                        'label' => 'Feature 1 Description',
                        'type' => 'textarea',
                        'default' => 'No monthly fees, no overdraft fees, no minimum balance requirements.',
                        'rows' => 2,
                    ],
                    [
                        'key' => 'feature_1_icon',
                        'label' => 'Feature 1 Icon/Image',
                        'type' => 'image',
                        'default' => null,
                    ],
                    [
                        'key' => 'feature_2_title',
                        'label' => 'Feature 2 Title',
                        'type' => 'text',
                        'default' => 'Get paid early',
                    ],
                    [
                        'key' => 'feature_2_description',
                        'label' => 'Feature 2 Description',
                        'type' => 'textarea',
                        'default' => 'Get your paycheck up to 2 days early with direct deposit.',
                        'rows' => 2,
                    ],
                    [
                        'key' => 'feature_2_icon',
                        'label' => 'Feature 2 Icon/Image',
                        'type' => 'image',
                        'default' => null,
                    ],
                    [
                        'key' => 'feature_3_title',
                        'label' => 'Feature 3 Title',
                        'type' => 'text',
                        'default' => 'Save automatically',
                    ],
                    [
                        'key' => 'feature_3_description',
                        'label' => 'Feature 3 Description',
                        'type' => 'textarea',
                        'default' => 'Round up purchases and save the change automatically.',
                        'rows' => 2,
                    ],
                    [
                        'key' => 'feature_3_icon',
                        'label' => 'Feature 3 Icon/Image',
                        'type' => 'image',
                        'default' => null,
                    ],
                ],
            ],
            [
                'id' => 'stats',
                'name' => 'Statistics Section',
                'description' => 'Key statistics and numbers',
                'fields' => [
                    [
                        'key' => 'stats_background_color',
                        'label' => 'Background Color',
                        'type' => 'color',
                        'default' => '#f9fafb',
                    ],
                    [
                        'key' => 'stat_1_number',
                        'label' => 'Stat 1 Number',
                        'type' => 'text',
                        'default' => '20M+',
                    ],
                    [
                        'key' => 'stat_1_label',
                        'label' => 'Stat 1 Label',
                        'type' => 'text',
                        'default' => 'Members',
                    ],
                    [
                        'key' => 'stat_2_number',
                        'label' => 'Stat 2 Number',
                        'type' => 'text',
                        'default' => '$200B+',
                    ],
                    [
                        'key' => 'stat_2_label',
                        'label' => 'Stat 2 Label',
                        'type' => 'text',
                        'default' => 'Annual transactions',
                    ],
                    [
                        'key' => 'stat_3_number',
                        'label' => 'Stat 3 Number',
                        'type' => 'text',
                        'default' => '4.8',
                    ],
                    [
                        'key' => 'stat_3_label',
                        'label' => 'Stat 3 Label',
                        'type' => 'text',
                        'default' => 'App Store Rating',
                    ],
                ],
            ],
            [
                'id' => 'testimonials',
                'name' => 'Testimonials Section',
                'description' => 'Customer testimonials and reviews',
                'fields' => [
                    [
                        'key' => 'testimonials_heading',
                        'label' => 'Testimonials Heading',
                        'type' => 'text',
                        'default' => 'Loved by millions',
                    ],
                    [
                        'key' => 'testimonials_background_color',
                        'label' => 'Background Color',
                        'type' => 'color',
                        'default' => '#ffffff',
                    ],
                    [
                        'key' => 'testimonial_1_text',
                        'label' => 'Testimonial 1 Text',
                        'type' => 'textarea',
                        'default' => 'Chime has changed how I manage my money. No fees, early payday, and automatic savings - what more could you ask for?',
                        'rows' => 3,
                    ],
                    [
                        'key' => 'testimonial_1_author',
                        'label' => 'Testimonial 1 Author',
                        'type' => 'text',
                        'default' => 'Sarah M.',
                    ],
                    [
                        'key' => 'testimonial_1_rating',
                        'label' => 'Testimonial 1 Rating',
                        'type' => 'text',
                        'default' => '5',
                    ],
                    [
                        'key' => 'testimonial_2_text',
                        'label' => 'Testimonial 2 Text',
                        'type' => 'textarea',
                        'default' => 'The best banking app I\'ve ever used. Simple, fast, and actually helps me save money.',
                        'rows' => 3,
                    ],
                    [
                        'key' => 'testimonial_2_author',
                        'label' => 'Testimonial 2 Author',
                        'type' => 'text',
                        'default' => 'John D.',
                    ],
                    [
                        'key' => 'testimonial_2_rating',
                        'label' => 'Testimonial 2 Rating',
                        'type' => 'text',
                        'default' => '5',
                    ],
                ],
            ],
            [
                'id' => 'cta',
                'name' => 'Call to Action Section',
                'description' => 'Final call to action before footer',
                'fields' => [
                    [
                        'key' => 'cta_heading',
                        'label' => 'CTA Heading',
                        'type' => 'text',
                        'default' => 'Ready to get started?',
                    ],
                    [
                        'key' => 'cta_text',
                        'label' => 'CTA Text',
                        'type' => 'textarea',
                        'default' => 'Join millions of people who are already using our banking app.',
                        'rows' => 2,
                    ],
                    [
                        'key' => 'cta_button_text',
                        'label' => 'CTA Button Text',
                        'type' => 'text',
                        'default' => 'Get started',
                    ],
                    [
                        'key' => 'cta_background_color',
                        'label' => 'Background Color',
                        'type' => 'color',
                        'default' => '#00D9FF',
                    ],
                    [
                        'key' => 'cta_text_color',
                        'label' => 'Text Color',
                        'type' => 'color',
                        'default' => '#ffffff',
                    ],
                    [
                        'key' => 'cta_button_color',
                        'label' => 'Button Color',
                        'type' => 'color',
                        'default' => '#006B7D',
                    ],
                ],
            ],
            [
                'id' => 'disclaimer',
                'name' => 'Disclaimer Section',
                'description' => 'Footer disclaimer text',
                'fields' => [
                    [
                        'key' => 'disclaimer_text',
                        'label' => 'Disclaimer Text',
                        'type' => 'textarea',
                        'default' => 'Chime is a financial technology company, not a bank. Banking services provided by The Bancorp Bank, N.A. or Stride Bank, N.A.; Members FDIC.',
                        'rows' => 3,
                    ],
                    [
                        'key' => 'privacy_link_text',
                        'label' => 'Privacy Link Text',
                        'type' => 'text',
                        'default' => 'Learn how we collect and use your information by visiting our Privacy Notice >',
                    ],
                ],
            ],
            [
                'id' => 'form_settings',
                'name' => 'Form Settings',
                'description' => 'Settings for the registration form',
                'fields' => [
                    [
                        'key' => 'form_notification_email',
                        'label' => 'Form Notification Email',
                        'type' => 'email',
                        'default' => null,
                        'description' => 'Email address where form submissions will be sent',
                    ],
                ],
            ],
        ];
    }
    
    /**
     * Get default sections for pages without specific configuration.
     */
    protected function getDefaultSections(): array
    {
        return [
            [
                'id' => 'banner',
                'name' => 'Banner Section',
                'description' => 'Page banner',
                'fields' => [
                    [
                        'key' => 'banner_image',
                        'label' => 'Banner Image',
                        'type' => 'image',
                        'default' => null,
                    ],
                    [
                        'key' => 'banner_text',
                        'label' => 'Banner Text',
                        'type' => 'textarea',
                        'default' => null,
                        'rows' => 3,
                    ],
                ],
            ],
        ];
    }
    
    /**
     * Get default values for all sections.
     */
    public function getDefaultValues(ThemePage $themePage): array
    {
        $sections = $this->getPageSections($themePage);
        $defaults = [];
        
        foreach ($sections as $section) {
            foreach ($section['fields'] as $field) {
                $defaults[$field['key']] = $field['default'] ?? null;
            }
        }
        
        return $defaults;
    }
    
    /**
     * Merge section values with defaults.
     */
    public function mergeWithDefaults(ThemePage $themePage, array $values = []): array
    {
        $defaults = $this->getDefaultValues($themePage);
        return array_merge($defaults, $values);
    }
}
