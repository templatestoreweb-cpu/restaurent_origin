<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Chef;
use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\MenuItem;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\BlogPost;
use App\Services\SeoService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly SeoService $seo) {}

    public function index(): View
    {
        $featuredDishes   = MenuItem::with('category')
            ->available()->featured()
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        $popularDishes    = MenuItem::with('category')
            ->available()->popular()
            ->take(6)
            ->get();

        $categories       = Category::active()
            ->withCount(['menuItems' => fn($q) => $q->available()])
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        $chefs            = Chef::active()->featured()
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $testimonials     = Testimonial::active()->featured()
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $gallery          = GalleryItem::active()
            ->orderBy('sort_order')
            ->take(9)
            ->get();

        $events           = Event::upcoming()
            ->orderBy('start_date')
            ->take(3)
            ->get();

        $latestPosts      = BlogPost::published()
            ->with('author', 'category')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $seo = $this->seo->generate([
            'title'  => Setting::get('homepage_seo_title', Setting::get('restaurant_name', config('app.name'))),
            'description' => Setting::get('homepage_seo_description', ''),
            'schema' => $this->seo->restaurantSchema(),
        ]);

        return view('public.home', compact(
            'featuredDishes', 'popularDishes', 'categories',
            'chefs', 'testimonials', 'gallery', 'events',
            'latestPosts', 'seo'
        ));
    }

    public function about(): View
    {
        $chefs        = Chef::active()->orderBy('sort_order')->get();
        $testimonials = Testimonial::active()->orderBy('sort_order')->take(6)->get();
        $stats = [
            'years'      => Setting::get('about_years_experience', 15),
            'dishes'     => MenuItem::available()->count(),
            'customers'  => Setting::get('about_happy_customers', '10K+'),
            'awards'     => Setting::get('about_awards', 12),
        ];

        $seo = $this->seo->generate(['title' => 'About Us']);

        return view('public.about', compact('chefs', 'testimonials', 'stats', 'seo'));
    }

    public function contact(): View
    {
        $seo = $this->seo->generate(['title' => 'Contact Us']);

        return view('public.contact.index', compact('seo'));
    }

    public function faq(): View
    {
        $faqs = \App\Models\Faq::active()->orderBy('sort_order')->get()->groupBy('category');
        $seo  = $this->seo->generate(['title' => 'FAQ']);

        return view('public.faq', compact('faqs', 'seo'));
    }
}
