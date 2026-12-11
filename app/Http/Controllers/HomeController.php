<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $content = SiteContent::query()
            ->select(['id', 'kind', 'title', 'body', 'mime', 'storage_path'])
            ->orderByDesc('id')
            ->get()
            ->groupBy('kind');
        $galleryAssets = collect(File::files(public_path('IMG')))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true))
            ->sortBy(fn ($file) => strtolower($file->getFilename()))
            ->values()
            ->map(fn ($file, $index) => [
                'src' => asset('IMG/'.rawurlencode($file->getFilename())),
                'alt' => 'Merene travel gallery photo '.($index + 1),
            ]);

        return view('home', [
            'gallery' => $content->get('gallery', collect()),
            'galleryAssets' => $galleryAssets,
            'posts' => $content->get('blog', collect()),
            'poster' => $content->get('poster', collect())->first(),
        ]);
    }
}
