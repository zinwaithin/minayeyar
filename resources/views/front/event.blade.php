
@extends('layouts.front')

@section('title', 'သီးသန့်အခမ်းအနား | မင်းဧရာ')

@section('meta_description', 'မင်းဧရာတွင် မွေးနေ့၊ နှစ်ပတ်လည်နှင့် သီးသန့်မိတ်ဆွေစုဝေးပွဲများအတွက် နေရာကြိုတင်စုံစမ်းနိုင်ပါသည်။')

@section('content')

<div class="privateevent-page">


<!-- =========================================
     SECTION 1 - HERO
========================================== -->

<section class="privateevent-hero">

    <!-- HERO PHOTO -->
    <div class="privateevent-hero-image">

        <img
            src="{{ asset('assets/images/events/private-event-hero.jpg') }}"
            alt="မင်းဧရာ၏ သီးသန့်စားသောက်မှု အခမ်းအနား"
            loading="eager"
            fetchpriority="high">

    </div>

    <!-- SEAMLESS GRADIENT -->
    <div class="privateevent-hero-overlay"></div>

    <div class="container">

        <div class="privateevent-hero-content">

            <span class="privateevent-eyebrow">
                MIN AYEYAR · PRIVATE EVENTS
            </span>

            <h1 class="privateevent-hero-title">
                အမှတ်တရအခိုက်အတန့်များကို
                <span>မင်းဧရာနှင့်အတူ</span>
            </h1>

            <div class="privateevent-gold-line"></div>

            <p class="privateevent-hero-description">
                သင့်အတွက် အဓိပ္ပာယ်ရှိသော နေ့ရက်များကို
                နွေးထွေးသပ်ရပ်သော ပတ်ဝန်းကျင်၊
                မြန်မာ့ရိုးရာဟင်းလျာများနှင့်အတူ
                ပိုမိုထူးခြားသော အမှတ်တရများအဖြစ်
                ဖန်တီးလိုက်ပါ။
            </p>

            <a href="#event-booking"
               class="privateevent-btn-gold">

                အခမ်းအနားကြိုတင်စုံစမ်းရန်

                <i class="fa-solid fa-arrow-right"
                   aria-hidden="true"></i>

            </a>

        </div>

    </div>

