@extends('layouts.front')

@section('title', 'အစားအသောက်များ | မင်းဧရာ')

@section('meta_description', 'မင်းဧရာ၏ မြန်မာ့ရိုးရာဟင်းလျာများ၊ အစားအသောက်ဈေးနှုန်းများနှင့် အရသာဖော်ပြချက်များကို ကြည့်ရှုရန်။')

@section('content')

{{-- ==========================================
     MENU HERO DESIGN
========================================== --}}
<style>
    .foodmenu-hero.foodmenu-hero--with-image {
        background-color: #47232B;
        background-image:
            linear-gradient(
                90deg,
                rgba(49, 13, 20, 1) 0%,
                rgba(65, 20, 29, .98) 24%,
                rgba(71, 35, 43, .85) 43%,
                rgba(71, 35, 43, .35) 68%,
                rgba(71, 35, 43, .05) 100%
            ),
            var(--foodmenu-hero-image);
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center center;
        min-height: 510px;
        display: flex;
        align-items: center;
        padding: 80px 0;
    }

    .foodmenu-hero--with-image > .container {
        position: relative;
        z-index: 1;
        width: 100%;
    }

    .foodmenu-hero--with-image .foodmenu-hero-content {
        max-width: 600px;
    }

    .foodmenu-hero--with-image .foodmenu-hero-title {
        color: #FFFFFF;
    }

    .foodmenu-hero--with-image .foodmenu-eyebrow {
        color: #D8B978;
    }

    .foodmenu-hero--with-image .foodmenu-hero-description {
        color: #F7EDE9;
        max-width: 530px;
    }

    @media (max-width: 767.98px) {
        .foodmenu-hero.foodmenu-hero--with-image {
            min-height: 430px;
            padding: 65px 0;
            background-position: 64% center;
            background-image:
                linear-gradient(
                    90deg,
                    rgba(49, 13, 20, .98) 0%,
                    rgba(59, 20, 29, .94) 45%,
                    rgba(71, 35, 43, .77) 100%
                ),
                var(--foodmenu-hero-image);
        }

        .foodmenu-hero--with-image .foodmenu-hero-content {
            max-width: 100%;
        }
    }
</style>


@php
    // Read menu categories and visible dishes from MySQL
    $categories = \App\Models\MenuCategory::query()
        ->with(['items' => function ($query) {
            $query->where('is_active', true)
                  ->orderBy('sort_order')
                  ->orderBy('id');
        }])
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    $menuCategories = [];
    $menuItems = [];

    foreach ($categories as $category) {

        if ($category->items->isEmpty()) {
            continue;
        }

        $menuCategories[] = [
            'id' => $category->slug,
            'name' => $category->name,
            'items' => $category->items->all(),
        ];

        foreach ($category->items as $item) {

            $imagePath = $item->image_path;

            $menuItems[] = [
                'name' => $item->name,
                'en' => $item->english_name,
                'price' => $item->price,
                'description' => $item->description ?? '',
                'category_id' => $category->slug,
                'category_name' => $category->name,
                'image' => $imagePath,
                'has_image' => $imagePath !== null
                    && is_file(public_path($imagePath)),
                'featured' => (bool) $item->is_featured,
            ];
        }
    }
@endphp



