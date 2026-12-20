<?php

if (! function_exists('versioned')) {
    /**
     * Public asset URL that changes with the file, so browsers can keep it for a year.
     */
    function versioned(string $path): string
    {
        return asset($path).'?v='.@filemtime(public_path($path));
    }
}
