@extends('layouts.admin')
@section('title', 'Settings — '.ucfirst($group))

@section('content')
<div class="max-w-4xl">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- Sidebar Nav --}}
        <div class="admin-card p-3">
            @foreach([
                'general'     => ['icon'=>'🏠','label'=>'General'],
                'seo'         => ['icon'=>'🔍','label'=>'SEO'],
                'payments'    => ['icon'=>'💳','label'=>'Payments'],
                'orders'      => ['icon'=>'📦','label'=>'Orders'],
                'reservations'=> ['icon'=>'📅','label'=>'Reservations'],
                'email'       => ['icon'=>'📧','label'=>'Email'],
                'social'      => ['icon'=>'🌐','label'=>'Social'],
                'appearance'  => ['icon'=>'🎨','label'=>'Appearance'],
            ] as $key => $item)
            <a href="{{ route('admin.settings.index', $key) }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors
                      {{ $group === $key ? 'bg-gold-50 text-gold-700' : 'text-slate-600 hover:bg-slate-50' }}">
                <span>{{ $item['icon'] }}</span>
                <span>{{ $item['label'] }}</span>
            </a>
            @endforeach
        </div>

        {{-- Settings Form --}}
        <div class="lg:col-span-3">
            <div class="admin-card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-semibold text-slate-800">{{ ucfirst($group) }} Settings</h2>
                </div>
                <form method="POST" action="{{ route('admin.settings.update', $group) }}" enctype="multipart/form-data" class="p-6 space-y-5">
                    @csrf @method('POST')

                    @if($group === 'general')
                        @foreach([
                            ['key'=>'restaurant_name',     'label'=>'Restaurant Name',   'type'=>'text'],
                            ['key'=>'restaurant_phone',    'label'=>'Phone Number',      'type'=>'text'],
                            ['key'=>'restaurant_email',    'label'=>'Email Address',     'type'=>'email'],
                            ['key'=>'restaurant_address',  'label'=>'Street Address',    'type'=>'text'],
                            ['key'=>'restaurant_city',     'label'=>'City',              'type'=>'text'],
                            ['key'=>'restaurant_state',    'label'=>'State',             'type'=>'text'],
                            ['key'=>'restaurant_country',  'label'=>'Country',           'type'=>'text'],
                            ['key'=>'restaurant_zip',      'label'=>'ZIP Code',          'type'=>'text'],
                            ['key'=>'restaurant_cuisine',  'label'=>'Cuisine Type',      'type'=>'text'],
                            ['key'=>'restaurant_price_range','label'=>'Price Range',     'type'=>'text', 'placeholder'=>'e.g. $$$$'],
                            ['key'=>'hero_eyebrow',        'label'=>'Hero Eyebrow Text', 'type'=>'text'],
                            ['key'=>'hero_title',          'label'=>'Hero Headline',     'type'=>'textarea'],
                            ['key'=>'hero_subtitle',       'label'=>'Hero Subtitle',     'type'=>'textarea'],
                        ] as $field)
                        <div>
                            <label class="form-label-admin">{{ $field['label'] }}</label>
                            @if(($field['type']??'text') === 'textarea')
                            <textarea name="{{ $field['key'] }}" rows="3" class="form-input-admin resize-none">{{ $settings[$field['key']]?->value ?? '' }}</textarea>
                            @else
                            <input type="{{ $field['type'] }}" name="{{ $field['key'] }}" value="{{ $settings[$field['key']]?->value ?? '' }}"
                                   placeholder="{{ $field['placeholder'] ?? '' }}" class="form-input-admin">
                            @endif
                        </div>
                        @endforeach

                    @elseif($group === 'seo')
                        @foreach([
                            ['key'=>'seo_site_title',       'label'=>'Site Title',            'type'=>'text'],
                            ['key'=>'seo_meta_description', 'label'=>'Meta Description',      'type'=>'textarea'],
                            ['key'=>'seo_meta_keywords',    'label'=>'Meta Keywords',         'type'=>'text', 'placeholder'=>'comma separated'],
                            ['key'=>'homepage_seo_title',   'label'=>'Homepage SEO Title',    'type'=>'text'],
                            ['key'=>'homepage_seo_description','label'=>'Homepage SEO Desc',  'type'=>'textarea'],
                        ] as $field)
                        <div>
                            <label class="form-label-admin">{{ $field['label'] }}</label>
                            @if(($field['type']??'text') === 'textarea')
                            <textarea name="{{ $field['key'] }}" rows="3" class="form-input-admin resize-none">{{ $settings[$field['key']]?->value ?? '' }}</textarea>
                            @else
                            <input type="{{ $field['type'] }}" name="{{ $field['key'] }}" value="{{ $settings[$field['key']]?->value ?? '' }}" placeholder="{{ $field['placeholder']??'' }}" class="form-input-admin">
                            @endif
                        </div>
                        @endforeach

                    @elseif($group === 'orders')
                        @foreach([
                            ['key'=>'tax_rate',              'label'=>'Tax Rate (%)',               'type'=>'number', 'step'=>'0.01'],
                            ['key'=>'delivery_fee',          'label'=>'Delivery Fee ($)',           'type'=>'number', 'step'=>'0.01'],
                            ['key'=>'free_delivery_minimum', 'label'=>'Free Delivery Minimum ($)',  'type'=>'number', 'step'=>'0.01'],
                        ] as $field)
                        <div>
                            <label class="form-label-admin">{{ $field['label'] }}</label>
                            <input type="{{ $field['type'] }}" name="{{ $field['key'] }}" step="{{ $field['step']??'1' }}"
                                   value="{{ $settings[$field['key']]?->value ?? '' }}" class="form-input-admin">
                        </div>
                        @endforeach

                    @elseif($group === 'reservations')
                        <div>
                            <label class="form-label-admin">Require Deposit for Reservations</label>
                            <select name="reservation_deposit_required" class="form-input-admin">
                                <option value="0" {{ ($settings['reservation_deposit_required']?->value??'0')==='0'?'selected':'' }}>No</option>
                                <option value="1" {{ ($settings['reservation_deposit_required']?->value??'0')==='1'?'selected':'' }}>Yes</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label-admin">Deposit Amount ($)</label>
                            <input type="number" name="reservation_deposit_amount" step="0.01"
                                   value="{{ $settings['reservation_deposit_amount']?->value ?? '25' }}" class="form-input-admin">
                        </div>
                        <div>
                            <label class="form-label-admin">Max Table Capacity (total seats)</label>
                            <input type="number" name="max_table_capacity"
                                   value="{{ $settings['max_table_capacity']?->value ?? '100' }}" class="form-input-admin">
                        </div>

                    @elseif($group === 'social')
                        @foreach([
                            ['key'=>'social_facebook',  'label'=>'Facebook URL',  'icon'=>'fb'],
                            ['key'=>'social_instagram', 'label'=>'Instagram URL', 'icon'=>'ig'],
                            ['key'=>'social_twitter',   'label'=>'Twitter/X URL', 'icon'=>'tw'],
                            ['key'=>'social_youtube',   'label'=>'YouTube URL',   'icon'=>'yt'],
                            ['key'=>'social_tiktok',    'label'=>'TikTok URL',    'icon'=>'tt'],
                        ] as $field)
                        <div>
                            <label class="form-label-admin">{{ $field['label'] }}</label>
                            <input type="url" name="{{ $field['key'] }}" value="{{ $settings[$field['key']]?->value ?? '' }}"
                                   placeholder="https://" class="form-input-admin">
                        </div>
                        @endforeach

                    @elseif($group === 'appearance')
                        <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-sm text-amber-800">
                            <strong>Theme colors</strong> are managed via <code>tailwind.config.js</code>. Edit the <code>colors.gold</code> palette to rebrand the template.
                        </div>
                        @foreach([
                            ['key'=>'about_years',         'label'=>'Years of Experience',    'type'=>'text'],
                            ['key'=>'stat_years',          'label'=>'Years Stat (hero)',       'type'=>'text'],
                            ['key'=>'stat_dishes',         'label'=>'Dishes Stat (hero)',      'type'=>'text'],
                            ['key'=>'stat_awards',         'label'=>'Awards Stat (hero)',      'type'=>'text'],
                            ['key'=>'stat_guests',         'label'=>'Guests Stat (hero)',      'type'=>'text'],
                            ['key'=>'footer_tagline',      'label'=>'Footer Tagline',          'type'=>'textarea'],
                        ] as $field)
                        <div>
                            <label class="form-label-admin">{{ $field['label'] }}</label>
                            @if(($field['type']??'text')==='textarea')
                            <textarea name="{{ $field['key'] }}" rows="2" class="form-input-admin resize-none">{{ $settings[$field['key']]?->value ?? '' }}</textarea>
                            @else
                            <input type="text" name="{{ $field['key'] }}" value="{{ $settings[$field['key']]?->value ?? '' }}" class="form-input-admin">
                            @endif
                        </div>
                        @endforeach

                    @else
                    <div class="text-slate-500 py-8 text-center">
                        <p class="text-4xl mb-3">⚙️</p>
                        <p>Settings for <strong>{{ $group }}</strong> will be managed here.</p>
                        <p class="text-sm mt-1">Add your custom fields in the Settings controller.</p>
                    </div>
                    @endif

                    <div class="pt-4 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="btn-primary px-8 py-2.5">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
