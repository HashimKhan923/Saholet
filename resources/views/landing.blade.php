@extends('layouts.app')

@section('title', config('app.name') . ' — On-demand home services across Pakistan')

@push('jsonld')
@php
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => config('app.name'),
        'url' => url('/'),
        'image' => asset('images/Logo.png') . '?v=' . filemtime(public_path('images/Logo.png')),
        'description' => 'On-demand home services across Pakistan — AC repair, plumbing, electrical, cleaning and more. Verified professionals, instant booking, secure payments.',
        'areaServed' => ['Karachi'],
    ];
    if ($stats['rating'] > 0) {
        $orgSchema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => (string) $stats['rating'],
            'reviewCount' => (string) max($stats['bookings'], 1),
        ];
    }
@endphp
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')

{{-- ============================================================= Hero --}}
@php
    $isUrdu = app()->getLocale() === 'ur';
@endphp
<section class="relative isolate flex min-h-screen items-center overflow-hidden bg-brand-900">
    {{-- Background image --}}
    <img class="absolute inset-0 -z-10 h-full w-full object-cover object-center"
         src="/images/Hero.jpeg?v={{ filemtime(public_path('images/Hero.jpeg')) }}" alt="">
    {{-- Scrim so centered white text stays legible over the image — brand-green wash at ~70% opacity --}}
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-950/70 via-brand-900/60 to-brand-950/75"></div>
    <div class="pointer-events-none absolute -end-24 -top-24 -z-10 h-80 w-80 rounded-full bg-brand-400/20 blur-3xl"></div>

    <div class="mx-auto w-full max-w-4xl px-4 py-24 text-center sm:px-6 lg:px-8">
        {{-- 1. Logo --}}
        <!-- <img src="/images/WhiteLogo.png?v={{ filemtime(public_path('images/WhiteLogo.png')) }}" alt="{{ config('app.name') }}"
             class="animate-fade-up mx-auto h-16 w-auto sm:h-20"> -->

        {{-- 2. Title --}}
        <h1 class="animate-fade-up font-display text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl" style="--reveal-delay: 80ms">
            <span class="text-white">{{ __('messages.landing.hero_title_line1') }}</span><br class="hidden sm:block"> <span class="text-white">{{ __('messages.landing.hero_title_line2') }}</span>
        </h1>

        {{-- 3. Search bar — wider, centered --}}
        <div class="animate-fade-up mt-9 flex justify-center" style="--reveal-delay: 140ms">
            <x-service-search :index="$serviceSearchIndex" :action="route('services.index')" wrapper-class="w-full max-w-2xl" />
        </div>
    </div>
</section>

{{-- ================================================ Banner slider --}}
<!-- @if ($banners->isNotEmpty())
<section class="py-10 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl shadow-sm"
             x-data="{ active: 0 }"
             x-init="setInterval(() => { active = (active + 1) % {{ $banners->count() }} }, 5000)">
            <div class="relative aspect-[21/9] w-full bg-slate-100 dark:bg-slate-800">
                @foreach ($banners as $i => $banner)
                    @if ($banner->link_url)
                        <a href="{{ $banner->link_url }}"
                           class="absolute inset-0"
                           x-show="active === {{ $i }}"
                           x-transition:enter="transition-opacity duration-700"
                           x-transition:enter-start="opacity-0"
                           x-transition:enter-end="opacity-100"
                           x-transition:leave="transition-opacity duration-700"
                           x-transition:leave-start="opacity-100"
                           x-transition:leave-end="opacity-0"
                           x-cloak>
                            <img src="{{ $banner->image_url }}" alt="" class="h-full w-full object-cover">
                        </a>
                    @else
                        <div class="absolute inset-0"
                             x-show="active === {{ $i }}"
                             x-transition:enter="transition-opacity duration-700"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             x-transition:leave="transition-opacity duration-700"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             x-cloak>
                            <img src="{{ $banner->image_url }}" alt="" class="h-full w-full object-cover">
                        </div>
                    @endif
                @endforeach
            </div>

            @if ($banners->count() > 1)
                <div class="absolute inset-x-0 bottom-3 flex justify-center gap-1.5">
                    @foreach ($banners as $i => $banner)
                        <button type="button" @click="active = {{ $i }}"
                            class="h-1.5 rounded-full transition-all"
                            :class="active === {{ $i }} ? 'w-6 bg-white' : 'w-1.5 bg-white/60'"
                            aria-label="Show banner {{ $i + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
@endif -->

{{-- ======================================================== Services --}}
<section id="services" class="py-10 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal max-w-4xl">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-accent-600">{{ __('messages.nav.services') }}</p>
            <h2 class="mt-2 font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.landing.services_title') }}</h2>
            <p class="mt-3 text-slate-600 dark:text-slate-400">{{ __('messages.landing.services_sub') }}</p>
        </div>

        @php
            $categoryPalette = [
                'electrical' => 'bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400',
                'plumbing'   => 'bg-sky-50 text-sky-600 dark:bg-sky-950/60 dark:text-sky-400',
                'ac'         => 'bg-cyan-50 text-cyan-600 dark:bg-cyan-950/60 dark:text-cyan-400',
                'carpentry'  => 'bg-orange-50 text-orange-700 dark:bg-orange-950/60 dark:text-orange-400',
                'cleaning'   => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400',
                'painting'   => 'bg-violet-50 text-violet-600 dark:bg-violet-950/60 dark:text-violet-400',
                'appliance'  => 'bg-rose-50 text-rose-600 dark:bg-rose-950/60 dark:text-rose-400',
                'pest'       => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
                'default'    => 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400',
            ];
        @endphp
        <div class="mt-10 grid grid-cols-2 gap-5 lg:grid-cols-4">
            @forelse ($categories as $i => $category)
                @php $iconTone = $categoryPalette[$category->icon] ?? $categoryPalette['default']; @endphp
                <a href="{{ route('categories.show', $category) }}"
                   class="reveal card-lift group relative isolate block aspect-square overflow-hidden rounded-3xl border border-slate-200 bg-slate-100 shadow-sm ring-1 ring-black/5 transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-2xl hover:ring-brand-400/30 dark:border-slate-800 dark:bg-slate-800"
                   style="--reveal-delay: {{ ($i % 4) * 70 }}ms">
                    @if ($category->image_url)
                       <img src="{{ $category->image_url }}" alt="" loading="lazy"
                             class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.08]">
                        <div class="absolute inset-0 bg-gradient-to-t from-white via-white/85 via-20% to-transparent dark:from-slate-950 dark:via-slate-950/85"></div>
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-brand-50 to-white dark:from-slate-900 dark:to-slate-800"></div>
                    @endif

                    <span class="absolute right-4 top-4 z-10 flex h-8 w-8 -translate-y-1 items-center justify-center rounded-full bg-white text-brand-600 opacity-0 shadow-sm transition duration-300 group-hover:translate-y-0 group-hover:opacity-100 dark:bg-slate-900 dark:text-brand-400">
                        <svg viewBox="0 0 24 24" class="h-4 w-4 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 17 17 7M8 7h9v9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>

                    <div class="absolute inset-x-0 bottom-0 z-10 flex flex-col gap-3 p-4 sm:p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border-2 border-white shadow-sm transition-transform duration-300 ease-out group-hover:-translate-y-1 group-hover:scale-110 sm:h-11 sm:w-11 dark:border-slate-900 {{ $iconTone }}">
                            <x-service-icon :name="$category->icon" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="font-display text-base font-bold leading-tight text-slate-900 transition-colors duration-200 group-hover:text-brand-700 dark:text-white dark:group-hover:text-brand-400 sm:text-lg">{{ $category->name }}</p>
                            <p class="mt-1 line-clamp-2 text-xs leading-snug text-slate-500 dark:text-slate-400 sm:text-sm">
                                {{ $category->description ?: trans_choice('messages.landing.services_count', $category->services?->count() ?? 0, ['count' => $category->services?->count() ?? 0]) }}
                            </p>
                        </div>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-sm text-slate-500 dark:text-slate-400">{{ __('messages.landing.services_sub') }}</p>
            @endforelse
        </div>

        <div class="reveal mt-8">
            <a href="{{ route('services.index') }}" class="btn-shine group inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                {{ __('messages.landing.browse_all') }}
                <svg viewBox="0 0 24 24" class="h-4 w-4 transition-transform group-hover:translate-x-0.5 rtl:rotate-180 rtl:group-hover:-translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>

