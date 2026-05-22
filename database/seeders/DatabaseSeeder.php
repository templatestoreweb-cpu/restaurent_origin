<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Chef;
use App\Models\Coupon;
use App\Models\Event;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\MenuItem;
use App\Models\MenuItemAddon;
use App\Models\MenuItemVariant;
use App\Models\OpeningHour;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Roles & Permissions ───────────────────────────
        $roles = ['super-admin', 'admin', 'manager', 'staff', 'customer'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // ── Admin User ────────────────────────────────────
        $admin = User::firstOrCreate(['email' => 'admin@restaurant.com'], [
            'name'     => 'Super Admin',
            'password' => Hash::make('password'),
            'status'   => 'active',
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('super-admin');

        // Demo manager
        $manager = User::firstOrCreate(['email' => 'manager@restaurant.com'], [
            'name'     => 'Restaurant Manager',
            'password' => Hash::make('password'),
            'status'   => 'active',
            'email_verified_at' => now(),
        ]);
        $manager->assignRole('manager');

        // Demo customer
        $customer = User::firstOrCreate(['email' => 'john@example.com'], [
            'name'     => 'John Smith',
            'password' => Hash::make('password'),
            'status'   => 'active',
            'email_verified_at' => now(),
        ]);
        $customer->assignRole('customer');

        // ── Settings ──────────────────────────────────────
        $settings = [
            ['key'=>'restaurant_name',       'value'=>'Le Gourmet',                      'group'=>'general'],
            ['key'=>'restaurant_phone',      'value'=>'+1 (212) 555-0198',               'group'=>'general'],
            ['key'=>'restaurant_email',      'value'=>'hello@legourmet.com',             'group'=>'general'],
            ['key'=>'restaurant_address',    'value'=>'123 Fifth Avenue, New York, NY 10001', 'group'=>'general'],
            ['key'=>'restaurant_city',       'value'=>'New York',                         'group'=>'general'],
            ['key'=>'restaurant_state',      'value'=>'NY',                               'group'=>'general'],
            ['key'=>'restaurant_country',    'value'=>'US',                               'group'=>'general'],
            ['key'=>'restaurant_zip',        'value'=>'10001',                            'group'=>'general'],
            ['key'=>'restaurant_cuisine',    'value'=>'Contemporary American',            'group'=>'general'],
            ['key'=>'restaurant_price_range','value'=>'$$$$',                             'group'=>'general'],
            ['key'=>'tax_rate',              'value'=>'8.5',                              'group'=>'orders'],
            ['key'=>'delivery_fee',          'value'=>'4.99',                             'group'=>'orders'],
            ['key'=>'free_delivery_minimum', 'value'=>'50',                               'group'=>'orders'],
            ['key'=>'reservation_deposit_required', 'value'=>'0',                         'group'=>'reservations'],
            ['key'=>'reservation_deposit_amount',   'value'=>'25',                        'group'=>'reservations'],
            ['key'=>'max_table_capacity',    'value'=>'100',                              'group'=>'reservations'],
            ['key'=>'seo_site_title',        'value'=>'Le Gourmet — Fine Dining NYC',     'group'=>'seo'],
            ['key'=>'seo_meta_description',  'value'=>'Experience contemporary American cuisine at its finest. Award-winning chefs, seasonal ingredients, and an atmosphere of elegant sophistication in the heart of New York City.', 'group'=>'seo'],
            ['key'=>'hero_title',            'value'=>"Where Every\nMeal Tells\na Story",  'group'=>'general'],
            ['key'=>'hero_eyebrow',          'value'=>'Fine Dining Experience',            'group'=>'general'],
            ['key'=>'hero_subtitle',         'value'=>'Savor the finest ingredients crafted by award-winning chefs in an atmosphere of timeless elegance.', 'group'=>'general'],
            ['key'=>'about_years',           'value'=>'15',                               'group'=>'general'],
            ['key'=>'stat_years',            'value'=>'15+',                              'group'=>'general'],
            ['key'=>'stat_dishes',           'value'=>'200+',                             'group'=>'general'],
            ['key'=>'stat_awards',           'value'=>'12',                               'group'=>'general'],
            ['key'=>'stat_guests',           'value'=>'50K+',                             'group'=>'general'],
            ['key'=>'social_facebook',       'value'=>'https://facebook.com',             'group'=>'social'],
            ['key'=>'social_instagram',      'value'=>'https://instagram.com',            'group'=>'social'],
            ['key'=>'social_twitter',        'value'=>'https://twitter.com',              'group'=>'social'],
        ];
        foreach ($settings as $s) {
            Setting::firstOrCreate(['key' => $s['key']], $s);
        }

        // ── Branch ────────────────────────────────────────
        $branch = Branch::firstOrCreate(['slug' => 'fifth-avenue'], [
            'name'        => 'Fifth Avenue',
            'description' => 'Our flagship location in the heart of Midtown Manhattan.',
            'phone'       => '+1 (212) 555-0198',
            'email'       => 'fifthave@legourmet.com',
            'address'     => '123 Fifth Avenue',
            'city'        => 'New York',
            'state'       => 'NY',
            'country'     => 'US',
            'zip_code'    => '10001',
            'latitude'    => 40.7580,
            'longitude'   => -73.9855,
            'is_main'     => true,
            'is_active'   => true,
        ]);

        $days = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
        foreach ($days as $i => $day) {
            OpeningHour::firstOrCreate(['branch_id' => $branch->id, 'day' => $day], [
                'is_closed'  => false,
                'open_time'  => '11:00:00',
                'close_time' => in_array($day, ['friday','saturday']) ? '23:30:00' : ($day === 'sunday' ? '22:00:00' : '22:30:00'),
            ]);
        }

        // ── Menu Categories ───────────────────────────────
        $categories = [
            ['name'=>'Starters',       'icon'=>'🥗', 'sort'=>1, 'show_on_nav'=>true],
            ['name'=>'Soups & Salads', 'icon'=>'🥣', 'sort'=>2, 'show_on_nav'=>true],
            ['name'=>'Main Courses',   'icon'=>'🍽️', 'sort'=>3, 'show_on_nav'=>true],
            ['name'=>'Seafood',        'icon'=>'🦞', 'sort'=>4, 'show_on_nav'=>true],
            ['name'=>'Pasta & Risotto','icon'=>'🍝', 'sort'=>5, 'show_on_nav'=>false],
            ['name'=>'Grills',         'icon'=>'🥩', 'sort'=>6, 'show_on_nav'=>false],
            ['name'=>'Desserts',       'icon'=>'🍮', 'sort'=>7, 'show_on_nav'=>true],
            ['name'=>'Beverages',      'icon'=>'🍷', 'sort'=>8, 'show_on_nav'=>true],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[$cat['name']] = Category::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($cat['name'])], [
                'name'        => $cat['name'],
                'icon'        => $cat['icon'],
                'is_active'   => true,
                'show_on_nav' => $cat['show_on_nav'],
                'sort_order'  => $cat['sort'],
            ]);
        }

        // ── Menu Items ────────────────────────────────────
        $menuItems = [
            // Starters
            ['name'=>'Seared Scallops',         'cat'=>'Starters',       'price'=>24,   'sale_price'=>null, 'featured'=>true,  'popular'=>true,  'new'=>false, 'veg'=>false, 'desc'=>'Pan-seared scallops with cauliflower purée, crispy capers and brown butter.'],
            ['name'=>'Foie Gras Torchon',        'cat'=>'Starters',       'price'=>32,   'sale_price'=>null, 'featured'=>true,  'popular'=>false, 'new'=>false, 'veg'=>false, 'desc'=>'Silky foie gras with brioche toast, fig compote and Sauternes gel.'],
            ['name'=>'Burrata & Heirloom Tomato','cat'=>'Starters',       'price'=>18,   'sale_price'=>15,   'featured'=>false, 'popular'=>true,  'new'=>false, 'veg'=>true,  'desc'=>'Creamy burrata, heirloom tomatoes, basil oil and aged balsamic.'],
            ['name'=>'Tuna Tartare',             'cat'=>'Starters',       'price'=>26,   'sale_price'=>null, 'featured'=>true,  'popular'=>false, 'new'=>true,  'veg'=>false, 'desc'=>'Yellowfin tuna, avocado, cucumber, sesame oil and tobiko caviar.'],
            // Soups & Salads
            ['name'=>'French Onion Soup',        'cat'=>'Soups & Salads', 'price'=>16,   'sale_price'=>null, 'featured'=>false, 'popular'=>true,  'new'=>false, 'veg'=>true,  'desc'=>'Classic French onion soup with Comté crouton and caramelized onions.'],
            ['name'=>'Caesar Salad',             'cat'=>'Soups & Salads', 'price'=>17,   'sale_price'=>null, 'featured'=>false, 'popular'=>true,  'new'=>false, 'veg'=>true,  'desc'=>'Romaine, house-made Caesar dressing, shaved Parmesan and house croutons.'],
            // Main Courses
            ['name'=>'Beef Tenderloin',          'cat'=>'Main Courses',   'price'=>68,   'sale_price'=>null, 'featured'=>true,  'popular'=>true,  'new'=>false, 'veg'=>false, 'desc'=>'8oz beef tenderloin, roasted bone marrow, truffle jus and seasonal vegetables.'],
            ['name'=>'Duck Confit',              'cat'=>'Main Courses',   'price'=>48,   'sale_price'=>null, 'featured'=>true,  'popular'=>false, 'new'=>false, 'veg'=>false, 'desc'=>'Slow-cooked duck leg, cherry gastrique, pommes sarladaises and haricots verts.'],
            ['name'=>'Lamb Rack',                'cat'=>'Main Courses',   'price'=>56,   'sale_price'=>null, 'featured'=>true,  'popular'=>false, 'new'=>false, 'veg'=>false, 'desc'=>'Herb-crusted rack of lamb with rosemary jus, potato gratin and ratatouille.'],
            ['name'=>'Wild Mushroom Risotto',    'cat'=>'Main Courses',   'price'=>36,   'sale_price'=>null, 'featured'=>false, 'popular'=>true,  'new'=>false, 'veg'=>true,  'desc'=>'Arborio rice, wild mushrooms, truffle oil, Parmesan and fresh thyme.'],
            // Seafood
            ['name'=>'Lobster Thermidor',        'cat'=>'Seafood',        'price'=>78,   'sale_price'=>null, 'featured'=>true,  'popular'=>true,  'new'=>false, 'veg'=>false, 'desc'=>'Atlantic lobster in classic thermidor sauce with gruyère, served with saffron rice.'],
            ['name'=>'Grilled Sea Bass',         'cat'=>'Seafood',        'price'=>52,   'sale_price'=>null, 'featured'=>true,  'popular'=>false, 'new'=>true,  'veg'=>false, 'desc'=>'Chilean sea bass, lemon beurre blanc, asparagus and fingerling potatoes.'],
            // Desserts
            ['name'=>'Chocolate Fondant',        'cat'=>'Desserts',       'price'=>16,   'sale_price'=>null, 'featured'=>true,  'popular'=>true,  'new'=>false, 'veg'=>true,  'desc'=>'Warm Valrhona chocolate lava cake with vanilla bean ice cream and raspberry coulis.'],
            ['name'=>'Crème Brûlée',             'cat'=>'Desserts',       'price'=>14,   'sale_price'=>null, 'featured'=>false, 'popular'=>true,  'new'=>false, 'veg'=>true,  'desc'=>'Classic vanilla custard with caramelized sugar crust and seasonal berries.'],
            ['name'=>'Tarte Tatin',              'cat'=>'Desserts',       'price'=>15,   'sale_price'=>null, 'featured'=>false, 'popular'=>false, 'new'=>false, 'veg'=>true,  'desc'=>'Upside-down caramelized apple tart with Calvados crème fraîche.'],
            // Beverages
            ['name'=>'Château Margaux 2018',     'cat'=>'Beverages',      'price'=>320,  'sale_price'=>null, 'featured'=>false, 'popular'=>false, 'new'=>false, 'veg'=>true,  'desc'=>'Premier Grand Cru Classé from Bordeaux. Full-bodied with notes of cassis and cedar.'],
            ['name'=>'Signature Cocktail',       'cat'=>'Beverages',      'price'=>24,   'sale_price'=>null, 'featured'=>false, 'popular'=>true,  'new'=>true,  'veg'=>true,  'desc'=>'House-infused gin, elderflower liqueur, fresh cucumber and tonic water.'],
        ];

        foreach ($menuItems as $i => $data) {
            $item = MenuItem::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($data['name'])], [
                'category_id'       => $catModels[$data['cat']]->id,
                'name'              => $data['name'],
                'short_description' => $data['desc'],
                'price'             => $data['price'],
                'sale_price'        => $data['sale_price'],
                'is_featured'       => $data['featured'],
                'is_popular'        => $data['popular'],
                'is_new'            => $data['new'],
                'is_vegetarian'     => $data['veg'],
                'is_available'      => true,
                'preparation_time'  => rand(20, 45) . '-' . (rand(20, 45) + 10) . ' min',
                'sort_order'        => $i,
                'image'             => 'https://images.unsplash.com/photo-' . ['1414235077428-338989a2e8c0','1540189549336-e6e99eb4b896','1567620905732-2d1ec7ab7445','1565299624946-b28f40a0ae38','1546069901-ba9599a7e63c','1551218808-d2b5a9b2b2b2','1604329760661-99b0a37b5f09','1519864d87eee','1559847372-788a6e28c2b1','1536489885935-5d5a81bfcb04','1565958011703-44f9829ba187','1571167566000-3f15c2b9c0e1','1549388604-817d15aa0110','1488477181-6e9f4b5b3b3b','1502741338772-89b88b729f18'][$i % 15] . '?auto=format&fit=crop&w=800',
            ]);

            // Add variants for mains
            if (in_array($data['cat'], ['Main Courses','Seafood','Grills'])) {
                MenuItemVariant::firstOrCreate(
                    ['menu_item_id' => $item->id, 'name' => 'Regular'],
                    ['price' => $data['price'], 'is_default' => true, 'is_available' => true]
                );
                MenuItemVariant::firstOrCreate(
                    ['menu_item_id' => $item->id, 'name' => 'Large'],
                    ['price' => $data['price'] * 1.3, 'is_default' => false, 'is_available' => true]
                );
            }
        }

        // ── Chefs ─────────────────────────────────────────
        $chefs = [
            ['name'=>'Alexandre Dubois', 'title'=>'Executive Chef',  'specialty'=>'French Cuisine',      'years'=>20, 'featured'=>true],
            ['name'=>'Sofia Marchetti',  'title'=>'Pastry Chef',     'specialty'=>'Fine Patisserie',     'years'=>12, 'featured'=>true],
            ['name'=>'James Chen',       'title'=>'Sous Chef',       'specialty'=>'Asian Fusion',        'years'=>8,  'featured'=>true],
            ['name'=>'Maria Rodriguez',  'title'=>'Head Sommelier',  'specialty'=>'Wine & Pairings',     'years'=>15, 'featured'=>true],
        ];
        foreach ($chefs as $i => $chef) {
            Chef::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($chef['name'])], [
                'name'             => $chef['name'],
                'title'            => $chef['title'],
                'specialty'        => $chef['specialty'],
                'experience_years' => $chef['years'],
                'is_featured'      => $chef['featured'],
                'is_active'        => true,
                'sort_order'       => $i,
                'bio'              => "With over {$chef['years']} years of culinary experience at Michelin-starred restaurants across Europe and New York, {$chef['name']} brings passion, creativity and technical excellence to every dish.",
                'image'            => 'https://images.unsplash.com/photo-' . ['1577219491135-ce391730fb2c','1580489944761-15a19d654956','1570295999919-56ceb5ecca61','1594824476967-48c8b964273f'][$i] . '?auto=format&fit=crop&w=400',
            ]);
        }

        // ── Testimonials ──────────────────────────────────
        $testimonials = [
            ['name'=>'Michael & Sarah Johnson', 'title'=>'Anniversary Dinner', 'rating'=>5, 'content'=>'An absolutely magical evening. The tasting menu was extraordinary — each course told its own story. The service was impeccable and the atmosphere was perfect for our anniversary. We\'ll be back for every special occasion.'],
            ['name'=>'James Whitfield',          'title'=>'Business Client',    'rating'=>5, 'content'=>'Took important clients here and couldn\'t be happier. The private dining room was elegant, the food exceptional and the staff perfectly professional. It sealed the deal!'],
            ['name'=>'Emma Thornton',            'title'=>'Food Blogger',       'rating'=>5, 'content'=>'As someone who reviews restaurants professionally, I can say Le Gourmet sets the standard. The sourcing, execution and presentation are all flawless. The chocolate fondant alone is worth the visit.'],
            ['name'=>'Robert & Patricia Lee',    'title'=>'Regular Guests',     'rating'=>5, 'content'=>'We\'ve been coming here every month for three years. The consistency is what sets Le Gourmet apart — every visit feels like the first time. Chef Dubois truly cares about every guest\'s experience.'],
            ['name'=>'Dr. Amanda Chen',          'title'=>'Verified Guest',     'rating'=>5, 'content'=>'The tasting menu with wine pairings is a true culinary journey. Maria\'s sommelier suggestions were spot-on and took each course to another level. Exceptional in every way.'],
            ['name'=>'David & Claire Williams',  'title'=>'Birthday Celebration','rating'=>5,'content'=>'They made our special day truly unforgettable. The personalized menu, the surprise dessert with candles and the warm, attentive staff made it magical. Thank you for the memories.'],
        ];
        foreach ($testimonials as $i => $t) {
            Testimonial::firstOrCreate(['customer_name' => $t['name']], [
                'customer_title'  => $t['title'],
                'content'         => $t['content'],
                'rating'          => $t['rating'],
                'is_featured'     => true,
                'is_active'       => true,
                'sort_order'      => $i,
            ]);
        }

        // ── Gallery ───────────────────────────────────────
        $galleryImages = [
            ['cat'=>'food',     'url'=>'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800', 'title'=>'Seared Scallops'],
            ['cat'=>'food',     'url'=>'https://images.unsplash.com/photo-1540189549336-e6e99eb4b896?auto=format&fit=crop&w=800', 'title'=>'Chef\'s Tasting Plate'],
            ['cat'=>'ambiance', 'url'=>'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800', 'title'=>'Main Dining Room'],
            ['cat'=>'ambiance', 'url'=>'https://images.unsplash.com/photo-1424847651672-bf20a4b0982b?auto=format&fit=crop&w=800', 'title'=>'Evening Ambiance'],
            ['cat'=>'food',     'url'=>'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=800', 'title'=>'Lobster Thermidor'],
            ['cat'=>'team',     'url'=>'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=800', 'title'=>'Our Team'],
            ['cat'=>'ambiance', 'url'=>'https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=800', 'title'=>'Private Dining'],
            ['cat'=>'food',     'url'=>'https://images.unsplash.com/photo-1549388604-817d15aa0110?auto=format&fit=crop&w=800', 'title'=>'Chocolate Fondant'],
            ['cat'=>'events',   'url'=>'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=800', 'title'=>'Wine Evening'],
        ];
        foreach ($galleryImages as $i => $img) {
            GalleryItem::create([
                'title'      => $img['title'],
                'image'      => $img['url'],
                'category'   => $img['cat'],
                'is_featured'=> $i < 3,
                'is_active'  => true,
                'sort_order' => $i,
            ]);
        }

        // ── Events ────────────────────────────────────────
        $events = [
            ['title'=>'Bordeaux Wine Tasting Evening',     'price'=>95,  'cap'=>30, 'days'=>14],
            ['title'=>'Chef\'s Table: Farm to Fork',       'price'=>185, 'cap'=>12, 'days'=>21],
            ['title'=>'Valentine\'s Day Special Menu',     'price'=>0,   'cap'=>80, 'days'=>30],
            ['title'=>'Sunday Jazz Brunch',                'price'=>65,  'cap'=>50, 'days'=>7],
        ];
        foreach ($events as $i => $ev) {
            Event::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($ev['title'])], [
                'title'             => $ev['title'],
                'short_description' => 'An exclusive culinary experience curated by our award-winning team.',
                'description'       => '<p>Join us for this exclusive event featuring the finest ingredients and exceptional hospitality. Seats are strictly limited to ensure an intimate experience.</p>',
                'price'             => $ev['price'],
                'capacity'          => $ev['cap'],
                'available_seats'   => $ev['cap'],
                'branch_id'         => $branch->id,
                'start_date'        => now()->addDays($ev['days']),
                'status'            => 'upcoming',
                'is_featured'       => $i < 2,
                'image'             => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=800',
            ]);
        }

        // ── Coupons ───────────────────────────────────────
        Coupon::firstOrCreate(['code' => 'WELCOME15'], [
            'name'          => 'Welcome Discount',
            'description'   => '15% off your first order',
            'type'          => 'percentage',
            'value'         => 15,
            'minimum_order' => 30,
            'usage_limit'   => 500,
            'is_active'     => true,
            'expires_at'    => now()->addMonths(6),
        ]);
        Coupon::firstOrCreate(['code' => 'SAVE10'], [
            'name'          => '$10 Off',
            'description'   => '$10 off orders over $60',
            'type'          => 'fixed',
            'value'         => 10,
            'minimum_order' => 60,
            'is_active'     => true,
            'expires_at'    => now()->addMonths(3),
        ]);

        // ── FAQs ──────────────────────────────────────────
        $faqs = [
            ['q'=>'Do you accept walk-ins?',             'a'=>'Yes, we do accept walk-ins based on availability. However, we strongly recommend reservations, especially for weekends and special occasions.', 'cat'=>'Reservations'],
            ['q'=>'What is your cancellation policy?',   'a'=>'We ask for at least 24 hours notice for cancellations. Late cancellations or no-shows may incur a fee.', 'cat'=>'Reservations'],
            ['q'=>'Do you cater to dietary requirements?','a'=>'Absolutely. Please inform us of any allergies or dietary requirements when booking. Our kitchen team will do everything possible to accommodate you.', 'cat'=>'Menu'],
            ['q'=>'Is there a dress code?',              'a'=>'We maintain a smart casual dress code. Jacket required for gentlemen in our main dining room on weekends.', 'cat'=>'General'],
            ['q'=>'Do you offer private dining?',        'a'=>'Yes, our private dining room accommodates up to 20 guests and is ideal for business dinners, celebrations and special events. Contact us for details.', 'cat'=>'General'],
            ['q'=>'What payment methods do you accept?', 'a'=>'We accept all major credit cards (Visa, Mastercard, Amex), Apple Pay, Google Pay, and cash.', 'cat'=>'Payments'],
            ['q'=>'Can you accommodate large groups?',   'a'=>'Yes, for groups of 8 or more, please contact us directly to discuss menu options and reservations.', 'cat'=>'Reservations'],
            ['q'=>'Is parking available?',               'a'=>'Street parking is available nearby. We also recommend nearby parking garages on 5th Ave. Valet parking is available on Friday and Saturday evenings.', 'cat'=>'General'],
        ];
        foreach ($faqs as $i => $faq) {
            Faq::firstOrCreate(['question' => $faq['q']], [
                'answer'     => $faq['a'],
                'category'   => $faq['cat'],
                'is_active'  => true,
                'sort_order' => $i,
            ]);
        }

        // ── Blog ──────────────────────────────────────────
        $blogCat = BlogCategory::firstOrCreate(['slug'=>'culinary-stories'], ['name'=>'Culinary Stories','is_active'=>true]);
        $blogCat2 = BlogCategory::firstOrCreate(['slug'=>'wine-pairings'], ['name'=>'Wine & Pairings','is_active'=>true]);

        $posts = [
            ['title'=>'The Art of the Perfect Tasting Menu', 'cat_id'=>$blogCat->id],
            ['title'=>'Sourcing Our Seasonal Ingredients',   'cat_id'=>$blogCat->id],
            ['title'=>'Burgundy vs Bordeaux: A Sommelier\'s Guide', 'cat_id'=>$blogCat2->id],
        ];
        foreach ($posts as $i => $post) {
            BlogPost::firstOrCreate(['slug'=>\Illuminate\Support\Str::slug($post['title'])], [
                'blog_category_id'  => $post['cat_id'],
                'author_id'         => $admin->id,
                'title'             => $post['title'],
                'excerpt'           => 'An exploration of culinary excellence and the stories behind our kitchen.',
                'content'           => '<p>At Le Gourmet, every dish is a journey. Our chefs source only the finest seasonal ingredients from trusted local farms and international purveyors, crafting menus that evolve with the seasons and reflect the very best of contemporary American cuisine.</p><p>The process begins weeks in advance, with our culinary team visiting farmers markets, meeting with suppliers, and tasting hundreds of ingredients to find the exceptional few that make it onto our plates.</p>',
                'status'            => 'published',
                'published_at'      => now()->subDays($i * 7),
                'is_featured'       => $i === 0,
                'tags'              => ['fine dining', 'culinary arts'],
                'image'             => 'https://images.unsplash.com/photo-' . ['1414235077428-338989a2e8c0','1540189549336-e6e99eb4b896','1516594798947-e65505dbb29d'][$i] . '?auto=format&fit=crop&w=800',
            ]);
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('👤 Admin: admin@restaurant.com / password');
        $this->command->info('👤 Manager: manager@restaurant.com / password');
        $this->command->info('👤 Customer: john@example.com / password');
    }
}
