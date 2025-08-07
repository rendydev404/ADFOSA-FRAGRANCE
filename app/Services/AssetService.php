<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class AssetService
{
    const CACHE_TTL = 3600; // 1 hour

    public function getVersionedAsset(string $path): string
    {
        $key = 'asset_version_' . $path;

        $fullPath = public_path($path);

        if (!File::exists($fullPath)) {
            return $path;
        }

        $hash = substr(md5_file($fullPath), 0, 8);
        return $path . '?v=' . $hash;
    }

    public function getDeferredScripts(): array
    {
        return [
            'resources/js/cart.js',
            'resources/js/product-gallery.js',
            'resources/js/filters.js'
        ];
    }

    public function getPreloadedAssets(): array
    {
        return [
            'fonts/inter-var.woff2',
            'css/app.css',
            'js/app.js'
        ];
    }
}