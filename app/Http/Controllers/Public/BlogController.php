<?php
namespace App\Http\Controllers\Public;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Services\SeoService;
use Illuminate\Http\Request;

class BlogController extends Controller {
    public function __construct(private readonly SeoService $seo) {}
    public function index(Request $request) {
        $categories = BlogCategory::active()->withCount('posts')->get();
        $query = BlogPost::published()->with('author','category');
        if ($request->category) { $cat = BlogCategory::where('slug',$request->category)->firstOrFail(); $query->where('blog_category_id',$cat->id); }
        if ($request->search) { $query->where(fn($q) => $q->where('title','LIKE',"%{$request->search}%")->orWhere('excerpt','LIKE',"%{$request->search}%")); }
        if ($request->tag) { $query->whereJsonContains('tags',$request->tag); }
        $posts = $query->orderByDesc('published_at')->paginate(9)->withQueryString();
        $featuredPosts = BlogPost::published()->featured()->with('author','category')->take(3)->get();
        $seo = $this->seo->generate(['title'=>'Blog & News']);
        return view('public.blog.index', compact('categories','posts','featuredPosts','seo'));
    }
    public function show(string $slug) {
        $post = BlogPost::published()->with('author','category')->where('slug',$slug)->firstOrFail();
        $post->incrementViews();
        $related = BlogPost::published()->where('blog_category_id',$post->blog_category_id)->where('id','!=',$post->id)->take(3)->get();
        $seo = $this->seo->forBlogPost($post);
        return view('public.blog.show', compact('post','related','seo'));
    }
}
