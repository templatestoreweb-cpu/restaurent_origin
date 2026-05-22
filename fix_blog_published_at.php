<?php
/**
 * One-time fix script — run once from your project root:
 *   php fix_blog_published_at.php
 *
 * What it does:
 *   Finds any published blog posts whose published_at is in the future
 *   (caused by the timezone bug that stored local time as UTC), and
 *   resets their published_at to NOW so they appear on the public blog page.
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\BlogPost;
use Carbon\Carbon;

$fixed = 0;
$posts = BlogPost::where('status', 'published')
    ->where('published_at', '>', Carbon::now())
    ->get();

foreach ($posts as $post) {
    echo "Fixing post ID {$post->id}: \"{$post->title}\" (published_at was {$post->published_at})\n";
    $post->published_at = Carbon::now();
    $post->save();
    $fixed++;
}

echo "\nDone. Fixed {$fixed} post(s).\n";
