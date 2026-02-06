# Chime Theme - Dynamic Content Configuration

This theme supports fully dynamic content, colors, and images with sensible defaults.

## Configuration Methods

### 1. Website Settings (General Settings JSON)

Configure colors and text through the website's general settings. Access via:
- **Admin Panel**: Websites → Edit → Settings
- **User Panel**: Website Settings

Add these keys to the `general_settings` JSON field:

```json
{
  "primary_color": "#00D9FF",
  "secondary_color": "#006B7D",
  "text_color": "#ffffff",
  "logo_text": "chime",
  "logo_image": "path/to/logo.png",
  "login_button_text": "Log in",
  "get_started_button_text": "Get started",
  "hero_heading": "The #1 most loved banking app.",
  "email_placeholder": "Enter your email",
  "account_link_text": "Already have an account >",
  "disclaimer_text": "Your custom disclaimer text here...",
  "privacy_link_text": "Learn how we collect and use your information..."
}
```

### 2. Page Content (Banner & Content Blocks)

Configure content through the page editor:
- **Banner Text**: Used as the main hero heading (if no content blocks)
- **Banner Image**: Used as hero image (if no image content blocks)
- **Content Blocks**: 
  - **Text Blocks**: Additional text content (ordered by block order)
  - **HTML Blocks**: Rich HTML content (ordered by block order)
  - **Image Blocks**: 
    - First image block = Hero image
    - Additional image blocks = Displayed below hero

### 3. Default Values

If no custom values are set, the theme uses these defaults:

- **Primary Color**: `#00D9FF` (Chime cyan)
- **Secondary Color**: `#006B7D` (Dark cyan)
- **Text Color**: `#ffffff` (White)
- **Logo Text**: Website name or "chime"
- **Hero Heading**: "The #1 most loved banking app."
- **Hero Image**: `public/bank/chime-hero-image.webp`
- **Button Texts**: "Log in" and "Get started"

## Content Block Order

Content blocks are displayed in order based on their `order` field:
1. Text blocks appear after the main heading
2. HTML blocks appear after text blocks
3. Image blocks: First image = hero, rest appear below

## How to Edit

1. **Colors & General Settings**: 
   - Go to Website Settings
   - Edit the `general_settings` JSON field
   - Add/update the configuration keys

2. **Page Content**:
   - Go to Pages → Edit Home Page
   - Set Banner Text for main heading
   - Add Content Blocks for additional content
   - Upload images as Image content blocks

3. **Logo**:
   - Upload logo image via Website Settings → `logo_image`
   - Or use text logo via `logo_text` setting

## Example Configuration

### Setting Colors:
```json
{
  "primary_color": "#FF6B6B",
  "secondary_color": "#4ECDC4",
  "text_color": "#FFFFFF"
}
```

### Setting Content via Banner:
- Banner Text: "Welcome to Our Banking App"
- Banner Image: Upload your hero image

### Setting Content via Blocks:
1. Add Text Block (Order: 1): "Join millions of happy customers"
2. Add HTML Block (Order: 2): "<p>Custom HTML content here</p>"
3. Add Image Block (Order: 1): Upload hero image
4. Add Image Block (Order: 2): Upload additional image

All content is fully dynamic and customizable!
