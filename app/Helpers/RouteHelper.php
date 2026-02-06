<?php

if (!function_exists('website_route')) {
    /**
     * Get the correct website route based on user role.
     *
     * @param string $name Route name (without prefix)
     * @param mixed ...$parameters Route parameters
     * @return string
     */
    function website_route(string $name, ...$parameters): string
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return route("admin.websites.{$name}", $parameters);
        }
        
        return route("website.{$name}", $parameters);
    }
}
