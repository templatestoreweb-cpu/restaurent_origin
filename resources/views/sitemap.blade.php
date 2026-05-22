<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">

    {{-- Static Pages --}}
    @foreach([
        ['url' => route('home'),              'priority' => '1.0',  'freq' => 'daily'],
        ['url' => route('menu.index'),         'priority' => '0.9',  'freq' => 'daily'],
        ['url' => route('reservation.index'),  'priority' => '0.9',  'freq' => 'weekly'],
        ['url' => route('about'),              'priority' => '0.7',  'freq' => 'monthly'],
        ['url' => route('gallery.index'),      'priority' => '0.6',  'freq' => 'weekly'],
        ['url' => route('events.index'),       'priority' => '0.7',  'freq' => 'weekly'],
        ['url' => route('blog.index'),         'priority' => '0.8',  'freq' => 'daily'],
        ['url' => route('contact.index'),      'priority' => '0.5',  'freq' => 'monthly'],
        ['url' => route('faq'),                'priority' => '0.5',  'freq' => 'monthly'],
    ] as $page)
    <url>
        <loc>{{ $page['url'] }}</loc>
        <changefreq>{{ $page['freq'] }}</changefreq>
        <priority>{{ $page['priority'] }}</priority>
        <lastmod>{{ now()->toAtomString() }}</lastmod>
    </url>
    @endforeach

    {{-- Menu Items --}}
    @foreach(\App\Models\MenuItem::available()->get() as $item)
    <url>
        <loc>{{ route('menu.show', $item->slug) }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
        <lastmod>{{ $item->updated_at->toAtomString() }}</lastmod>
    </url>
    @endforeach

    {{-- Blog Posts --}}
    @foreach(\App\Models\BlogPost::published()->get() as $post)
    <url>
        <loc>{{ route('blog.show', $post->slug) }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
        <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
    </url>
    @endforeach

    {{-- Events --}}
    @foreach(\App\Models\Event::upcoming()->get() as $event)
    <url>
        <loc>{{ route('events.show', $event->slug) }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
        <lastmod>{{ $event->updated_at->toAtomString() }}</lastmod>
    </url>
    @endforeach

</urlset>
