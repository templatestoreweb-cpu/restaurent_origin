<?php
namespace App\Http\Controllers\Public;
use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Services\SeoService;

class GalleryController extends Controller {
    public function __construct(private readonly SeoService $seo) {}
    public function index() {
        $items = GalleryItem::active()->orderBy('sort_order')->get()->groupBy('category');
        $seo = $this->seo->generate(['title'=>'Gallery']);
        return view('public.gallery.index', compact('items','seo'));
    }
}