</section>



    <!-- =========================================
         SECTION 2 - INTRODUCTION
    ========================================== -->

    <section class="privateevent-intro">

        <div class="container text-center">

            <span class="privateevent-eyebrow">
                CELEBRATE WITH US
            </span>

            <h2 class="privateevent-section-title">
                သင့်အတွက် ထူးခြားသော
                အခမ်းအနားလေးများ
            </h2>

            <div class="privateevent-gold-line mx-auto"></div>

            <p class="privateevent-section-description">
                မိသားစုနှင့် မိတ်ဆွေများအကြား
                ပျော်ရွှင်ဖွယ် အခိုက်အတန့်လေးများအတွက်
                သီးသန့်စားသောက်မှု အတွေ့အကြုံကို
                မင်းဧရာတွင် ရရှိနိုင်ပါသည်။
            </p>

        </div>

    </section>


    <!-- =========================================
         SECTION 3 - EVENT TYPES
    ========================================== -->

    <section class="privateevent-types">

        <div class="container">

            <div class="row g-4">

                <!-- BIRTHDAY -->

                <div class="col-md-6 col-lg-3">

                    <article class="privateevent-type-card">

                        <div class="privateevent-type-icon">
                            <i class="fa-solid fa-cake-candles"
                               aria-hidden="true"></i>
                        </div>

                        <span class="privateevent-card-number">
                            01
                        </span>

                        <h3>မွေးနေ့အခမ်းအနား</h3>

                        <span class="privateevent-type-en">
                            Birthday Celebration
                        </span>

                        <p>
                            ချစ်ခင်ရသူများနှင့်အတူ
                            မွေးနေ့အမှတ်တရများကို
                            နွေးထွေးပျော်ရွှင်စွာ
                            ဖြတ်သန်းနိုင်ရန်။
                        </p>

                    </article>

                </div>


                <!-- ANNIVERSARY -->

                <div class="col-md-6 col-lg-3">

                    <article class="privateevent-type-card">

                        <div class="privateevent-type-icon">
                            <i class="fa-solid fa-heart"
                               aria-hidden="true"></i>
                        </div>

                        <span class="privateevent-card-number">
                            02
                        </span>

                        <h3>နှစ်ပတ်လည်အမှတ်တရ</h3>

                        <span class="privateevent-type-en">
                            Anniversary
                        </span>

                        <p>
                            အမှတ်တရနေ့ရက်များကို
                            အရသာရှိသော ဟင်းလျာများနှင့်
                            အေးချမ်းသပ်ရပ်သော
                            စားသောက်မှုအတွေ့အကြုံဖြင့်
                            ဂုဏ်ပြုနိုင်ရန်။
                        </p>

                    </article>

                </div>


                <!-- CELEBRATION -->

                <div class="col-md-6 col-lg-3">

                    <article class="privateevent-type-card">

                        <div class="privateevent-type-icon">
                            <i class="fa-solid fa-gift"
                               aria-hidden="true"></i>
                        </div>

                        <span class="privateevent-card-number">
                            03
                        </span>

                        <h3>ဂုဏ်ပြုပွဲအခမ်းအနား</h3>

                        <span class="privateevent-type-en">
                            Special Celebration
                        </span>

                        <p>
                            အောင်မြင်မှုများနှင့်
                            ပျော်ရွှင်ဖွယ် အခိုက်အတန့်များကို
                            မိသားစု၊ မိတ်ဆွေများနှင့်
                            အတူတကွ ဂုဏ်ပြုနိုင်ရန်။
                        </p>

                    </article>

                </div>


                <!-- GATHERING -->

                <div class="col-md-6 col-lg-3">

                    <article class="privateevent-type-card">

                        <div class="privateevent-type-icon">
                            <i class="fa-solid fa-users"
                               aria-hidden="true"></i>
                        </div>

                        <span class="privateevent-card-number">
                            04
                        </span>

                        <h3>သီးသန့်စုဝေးပွဲ</h3>

                        <span class="privateevent-type-en">
                            Private Gathering
                        </span>

                        <p>
                            မိသားစုဝင်များ၊
                            မိတ်ဆွေများနှင့်အတူ
                            စိတ်အေးလက်အေး
                            စားသောက်စကားပြောနိုင်ရန်။
                        </p>

                    </article>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================================
         SECTION 4 - BOOKING PROCESS
    ========================================== -->

    <section class="privateevent-process">

        <div class="container">

            <div class="text-center">

                <span class="privateevent-eyebrow">
                    HOW IT WORKS
                </span>

                <h2 class="privateevent-section-title">
                    ကြိုတင်စီစဉ်ရန် အဆင့်များ
                </h2>

                <div class="privateevent-gold-line mx-auto"></div>

            </div>


            <div class="row g-4 mt-3">

                <div class="col-md-4">

                    <div class="privateevent-process-item">

                        <span class="privateevent-process-number">
                            01
                        </span>

                        <h3>အချက်အလက်ဖြည့်သွင်းရန်</h3>

                        <p>
                            အခမ်းအနားအမျိုးအစား၊
                            ရက်စွဲ၊ အချိန်နှင့်
                            ဧည့်သည်အရေအတွက်ကို
                            ဖြည့်သွင်းပါ။
                        </p>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="privateevent-process-item">

                        <span class="privateevent-process-number">
                            02
                        </span>

                        <h3>Booking Request စစ်ဆေးခြင်း</h3>

                        <p>
                            မင်းဧရာအဖွဲ့မှ
                            သင့်တောင်းဆိုချက်နှင့်
                            နေရာရရှိနိုင်မှုကို
                            စစ်ဆေးပါမည်။
                        </p>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="privateevent-process-item">

                        <span class="privateevent-process-number">
                            03
                        </span>

                        <h3>အတည်ပြုဆက်သွယ်ခြင်း</h3>

                        <p>
                            စီစဉ်နိုင်မည့် အသေးစိတ်
                            အချက်အလက်များကို
                            ဆက်သွယ်ညှိနှိုင်းပြီး
                            Booking အတည်ပြုပါမည်။
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================================
         SECTION 5 - BOOKING FORM
    ========================================== -->

    <section class="privateevent-booking"
             id="event-booking">

        <div class="container">

            <div class="row g-5 align-items-start">

                <!-- LEFT CONTENT -->

                <div class="col-lg-5">

                    <div class="privateevent-booking-info">

                        <span class="privateevent-eyebrow">
                            PLAN YOUR EVENT
                        </span>

                        <h2 class="privateevent-booking-title">
                            သင့်အခမ်းအနားအတွက်
                            ကြိုတင်စုံစမ်းပါ
                        </h2>

                        <div class="privateevent-gold-line"></div>

                        <p>
                            သင့်အခမ်းအနားအတွက်
                            လိုအပ်သောအချက်အလက်များကို
                            ဖြည့်သွင်းပေးပါ။
                            မင်းဧရာအဖွဲ့မှ
                            အသေးစိတ်ညှိနှိုင်းရန်
                            ဆက်သွယ်ပေးပါမည်။
                        </p>


                        <div class="privateevent-info-list">

                            <div class="privateevent-info-item">

                                <i class="fa-solid fa-user-group"
                                   aria-hidden="true"></i>

                                <div>
                                    <strong>ဧည့်သည်အရေအတွက်</strong>
                                    <span>၂ ဦးမှ ၂၀ ဦးအထိ</span>
                                </div>

                            </div>


                            <div class="privateevent-info-item">

                                <i class="fa-regular fa-calendar"
                                   aria-hidden="true"></i>

                                <div>
                                    <strong>ကြိုတင်စီစဉ်ခြင်း</strong>
                                    <span>
                                        ရက်စွဲနှင့် အချိန်ကို
                                        ကြိုတင်ရွေးချယ်နိုင်ပါသည်။
                                    </span>
                                </div>

                            </div>


                            <div class="privateevent-info-item">

                                <i class="fa-solid fa-utensils"
                                   aria-hidden="true"></i>

                                <div>
                                    <strong>စားသောက်မှုအစီအစဉ်</strong>
                                    <span>
                                        ဟင်းလျာရွေးချယ်မှုများကို
                                        ညှိနှိုင်းနိုင်ပါသည်။
                                    </span>
                                </div>

                            </div>


                            <div class="privateevent-info-item">

                                <i class="fa-solid fa-circle-check"
                                   aria-hidden="true"></i>

                                <div>
                                    <strong>Booking Confirmation</strong>
                                    <span>
                                        အဖွဲ့မှ အတည်ပြုပြီးမှ
                                        Booking အောင်မြင်ပါမည်။
                                    </span>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- RIGHT FORM -->

                <div class="col-lg-7">

                    <div class="privateevent-form-card">

                        <div class="privateevent-form-header">

                            <span class="privateevent-eyebrow">
                                EVENT BOOKING REQUEST
                            </span>

                            <h3>
                                အခမ်းအနား ကြိုတင်မှာယူရန်
                            </h3>

                            <p>
                                အောက်ပါအချက်အလက်များကို
                                ပြည့်စုံစွာ ဖြည့်သွင်းပါ။
                            </p>

                        </div>



                        {{-- BOOKING SUCCESS MESSAGE --}}

                        @if (session('event_booking_success'))

                            <div class="privateevent-success-message"
                                role="status">

                                <i class="fa-solid fa-circle-check"
                                aria-hidden="true"></i>

                                <div>
                                    <strong>
                                        Booking Request လက်ခံရရှိပါပြီ။
                                    </strong>

                                    <p>
                                        သင့်အခမ်းအနားအတွက် ကြိုတင်မှာယူရန်
                                        တောင်းဆိုချက်ကို လက်ခံရရှိပြီး
                                        စစ်ဆေးနေပါသည်။
                                    </p>

                                    <p class="mb-1">
                                        Booking Reference
                                    </p>

                                    <strong class="privateevent-reference">
                                        {{ session('event_booking_success') }}
                                    </strong>

                                    <p class="mt-3 mb-0">
                                        Booking အတည်ပြုရန် လိုအပ်သော
                                        အချက်အလက်များအတွက်
                                        ဆက်သွယ်ပေးပါမည်။
                                    </p>
                                </div>

                            </div>

                        @endif


                        {{-- VALIDATION ERROR SUMMARY --}}

                        @if ($errors->any())

                            <div class="privateevent-error-summary"
                                role="alert">

                                <i class="fa-solid fa-circle-exclamation"
                                aria-hidden="true"></i>

                                <span>
                                    ဖြည့်သွင်းထားသော အချက်အလက်များကို
                                    ပြန်လည်စစ်ဆေးပေးပါ။
                                </span>

                            </div>

                        @endif



                        <form
                            action="{{ route('event.store') }}"
                            method="POST"
                            id="privateEventForm">

                            @csrf


                            <div class="row g-4">

                                <!-- EVENT TYPE -->

                                <div class="col-12">

                                    <label for="event_type"
                                           class="privateevent-label">
                                        အခမ်းအနားအမျိုးအစား
                                        <span>*</span>
                                    </label>

                                    <select
                                        name="event_type"
                                        id="event_type"
                                        class="privateevent-input"
                                        required>

                                        <option value="">
                                            အမျိုးအစားရွေးချယ်ပါ
                                        </option>

                                        <option value="birthday"
                                            @selected(old('event_type') === 'birthday')>
                                            မွေးနေ့အခမ်းအနား
                                        </option>

                                        <option value="anniversary"
                                            @selected(old('event_type') === 'anniversary')>
                                            နှစ်ပတ်လည်အမှတ်တရ
                                        </option>

                                        <option value="celebration"
                                            @selected(old('event_type') === 'celebration')>
                                            ဂုဏ်ပြုပွဲအခမ်းအနား
                                        </option>

                                        <option value="gathering"
                                            @selected(old('event_type') === 'gathering')>
                                            သီးသန့်စုဝေးပွဲ
                                        </option>

                                    </select>

                                    @error('event_type')
                                        <span class="privateevent-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- DATE -->

                                <div class="col-md-6">

                                    <label for="event_date"
                                           class="privateevent-label">
                                        အခမ်းအနားရက်စွဲ
                                        <span>*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="event_date"
                                        name="event_date"
                                        class="privateevent-input"
                                        min="{{ today()->toDateString() }}"
                                        value="{{ old('event_date') }}"
                                        required>

                                    @error('event_date')
                                        <span class="privateevent-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- TIME -->

                                <div class="col-md-6">

                                    <label for="event_time"
                                           class="privateevent-label">
                                        အခမ်းအနားအချိန်
                                        <span>*</span>
                                    </label>

                                    <input
                                        type="time"
                                        id="event_time"
                                        name="event_time"
                                        class="privateevent-input"
                                        value="{{ old('event_time') }}"
                                        required>

                                    @error('event_time')
                                        <span class="privateevent-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- GUESTS -->

                                <div class="col-12">

                                    <label for="guest_count"
                                           class="privateevent-label">
                                        ဧည့်သည်အရေအတွက်
                                        <span>*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="guest_count"
                                        name="guest_count"
                                        class="privateevent-input"
                                        placeholder="၂ ဦးမှ ၂၀ ဦးအထိ"
                                        min="2"
                                        max="20"
                                        step="1"
                                        value="{{ old('guest_count') }}"
                                        required>

                                    @error('guest_count')
                                        <span class="privateevent-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <div class="col-12">
                                    <div class="privateevent-form-divider">
                                        ဆက်သွယ်ရန်အချက်အလက်
                                    </div>
                                </div>


                                <!-- CUSTOMER NAME -->

                                <div class="col-12">

                                    <label for="contact_name"
                                           class="privateevent-label">
                                        အမည်
                                        <span>*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="contact_name"
                                        name="contact_name"
                                        class="privateevent-input"
                                        placeholder="သင့်အမည်"
                                        maxlength="120"
                                        autocomplete="name"
                                        value="{{ old('contact_name') }}"
                                        required>

                                    @error('contact_name')
                                        <span class="privateevent-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- PHONE -->

                                <div class="col-md-6">

                                    <label for="phone"
                                           class="privateevent-label">
                                        ဖုန်းနံပါတ်
                                        <span>*</span>
                                    </label>

                                    <input
                                        type="tel"
                                        id="phone"
                                        name="phone"
                                        class="privateevent-input"
                                        placeholder="09..."
                                        maxlength="25"
                                        autocomplete="tel"
                                        value="{{ old('phone') }}"
                                        required>

                                    @error('phone')
                                        <span class="privateevent-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- EMAIL -->

                                <div class="col-md-6">

                                    <label for="email"
                                           class="privateevent-label">
                                        Email
                                        <span class="privateevent-optional">
                                            (ရှိပါက)
                                        </span>
                                    </label>

                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        class="privateevent-input"
                                        placeholder="your@email.com"
                                        maxlength="255"
                                        autocomplete="email"
                                        value="{{ old('email') }}">

                                    @error('email')
                                        <span class="privateevent-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- SPECIAL REQUEST -->

                                <div class="col-12">

                                    <label for="special_requests"
                                           class="privateevent-label">
                                        အထူးလိုအပ်ချက်များ
                                    </label>

                                    <textarea
                                        id="special_requests"
                                        name="special_requests"
                                        rows="5"
                                        maxlength="2000"
                                        class="privateevent-input privateevent-textarea"
                                        placeholder="အလှဆင်မှု၊ အစားအသောက်အစီအစဉ်နှင့် အခြားလိုအပ်ချက်များကို ဖော်ပြနိုင်ပါသည်။">{{ old('special_requests') }}</textarea>

                                    @error('special_requests')
                                        <span class="privateevent-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- SUBMIT BUTTON -->

                                <div class="col-12">
                                   
                                <button
                                    type="submit"
                                    class="privateevent-submit-btn">

                                    Booking Request တင်ရန်

                                    <i class="fa-solid fa-arrow-right"
                                    aria-hidden="true"></i>

                                </button>

                                    <p class="privateevent-form-disclaimer">
                                        Booking Request တင်သွင်းခြင်းသည်
                                        အခမ်းအနားအတွက် နေရာရရှိမှုကို
                                        အလိုအလျောက် အတည်ပြုခြင်း
                                        မဟုတ်ပါ။
                                    </p>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================================
         SECTION 6 - FINAL INFORMATION
    ========================================== -->

    <section class="privateevent-final">

        <div class="container">

            <div class="privateevent-final-box text-center">

                <span class="privateevent-eyebrow">
                    A MOMENT TO REMEMBER
                </span>

                <h2>
                    အမှတ်တရနေ့ရက်တိုင်းကို
                    ပိုမိုထူးခြားစေဖို့
                </h2>

                <p>
                    မင်းဧရာတွင် အခမ်းအနားငယ်များအတွက်
                    သင့်တော်သော စားသောက်မှုအစီအစဉ်များကို
                    ဆွေးနွေးညှိနှိုင်းနိုင်ပါသည်။
                </p>

                <a href="{{ route('contact') }}"
                   class="privateevent-btn-outline">

                    ဆက်သွယ်မေးမြန်းရန်

                    <i class="fa-solid fa-arrow-right"
                       aria-hidden="true"></i>

                </a>

            </div>

        </div>

    </section>

</div>

@endsection