@if ($shops->isNotEmpty())
{{-- ======================================================== Shops --}}
<section class="bg-white py-8 dark:bg-slate-900 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal max-w-4xl">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-accent-600">{{ __('messages.nav.shops') }}</p>
            <h2 class="mt-2 font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.landing.shops_title') }}</h2>
            <p class="mt-3 text-slate-600 dark:text-slate-400">{{ __('messages.landing.shops_sub') }}</p>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-5 lg:grid-cols-4">
            @foreach ($shops as $i => $shop)
                <div class="reveal" style="--reveal-delay: {{ ($i % 4) * 70 }}ms">
                    <x-shop-card :provider="$shop" />
                </div>
            @endforeach
        </div>

        <div class="reveal mt-8">
            <a href="{{ route('shops.index') }}" class="btn-shine group inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                {{ __('messages.landing.browse_all_shops') }}
                <svg viewBox="0 0 24 24" class="h-4 w-4 transition-transform group-hover:translate-x-0.5 rtl:rotate-180 rtl:group-hover:-translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ============================================= Make a shop & sell --}}
<section class="bg-brand-50/60 py-10 dark:bg-slate-900/40 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            {{-- Left: content --}}
            <div class="reveal {{ $isUrdu ? 'text-right' : '' }}">
                <div class="mb-3 inline-flex items-center gap-2 {{ $isUrdu ? 'flex-row-reverse' : '' }}">
                    <span class="h-0.5 w-5 rounded bg-brand-600"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600 {{ $isUrdu ? 'font-urdu text-sm not-italic tracking-normal' : '' }}">{{ __('messages.landing.shop_join_eyebrow') }}</span>
                </div>
                <h2 class="mb-4 font-display text-3xl font-bold text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.landing.shop_join_title') }}</h2>
                <p class="mb-8 leading-relaxed text-slate-500 dark:text-slate-400 {{ $isUrdu ? 'font-urdu text-lg leading-loose' : '' }}">{{ __('messages.landing.shop_join_sub') }}</p>

                @php
                    $shopBenefits = [
                        ['icon' => 'box', 'tone' => 'green', 'title' => __('messages.landing.shop_join_b1_t'), 'desc' => __('messages.landing.shop_join_b1_d')],
                        ['icon' => 'users', 'tone' => 'red', 'title' => __('messages.landing.shop_join_b2_t'), 'desc' => __('messages.landing.shop_join_b2_d')],
                        ['icon' => 'truck', 'tone' => 'green', 'title' => __('messages.landing.shop_join_b3_t'), 'desc' => __('messages.landing.shop_join_b3_d')],
                        ['icon' => 'rupee', 'tone' => 'red', 'title' => __('messages.landing.shop_join_b4_t'), 'desc' => __('messages.landing.shop_join_b4_d')],
                    ];
                @endphp

                <div class="mb-8 grid grid-cols-2 gap-3 sm:gap-4">
                    @foreach ($shopBenefits as $b)
                        <div class="flex flex-col items-start gap-2.5 rounded-xl border border-slate-100 bg-white p-3 transition-colors hover:border-brand-400 dark:border-slate-800 dark:bg-slate-900 sm:flex-row sm:gap-3 sm:p-4 {{ $isUrdu ? 'sm:flex-row-reverse' : '' }}">
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg {{ $b['tone'] === 'green' ? 'bg-brand-50 dark:bg-brand-950/50' : 'bg-accent-50 dark:bg-accent-950/40' }}">
                                @switch($b['icon'])
                                    @case('box')
                                        <svg viewBox="0 0 24 24" class="h-4 w-4 {{ $b['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 9l1.5-5h15L21 9M3 9v10a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V9M3 9h18M9 13a3 3 0 0 0 6 0" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                    @case('users')
                                        <svg viewBox="0 0 24 24" class="h-4 w-4 {{ $b['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="9" cy="8" r="3"/><path d="M3 20c0-3 2.7-5 6-5s6 2 6 5M16 11h5M18.5 8.5v5" stroke-linecap="round"/></svg>
                                        @break
                                    @case('truck')
                                        <svg viewBox="0 0 24 24" class="h-4 w-4 {{ $b['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z" stroke-linejoin="round"/><circle cx="7" cy="18" r="1.6"/><circle cx="17.5" cy="18" r="1.6"/></svg>
                                        @break
                                    @case('rupee')
                                        <span class="text-sm font-bold leading-none {{ $b['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}">₨</span>
                                        @break
                                @endswitch
                            </span>
                            <div class="{{ $isUrdu ? 'text-right' : '' }}">
                                <p class="mb-0.5 text-xs font-semibold text-slate-900 dark:text-white {{ $isUrdu ? 'font-urdu text-sm' : '' }}">{{ $b['title'] }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 {{ $isUrdu ? 'font-urdu leading-loose' : '' }}">{{ $b['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-col items-start gap-3 sm:flex-row sm:items-center {{ $isUrdu ? 'sm:flex-row-reverse' : '' }}">
                    <a href="{{ route('register') }}" class="btn-shine inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-brand-600/20 transition hover:bg-brand-700 {{ $isUrdu ? 'font-urdu flex-row-reverse text-base' : '' }}">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 9l1.5-5h15L21 9M3 9v10a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V9M3 9h18M9 13a3 3 0 0 0 6 0" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        {{ __('messages.landing.shop_join_cta') }}
                    </a>
                    <span class="text-xs text-slate-400 {{ $isUrdu ? 'font-urdu text-sm' : '' }}">{{ __('messages.landing.shop_join_cta_sub') }}</span>
                </div>
            </div>

            {{-- Right: image --}}
            <div class="relative">
                <div class="reveal overflow-hidden rounded-3xl shadow-xl">
                    <img src="{{ asset('images/JoinBanner.jpeg') }}?v={{ filemtime(public_path('images/JoinBanner.jpeg')) }}" alt="Sahoulat shop owner listing products" class="w-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================================================= Three flows band --}}
<section class="border-t-2 border-slate-100 bg-white py-10 dark:border-slate-800 dark:bg-slate-950 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal mx-auto max-w-2xl text-center">
            <h2 class="font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.landing.flows_title') }}</h2>
            <p class="mt-3 text-slate-600 dark:text-slate-400">{{ __('messages.landing.flows_sub') }}</p>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-3 sm:mt-12 sm:gap-6 lg:grid-cols-4">
            {{-- Flow B — post a job & bid --}}
            <div class="reveal card-lift rounded-2xl sm:rounded-3xl border border-slate-200 bg-gradient-to-b from-slate-50 to-white p-4 sm:p-7 dark:border-slate-800 dark:from-slate-900/70 dark:to-slate-900">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl sm:h-12 sm:w-12 bg-slate-800 text-white shadow-md shadow-slate-800/30 dark:bg-slate-700">
                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h3 class="mt-3 font-display text-base font-bold sm:mt-5 sm:text-xl text-slate-900 dark:text-white">{{ __('messages.landing.flow_bid_title') }}</h3>
                <p class="mt-2 text-xs leading-relaxed sm:mt-2.5 sm:text-sm text-slate-600 dark:text-slate-400">{{ __('messages.landing.flow_bid_desc') }}</p>
                <a href="{{ auth()->check() && auth()->user()->isConsumer() ? route('consumer.jobs.create') : route('login', ['redirect' => route('consumer.jobs.create')]) }}" class="mt-3 inline-flex items-center gap-1.5 rounded-lg sm:mt-5 border-2 border-slate-800 px-3 py-1.5 text-xs font-semibold sm:px-4 sm:py-2 sm:text-sm text-slate-800 transition hover:bg-slate-800 hover:text-white dark:border-slate-600 dark:text-slate-200 dark:hover:bg-slate-700">
                    {{ __('messages.landing.flow_bid_cta') }} <span aria-hidden="true" class="rtl:hidden">→</span><span aria-hidden="true" class="hidden rtl:inline">←</span>
                </a>
            </div>

            {{-- Flow A — direct booking --}}
            <div class="reveal card-lift rounded-2xl sm:rounded-3xl border border-slate-200 bg-gradient-to-b from-brand-50/70 to-white p-4 sm:p-7 dark:border-slate-800 dark:from-brand-950/40 dark:to-slate-900" style="--reveal-delay: 90ms">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl sm:h-12 sm:w-12 bg-brand-600 text-white shadow-md shadow-brand-600/30">
                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4M16 3v4M4 11h16" stroke-linecap="round"/></svg>
                </span>
                <h3 class="mt-3 font-display text-base font-bold sm:mt-5 sm:text-xl text-slate-900 dark:text-white">{{ __('messages.landing.flow_direct_title') }}</h3>
                <p class="mt-2 text-xs leading-relaxed sm:mt-2.5 sm:text-sm text-slate-600 dark:text-slate-400">{{ __('messages.landing.flow_direct_desc') }}</p>
                <a href="{{ route('services.index') }}" class="mt-3 inline-flex items-center gap-1.5 rounded-lg sm:mt-5 bg-brand-600 px-3 py-1.5 text-xs font-semibold sm:px-4 sm:py-2 sm:text-sm text-white shadow-sm transition hover:bg-brand-700">
                    {{ __('messages.landing.flow_direct_cta') }} <span aria-hidden="true" class="rtl:hidden">→</span><span aria-hidden="true" class="hidden rtl:inline">←</span>
                </a>
            </div>

            {{-- Flow D — contracts (multi-service projects) --}}
            <div class="reveal card-lift rounded-2xl sm:rounded-3xl border border-slate-200 bg-gradient-to-b from-sky-50/70 to-white p-4 sm:p-7 dark:border-slate-800 dark:from-sky-950/30 dark:to-slate-900" style="--reveal-delay: 140ms">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl sm:h-12 sm:w-12 bg-sky-600 text-white shadow-md shadow-sky-600/30">
                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 4h6l4 4v12a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Z" stroke-linejoin="round"/><path d="M9 12h6M9 16h6" stroke-linecap="round"/></svg>
                </span>
                <h3 class="mt-3 font-display text-base font-bold sm:mt-5 sm:text-xl text-slate-900 dark:text-white">{{ __('messages.landing.flow_contract_title') }}</h3>
                <p class="mt-2 text-xs leading-relaxed sm:mt-2.5 sm:text-sm text-slate-600 dark:text-slate-400">{{ __('messages.landing.flow_contract_desc') }}</p>
                <a href="{{ auth()->check() && auth()->user()->isConsumer() ? route('consumer.contracts.create') : route('login', ['redirect' => route('consumer.contracts.create')]) }}" class="mt-3 inline-flex items-center gap-1.5 rounded-lg sm:mt-5 bg-sky-600 px-3 py-1.5 text-xs font-semibold sm:px-4 sm:py-2 sm:text-sm text-white shadow-sm transition hover:bg-sky-700">
                    {{ __('messages.landing.flow_contract_cta') }} <span aria-hidden="true" class="rtl:hidden">→</span><span aria-hidden="true" class="hidden rtl:inline">←</span>
                </a>
            </div>

            {{-- Flow C — emergency: the one place red owns the card --}}
            <div class="reveal card-lift rounded-2xl sm:rounded-3xl border border-accent-200 bg-gradient-to-b from-accent-50/80 to-white p-4 sm:p-7 dark:border-accent-900/60 dark:from-accent-950/40 dark:to-slate-900" style="--reveal-delay: 180ms">
                <span class="relative flex h-10 w-10 items-center justify-center rounded-2xl sm:h-12 sm:w-12 bg-accent-600 text-white shadow-md shadow-accent-600/30">
                    <span class="animate-ping-ring absolute inset-0 rounded-2xl bg-accent-500/60"></span>
                    <svg viewBox="0 0 24 24" class="relative h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8z" stroke-linejoin="round"/></svg>
                </span>
                <h3 class="mt-3 font-display text-base font-bold sm:mt-5 sm:text-xl text-slate-900 dark:text-white">{{ __('messages.landing.flow_sos_title') }}</h3>
                <p class="mt-2 text-xs leading-relaxed sm:mt-2.5 sm:text-sm text-slate-600 dark:text-slate-400">{{ __('messages.landing.flow_sos_desc') }}</p>
                <a href="{{ auth()->check() && auth()->user()->isConsumer() ? route('consumer.emergencies.create') : route('login', ['redirect' => route('consumer.emergencies.create')]) }}" class="mt-3 inline-flex items-center gap-1.5 rounded-lg sm:mt-5 bg-accent-600 px-3 py-1.5 text-xs font-semibold sm:px-4 sm:py-2 sm:text-sm text-white shadow-sm transition hover:bg-accent-700">
                    {{ __('messages.landing.flow_sos_cta') }} <span aria-hidden="true" class="rtl:hidden">→</span><span aria-hidden="true" class="hidden rtl:inline">←</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ================================================ Four milestones detail --}}
