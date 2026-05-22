<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    // Valid enum values defined in the gallery_items migration
    private const CATEGORIES = ['food', 'ambiance', 'events', 'team', 'other'];

    public function index(): View
    {
        $items = GalleryItem::latest()->paginate(20);
        return view('admin.gallery.index', compact('items'));
    }

    public function create(): View
    {
        $categories = self::CATEGORIES;
        return view('admin.gallery.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'required|image|max:4096',
            'category'    => 'required|in:food,ambiance,events,team,other',
            'sort_order'  => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
        ]);

        $validated['image']       = $request->file('image')->store('gallery', 'public');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order']  = $validated['sort_order'] ?? 0;

        GalleryItem::create($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item added.');
    }

    public function show(GalleryItem $gallery): View
    {
        return view('admin.gallery.show', compact('gallery'));
    }

    public function edit(GalleryItem $gallery): View
    {
        $categories = self::CATEGORIES;
        return view('admin.gallery.edit', compact('gallery', 'categories'));
    }

    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:4096',
            'category'    => 'required|in:food,ambiance,events,team,other',
            'sort_order'  => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('gallery', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order']  = $validated['sort_order'] ?? 0;

        $gallery->update($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item updated.');
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        $gallery->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item deleted.');
    }
}
