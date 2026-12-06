
@extends('layouts.front')

@section('title', 'ပင်မစာမျက်နှာ | မင်းဧရာ')

@section('content')

    <!-- =====================================
         SECTION 1 - CINEMATIC HERO
    ====================================== -->

    <section class="hero" id="home">

        <!-- Background Video -->
        <video
            class="hero-video"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            poster="{{ asset('assets/images/hero-poster.jpg') }}"
            aria-hidden="true">

            <source
                src="{{ asset('assets/videos/hero.mp4') }}"
                type="video/mp4">

        </video>

        <!-- Dark Gradient Overlay -->
        <div class="hero-overlay"></div>

        <!-- Hero Content -->
        <div class="container hero-content">

            <div class="hero-text">

                <span class="hero-eyebrow">
                    AUTHENTIC MYANMAR HERITAGE DINING
                </span>

                <h1>
                    မြန်မာ့အရသာ၊<br>
                    အစဉ်အလာရဲ့ ဂုဏ်သိက္ခာ
                </h1>

                <p class="hero-description">
                    မြန်မာ့ရိုးရာအစားအစာများ၏
                    ထူးခြားသောအရသာနှင့်
                    နွေးထွေးသောဧည့်ဝတ်ကျေပွန်မှုကို
                    မင်းဧရာတွင် ခံစားလိုက်ပါ။
                </p>

                <div class="hero-buttons">

                    <a
                        href="{{ route('menu') }}"
                        class="btn btn-gold">

                        အစားအသောက်ကြည့်ရန်

                    </a>

                    <a
                        href="{{ route('reservation') }}"
                        class="btn btn-reserve">

                        စားပွဲကြိုတင်မှာယူရန်

                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 2 - OUR STORY
    ====================================== -->

    <section class="welcome-section" id="welcome">

        <div class="story-layout">

            <!-- LEFT: RESTAURANT IMAGE -->
            <div class="story-image-wrapper">

                <img
                    src="{{ asset('assets/images/restaurant-interior.png') }}"
                    alt="မင်းဧရာ စားသောက်ဆိုင်၏ အတွင်းပိုင်း"
                    class="story-image"
                    loading="lazy">

            </div>

            <!-- RIGHT: STORY CONTENT -->
            <div class="story-content">

                <span class="story-eyebrow">
                    OUR STORY
                </span>

                <h2 class="story-title">
                    မင်းဧရာမှ ကြိုဆိုပါသည်
                </h2>

                <div class="story-divider"></div>

                <p class="story-description">
                    မြန်မာ့ရိုးရာအစားအစာများ၏
                    အနှစ်သာရကို ထိန်းသိမ်းရင်း
                    ခေတ်မီသော စားသောက်မှုအတွေ့အကြုံ
                    တစ်ခုကို ဖန်တီးထားပါသည်။
                </p>

                <a
                    href="{{ route('about') }}"
                    class="story-button">

                    ကျွန်ုပ်တို့အကြောင်း ပိုမိုသိရှိရန်

                    <i
                        class="fa-solid fa-arrow-right"
                        aria-hidden="true"></i>

                </a>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 3 - SIGNATURE DISHES
    ====================================== -->

    <section class="signature-section" id="signature">

        <div class="container">

            <!-- Section Heading -->
            <div class="signature-heading text-center">

                <span class="signature-eyebrow">
                    OUR SIGNATURE DISHES
                </span>

                <h2 class="signature-title">
                    မင်းဧရာ၏ အထူးဟင်းလျာများ
                </h2>

            </div>

            <!-- Food Cards -->
            <div class="row g-4">

                <!-- DISH 1: GOAT CURRY -->
                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dish-card">

                        <div class="dish-image-wrapper">

                            <img
                                src="{{ asset('assets/images/dish-goat-curry.png') }}"
                                alt="ဆိတ်သားနှပ်"
                                class="dish-image"
                                loading="lazy">

                        </div>

                        <div class="dish-info">

                            <h3>ဆိတ်သားနှပ်</h3>

                        </div>

                    </div>

                </div>


                <!-- DISH 2: FISH -->
                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dish-card">

                        <div class="dish-image-wrapper">

                            <img
                                src="{{ asset('assets/images/dish-fish.png') }}"
                                alt="ငါးသလောက်ပေါင်း"
                                class="dish-image"
                                loading="lazy">

                        </div>

                        <div class="dish-info">

                            <h3>ငါးသလောက်ပေါင်း</h3>

                        </div>

                    </div>

                </div>


                <!-- DISH 3: PRAWN -->
                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dish-card">

                        <div class="dish-image-wrapper">

                            <img
                                src="{{ asset('assets/images/dish-prawn.png') }}"
                                alt="ပုစွန်ဆီပြန်"
                                class="dish-image"
                                loading="lazy">

                        </div>

                        <div class="dish-info">

                            <h3>ပုစွန်ဆီပြန်</h3>

                        </div>

                    </div>

                </div>


                <!-- DISH 4: CHICKEN -->
                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dish-card">

                        <div class="dish-image-wrapper">

                            <img
                                src="{{ asset('assets/images/dish-chicken.png') }}"
                                alt="ကြက်သားဆီပြန်"
                                class="dish-image"
                                loading="lazy">

                        </div>

                        <div class="dish-info">

                            <h3>ကြက်သားဆီပြန်</h3>

                        </div>

                    </div>

                </div>

            </div>

            <!-- VIEW FULL MENU -->
            <div class="text-center signature-footer">

                <a
                    href="{{ route('menu') }}"
                    class="signature-menu-btn">

                    ဟင်းလျာအားလုံး ကြည့်ရှုရန်

                    <i
                        class="fa-solid fa-arrow-right"
                        aria-hidden="true"></i>

                </a>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 4 - DINING EXPERIENCE
    ====================================== -->

    <section
        class="experience-section"
        id="dining-experience">

        <div class="experience-layout">

            <!-- LEFT: CONTENT -->
            <div class="experience-content">

                <span class="experience-eyebrow">
                    DINING EXPERIENCE
                </span>

                <h2 class="experience-title">
                    စားသောက်မှုတိုင်းမှာ
                    အမှတ်တရဖြစ်စေဖို့
                </h2>

                <div class="experience-divider"></div>

                <p class="experience-description">
                    မြန်မာ့ရိုးရာအငွေ့အသက်နှင့်
                    ခေတ်မီသော စားသောက်မှုအတွေ့အကြုံကို
                    ပေါင်းစပ်ထားသည့် မင်းဧရာတွင်
                    နွေးထွေးသော ဧည့်ဝတ်ကျေပွန်မှုကို
                    ခံစားလိုက်ပါ။
                </p>

                <!-- FEATURES -->
                <div class="experience-features">

                    <!-- Feature 1 -->
                    <div class="experience-feature">

                        <i
                            class="fa-solid fa-spa"
                            aria-hidden="true"></i>

                        <span>
                            မြန်မာ့ရိုးရာ အငွေ့အသက်
                        </span>

                    </div>

                    <!-- Feature 2 -->
                    <div class="experience-feature">

                        <i
                            class="fa-solid fa-bell-concierge"
                            aria-hidden="true"></i>

                        <span>
                            နွေးထွေးသော ဝန်ဆောင်မှု
                        </span>

                    </div>

                    <!-- Feature 3 -->
                    <div class="experience-feature">

                        <i
                            class="fa-solid fa-gem"
                            aria-hidden="true"></i>

                        <span>
                            ခမ်းနားသော စားသောက်ခန်း
                        </span>

                    </div>

                </div>

            </div>

            <!-- RIGHT: RESTAURANT IMAGE -->
            <div class="experience-image-wrapper">

                <img
                    src="{{ asset('assets/images/dining-experience.jpg') }}"
                    alt="မင်းဧရာ စားသောက်ဆိုင်၏ စားသောက်ခန်း"
                    class="experience-image"
                    loading="lazy">

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 5 - RESERVATION PREVIEW
    ====================================== -->

    <section
        class="reservation-cta-section"
        id="book-table">

        <div class="container">

            <div class="reservation-cta-content">

                <span class="reservation-eyebrow">
                    RESERVE YOUR TABLE
                </span>

                <h2 class="reservation-title">
                    စားပွဲကြိုတင်မှာယူပါ
                </h2>

                <p class="reservation-description">
                    သင့်အတွက် အမှတ်တရဖြစ်စေမယ့်
                    စားသောက်မှုကို ကြိုတင်စီစဉ်လိုက်ပါ။
                </p>

                <!-- Preview Only: Not a Booking Form -->
                <div class="booking-preview-box">

                    <div class="booking-preview-fields">

                        <!-- DATE -->
                        <div class="booking-preview-item">

                            <span>ရက်စွဲ</span>

                            <i
                                class="fa-regular fa-calendar-days"
                                aria-hidden="true"></i>

                        </div>

                        <!-- TIME -->
                        <div class="booking-preview-item">

                            <span>အချိန်</span>

                            <i
                                class="fa-regular fa-clock"
                                aria-hidden="true"></i>

                        </div>

                        <!-- GUESTS -->
                        <div class="booking-preview-item">

                            <span>လူဦးရေ</span>

                            <i
                                class="fa-solid fa-users"
                                aria-hidden="true"></i>

                        </div>

                    </div>

                    <!-- GO TO RESERVATION PAGE -->
                    <a
                        href="{{ route('reservation') }}"
                        class="booking-preview-button">

                        စားပွဲကြိုတင်မှာယူရန်

                        <i
                            class="fa-solid fa-arrow-right"
                            aria-hidden="true"></i>

                    </a>

                </div>

            </div>

        </div>

    </section>

@endsection
