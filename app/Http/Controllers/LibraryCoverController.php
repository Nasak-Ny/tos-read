<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LibraryCoverController extends Controller
{
    public function __invoke(Request $request, string $book): StreamedResponse
    {
        $book = $request->user()->books()->findOrFail($book);
        Gate::authorize('view', $book);

        $disk = Storage::disk('local');
        $path = $book->cover_path;
        abort_unless($path && $disk->exists($path), 404);

        $type = $disk->mimeType($path);
        abort_unless(in_array($type, ['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif'], true), 404);

        return $disk->response($path, 'cover', [
            'Content-Type' => $type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