<div class="foodmenu-page">

    <!-- =====================================
         SECTION 1 - HERO
    ====================================== -->

    <section
        class="foodmenu-hero foodmenu-hero--with-image"
        style="--foodmenu-hero-image: url('{{ asset('assets/images/menu/menu-hero.png') }}');"
    >

        <div class="container">

            <div class="foodmenu-hero-content">

                <span class="foodmenu-eyebrow">
                    MIN AYEYAR · OUR MENU
                </span>

                <h1 class="foodmenu-hero-title">
                    မြန်မာ့ရိုးရာအရသာများ
                    <br>
                    ခေတ်မီတင်ဆက်မှုဖြင့်
                </h1>

                <div class="foodmenu-gold-line"></div>

                <p class="foodmenu-hero-description">
                    မြန်မာ့ရိုးရာအစားအစာများ၏
                    ထူးခြားသောအရသာကို
                    မင်းဧရာ၏ ခမ်းနားသပ်ရပ်သော
                    စားသောက်မှုအတွေ့အကြုံနှင့်အတူ
                    ခံစားကြည့်ပါ။
                </p>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 2 - INTRO
    ====================================== -->

    <section class="foodmenu-intro">

        <div class="container text-center">

            <span class="foodmenu-eyebrow">
                EXPLORE OUR SELECTION
            </span>

            <h2 class="foodmenu-section-title">
                မင်းဧရာ၏ အစားအသောက်များ
            </h2>

            <div class="foodmenu-gold-line mx-auto"></div>

            <p class="foodmenu-intro-description">
                သင်နှစ်သက်ရာ အစားအသောက်အမျိုးအစားကို
                ရွေးချယ်ပြီး ဟင်းလျာများကို ကြည့်ရှုနိုင်ပါသည်။
            </p>

        </div>

    </section>


    <!-- =====================================
         SECTION 3 - CATEGORY FILTER
    ====================================== -->

    <section class="foodmenu-category-section">

        <div class="container">

            <div class="foodmenu-category-bar"
                 role="group"
                 aria-label="အစားအသောက်အမျိုးအစားများ">

                <button
                    type="button"
                    class="foodmenu-filter-btn active"
                    data-filter="all"
                    aria-controls="foodmenu-grid"
                    aria-pressed="true">

                    အားလုံး

                    <span class="foodmenu-filter-count">
                        {{ count($menuItems) }}
                    </span>

                </button>

                @foreach ($menuCategories as $category)

                    <button
                        type="button"
                        class="foodmenu-filter-btn"
                        data-filter="{{ $category['id'] }}"
                        aria-controls="foodmenu-grid"
                        aria-pressed="false">

                        {{ $category['name'] }}

                        <span class="foodmenu-filter-count">
                            {{ count($category['items']) }}
                        </span>

                    </button>

                @endforeach

            </div>

            <p
                class="foodmenu-result-count"
                id="foodmenu-result-count"
                aria-live="polite">

                ဟင်းလျာ {{ count($menuItems) }} မျိုးကို ပြသထားပါသည်။

            </p>

        </div>

    </section>


    <!-- =====================================
         SECTION 4 - FOOD CARDS
    ====================================== -->

    <section class="foodmenu-grid-section">

        <div class="container">

            <div class="row g-4" id="foodmenu-grid">

                @foreach ($menuItems as $item)

                    <div
                        class="col-12 col-sm-6 col-lg-4 foodmenu-grid-item"
                        data-category="{{ $item['category_id'] }}">

                        <article class="foodmenu-card">

                            <!-- FOOD IMAGE -->
                            <div class="foodmenu-card-media">

                                @if ($item['has_image'])

                                    <img
                                        src="{{ asset($item['image']) }}"
                                        alt="{{ $item['name'] }}"
                                        class="foodmenu-card-image"
                                        loading="lazy"
                                        decoding="async">

                                @else

                                    <div class="foodmenu-placeholder">

                                        <i class="fa-solid fa-utensils"
                                           aria-hidden="true"></i>

                                        <span>MIN AYEYAR</span>

                                    </div>

                                @endif

                                @if ($item['featured'])

                                    <span class="foodmenu-featured-badge">
                                        SIGNATURE DISH
                                    </span>

                                @endif

                            </div>


                            <!-- FOOD INFORMATION -->
                            <div class="foodmenu-card-body">

                                <span class="foodmenu-card-category">
                                    {{ $item['category_name'] }}
                                </span>

                                <h3 class="foodmenu-card-title">
                                    {{ $item['name'] }}
                                </h3>

                                <span class="foodmenu-card-en">
                                    {{ $item['en'] }}
                                </span>

                                <p class="foodmenu-card-description">
                                    {{ $item['description'] }}
                                </p>


                                <!-- PRICE -->
                                <div class="foodmenu-card-price">

                                    <span class="foodmenu-price-label">
                                        ဈေးနှုန်း
                                    </span>

                                    <strong class="foodmenu-price-value">
                                        {{ number_format($item['price']) }}
                                        <small>MMK</small>
                                    </strong>

                                </div>

                            </div>

                        </article>

                    </div>

                @endforeach

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 5 - MENU INFORMATION
    ====================================== -->

    <section class="foodmenu-note-section">

        <div class="container">

            <div class="foodmenu-note-box">

                <i class="fa-solid fa-circle-info"
                   aria-hidden="true"></i>

                <div>

                    <h3>စားသောက်မှုဆိုင်ရာ အချက်အလက်</h3>

                    <p>
                        ဟင်းလျာများတွင် ပါဝင်သော
                        အစားအစာပစ္စည်းများ၊
                        အစပ်အဆင့်နှင့် ဓာတ်မတည့်နိုင်သော
                        ပါဝင်ပစ္စည်းများအကြောင်းကို
                        ဝန်ထမ်းများထံ မေးမြန်းနိုင်ပါသည်။
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 6 - RESERVATION CTA
    ====================================== -->

    <section class="foodmenu-cta-section">

        <div class="container">

            <div class="foodmenu-cta-box text-center">

                <span class="foodmenu-eyebrow">
                    EXPERIENCE MIN AYEYAR
                </span>

                <h2 class="foodmenu-cta-title">
                    မင်းဧရာ၏ အရသာကို
                    ကိုယ်တိုင်ခံစားကြည့်ပါ
                </h2>

                <p>
                    မိသားစုနှင့် မိတ်ဆွေများအတွက်
                    စားပွဲကြိုတင်မှာယူနိုင်ပါသည်။
                </p>

                <div class="foodmenu-cta-buttons">

                    <a
                        href="{{ route('reservation') }}"
                        class="foodmenu-btn-gold">

                        စားပွဲကြိုတင်မှာယူရန်

                        <i class="fa-solid fa-arrow-right"
                           aria-hidden="true"></i>

                    </a>

                    <a
                        href="{{ route('contact') }}"
                        class="foodmenu-btn-outline">

                        ဆက်သွယ်မေးမြန်းရန်

                    </a>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection
