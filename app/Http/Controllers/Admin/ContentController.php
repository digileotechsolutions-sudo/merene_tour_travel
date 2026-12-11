<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ContentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function store(Request $request, ContentManager $manager): RedirectResponse
    {
        $validated = $request->validate([
            'kind' => ['required', 'in:gallery,blog,poster'],
            'action' => ['required', 'in:save,remove'],
            'id' => ['nullable', 'integer', 'min:1'],
            'title' => ['required_if:action,save', 'nullable', 'string', 'max:160'],
            'body' => ['nullable', 'string', 'max:12000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:8192'],
        ]);

        if ($validated['action'] === 'save' && $validated['kind'] === 'blog'
            && trim($validated['body'] ?? '') === '') {
            return back()->withErrors(['body' => 'Enter the blog post text.'])->withInput();
        }

        if ($validated['action'] === 'save' && $validated['kind'] === 'gallery'
            && empty($validated['id']) && ! $request->hasFile('image')) {
            return back()->withErrors(['image' => 'Choose a JPG or PNG photo.'])->withInput();
        }

        if ($validated['action'] === 'save' && $validated['kind'] === 'poster'
            && ! \App\Models\SiteContent::query()->where('kind', 'poster')->exists()
            && ! $request->hasFile('image')) {
            return back()->withErrors(['image' => 'Choose an image for the first poster.'])->withInput();
        }

        $manager->save(
            $validated['kind'],
            $validated['action'],
            isset($validated['id']) ? (int) $validated['id'] : null,
            trim($validated['title'] ?? ''),
            trim($validated['body'] ?? ''),
            $request->file('image'),
        );

        return redirect()->route('admin.dashboard')->with('status', 'Website content updated.');
    }
}
