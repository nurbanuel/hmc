<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('media_url')) {
    /**
     * Public URL of an image stored on the "public" disk.
     */
    function media_url(?string $path, string $fallback = ''): string
    {
        return $path ? Storage::disk('public')->url($path) : $fallback;
    }
}
