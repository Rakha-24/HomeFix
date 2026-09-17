<?php

use Illuminate\Support\Str;

if (! function_exists('img_url')) {
    /**
     * Resolve a stored image path to a public URL.
     *
     * Full URLs (e.g. remote CDN images) are returned as-is with optional
     * query parameters appended. Local storage paths are served from public
     * storage.
     */
    function img_url(?string $path, array $params = []): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            $url = $path;

            if ($params !== []) {
                $url .= (str_contains($url, '?') ? '&' : '?').http_build_query($params);
            }

            return $url;
        }

        return asset('storage/'.trim($path, '/'));
    }
}
