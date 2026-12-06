
@extends('layouts.front')

@section('title', 'ကျွန်ုပ်တို့အကြောင်း | မင်းဧရာ')

@section('content')

<div class="about-page">

    <!-- =====================================
         SECTION 1 - ABOUT HERO
    ====================================== -->

    <section class="about-hero" id="about-hero">

        <!-- Background Image -->
        <img
            src="{{ asset('assets/images/about-hero.jpg') }}"
            alt="မင်းဧရာ၏ မြန်မာ့ရိုးရာလက်ရာများဖြင့် အလှဆင်ထားသော စားသောက်ခန်း"
            class="about-hero-image">

        <!-- Gradient Overlay -->
        <div class="about-hero-overlay"></div>

        <!-- Hero Content -->
        <div class="container about-hero-content">

            <div class="about-hero-text">

                <span class="about-eyebrow">
                    MIN AYEYAR · OUR IDENTITY
                </span>

                <h1 class="about-hero-title">
                    မြန်မာ့အမွေအနှစ်ကို
                    <br>
                    ခေတ်သစ်အမြင်ဖြင့်
                </h1>

                <div class="about-gold-line"></div>

                <p class="about-hero-description">
                    ရိုးရာအရသာနှင့်
                    နွေးထွေးသော ဧည့်ဝတ်ကျေပွန်မှုတို့
                    ဆုံတွေ့ရာ မင်းဧရာ၏ အမှတ်သညာ။
                </p>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 2 - OUR BEGINNING
    ====================================== -->

    <section class="about-beginning">

        <div class="container">

            <div class="row align-items-center g-4 g-lg-5">

                <!-- LEFT: IMAGE -->
                <div class="col-lg-6">

                    <div class="about-image-frame">

                        <img
                            src="{{ asset('assets/images/about-beginning.jpg') }}"
                            alt="မြန်မာ့ရိုးရာဗိသုကာနှင့် သစ်သားပန်းပုလက်ရာ"
                            class="about-section-image"
                            loading="lazy">

                    </div>

                </div>

                <!-- RIGHT: CONTENT -->
                <div class="col-lg-6">

                    <div class="about-section-content">

                        <span class="about-eyebrow">
                            OUR BEGINNING
                        </span>

                        <h2 class="about-section-title">
                            မင်းဧရာ၏ အစပြုခြင်း
                        </h2>

                        <div class="about-gold-line"></div>

                        <p>
                            မြန်မာ့ရိုးရာအစားအစာများ၏
                            အနှစ်သာရနှင့် ဧည့်ဝတ်ကျေပွန်မှု
                            အစဉ်အလာတို့ကို ခေတ်သစ်နှင့်
                            လိုက်လျောညီထွေ ဖော်ဆောင်ရန်
                            ရည်ရွယ်ချက်ဖြင့်
                            ၂၀၂၀ ပြည့်နှစ်တွင်
                            မင်းဧရာကို စတင်တည်ထောင်ခဲ့ပါသည်။
                        </p>

                        <p>
                            အစားအစာတစ်ပွဲ၏ အရသာထက်
                            ပိုမိုသော အမှတ်တရများကို
                            ဧည့်သည်တိုင်းထံ ပေးအပ်နိုင်ရန်
                            မြန်မာ့ယဉ်ကျေးမှု၊
                            ရိုးရာချက်ပြုတ်နည်းများနှင့်
                            ခေတ်မီစားသောက်မှုအတွေ့အကြုံကို
                            ပေါင်းစပ်ဖန်တီးထားပါသည်။
                        </p>

                        <span class="about-highlight">
                            ESTABLISHED 2020
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 3 - FOUNDER'S VISION
    ====================================== -->

    <section class="about-founder">

        <div class="container">

            <div class="row align-items-center g-4 g-lg-5">

                <!-- LEFT: FOUNDER IMAGE -->
                <div class="col-lg-5">

                    <div class="about-image-frame founder-image-frame">

                        <img
                            src="{{ asset('assets/images/about-founder.jpg') }}"
                            alt="မင်းဧရာ၏ တည်ထောင်သူကို ကိုယ်စားပြုသော ပုံ"
                            class="about-section-image"
                            loading="lazy">

                    </div>

                </div>

                <!-- RIGHT: FOUNDER STORY -->
                <div class="col-lg-7">

                    <div class="about-section-content">

                        <span class="about-eyebrow">
                            FOUNDER'S VISION
                        </span>

                        <h2 class="about-section-title">
                            တည်ထောင်သူ၏ ရည်မှန်းချက်
                        </h2>

                        <div class="about-gold-line"></div>

                        <p>
                            မြန်မာ့ရိုးရာစားသောက်မှုယဉ်ကျေးမှုကို
                            မျိုးဆက်သစ်များနှင့်
                            နိုင်ငံတကာဧည့်သည်များ
                            ပိုမိုနီးကပ်စွာ
                            ခံစားနိုင်စေရန်မှာ
                            မင်းဧရာကို တည်ထောင်ခဲ့သည့်
                            အဓိကရည်မှန်းချက်ဖြစ်ပါသည်။
                        </p>

                        <blockquote class="about-founder-quote">
                            “ရိုးရာဆိုသည်မှာ
                            အတိတ်တွင်သာ ကျန်ရစ်ရမည့်
                            အရာမဟုတ်ပါ။
                            မျိုးဆက်သစ်များထံ
                            တန်ဖိုးထားစွာ လက်ဆင့်ကမ်းရမည့်
                            အမွေအနှစ်တစ်ခုဖြစ်ပါသည်။”
                        </blockquote>

                        <p class="about-founder-signature">
                            — မင်းဧရာ တည်ထောင်သူ
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 4 - HERITAGE & PHILOSOPHY
    ====================================== -->

    <section class="about-philosophy">

        <div class="container">

            <!-- Section Heading -->
            <div class="about-philosophy-heading text-center">

                <span class="about-eyebrow">
                    OUR HERITAGE & PHILOSOPHY
                </span>

                <h2 class="about-section-title">
                    မင်းဧရာ၏ အမွေအနှစ်နှင့် ခံယူချက်
                </h2>

                <div class="about-gold-line mx-auto"></div>

            </div>

            <!-- Philosophy Items -->
            <div class="row g-4">

                <!-- ITEM 1 -->
                <div class="col-md-4">

                    <div class="about-philosophy-item">

                        <i
                            class="fa-solid fa-bowl-food"
                            aria-hidden="true"></i>

                        <h3>
                            ရိုးရာအရသာ
                        </h3>

                        <p>
                            မြန်မာ့ရိုးရာဟင်းလျာများ၏
                            ထူးခြားသောအရသာကို
                            တန်ဖိုးထားဖော်ဆောင်ခြင်း။
                        </p>

                    </div>

                </div>


                <!-- ITEM 2 -->
                <div class="col-md-4">

                    <div class="about-philosophy-item">

                        <i
                            class="fa-solid fa-spa"
                            aria-hidden="true"></i>

                        <h3>
                            ယဉ်ကျေးမှုအမွေအနှစ်
                        </h3>

                        <p>
                            မြန်မာ့ဗိသုကာနှင့်
                            ရိုးရာအနုပညာလက်ရာများ၏
                            အလှတရားကို
                            ထိန်းသိမ်းဖော်ပြခြင်း။
                        </p>

                    </div>

                </div>


                <!-- ITEM 3 -->
                <div class="col-md-4">

                    <div class="about-philosophy-item">

                        <i
                            class="fa-solid fa-bell-concierge"
                            aria-hidden="true"></i>

                        <h3>
                            ဧည့်ဝတ်ကျေပွန်မှု
                        </h3>

                        <p>
                            ဧည့်သည်တိုင်းအတွက်
                            နွေးထွေးမှုနှင့်
                            သက်သောင့်သက်သာရှိသော
                            စားသောက်မှုအတွေ့အကြုံ။
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 5 - THE ART OF DINING
    ====================================== -->

    <section class="about-dining">

        <div class="about-dining-layout">

            <!-- LEFT: CONTENT -->
            <div class="about-dining-content">

                <span class="about-eyebrow">
                    THE ART OF DINING
                </span>

                <h2 class="about-section-title">
                    အရသာထက် ပိုသော
                    အတွေ့အကြုံ
                </h2>

                <div class="about-gold-line"></div>

                <p>
                    စားသောက်မှုတိုင်းသည်
                    အစားအစာ၏ အရသာသာမက
                    ပတ်ဝန်းကျင်၊
                    ဧည့်ဝတ်ကျေပွန်မှုနှင့်
                    အမှတ်တရများဖြင့်
                    ပြည့်စုံနေသင့်သည်ဟု
                    မင်းဧရာက ယုံကြည်ပါသည်။
                </p>

                <p>
                    မြန်မာ့အနုပညာလက်ရာများ၊
                    သပ်ရပ်စွာပြင်ဆင်ထားသော
                    စားပွဲများနှင့်
                    နွေးထွေးသော အလင်းရောင်တို့က
                    စားသောက်မှုအတွေ့အကြုံကို
                    ပိုမိုထူးခြားစေပါသည်။
                </p>

            </div>

            <!-- RIGHT: IMAGE -->
            <div class="about-dining-image-wrapper">

                <img
                    src="{{ asset('assets/images/about-dining.jpg') }}"
                    alt="မင်းဧရာ၏ သပ်ရပ်ခမ်းနားသော စားပွဲအပြင်အဆင်"
                    class="about-dining-image"
                    loading="lazy">

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 6 - CALL TO ACTION
    ====================================== -->

    <section class="about-cta">

        <div class="container text-center">

            <div class="about-cta-divider"></div>

            <h2>
                မင်းဧရာ၏ အရသာနှင့်
                အငွေ့အသက်ကို ခံစားကြည့်ပါ
            </h2>

            <div class="about-cta-buttons">

                <!-- View Menu -->
                <a
                    href="{{ route('menu') }}"
                    class="about-cta-menu">

                    အစားအသောက်များ ကြည့်ရန်

                    <i
                        class="fa-solid fa-arrow-right"
                        aria-hidden="true"></i>

                </a>

                <!-- Reservation -->
                <a
                    href="{{ route('reservation') }}"
                    class="about-cta-booking">

                    စားပွဲကြိုတင်မှာယူရန်

                    <i
                        class="fa-solid fa-arrow-right"
                        aria-hidden="true"></i>

                </a>

            </div>

        </div>

    </section>

</div>

@endsection
