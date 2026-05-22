<?php

if (! function_exists('money')) {
    function money(float $amount, string $currency = 'USD'): string
    {
        $symbol = match (strtoupper($currency)) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            default => $currency . ' ',
        };
        return $symbol . number_format($amount, 2);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, $default = null): mixed
    {
        return \App\Models\Setting::get($key, $default);
    }
}

if (! function_exists('truncate')) {
    function truncate(string $text, int $length = 150, string $suffix = '…'): string
    {
        if (mb_strlen($text) <= $length) return $text;
        return mb_substr($text, 0, $length) . $suffix;
    }
}

if (! function_exists('star_rating_html')) {
    function star_rating_html(float $rating, bool $showNumber = true): string
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $class = $rating >= $i ? 'text-yellow-400' : ($rating >= $i - 0.5 ? 'text-yellow-300' : 'text-gray-200');
            $stars .= '<svg class="w-4 h-4 ' . $class . '" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
        }
        $html = '<div class="flex gap-0.5">' . $stars . '</div>';
        if ($showNumber) {
            $html .= '<span class="text-sm font-semibold ml-1">' . number_format($rating, 1) . '</span>';
        }
        return $html;
    }
}

if (! function_exists('format_phone')) {
    function format_phone(string $phone): string
    {
        $clean = preg_replace('/\D/', '', $phone);
        if (strlen($clean) === 10) {
            return '(' . substr($clean, 0, 3) . ') ' . substr($clean, 3, 3) . '-' . substr($clean, 6);
        }
        return $phone;
    }
}

if (! function_exists('is_restaurant_open')) {
    function is_restaurant_open(?int $branchId = null): bool
    {
        $branch = $branchId
            ? \App\Models\Branch::find($branchId)
            : \App\Models\Branch::where('is_main', true)->first();

        return $branch?->is_open_now ?? false;
    }
}
