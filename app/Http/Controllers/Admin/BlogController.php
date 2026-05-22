<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::with('category')->latest()->paginate(15);
        return view('admin.blog.index', compact('posts'));
    }

    public function create(): View
    {
        $categories = BlogCategory::orderBy('name')->get();
        return view('admin.blog.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'excerpt'          => 'nullable|string|max:500',
            'content'          => 'required|string',
            'featured_image'   => 'nullable|image|max:2048',
            'status'           => 'required|in:draft,published',
            'published_at'     => 'nullable|date',
            'is_featured'      => 'nullable|boolean',
            'allow_comments'   => 'nullable|boolean',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $validated['slug']      = Str::slug($validated['title']);
        $validated['author_id'] = auth()->id();

        // Store SEO meta as JSON object (not flat keys)
        $validated['seo_meta'] = [
            'title'       => $validated['meta_title'] ?? null,
            'description' => $validated['meta_description'] ?? null,
        ];
        unset($validated['meta_title'], $validated['meta_description']);

        // Ensure boolean defaults
        $validated['is_featured']    = $request->boolean('is_featured');
        $validated['allow_comments'] = $request->boolean('allow_comments', true);

        // Handle published_at:
        // datetime-local inputs send local time with no timezone info.
        // Parse explicitly so Carbon treats it as UTC (matching app default),
        // avoiding future-date mismatch that hides posts from scopePublished.
        if ($validated['status'] === 'published') {
            if (!empty($validated['published_at'])) {
                $validated['published_at'] = Carbon::parse($validated['published_at'])->utc();
            } else {
                $validated['published_at'] = now();
            }
        } else {
            $validated['published_at'] = !empty($validated['published_at'])
                ? Carbon::parse($validated['published_at'])->utc()
                : null;
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('blog', 'public');
        }

        BlogPost::create($validated);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post created.');
    }

    public function show(BlogPost $blog): View
    {
        return view('admin.blog.show', compact('blog'));
    }

    public function edit(BlogPost $blog): View
    {
        $categories = BlogCategory::orderBy('name')->get();
        return view('admin.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, BlogPost $blog): RedirectResponse
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'excerpt'          => 'nullable|string|max:500',
            'content'          => 'required|string',
            'featured_image'   => 'nullable|image|max:2048',
            'status'           => 'required|in:draft,published',
            'published_at'     => 'nullable|date',
            'is_featured'      => 'nullable|boolean',
            'allow_comments'   => 'nullable|boolean',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        // Store SEO meta as JSON object
        $validated['seo_meta'] = [
            'title'       => $validated['meta_title'] ?? null,
            'description' => $validated['meta_description'] ?? null,
        ];
        unset($validated['meta_title'], $validated['meta_description']);

        // Ensure boolean defaults
        $validated['is_featured']    = $request->boolean('is_featured');
        $validated['allow_comments'] = $request->boolean('allow_comments', true);

        // Handle published_at:
        // BUG FIX: original code would set published_at=null if admin cleared the field
        // on an already-published post, silently hiding it from the public page.
        // Now we preserve the existing published_at when no new date is given.
        if ($validated['status'] === 'published') {
            if (!empty($validated['published_at'])) {
                $validated['published_at'] = Carbon::parse($validated['published_at'])->utc();
            } else {
                // Preserve existing date; only fall back to now() if never set
                $validated['published_at'] = $blog->published_at ?? now();
            }
        } else {
            $validated['published_at'] = !empty($validated['published_at'])
                ? Carbon::parse($validated['published_at'])->utc()
                : null;
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('blog', 'public');
        }

        $blog->update($validated);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post updated.');
    }

    public function destroy(BlogPost $blog): RedirectResponse
    {
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Blog post deleted.');
    }
}
