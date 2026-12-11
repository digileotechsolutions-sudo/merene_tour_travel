<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use App\Models\SiteContent;
use Illuminate\Contracts\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'requests' => ConsultationRequest::query()->orderByDesc('id')->limit(200)->get(),
            'content' => SiteContent::query()
                ->select(['id', 'kind', 'title', 'body', 'mime', 'storage_path'])
                ->orderByDesc('id')
                ->get()
                ->groupBy('kind'),
        ]);
    }
}
