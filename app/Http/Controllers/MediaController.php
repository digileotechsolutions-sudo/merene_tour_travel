<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class MediaController extends Controller
{
    public function show(int $id): Response
    {
        $item = SiteContent::query()->findOrFail($id);

        abort_unless(in_array($item->mime, ['image/jpeg', 'image/png'], true), 404);

        $bytes = is_string($item->media) && $item->media !== ''
            ? $item->media
            : ($item->storage_path && Storage::disk('local')->exists($item->storage_path)
                ? Storage::disk('local')->get($item->storage_path)
                : null);
        abort_unless(is_string($bytes), 404);

        return response($bytes)
            ->header('Content-Type', $item->mime)
            ->header('Content-Disposition', 'inline')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
