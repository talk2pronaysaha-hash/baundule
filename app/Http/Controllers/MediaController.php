<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Serves uploaded files from the "public" disk at /storage/{path}.
 *
 * Normally `php artisan storage:link` lets the web server serve these directly. Some shared hosts
 * (e.g. Hostinger) refuse to follow that link (403) or don't allow creating it, so when the request
 * reaches Laravel instead, the file is streamed from storage/app/public here.
 */
class MediaController
{
    public function __invoke(string $path): BinaryFileResponse
    {
        $disk = Storage::disk('public');

        abort_if(str_contains($path, '..') || ! $disk->exists($path), 404);

        return response()->file($disk->path($path), [
            'Cache-Control' => 'public, max-age=2592000',
        ]);
    }
}