@php
    $milestones = [
        [
            'eyebrow' => __('messages.landing.flow_bid_title'),
            'title' => __('messages.landing.milestone_bid_title'),
            'desc' => __('messages.landing.milestone_bid_desc'),
            'cta_label' => __('messages.landing.flow_bid_cta'),
            'cta_href' => auth()->check() && auth()->user()->isConsumer() ? route('consumer.jobs.create') : route('login', ['redirect' => route('consumer.jobs.create')]),
            'image' => 'Job.jpeg', 'ratio' => '1536/1024',
        ],
        [
            'eyebrow' => __('messages.landing.flow_direct_title'),
            'title' => __('messages.landing.milestone_direct_title'),
            'desc' => __('messages.landing.milestone_direct_desc'),
            'cta_label' => __('messages.landing.flow_direct_cta'),
            'cta_href' => route('services.index'),
            'image' => 'Booking.jpeg', 'ratio' => '1535/901',
        ],
        [
            'eyebrow' => __('messages.landing.flow_contract_title'),
            'title' => __('messages.landing.milestone_contract_title'),
            'desc' => __('messages.landing.milestone_contract_desc'),
            'cta_label' => __('messages.landing.flow_contract_cta'),
            'cta_href' => auth()->check() && auth()->user()->isConsumer() ? route('consumer.contracts.create') : route('login', ['redirect' => route('consumer.contracts.create')]),
            'image' => 'Contract.jpeg', 'ratio' => '1536/1024',
        ],
        [
            'eyebrow' => __('messages.landing.flow_sos_title'),
            'title' => __('messages.landing.milestone_sos_title'),
            'desc' => __('messages.landing.milestone_sos_desc'),
            'cta_label' => __('messages.landing.flow_sos_cta'),
            'cta_href' => auth()->check() && auth()->user()->isConsumer() ? route('consumer.emergencies.create') : route('login', ['redirect' => route('consumer.emergencies.create')]),
            'image' => 'Emergency.jpeg', 'ratio' => '1448/1086',
        ],
    ];
