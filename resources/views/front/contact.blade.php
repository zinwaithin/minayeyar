
@extends('layouts.front')

@section('title', 'ဆက်သွယ်ရန် | မင်းဧရာ')

@section('meta_description',
    'မင်းဧရာ စားသောက်ဆိုင်သို့ ဆက်သွယ်မေးမြန်းရန်နှင့် စားသောက်ဆိုင်အချက်အလက်များကို ကြည့်ရှုရန်။')

@section('content')

<div class="contact-page">

    <!-- =====================================
         SECTION 1 - CONTACT HERO
    ====================================== -->

    <section class="contact-hero" id="contact-hero">

        <!-- Background Image -->
        <img
            src="{{ asset('assets/images/aboutpage-hero.jpg') }}"
            alt=""
            class="contact-hero-image"
            fetchpriority="high">

        <!-- Burgundy Gradient -->
        <div class="contact-hero-overlay"></div>

        <!-- Hero Content -->
        <div class="container contact-hero-content">

            <div class="contact-hero-text">

                <span class="contact-eyebrow">
                    GET IN TOUCH
                </span>

                <h1 class="contact-hero-title">
                    ကျွန်ုပ်တို့နှင့်
                    <br>
                    ဆက်သွယ်ရန်
                </h1>

                <div class="contact-gold-line"></div>

                <p class="contact-hero-description">
                    မင်းဧရာနှင့် ပတ်သက်၍
                    သိရှိလိုသမျှကို မေးမြန်းနိုင်ပါသည်။
                    သင့်မေးမြန်းချက်များကို
                    နွေးထွေးစွာ ကြိုဆိုပါသည်။
                </p>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 2 - GET IN TOUCH
    ====================================== -->

    <section class="contact-main-section" id="get-in-touch">

        <div class="container">

            <div class="row g-5 align-items-start">

                <!-- LEFT: CONTACT INFORMATION -->
                <div class="col-lg-5">

                    <div class="contact-info-content">

                        <span class="contact-eyebrow">
                            CONTACT INFORMATION
                        </span>

                        <h2 class="contact-section-title">
                            မင်းဧရာသို့
                            ဆက်သွယ်မေးမြန်းရန်
                        </h2>

                        <div class="contact-gold-line"></div>

                        <p class="contact-section-description">
                            မေးမြန်းလိုသည့် အကြောင်းအရာများ၊
                            စားပွဲကြိုတင်မှာယူခြင်းနှင့်
                            သီးသန့်အခမ်းအနားများအတွက်
                            ကျွန်ုပ်တို့ထံ ဆက်သွယ်နိုင်ပါသည်။
                        </p>

                        <!-- CONTACT ITEMS -->
                        <div class="contact-info-list">

                            <!-- LOCATION -->
                            <div class="contact-info-card">

                                <div class="contact-info-icon">
                                    <i class="fa-solid fa-location-dot"
                                       aria-hidden="true"></i>
                                </div>

                                <div class="contact-info-text">

                                    <h3>တည်နေရာ</h3>

                                    <p>
                                        ရွှေပြည်သာမြို့နယ်၊
                                        ရန်ကုန်မြို့။
                                    </p>

                                </div>

                            </div>


                            <!-- PHONE -->
                            <div class="contact-info-card">

                                <div class="contact-info-icon">
                                    <i class="fa-solid fa-phone"
                                       aria-hidden="true"></i>
                                </div>

                                <div class="contact-info-text">

                                    <h3>ဖုန်းနံပါတ်</h3>

                                    <p>
                                        09 123 456 789
                                    </p>

                                </div>

                            </div>


                            <!-- EMAIL -->
                            <div class="contact-info-card">

                                <div class="contact-info-icon">
                                    <i class="fa-solid fa-envelope"
                                       aria-hidden="true"></i>
                                </div>

                                <div class="contact-info-text">

                                    <h3>Email</h3>

                                    <p>
                                        hello@minayeyar.example
                                    </p>

                                </div>

                            </div>


                            <!-- OPENING HOURS -->
                            <div class="contact-info-card">

                                <div class="contact-info-icon">
                                    <i class="fa-regular fa-clock"
                                       aria-hidden="true"></i>
                                </div>

                                <div class="contact-info-text">

                                    <h3>ဆိုင်ဖွင့်ချိန်</h3>

                                    <p>
                                        နေ့စဉ်
                                        (10:00 AM – 7:00 PM)
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- RIGHT: MESSAGE FORM DESIGN -->
                <div class="col-lg-7">

                    <div class="contact-form-card">

                        <span class="contact-eyebrow">
                            SEND US A MESSAGE
                        </span>

                        <h2 class="contact-form-title">
                            မက်ဆေ့ချ်ပေးပို့ရန်
                        </h2>

                        <p class="contact-form-description">
                            မေးမြန်းလိုသည့်အကြောင်းအရာကို
                            အောက်ပါနေရာတွင် ဖြည့်စွက်နိုင်ပါသည်။
                        </p>

                        <!--
                           FORM PREVIEW ONLY

                           Backend has not been connected.
                           Do not enable submission until
                           Controller and Validation are ready.
                        -->

                        <div class="contact-form-fields">

                            <div class="row g-3">

                                <!-- NAME -->
                                <div class="col-md-6">

                                    <label
                                        for="contactName"
                                        class="contact-label">
                                        အမည်
                                    </label>

                                    <input
                                        type="text"
                                        id="contactName"
                                        name="name"
                                        class="contact-input"
                                        placeholder="သင့်အမည်"
                                        autocomplete="name">

                                </div>

                                <!-- EMAIL -->
                                <div class="col-md-6">

                                    <label
                                        for="contactEmail"
                                        class="contact-label">
                                        Email
                                    </label>

                                    <input
                                        type="email"
                                        id="contactEmail"
                                        name="email"
                                        class="contact-input"
                                        placeholder="example@email.com"
                                        autocomplete="email">

                                </div>

                                <!-- SUBJECT -->
                                <div class="col-12">

                                    <label
                                        for="contactSubject"
                                        class="contact-label">
                                        မေးမြန်းလိုသည့်အကြောင်း
                                    </label>

                                    <select
                                        id="contactSubject"
                                        name="subject"
                                        class="contact-input contact-select">

                                        <option value="" selected>
                                            အကြောင်းအရာရွေးချယ်ရန်
                                        </option>

                                        <option value="general">
                                            အထွေထွေမေးမြန်းရန်
                                        </option>

                                        <option value="menu">
                                            အစားအသောက်များအကြောင်း
                                        </option>

                                        <option value="reservation">
                                            စားပွဲကြိုတင်မှာယူခြင်း
                                        </option>

                                        <option value="event">
                                            သီးသန့်အခမ်းအနား
                                        </option>

                                        <option value="other">
                                            အခြားအကြောင်းအရာ
                                        </option>

                                    </select>

                                </div>

                                <!-- MESSAGE -->
                                <div class="col-12">

                                    <label
                                        for="contactMessage"
                                        class="contact-label">
                                        မက်ဆေ့ချ်
                                    </label>

                                    <textarea
                                        id="contactMessage"
                                        name="message"
                                        class="contact-input contact-textarea"
                                        rows="5"
                                        placeholder="မေးမြန်းလိုသည့်အကြောင်းအရာကို ရေးသားပါ။"></textarea>

                                </div>

                                <!-- SUBMIT BUTTON -->
                                <div class="col-12">

                                    <button
                                        type="button"
                                        class="contact-submit-btn"
                                        disabled>

                                        စာပို့ရန်

                                        <i
                                            class="fa-solid fa-arrow-right"
                                            aria-hidden="true"></i>

                                    </button>


                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 3 - VISIT MIN AYEYAR
    ====================================== -->

    <section class="contact-visit-section" id="visit-us">

        <div class="contact-visit-layout">

            <!-- LEFT: RESTAURANT IMAGE -->
            <div class="contact-visit-image-wrapper">

                <img
                    src="{{ asset('assets/images/aboutpage-restaurant-interior.jpg') }}"
                    alt="မင်းဧရာ စားသောက်ဆိုင်၏ အတွင်းပိုင်း"
                    class="contact-visit-image"
                    loading="lazy">

            </div>

            <!-- RIGHT: CONTENT -->
            <div class="contact-visit-content">

                <span class="contact-eyebrow">
                    VISIT MIN AYEYAR
                </span>

                <h2 class="contact-section-title">
                    မင်းဧရာသို့
                    လာရောက်လည်ပတ်ရန်
                </h2>

                <div class="contact-gold-line"></div>

                <p class="contact-section-description">
                    မြန်မာ့ရိုးရာအငွေ့အသက်နှင့်
                    နွေးထွေးသော ဧည့်ဝတ်ကျေပွန်မှုတို့ကို
                    မင်းဧရာတွင် ကိုယ်တိုင်
                    လာရောက်ခံစားကြည့်ပါ။
                </p>

                <div class="contact-visit-address">

                    <i class="fa-solid fa-location-dot"
                       aria-hidden="true"></i>

                    <span>
                        ရွှေပြည်သာမြို့နယ်၊
                        ရန်ကုန်မြို့။
                    </span>

                </div>

                <!-- CTA BUTTONS -->
                <div class="contact-visit-buttons">

                    <a
                        href="{{ route('reservation') }}"
                        class="contact-reserve-btn">

                        စားပွဲကြိုတင်မှာယူရန်

                        <i
                            class="fa-solid fa-arrow-right"
                            aria-hidden="true"></i>

                    </a>

                    <a
                        href="{{ route('event') }}"
                        class="contact-event-btn">

                        သီးသန့်အခမ်းအနား

                        <i
                            class="fa-solid fa-arrow-right"
                            aria-hidden="true"></i>

                    </a>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection
