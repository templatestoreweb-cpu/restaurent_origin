<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $query = MenuItem::with('category')->latest();

        if ($request->search)   { $query->where('name', 'LIKE', "%{$request->search}%"); }
        if ($request->category) { $query->where('category_id', $request->category); }
        if ($request->status === 'active')   { $query->where('is_available', true); }
        if ($request->status === 'inactive') { $query->where('is_available', false); }
        if ($request->featured) { $query->where('is_featured', true); }

        $items      = $query->paginate(20)->withQueryString();
        $categories = Category::active()->get();

        return view('admin.menu.index', compact('items', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::active()->orderBy('sort_order')->get();
        return view('admin.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:200',
            'category_id'      => 'required|integer|exists:categories,id',
            'short_description'=> 'nullable|string|max:300',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'sale_price'       => 'nullable|numeric|min:0|lt:price',
            'image'            => 'nullable|image|max:5120',
            'is_featured'      => 'boolean',
            'is_available'     => 'boolean',
            'is_vegetarian'    => 'boolean',
            'is_vegan'         => 'boolean',
            'is_gluten_free'   => 'boolean',
            'is_spicy'         => 'boolean',
            'is_new'           => 'boolean',
            'is_popular'       => 'boolean',
            'preparation_time' => 'nullable|string|max:50',
            'serving_size'     => 'nullable|string|max:100',
            'availability'     => 'nullable|in:all_day,breakfast,lunch,dinner,brunch',
            'allergens'        => 'nullable|array',
            'sort_order'       => 'nullable|integer',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menu-items', 'public');
        }

        $item = MenuItem::create($data);

        // Handle variants
        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['name']) && isset($variant['price'])) {
                    $item->variants()->create($variant);
                }
            }
        }

        // Handle add-ons
        if ($request->has('addons')) {
            foreach ($request->addons as $addon) {
                if (!empty($addon['name'])) {
                    $item->addons()->create($addon);
                }
            }
        }

        return redirect()->route('admin.menu.index')->with('success', 'Menu item created successfully!');
    }

    public function edit(MenuItem $menuItem): View
    {
        $categories = Category::active()->orderBy('sort_order')->get();
        $menuItem->load('variants', 'addons');
        return view('admin.menu.edit', compact('menuItem', 'categories'));
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:200',
            'category_id'      => 'required|integer|exists:categories,id',
            'short_description'=> 'nullable|string|max:300',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'sale_price'       => 'nullable|numeric|min:0',
            'image'            => 'nullable|image|max:5120',
            'is_featured'      => 'boolean',
            'is_available'     => 'boolean',
            'is_vegetarian'    => 'boolean',
            'is_vegan'         => 'boolean',
            'is_gluten_free'   => 'boolean',
            'is_spicy'         => 'boolean',
            'is_new'           => 'boolean',
            'is_popular'       => 'boolean',
            'preparation_time' => 'nullable|string|max:50',
            'serving_size'     => 'nullable|string|max:100',
            'availability'     => 'nullable|in:all_day,breakfast,lunch,dinner,brunch',
            'allergens'        => 'nullable|array',
            'sort_order'       => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            if ($menuItem->image) Storage::disk('public')->delete($menuItem->image);
            $data['image'] = $request->file('image')->store('menu-items', 'public');
        }

        // Booleans not in request = false
        foreach (['is_featured','is_available','is_vegetarian','is_vegan','is_gluten_free','is_spicy','is_new','is_popular'] as $bool) {
            $data[$bool] = $request->boolean($bool);
        }

        $menuItem->update($data);

        return redirect()->route('admin.menu.index')->with('success', 'Menu item updated successfully!');
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();
        return back()->with('success', 'Menu item deleted.');
    }

    public function toggleAvailability(MenuItem $menuItem)
    {
        $menuItem->update(['is_available' => ! $menuItem->is_available]);
        return response()->json(['success' => true, 'is_available' => $menuItem->is_available]);
    }

    // Categories CRUD
    public function categories(): View
    {
        $categories = Category::withCount('allMenuItems')->orderBy('sort_order')->get();
        return view('admin.menu.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'description'=> 'nullable|string',
            'image'      => 'nullable|image|max:3072',
            'icon'       => 'nullable|string|max:100',
            'is_active'  => 'boolean',
            'show_on_nav'=> 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);
        return back()->with('success', 'Category created!');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'description'=> 'nullable|string',
            'image'      => 'nullable|image|max:3072',
            'icon'       => 'nullable|string|max:100',
            'is_active'  => 'boolean',
            'show_on_nav'=> 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            if ($category->image) Storage::disk('public')->delete($category->image);
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $data['is_active']   = $request->boolean('is_active');
        $data['show_on_nav'] = $request->boolean('show_on_nav');

        $category->update($data);
        return back()->with('success', 'Category updated!');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->allMenuItems()->count() > 0) {
            return back()->with('error', 'Cannot delete category with menu items. Move items first.');
        }
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
