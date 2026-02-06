# Security & Performance Features

## Security Features Implemented

### 1. File Security Service
- **Malware Scanning**: Basic content scanning for suspicious patterns
- **File Type Validation**: Strict MIME type checking
- **Extension Validation**: Blocks dangerous file extensions
- **Double Extension Detection**: Prevents files like `file.php.jpg`
- **File Size Limits**: Configurable limits (5MB for images, 10MB for documents)
- **Filename Sanitization**: Removes dangerous characters from filenames

### 2. Rate Limiting
- **Form Submissions**: 10 requests per minute per IP
- **SEO Routes**: 60 requests per minute per IP
- **Built-in Laravel Throttle**: Uses Laravel's built-in rate limiting middleware

### 3. Audit Logging
- **Automatic Logging**: Tracks all model changes (created, updated, deleted)
- **Custom Actions**: Logs form submissions and other custom events
- **Sensitive Data Protection**: Automatically excludes passwords and tokens
- **IP & User Agent Tracking**: Records request metadata

### 4. CSRF Protection
- **Laravel Default**: Enabled by default for all POST/PUT/DELETE requests

## Performance Features Implemented

### 1. Caching Service
- **Page Content Caching**: Caches website page content (1 hour TTL)
- **Website Settings Caching**: Caches website settings (1 hour TTL)
- **Theme Caching**: Caches theme data (24 hours TTL)
- **Cache Invalidation**: Automatic cache clearing on updates

### 2. Image Optimization
- **Automatic Resizing**: Resizes images to max 1920x1080
- **Format Conversion**: Converts JPEG/PNG to WebP when possible
- **Quality Optimization**: Adjustable quality (default 85%)
- **Thumbnail Generation**: Creates 300x300 thumbnails for lazy loading
- **GD Library**: Uses PHP's built-in GD extension (no external dependencies)

### 3. Lazy Loading
- **Image Component**: `<x-lazy-image>` component with IntersectionObserver
- **Thumbnail Placeholders**: Shows thumbnails while loading full images
- **Browser Support**: Fallback for browsers without IntersectionObserver

### 4. Queue Processing
- **Database Queue**: Configured for background job processing
- **Notification Queueing**: Notifications are queued for better performance
- **Failed Job Handling**: Failed jobs are logged for debugging

## Configuration

### Environment Variables
```env
CACHE_STORE=database  # or 'file', 'redis', 'memcached'
QUEUE_CONNECTION=database  # or 'redis', 'sync'
```

### Required PHP Extensions
- `gd` - For image optimization
- `fileinfo` - For MIME type detection

### Recommended Setup
1. Install PHP GD extension: `sudo apt-get install php-gd` (Linux) or enable in php.ini
2. Configure cache driver (Redis recommended for production)
3. Set up queue worker: `php artisan queue:work`
4. Configure cron for scheduled tasks: `* * * * * php artisan schedule:run`

## Usage Examples

### File Security
```php
$fileSecurity = new \App\Services\FileSecurityService();
$result = $fileSecurity->scanFile($uploadedFile, 'image');
if (!$result['safe']) {
    return back()->withErrors(['file' => $result['message']]);
}
```

### Image Optimization
```php
$optimizer = new \App\Services\ImageOptimizationService();
$path = $optimizer->optimizeAndStore($file, 'images', 'public', [
    'maxWidth' => 1920,
    'maxHeight' => 1080,
    'quality' => 85,
]);
```

### Caching
```php
$cache = new \App\Services\CacheService();
$settings = $cache->getWebsiteSettings($websiteId);
$cache->clearWebsiteCache($websiteId); // On update
```

### Lazy Loading Images
```blade
<x-lazy-image 
    src="{{ asset('storage/image.jpg') }}" 
    alt="Description"
    :thumbnail="$thumbnailUrl"
/>
```

## Security Best Practices

1. **Always validate file uploads** using FileSecurityService
2. **Use rate limiting** on public endpoints
3. **Monitor audit logs** regularly for suspicious activity
4. **Keep dependencies updated** (run `composer update` regularly)
5. **Use HTTPS** in production
6. **Regular backups** (see Phase 12)

## Performance Best Practices

1. **Enable caching** in production (Redis recommended)
2. **Optimize images** before upload when possible
3. **Use lazy loading** for images below the fold
4. **Monitor queue workers** and ensure they're running
5. **Clear cache** after major updates
6. **Use CDN** for static assets (future enhancement)
