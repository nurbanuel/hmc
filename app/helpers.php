<?php

if (! function_exists('media_url')) {
    /**
     * Public URL of an image on the "public" disk (public/media), built from the current request's host.
     */
    function media_url(?string $path, string $fallback = ''): string
    {
        return $path ? asset('media/'.ltrim($path, '/')) : $fallback;
    }
}
