<?php

namespace App\Services;

use App\Models\Setting;

class SeoService
{
    private array $defaults;

    public function __construct()
    {
        $this->defaults = [
            'title'       => Setting::get('seo_site_title', config('app.name')),
            'description' => Setting::get('seo_meta_description', config('app.meta_description', '')),
            'keywords'    => Setting::get('seo_meta_keywords', ''),
            'image'       => Setting::get('seo_og_image', asset('images/og-default.jpg')),
            'url'         => url()->current(),
            'type'        => 'website',
        ];
    }

    public function generate(array $overrides = []): array
    {
        $meta = array_merge($this->defaults, $overrides);

        // Build full title
        if (isset($overrides['title']) && ! str_contains($overrides['title'], config('app.name'))) {
            $meta['full_title'] = $overrides['title'] . ' | ' . $this->defaults['title'];
        } else {
            $meta['full_title'] = $meta['title'];
        }

        return $meta;
    }

    public function forMenuItem(\App\Models\MenuItem $item): array
    {
        $seoMeta = $item->seo_meta ?? [];

        return $this->generate([
            'title'       => $seoMeta['title'] ?? $item->name,
            'description' => $seoMeta['description'] ?? $item->short_description,
            'keywords'    => $seoMeta['keywords'] ?? '',
            'image'       => $item->image_url,
            'type'        => 'product',
            'schema'      => $this->menuItemSchema($item),
        ]);
    }

    public function forBlogPost(\App\Models\BlogPost $post): array
    {
        $seoMeta = $post->seo_meta ?? [];

        return $this->generate([
            'title'       => $seoMeta['title'] ?? $post->title,
            'description' => $seoMeta['description'] ?? $post->excerpt,
            'image'       => $post->image_url,
            'type'        => 'article',
            'published_at'=> $post->published_at?->toIso8601String(),
            'author'      => $post->author?->name,
            'schema'      => $this->blogPostSchema($post),
        ]);
    }

    public function restaurantSchema(): array
    {
        return [
            '@context'    => 'https://schema.org',
            '@type'       => 'Restaurant',
            'name'        => Setting::get('restaurant_name', config('app.name')),
            'description' => Setting::get('seo_meta_description', ''),
            'url'         => config('app.url'),
            'telephone'   => Setting::get('restaurant_phone', ''),
            'email'       => Setting::get('restaurant_email', ''),
            'address'     => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => Setting::get('restaurant_address', ''),
                'addressLocality' => Setting::get('restaurant_city', ''),
                'addressRegion'   => Setting::get('restaurant_state', ''),
                'postalCode'      => Setting::get('restaurant_zip', ''),
                'addressCountry'  => Setting::get('restaurant_country', 'US'),
            ],
            'servesCuisine'     => Setting::get('restaurant_cuisine', 'International'),
            'priceRange'        => Setting::get('restaurant_price_range', '$$$'),
            'acceptsReservations' => 'True',
            'image'             => Setting::get('seo_og_image', ''),
        ];
    }

    private function menuItemSchema(\App\Models\MenuItem $item): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type'    => 'MenuItem',
            'name'     => $item->name,
            'description' => $item->short_description,
            'offers'   => [
                '@type'         => 'Offer',
                'price'         => $item->effective_price,
                'priceCurrency' => 'USD',
            ],
        ];
    }

    private function blogPostSchema(\App\Models\BlogPost $post): array
    {
        return [
            '@context'    => 'https://schema.org',
            '@type'       => 'BlogPosting',
            'headline'    => $post->title,
            'description' => $post->excerpt,
            'image'       => $post->image_url,
            'author'      => ['@type' => 'Person', 'name' => $post->author?->name],
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified'  => $post->updated_at->toIso8601String(),
        ];
    }
}