@endphp
<section class="border-t-2 border-slate-100 bg-white py-10 dark:border-slate-800 dark:bg-slate-950 sm:py-24">
    <div class="mx-auto max-w-7xl space-y-10 px-4 sm:px-6 lg:space-y-24 lg:px-8">
        @foreach ($milestones as $i => $m)
            <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-14">
                {{-- Image side — alternates left/right via DOM order + lg:order. Each block
                     uses its own image's native aspect ratio so nothing crops or letterboxes. --}}
                <div class="reveal {{ $i % 2 === 1 ? 'lg:order-2' : '' }}">
                    <div class="overflow-hidden rounded-3xl shadow-xl" style="aspect-ratio: {{ $m['ratio'] }};">
                        <img src="/images/{{ $m['image'] }}?v={{ filemtime(public_path('images/' . $m['image'])) }}"
                             alt="{{ $m['title'] }}" class="h-full w-full object-cover" loading="lazy">
                    </div>
                </div>

                {{-- Text side --}}
                <div class="reveal {{ $i % 2 === 1 ? 'lg:order-1' : '' }} {{ $isUrdu ? 'text-right' : '' }}">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-accent-600">{{ $m['eyebrow'] }}</p>
                    <h3 class="mt-2 font-display text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ $m['title'] }}</h3>
                    <p class="mt-4 leading-relaxed text-slate-600 dark:text-slate-400">{{ $m['desc'] }}</p>
                    <a href="{{ $m['cta_href'] }}" class="mt-6 inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                        {{ $m['cta_label'] }} <span aria-hidden="true" class="rtl:hidden">→</span><span aria-hidden="true" class="hidden rtl:inline">←</span>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ==================================================== How it works --}}
<section id="how" class="bg-brand-50/60 md:py-16 py-8 dark:bg-slate-900/40 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal mb-12 max-w-2xl {{ $isUrdu ? 'text-right' : '' }}">
            <div class="mb-3 inline-flex items-center gap-2 {{ $isUrdu ? 'flex-row-reverse' : '' }}">
                <span class="h-0.5 w-5 rounded bg-accent-600"></span>
                <span class="text-xs font-bold uppercase tracking-widest text-accent-600 {{ $isUrdu ? 'font-urdu text-sm not-italic tracking-normal' : '' }}">{{ __('messages.landing.how_eyebrow') }}</span>
            </div>
            <h2 class="mb-3 font-display text-3xl font-bold text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.landing.how_title') }}</h2>
            <p class="max-w-xl text-slate-500 dark:text-slate-400 {{ $isUrdu ? 'font-urdu ml-auto text-lg leading-loose' : '' }}">{{ __('messages.landing.how_sub') }}</p>
        </div>

        @php
            $steps = [
                ['icon' => 'search', 'tone' => 'green', 'title' => __('messages.landing.step1_title'), 'desc' => __('messages.landing.step1_desc')],
                ['icon' => 'list',   'tone' => 'red',   'title' => __('messages.landing.step2_title'), 'desc' => __('messages.landing.step2_desc')],
                ['icon' => 'check',  'tone' => 'green', 'title' => __('messages.landing.step3_title'), 'desc' => __('messages.landing.step3_desc')],
                ['icon' => 'star',   'tone' => 'red',   'title' => __('messages.landing.step4_title'), 'desc' => __('messages.landing.step4_desc')],
            ];
        @endphp

        <div class="grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-4">
            @foreach ($steps as $i => $step)
                <div class="reveal card-lift relative rounded-2xl border border-slate-200 bg-white p-4 transition-all sm:p-6 hover:border-brand-400 hover:shadow-md dark:border-slate-800 dark:bg-slate-900" style="--reveal-delay: {{ $i * 90 }}ms">
                    <span class="absolute right-3 top-2 select-none font-display text-3xl font-bold sm:right-5 sm:top-4 sm:text-5xl leading-none text-slate-200 dark:text-slate-800">{{ sprintf('%02d', $i + 1) }}</span>

                    <span class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl sm:mb-4 sm:h-12 sm:w-12 {{ $step['tone'] === 'green' ? 'bg-brand-50 dark:bg-brand-950/50' : 'bg-accent-50 dark:bg-accent-950/40' }}">
                        @switch($step['icon'])
                            @case('search')
                                <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $step['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3" stroke-linecap="round"/></svg>
                                @break
                            @case('list')
                                <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $step['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @break
                            @case('check')
                                <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $step['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 12 5 5 9-10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @break
                            @case('star')
                                <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $step['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="currentColor"><path d="m12 2 2.9 6.3 6.9.7-5.2 4.6 1.5 6.8L12 16.9 5.9 20.4l1.5-6.8L2.2 9l6.9-.7L12 2z"/></svg>
                                @break
                        @endswitch
                    </span>

                    <h3 class="mb-2 text-sm font-semibold text-slate-900 dark:text-white {{ $isUrdu ? 'font-urdu text-right text-base' : '' }}">{{ $step['title'] }}</h3>
                    <p class="text-xs leading-relaxed text-slate-500 dark:text-slate-400 {{ $isUrdu ? 'font-urdu text-right text-sm leading-loose' : '' }}">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ── Areas we serve — full-width, own section, as it originally was ── --}}
    <div class="mt-10 border-y border-slate-100 bg-white py-6 dark:border-slate-800 dark:bg-slate-950" aria-label="{{ __('messages.landing.cities_label') }}">
        <p class="mb-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">{{ __('messages.landing.cities_label') }}</p>
        <div class="marquee-mask overflow-hidden" dir="ltr">
            <div class="animate-marquee flex w-max items-center gap-10">
                @foreach ([1, 2] as $pass)
                    @foreach ([
                        'DHA', 'DHA City', 'Bahria Town', 'Scheme 33', 'Gulistan-e-Jauhar',
                        'Gulshan-e-Iqbal', 'Bahadurabad', 'PECHS', 'North Nazimabad', 'Nazimabad', 'Clifton',
                    ] as $city)
                        <span class="inline-flex items-center gap-2 whitespace-nowrap font-display text-lg font-bold text-slate-400 dark:text-slate-700" @if($pass === 2) aria-hidden="true" @endif>
                            <svg viewBox="0 0 24 24" class="h-4 w-4 text-brand-300 dark:text-brand-800" fill="currentColor"><circle cx="12" cy="9" r="3"/><path d="M12 2c4 0 7 3 7 7 0 4.5-7 13-7 13S5 13.5 5 9c0-4 3-7 7-7z" opacity=".35"/></svg>
                            {{ $city }}
                        </span>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Platform numbers — full-width, own green band, as it originally was ── --}}
    <div class="bg-gradient-to-r from-brand-700 via-brand-600 to-brand-700 dark:from-brand-900 dark:via-brand-800 dark:to-brand-900">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-8 px-4 py-12 sm:px-6 md:grid-cols-4 lg:px-8">
            @php
                $statItems = [
                    ['value' => max($stats['pros'], 250), 'suffix' => '+', 'decimals' => 0, 'label' => __('messages.landing.stats_pros')],
                    ['value' => max($stats['bookings'], 1200), 'suffix' => '+', 'decimals' => 0, 'label' => __('messages.landing.stats_bookings')],
                    ['value' => max($stats['cities'], 10), 'suffix' => '+', 'decimals' => 0, 'label' => __('messages.landing.stats_cities')],
                    ['value' => $stats['rating'], 'suffix' => ' ★', 'decimals' => 1, 'label' => __('messages.landing.stats_rating')],
                ];
            @endphp
            @foreach ($statItems as $i => $stat)
                <div class="reveal text-center" style="--reveal-delay: {{ $i * 90 }}ms">
                    <p class="font-display text-3xl font-bold text-white sm:text-4xl"
                       data-counter="{{ $stat['value'] }}" data-counter-suffix="{{ $stat['suffix'] }}" data-counter-decimals="{{ $stat['decimals'] }}">0</p>
                    <p class="mt-1.5 text-sm font-medium text-brand-100">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 pt-8 sm:px-6 lg:px-8">
        <img src="/images/HeroBanner.jpeg?v={{ filemtime(public_path('images/HeroBanner.jpeg')) }}" alt="Sahoulat professionals at work" class="w-full rounded-2xl object-cover shadow-sm" loading="lazy">
    </div>
</section>

{{-- ======================================================== Why Sahoulat --}}
<section id="why-us" class="bg-white py-10 dark:bg-slate-950 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-start gap-14 lg:grid-cols-2">
            {{-- Left --}}
            <div class="reveal {{ $isUrdu ? 'text-right' : '' }}">
                <div class="mb-3 inline-flex items-center gap-2 {{ $isUrdu ? 'flex-row-reverse' : '' }}">
                    <span class="h-0.5 w-5 rounded bg-accent-600"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-accent-600 {{ $isUrdu ? 'font-urdu text-sm not-italic tracking-normal' : '' }}">{{ __('messages.landing.why_eyebrow') }}</span>
                </div>
                <h2 class="mb-3 font-display text-3xl font-bold text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.landing.why_title') }}</h2>
                <p class="mb-8 text-slate-500 dark:text-slate-400 {{ $isUrdu ? 'font-urdu text-lg leading-loose' : '' }}">{{ __('messages.landing.why_sub') }}</p>

                @php
                    $reasons = [
                        ['icon' => 'user', 'tone' => 'green', 'title' => __('messages.landing.why_r1_t'), 'desc' => __('messages.landing.why_r1_d')],
                        ['icon' => 'rupee', 'tone' => 'red', 'title' => __('messages.landing.why_r2_t'), 'desc' => __('messages.landing.why_r2_d')],
                        ['icon' => 'clock', 'tone' => 'green', 'title' => __('messages.landing.why_r3_t'), 'desc' => __('messages.landing.why_r3_d')],
                        ['icon' => 'shield', 'tone' => 'red', 'title' => __('messages.landing.why_r4_t'), 'desc' => __('messages.landing.why_r4_d')],
                    ];
                @endphp

                <div class="grid grid-cols-2 gap-3 sm:flex sm:flex-col sm:gap-4">
                    @foreach ($reasons as $r)
                        <div class="flex flex-col items-start gap-2.5 rounded-2xl border border-slate-100 p-3 transition-colors hover:border-brand-400 dark:border-slate-800 sm:flex-row sm:gap-4 sm:p-4 {{ $isUrdu ? 'sm:flex-row-reverse' : '' }}">
                            <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl {{ $r['tone'] === 'green' ? 'bg-brand-50 dark:bg-brand-950/50' : 'bg-accent-50 dark:bg-accent-950/40' }}">
                                @switch($r['icon'])
                                    @case('user')
                                        <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $r['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M5.5 21a6.5 6.5 0 0 1 13 0" stroke-linecap="round"/></svg>
                                        @break
                                    @case('rupee')
                                        <span class="text-base font-bold leading-none {{ $r['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}">₨</span>
                                        @break
                                    @case('clock')
                                        <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $r['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                    @case('shield')
                                        <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $r['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 3 5 6v5c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3z" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <div class="{{ $isUrdu ? 'flex-1 text-right' : '' }}">
                                <p class="mb-1 text-sm font-semibold text-slate-900 dark:text-white {{ $isUrdu ? 'font-urdu text-base' : '' }}">{{ $r['title'] }}</p>
                                <p class="text-xs leading-relaxed text-slate-500 dark:text-slate-400 {{ $isUrdu ? 'font-urdu text-sm leading-loose' : '' }}">{{ $r['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: banner image --}}
            <div class="reveal self-center overflow-hidden rounded-3xl ">
                <img src="/images/why.jpeg?v={{ filemtime(public_path('images/why.jpeg')) }}" alt="Sahoulat professional team" class="h-full w-full object-cover">
            </div>
        </div>
    </div>
</section>

{{-- ======================================================== About Sahoulat --}}
<section id="about" class="bg-brand-50/60 py-10 dark:bg-slate-900/40 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-start gap-14 lg:grid-cols-2">
            {{-- Left: banner image --}}
            <div class="reveal order-2 self-center overflow-hidden rounded-3xl lg:order-1">
                <img src="/images/Hero.jpeg?v={{ filemtime(public_path('images/Hero.jpeg')) }}" alt="The Sahoulat team" class="h-full w-full object-cover">
            </div>

            {{-- Right --}}
            <div class="reveal order-1 lg:order-2 {{ $isUrdu ? 'text-right' : '' }}">
                <div class="mb-3 inline-flex items-center gap-2 {{ $isUrdu ? 'flex-row-reverse' : '' }}">
                    <span class="h-0.5 w-5 rounded bg-accent-600"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-accent-600 {{ $isUrdu ? 'font-urdu text-sm not-italic tracking-normal' : '' }}">{{ __('messages.landing.about_eyebrow') }}</span>
                </div>
                <h2 class="mb-3 font-display text-3xl font-bold text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.landing.about_title') }}</h2>
                <p class="mb-8 text-slate-500 dark:text-slate-400 {{ $isUrdu ? 'font-urdu text-lg leading-loose' : '' }}">
                    {{ __('messages.landing.about_intro') }}
                </p>

                @php
                    $aboutPoints = [
                        ['icon' => 'user', 'tone' => 'green', 'title' => __('messages.landing.about_who_title'), 'desc' => __('messages.landing.about_who_desc')],
                        ['icon' => 'shield', 'tone' => 'red', 'title' => __('messages.landing.about_stand_title'), 'desc' => __('messages.landing.about_stand_desc')],
                        ['icon' => 'clock', 'tone' => 'green', 'title' => __('messages.landing.about_work_title'), 'desc' => __('messages.landing.about_work_desc')],
                    ];
                @endphp

                <div class="grid grid-cols-2 gap-3 sm:flex sm:flex-col sm:gap-4">
                    @foreach ($aboutPoints as $p)
                        <div class="flex flex-col items-start gap-2.5 rounded-2xl border border-slate-100 bg-white p-3 transition-colors hover:border-brand-400 dark:border-slate-800 dark:bg-slate-900 sm:flex-row sm:gap-4 sm:p-4 {{ $loop->last && $loop->count % 2 ? 'col-span-2 sm:col-span-1' : '' }} {{ $isUrdu ? 'sm:flex-row-reverse' : '' }}">
                            <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl {{ $p['tone'] === 'green' ? 'bg-brand-50 dark:bg-brand-950/50' : 'bg-accent-50 dark:bg-accent-950/40' }}">
                                @switch($p['icon'])
                                    @case('user')
                                        <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $p['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M5.5 21a6.5 6.5 0 0 1 13 0" stroke-linecap="round"/></svg>
                                        @break
                                    @case('shield')
                                        <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $p['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 3 5 6v5c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3z" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                    @case('clock')
                                        <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $p['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <div class="{{ $isUrdu ? 'flex-1 text-right' : '' }}">
                                <p class="mb-1 text-sm font-semibold text-slate-900 dark:text-white {{ $isUrdu ? 'font-urdu text-base' : '' }}">{{ $p['title'] }}</p>
                                <p class="text-xs leading-relaxed text-slate-500 dark:text-slate-400 {{ $isUrdu ? 'font-urdu text-sm leading-loose' : '' }}">{{ $p['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================== Subscription plans band --}}
<section class="border-t-2 border-slate-100 py-10 dark:border-slate-800 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <a href="{{ route('subscription-plans.index') }}" class="reveal card-lift block overflow-hidden rounded-3xl shadow-2xl shadow-brand-900/30 ring-1 ring-white/10">
            <img src="/images/MaintenanceHome.jpeg?v={{ filemtime(public_path('images/MaintenanceHome.jpeg')) }}"
                 alt="Maintenance Plan — regular maintenance today, worry-free living tomorrow" class="h-auto w-full md:h-1/3 md:object-cover" loading="lazy">
        </a>
    </div>
</section>

{{-- ==================================================== Join as Pro --}}
<section id="join" class="bg-brand-50/60 py-10 dark:bg-slate-900/40 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            {{-- Left: image --}}
            <div class="relative order-2 lg:order-1">
                <div class="reveal overflow-hidden rounded-3xl shadow-xl">
                    <img src="{{ asset('images/JoinBanner.jpeg') }}?v={{ filemtime(public_path('images/JoinBanner.jpeg')) }}" alt="Sahoulat service professional at work" class="w-full object-cover">
                </div>
            </div>

            {{-- Right: content --}}
            <div class="reveal order-1 lg:order-2 {{ $isUrdu ? 'text-right' : '' }}">
                <div class="mb-3 inline-flex items-center gap-2 {{ $isUrdu ? 'flex-row-reverse' : '' }}">
                    <span class="h-0.5 w-5 rounded bg-brand-600"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600 {{ $isUrdu ? 'font-urdu text-sm not-italic tracking-normal' : '' }}">{{ __('messages.landing.join_eyebrow') }}</span>
                </div>
                <h2 class="mb-4 font-display text-3xl font-bold text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.landing.join_title') }}</h2>
                <p class="mb-8 leading-relaxed text-slate-500 dark:text-slate-400 {{ $isUrdu ? 'font-urdu text-lg leading-loose' : '' }}">{{ __('messages.landing.join_sub') }}</p>

                @php
                    $joinBenefits = [
                        ['icon' => 'check', 'tone' => 'green', 'title' => __('messages.landing.join_b1_t'), 'desc' => __('messages.landing.join_b1_d')],
                        ['icon' => 'rupee', 'tone' => 'red', 'title' => __('messages.landing.join_b2_t'), 'desc' => __('messages.landing.join_b2_d')],
                        ['icon' => 'zap', 'tone' => 'green', 'title' => __('messages.landing.join_b3_t'), 'desc' => __('messages.landing.join_b3_d')],
                        ['icon' => 'star', 'tone' => 'red', 'title' => __('messages.landing.join_b4_t'), 'desc' => __('messages.landing.join_b4_d')],
                    ];
                @endphp

                <div class="mb-8 grid grid-cols-2 gap-3 sm:gap-4">
                    @foreach ($joinBenefits as $b)
                        <div class="flex flex-col items-start gap-2.5 rounded-xl border border-slate-100 bg-white p-3 transition-colors hover:border-brand-400 dark:border-slate-800 dark:bg-slate-900 sm:flex-row sm:gap-3 sm:p-4 {{ $isUrdu ? 'sm:flex-row-reverse' : '' }}">
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg {{ $b['tone'] === 'green' ? 'bg-brand-50 dark:bg-brand-950/50' : 'bg-accent-50 dark:bg-accent-950/40' }}">
                                @switch($b['icon'])
                                    @case('check')
                                        <svg viewBox="0 0 24 24" class="h-4 w-4 {{ $b['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                    @case('rupee')
                                        <span class="text-sm font-bold leading-none {{ $b['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}">₨</span>
                                        @break
                                    @case('zap')
                                        <svg viewBox="0 0 24 24" class="h-4 w-4 {{ $b['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="currentColor"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8z"/></svg>
                                        @break
                                    @case('star')
                                        <svg viewBox="0 0 24 24" class="h-4 w-4 {{ $b['tone'] === 'green' ? 'text-brand-600' : 'text-accent-600' }}" fill="currentColor"><path d="m12 2 2.9 6.3 6.9.7-5.2 4.6 1.5 6.8L12 16.9 5.9 20.4l1.5-6.8L2.2 9l6.9-.7L12 2z"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <div class="{{ $isUrdu ? 'text-right' : '' }}">
                                <p class="mb-0.5 text-xs font-semibold text-slate-900 dark:text-white {{ $isUrdu ? 'font-urdu text-sm' : '' }}">{{ $b['title'] }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 {{ $isUrdu ? 'font-urdu leading-loose' : '' }}">{{ $b['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-col items-start gap-3 sm:flex-row sm:items-center {{ $isUrdu ? 'sm:flex-row-reverse' : '' }}">
                    <a href="{{ route('register') }}" class="btn-shine inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-brand-600/20 transition hover:bg-brand-700 {{ $isUrdu ? 'font-urdu flex-row-reverse text-base' : '' }}">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0" stroke-linecap="round"/><path d="M19 8v6M16 11h6" stroke-linecap="round"/></svg>
                        {{ __('messages.landing.join_cta') }}
                    </a>
                    <span class="text-xs text-slate-500 dark:text-slate-400 {{ $isUrdu ? 'font-urdu text-sm' : '' }}">{{ __('messages.landing.join_cta_sub') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ==================================================== Video reviews --}}
@if ($videoReviews->isNotEmpty())
<section class="border-t-2 border-slate-100 bg-white py-10 dark:border-slate-800 dark:bg-slate-950 sm:py-24">
    <div class="mx-auto max-w-352 px-4 sm:px-6 lg:px-8">
        <div class="reveal mx-auto max-w-2xl text-center">
            <div class="mb-3 inline-flex items-center justify-center gap-2">
                <span class="h-0.5 w-5 rounded bg-brand-600"></span>
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600">{{ __('messages.landing.video_reviews_eyebrow') }}</span>
                <span class="h-0.5 w-5 rounded bg-brand-600"></span>
            </div>
            <h2 class="font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.landing.video_reviews_title') }}</h2>
            <p class="mt-3 text-slate-600 dark:text-slate-400">{{ __('messages.landing.video_reviews_sub') }}</p>
        </div>

        <div class="reveal relative mt-12" x-data="{
            videos: @js($videoReviews->map(fn ($v) => ['title' => $v->title, 'description' => $v->description, 'thumb' => $v->thumbnail_url, 'embed' => $v->embed_url])),
            playing: null,
            scrollByCard(dir) {
                const track = this.$refs.track;
                const card = track.querySelector('[data-video-card]');
                const step = card ? card.offsetWidth + 16 : track.clientWidth / 3;
                track.scrollBy({ left: dir * step, behavior: 'smooth' });
            },
        }">
            <div x-ref="track" class="flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-4 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <template x-for="(video, index) in videos" :key="index">
                    <div data-video-card class="w-full shrink-0 snap-start sm:w-[calc(33.333%-11px)]">
                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md transition-shadow hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                            <div class="relative aspect-75/88 bg-slate-900">
                                <template x-if="playing !== index">
                                    <button type="button" @click="playing = index" class="group absolute inset-0 h-full w-full" :aria-label="`Play ${video.title}`">
                                        <img :src="video.thumb" :alt="video.title" class="h-full w-full object-cover opacity-90">
                                        <span class="absolute inset-0 flex items-center justify-center">
                                            <span class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-white shadow-lg transition group-hover:scale-105 sm:h-24 sm:w-24">
                                                <svg viewBox="0 0 24 24" class="block h-12 w-12 text-brand-600 sm:h-14 sm:w-14" fill="currentColor"><path d="M7 5v14l12-7z"/></svg>
                                            </span>
                                        </span>
                                    </button>
                                </template>
                                <template x-if="playing === index">
                                    <iframe :src="video.embed" class="h-full w-full" allow="accelerated-video; autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
                                </template>
                            </div>
                            <div class="p-4">
                                <p class="font-display text-sm font-bold text-slate-900 dark:text-white" x-text="video.title"></p>
                                <p x-show="video.description" class="mt-1 text-xs text-slate-500 dark:text-slate-400 line-clamp-1" x-text="video.description"></p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <template x-if="videos.length > 1">
                <div class="mt-6 flex items-center justify-center gap-3">
                    <button type="button" @click="scrollByCard(-1)" aria-label="Previous videos"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-brand-400 hover:text-brand-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                        <svg viewBox="0 0 24 24" class="h-5 w-5 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button type="button" @click="scrollByCard(1)" aria-label="Next videos"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-brand-400 hover:text-brand-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                        <svg viewBox="0 0 24 24" class="h-5 w-5 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>
            </template>
        </div>
    </div>
</section>
@endif

{{-- ==================================================== Brands --}}
@if ($brands->isNotEmpty())
@php
    // One marquee "pass" must be wider than the screen for the loop to look seamless,
    // so a short brand list is repeated until a pass holds at least 8 logos.
    $brandPass = collect(range(1, max(1, (int) ceil(8 / $brands->count()))))->flatMap(fn () => $brands);
@endphp
<section class="border-t-2 border-slate-100 bg-white py-10 dark:border-slate-800 dark:bg-slate-950 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal mx-auto max-w-2xl text-center">
            <div class="mb-3 inline-flex items-center justify-center gap-2">
                <span class="h-0.5 w-5 rounded bg-brand-600"></span>
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600">{{ __('messages.landing.brands_eyebrow') }}</span>
                <span class="h-0.5 w-5 rounded bg-brand-600"></span>
            </div>
            <h2 class="font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.landing.brands_title') }}</h2>
            <p class="mt-3 text-slate-600 dark:text-slate-400">{{ __('messages.landing.brands_sub') }}</p>
        </div>

        <div class="marquee-mask reveal mt-10 overflow-hidden" dir="ltr">
            <div class="animate-marquee flex w-max items-center gap-6 py-2">
                @foreach ([1, 2] as $pass)
                    @foreach ($brandPass as $brand)
                        <span class="flex h-28 w-56 shrink-0 items-center justify-center rounded-2xl bg-white p-1" @if ($pass === 2) aria-hidden="true" @endif>
                            <img src="{{ $brand->logo_url }}" alt="{{ $pass === 1 ? $brand->name : '' }}" title="{{ $brand->name }}" loading="lazy" class="h-full w-full object-contain">
                        </span>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- ======================================================= Careers band --}}
<section class="border-t-2 border-slate-100 py-10 dark:border-slate-800 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <a href="{{ route('careers.index') }}" class="reveal card-lift block overflow-hidden rounded-3xl shadow-2xl shadow-brand-900/20">
            <img src="/images/CareerHome.jpeg?v={{ filemtime(public_path('images/CareerHome.jpeg')) }}"
                 alt="We're Hiring — build your career, build the future" class="h-auto w-full md:h-100 md:object-cover" loading="lazy">
        </a>
    </div>
</section>

{{-- ============================================================ FAQ --}}
<section id="faq" class="bg-brand-50/60 py-10 dark:bg-slate-900/40 sm:py-24">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="reveal mb-12 text-center">
            <div class="mb-3 inline-flex items-center justify-center gap-2">
                <span class="h-0.5 w-5 rounded bg-accent-600"></span>
                <span class="text-xs font-bold uppercase tracking-widest text-accent-600">{{ __('messages.landing.faq_eyebrow') }}</span>
                <span class="h-0.5 w-5 rounded bg-accent-600"></span>
            </div>
            <h2 class="font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.landing.faq_title') }}</h2>
        </div>

        <div class="space-y-3" x-data="{ open: {{ $faqs->first()?->id ?? 1 }} }">
            @foreach ($faqs as $i => $faq)
                <div class="reveal overflow-hidden rounded-2xl border transition-colors dark:bg-slate-900" style="--reveal-delay: {{ $i * 70 }}ms"
                     :class="open === {{ $faq->id }} ? 'border-brand-400 bg-brand-50/70 dark:border-brand-700' : 'border-slate-200 bg-white hover:border-brand-300 dark:border-slate-800'">
                    <button type="button" @click="open = open === {{ $faq->id }} ? 0 : {{ $faq->id }}"
                            class="flex w-full items-center justify-between gap-4 px-6 py-5 text-start"
                            :aria-expanded="open === {{ $faq->id }} ? 'true' : 'false'">
                        <span class="text-sm font-semibold leading-snug text-slate-900 dark:text-white {{ $isUrdu ? 'font-urdu text-base' : '' }}">{{ $faq->question() }}</span>
                        <span class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full transition-colors"
                              :class="open === {{ $faq->id }} ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'">
                            <svg viewBox="0 0 24 24" class="h-3 w-3 transition-transform duration-300" :class="open === {{ $faq->id }} ? 'rotate-45' : ''" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14" stroke-linecap="round"/></svg>
                        </span>
                    </button>
                    <div x-show="open === {{ $faq->id }}" x-cloak
                         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                        <p class="px-6 pb-5 text-sm leading-relaxed text-slate-600 dark:text-slate-400 {{ $isUrdu ? 'font-urdu text-base leading-loose' : '' }}">{{ $faq->answer() }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ====================================================== Final CTAs --}}
<section class="md:pb-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-5">
            {{-- Consumer CTA --}}
            <div class="reveal relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 via-brand-600 to-brand-800 p-10 lg:col-span-3">
                <span aria-hidden="true" class="urdu-watermark absolute -bottom-8 end-4 text-[7rem] text-white/[0.06]">سہولت</span>
                <div class="animate-blob absolute -top-16 -end-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
                <h2 class="relative font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">{{ __('messages.landing.cta_title') }}</h2>
                <p class="relative mt-3 max-w-md text-brand-100">{{ __('messages.landing.cta_sub') }}</p>
                <a href="{{ auth()->check() ? route(auth()->user()->dashboardRoute()) : route('register') }}"
                   class="btn-shine relative mt-7 inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-brand-700 shadow-lg transition hover:bg-brand-50">
                    {{ __('messages.landing.cta_btn') }}
                    <svg viewBox="0 0 24 24" class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>

            {{-- Provider recruitment CTA --}}
            <div class="reveal relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-10 lg:col-span-2 dark:border-slate-800 dark:bg-slate-900" style="--reveal-delay: 120ms">
                <div class="absolute -bottom-12 -end-12 h-44 w-44 rounded-full bg-accent-100/60 blur-2xl dark:bg-accent-500/10"></div>
                <h3 class="relative font-display text-2xl font-bold tracking-tight text-slate-900 dark:text-white">{{ __('messages.landing.cta_pro_title') }}</h3>
                <p class="relative mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ __('messages.landing.cta_pro_sub') }}</p>
                <a href="{{ route('register') }}" class="relative mt-7 inline-flex items-center gap-2 rounded-xl border-2 border-brand-600 px-6 py-3 text-sm font-bold text-brand-700 transition hover:bg-brand-600 hover:text-white dark:text-brand-400 dark:hover:text-white">
                    {{ __('messages.landing.cta_pro_btn') }}
                </a>
            </div>
        </div>
          <div class="mx-auto max-w-7xl mt-5 ">
            <img
            src="/images/AppBanner.jpeg?v={{ filemtime(public_path('images/AppBanner.jpeg')) }}"
            alt="Sahoulat Banner"
            class="w-full object-cover rounded-2xl"
                >
        </div>

        

    </div>
</section>

{{-- ===================================================== Contact form --}}
<section id="contact" class="border-t-2 border-slate-100 bg-white py-10 dark:border-slate-800 dark:bg-slate-950 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal mx-auto max-w-2xl text-center {{ $isUrdu ? 'font-urdu' : '' }}">
            <h2 class="font-display text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">{{ __('messages.contact.title') }}</h2>
            <p class="mt-3 text-slate-600 dark:text-slate-400 {{ $isUrdu ? 'text-lg' : '' }}">{{ __('messages.contact.subtitle') }}</p>
        </div>

        <div class="reveal mt-10 grid gap-8 lg:grid-cols-5" style="--reveal-delay: 80ms">
            <div class="lg:col-span-3">
                <form method="POST" action="{{ route('contact.store') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900">
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="home_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 {{ $isUrdu ? 'font-urdu' : '' }}">{{ __('messages.contact.name') }}</label>
                            <input id="home_name" name="name" type="text" value="{{ old('name') }}" required
                                @error('name') aria-invalid="true" @enderror
                                class="mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-2 dark:bg-slate-950 dark:text-white
                                    @error('name') border-red-400 focus:border-red-500 focus:ring-red-200 dark:border-red-500 @else border-slate-300 focus:border-brand-500 focus:ring-brand-200 dark:border-slate-700 @enderror">
                            <x-field-error name="name" />
                        </div>

                        <div>
                            <label for="home_email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 {{ $isUrdu ? 'font-urdu' : '' }}">{{ __('messages.contact.email') }}</label>
                            <input id="home_email" name="email" type="email" value="{{ old('email') }}" required
                                @error('email') aria-invalid="true" @enderror
                                class="mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-2 dark:bg-slate-950 dark:text-white
                                    @error('email') border-red-400 focus:border-red-500 focus:ring-red-200 dark:border-red-500 @else border-slate-300 focus:border-brand-500 focus:ring-brand-200 dark:border-slate-700 @enderror">
                            <x-field-error name="email" />
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="home_phone" class="block text-sm font-medium text-slate-700 dark:text-slate-300 {{ $isUrdu ? 'font-urdu' : '' }}">{{ __('messages.contact.phone_optional') }}</label>
                            <input id="home_phone" name="phone" type="text" inputmode="numeric" value="{{ old('phone') }}"
                                data-mask="phone-pk" maxlength="12" placeholder="0300-1234567"
                                @error('phone') aria-invalid="true" @enderror
                                class="mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-2 dark:bg-slate-950 dark:text-white
                                    @error('phone') border-red-400 focus:border-red-500 focus:ring-red-200 dark:border-red-500 @else border-slate-300 focus:border-brand-500 focus:ring-brand-200 dark:border-slate-700 @enderror">
                            <x-field-error name="phone" />
                        </div>

                        <div>
                            <label for="home_subject" class="block text-sm font-medium text-slate-700 dark:text-slate-300 {{ $isUrdu ? 'font-urdu' : '' }}">{{ __('messages.contact.subject_optional') }}</label>
                            <input id="home_subject" name="subject" type="text" value="{{ old('subject') }}"
                                @error('subject') aria-invalid="true" @enderror
                                class="mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-2 dark:bg-slate-950 dark:text-white
                                    @error('subject') border-red-400 focus:border-red-500 focus:ring-red-200 dark:border-red-500 @else border-slate-300 focus:border-brand-500 focus:ring-brand-200 dark:border-slate-700 @enderror">
                            <x-field-error name="subject" />
                        </div>
                    </div>

                    <div>
                        <label for="home_message" class="block text-sm font-medium text-slate-700 dark:text-slate-300 {{ $isUrdu ? 'font-urdu' : '' }}">{{ __('messages.contact.message') }}</label>
                        <textarea id="home_message" name="message" rows="5" required
                            @error('message') aria-invalid="true" @enderror
                            class="mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-2 dark:bg-slate-950 dark:text-white
                                @error('message') border-red-400 focus:border-red-500 focus:ring-red-200 dark:border-red-500 @else border-slate-300 focus:border-brand-500 focus:ring-brand-200 dark:border-slate-700 @enderror">{{ old('message') }}</textarea>
                        <x-field-error name="message" />
                    </div>

                    <button type="submit" class="btn-shine w-full rounded-xl bg-brand-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 sm:w-auto {{ $isUrdu ? 'font-urdu' : '' }}">
                        {{ __('messages.contact.send') }}
                    </button>
                </form>
            </div>

            <aside class="lg:col-span-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white {{ $isUrdu ? 'font-urdu' : '' }}">{{ __('messages.contact.direct_title') }}</h3>
                    <div class="mt-4 space-y-4 text-sm">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-950/50 dark:text-brand-400">
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 6 10 7L22 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <p class="text-xs text-slate-400 {{ $isUrdu ? 'font-urdu' : '' }}">{{ __('messages.contact.direct_email') }}</p>
                                <a href="mailto:info@sahoulat.com" class="font-medium text-slate-800 transition hover:text-brand-700 dark:text-slate-200 dark:hover:text-brand-400">info@sahoulat.com</a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-950/50 dark:text-brand-400">
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <p class="text-xs text-slate-400 {{ $isUrdu ? 'font-urdu' : '' }}">{{ __('messages.contact.direct_phone') }}</p>
                                <a href="https://wa.me/923313578446" class="font-medium text-slate-800 transition hover:text-brand-700 dark:text-slate-200 dark:hover:text-brand-400">+92 331 3578446</a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-950/50 dark:text-brand-400">
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="11" r="3"/><path d="M12 2c4 0 7 3 7 7 0 4.5-7 13-7 13S5 13.5 5 9c0-4 3-7 7-7z" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <p class="text-xs text-slate-400 {{ $isUrdu ? 'font-urdu' : '' }}">{{ __('messages.contact.direct_address') }}</p>
                                <a href="https://www.google.com/maps/place/Sahoulat/@25.0297021,67.3047431,1010m" class="font-medium text-slate-800 transition hover:text-brand-700 dark:text-slate-200 dark:hover:text-brand-400">Bahria Town Karachi, Pakistan</a>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        <div class="mt-14 py-5">
            <x-google-map
                :heading="__('messages.contact.map_heading')"
                :subheading="__('messages.contact.map_subheading')"
            />
        </div>
    </div>
</section>

@endsection