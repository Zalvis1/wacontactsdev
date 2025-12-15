<?php

namespace App\Helpers;

class CdnUrlHelper
{
    /**
     * Get the full URL for an upload file using the CDN_UPLOADS_URL if set.
     *
     * @param string $path Relative path inside uploads directory
     * @return string
     */
    public static function uploadUrl(string $path): string
    {
        $cdnUploadsUrl = env('CDN_UPLOADS_URL');
        $path = ltrim($path, '/');
        if ($cdnUploadsUrl) {
            return rtrim($cdnUploadsUrl, '/') . '/' . $path;
        }
        // fallback to local URL
        return asset('/' . $path);
    }

    /**
     * Get the full URL for an image file using the CDN_IMAGES_URL if set.
     *
     * @param string $path Relative path inside assets/images directory
     * @return string
     */
    public static function imageUrl(string $path): string
    {
        $cdnImagesUrl = env('CDN_IMAGES_URL');
        $path = ltrim($path, '/');
        if ($cdnImagesUrl) {
            return rtrim($cdnImagesUrl, '/') . '/' . $path;
        }
        // fallback to local URL
        return asset('assets/images/' . $path);
    }

    /**
     * Get the full URL for a generic asset file using the CDN_ASSETS_URL if set.
     *
     * @param string $path Relative path inside public directory
     * @return string
     */
    public static function assetUrl(string $path): string
    {
        $cdnAssetsUrl = env('CDN_ASSETS_URL');
        $path = ltrim($path, '/');
        if ($cdnAssetsUrl) {
            return rtrim($cdnAssetsUrl, '/') . '/' . $path;
        }
        // fallback to local URL
        return asset($path);
    }
}
