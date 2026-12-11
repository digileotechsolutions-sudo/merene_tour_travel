<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Contracts\View\View;

class BlogController extends Controller
{
    public function __invoke(): View
    {
        $posts = SiteContent::query()
            ->where('kind', 'blog')
            ->orderByDesc('id')
            ->get(['id', 'title', 'body']);

        return view('blog', compact('posts'));
    }
}
