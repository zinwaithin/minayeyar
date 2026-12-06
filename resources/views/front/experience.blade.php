
@extends('layouts.front')

@section('title', 'စားသောက်မှုအတွေ့အကြုံ | မင်းဧရာ')

@section('meta_description', 'မင်းဧရာ၏ မြန်မာ့ရိုးရာအငွေ့အသက်၊ ခမ်းနားသောစားသောက်ခန်းနှင့် နွေးထွေးသောဧည့်ဝတ်ကျေပွန်မှုကို လေ့လာရန်။')

@section('content')

<div class="experience-page">

    <!-- =====================================
         SECTION 1 - DINING EXPERIENCE HERO
    ====================================== -->

    <section class="exp-hero" id="experience-hero">

        <!-- Background Image -->
        <img
            src="{{ asset('assets/images/experience-hero.png') }}"
            alt=""
            class="exp-hero-photo"
            fetchpriority="high">

        <!-- Burgundy Gradient -->
        <div class="exp-hero-shade"></div>

        <!-- Content -->
        <div class="container exp-hero-inner">

            <div class="exp-hero-copy">

                <span class="exp-eyebrow">
                    DINING EXPERIENCE
                </span>

                <h1 class="exp-hero-title">
                    စားသောက်မှုအတွေ့အကြုံ
                </h1>

                <p class="exp-hero-description">
                    မင်းဧရာတွင် စားသောက်မှုတိုင်းသည်
                    အစားအစာ၏ အရသာသာမက
                    ပတ်ဝန်းကျင်၊ ဝန်ဆောင်မှုနှင့်
                    အမှတ်တရများဖြင့် ပြည့်စုံသော
                    အတွေ့အကြုံတစ်ခုဖြစ်ပါသည်။
                </p>

                <!-- Decorative Ornament -->
                <div class="exp-ornament" aria-hidden="true">

                    <span></span>

                    <i class="fa-solid fa-spa"></i>

                    <span></span>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 2 - THE DINING ATMOSPHERE
         LEFT IMAGE / RIGHT CONTENT
    ====================================== -->

    <section class="exp-split exp-split--image-left"
             id="dining-atmosphere">

        <!-- Left Image -->
        <div class="exp-photo-panel">

            <img
                src="{{ asset('assets/images/experience-atmosphere.jpg') }}"
                alt="သဘာဝအလင်းရောင်နှင့် သက်သောင့်သက်သာရှိသော မင်းဧရာစားသောက်ခန်း"
                class="exp-photo"
                loading="lazy">

        </div>

        <!-- Right Content -->
        <div class="exp-copy">

            <span class="exp-eyebrow">
                THE DINING ATMOSPHERE
            </span>

            <h2 class="exp-section-title">
                ခမ်းနားသက်သာသော
                စားသောက်မှုပတ်ဝန်းကျင်
            </h2>

            <div class="exp-divider"></div>

            <p class="exp-description">
                မြန်မာ့ရိုးရာဗိသုကာအနုပညာနှင့်
                ခေတ်မီဒီဇိုင်းတို့ကို ပေါင်းစပ်ထားသော
                စားသောက်ခန်းသည်
                သက်သောင့်သက်သာရှိပြီး
                အမှတ်တရဖြစ်စေသော
                စားသောက်မှုအတွေ့အကြုံကို
                ဖန်တီးပေးပါသည်။
            </p>

            <!-- Three Features -->
            <div class="exp-feature-list">

                <div class="exp-feature-item">

                    <i class="fa-solid fa-landmark"
                       aria-hidden="true"></i>

                    <span>
                        မြန်မာ့ရိုးရာလက်ရာ
                        အလှဆင်မှု
                    </span>

                </div>

                <div class="exp-feature-item">

                    <i class="fa-solid fa-chair"
                       aria-hidden="true"></i>

                    <span>
                        သက်သောင့်သက်သာ
                        ထိုင်ခုံများ
                    </span>

                </div>

                <div class="exp-feature-item">

                    <i class="fa-solid fa-spa"
                       aria-hidden="true"></i>

                    <span>
                        နွေးထွေးပြီး
                        သာယာသောပတ်ဝန်းကျင်
                    </span>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 3 - HOSPITALITY & SERVICE
         LEFT CONTENT / RIGHT IMAGE
    ====================================== -->

    <section class="exp-split exp-split--image-right"
             id="hospitality-service">

        <!-- Left Content -->
        <div class="exp-copy">

            <span class="exp-eyebrow">
                HOSPITALITY & SERVICE
            </span>

            <h2 class="exp-section-title">
                နွေးထွေးသော
                ဧည့်ဝတ်ကျေပွန်မှု
            </h2>

            <div class="exp-divider"></div>

            <p class="exp-description">
                ဧည့်သည်တိုင်းကို
                မိသားစုဝင်တစ်ဦးကဲ့သို့
                နွေးထွေးစွာ ကြိုဆိုပြီး
                အစားအသောက်တစ်ပွဲချင်းစီကို
                စေတနာဖြင့် တည်ခင်းဧည့်ခံခြင်းသည်
                မင်းဧရာ၏ ခံယူချက်ဖြစ်ပါသည်။
            </p>

            <!-- Three Features -->
            <div class="exp-feature-list">

                <div class="exp-feature-item">

                    <i class="fa-solid fa-bell-concierge"
                       aria-hidden="true"></i>

                    <span>
                        ဂရုတစိုက်
                        ဝန်ဆောင်မှု
                    </span>

                </div>

                <div class="exp-feature-item">

                    <i class="fa-solid fa-users"
                       aria-hidden="true"></i>

                    <span>
                        ဖော်ရွေသော
                        ဝန်ထမ်းအဖွဲ့
                    </span>

                </div>

                <div class="exp-feature-item">

                    <i class="fa-solid fa-award"
                       aria-hidden="true"></i>

                    <span>
                        အရည်အသွေးကို
                        အလေးထားမှု
                    </span>

                </div>

            </div>

        </div>

        <!-- Right Image -->
        <div class="exp-photo-panel">

            <img
                src="{{ asset('assets/images/experience-service.png') }}"
                alt="မြန်မာ့ရိုးရာဟင်းလျာကို သပ်ရပ်စွာ တည်ခင်းဧည့်ခံနေခြင်း"
                class="exp-photo"
                loading="lazy">

        </div>

    </section>


    <!-- =====================================
         SECTION 4 - A MEMORABLE DINING
         LEFT IMAGE / RIGHT CONTENT
    ====================================== -->

    <section class="exp-split exp-split--image-left"
             id="memorable-dining">

        <!-- Left Image -->
        <div class="exp-photo-panel">

            <img
                src="{{ asset('assets/images/experience-memorable.png') }}"
                alt="မင်းဧရာ၏ အမှတ်တရစားသောက်မှုအတွက် ပြင်ဆင်ထားသော စားပွဲ"
                class="exp-photo"
                loading="lazy">

        </div>

        <!-- Right Content -->
        <div class="exp-copy">

            <span class="exp-eyebrow">
                A MEMORABLE DINING
            </span>

            <h2 class="exp-section-title">
                အမှတ်တရဖြစ်စေသော
                စားသောက်မှု
            </h2>

            <div class="exp-divider"></div>

            <p class="exp-description">
                မိသားစု၊ မိတ်ဆွေများနှင့်အတူ
                အချိန်ကုန်ဆုံးသည့်
                အစားအသောက်ဝိုင်းတိုင်းသည်
                ပျော်ရွှင်ဖွယ် အမှတ်တရတစ်ခု
                ဖြစ်နေစေရန် မင်းဧရာက
                ကြိုးစားဖန်တီးထားပါသည်။
            </p>

            <!-- Booking CTA -->
            <a href="{{ route('reservation') }}"
               class="exp-booking-btn">

                စားပွဲကြိုတင်မှာယူရန်

                <i class="fa-solid fa-arrow-right"
                   aria-hidden="true"></i>

            </a>

        </div>

    </section>

</div>

@endsection
