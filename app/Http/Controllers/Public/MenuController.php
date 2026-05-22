<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(private readonly SeoService $seo) {}

    public function index(Request $request): View
    {
        $categories = Category::active()->withCount(['menuItems' => fn($q) => $q->available()])->orderBy('sort_order')->get();
        $query      = MenuItem::with('category')->available();

        if ($request->category) {
            $cat   = Category::where('slug', $request->category)->firstOrFail();
            $query->where('category_id', $cat->id);
        }
        if ($request->search)      { $query->search($request->search); }
        if ($request->filter === 'vegetarian')  { $query->vegetarian(); }
        if ($request->filter === 'vegan')       { $query->where('is_vegan', true); }
        if ($request->filter === 'gluten_free') { $query->where('is_gluten_free', true); }
        if ($request->filter === 'featured')    { $query->featured(); }
        if ($request->sort === 'price_asc')     { $query->orderBy('price'); }
        elseif ($request->sort === 'price_desc'){ $query->orderByDesc('price'); }
        elseif ($request->sort === 'popular')   { $query->orderByDesc('total_orders'); }
        elseif ($request->sort === 'rating')    { $query->orderByDesc('average_rating'); }
        else                                    { $query->orderBy('sort_order'); }

        $items = $query->paginate(12)->withQueryString();
        $seo   = $this->seo->generate(['title' => 'Our Menu']);

        return view('public.menu.index', compact('categories', 'items', 'seo'));
    }

    public function show(string $slug): View
    {
        $item    = MenuItem::with(['category', 'variants', 'addons', 'reviews.user'])
                           ->where('slug', $slug)->firstOrFail();

        // Sort approved reviews A-Z by reviewer name (done in PHP to avoid join/scope conflicts)
        $item->setRelation(
            'reviews',
            $item->reviews->sortBy(fn($r) => strtolower($r->user->name ?? ''))->values()
        );
        $related = MenuItem::where('category_id', $item->category_id)->where('id', '!=', $item->id)->available()->take(4)->get();
        $seo     = $this->seo->forMenuItem($item);

        return view('public.menu.show', compact('item', 'related', 'seo'));
    }
}
