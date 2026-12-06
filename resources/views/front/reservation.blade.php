@extends('layouts.front')

@section('title', 'စားပွဲကြိုတင်မှာယူရန် | မင်းဧရာ')

@section('meta_description', 'မင်းဧရာတွင် သင့်မိသားစုနှင့် မိတ်ဆွေများအတွက် စားပွဲကြိုတင်မှာယူနိုင်ပါသည်။')

@section('content')

@php
    $heroImagePath = 'assets/images/reservation/reservation-hero.png';
    $hasHeroImage = is_file(public_path($heroImagePath));
@endphp

<div class="table-res-page">

    <!-- =====================================
         SECTION 1 - HERO
    ====================================== -->

    <section class="table-res-hero">

        <div class="table-res-hero-media">

            @if ($hasHeroImage)

                <img
                    src="{{ asset('assets/images/reservation/reservation-hero.png') }}"
                    alt="မင်းဧရာ စားသောက်ဆိုင်၏ စားပွဲပြင်ဆင်မှု"
                    loading="eager"
                    fetchpriority="high">

            @else

                <div class="table-res-hero-decoration"
                     aria-hidden="true">

                    <i class="fa-solid fa-utensils"></i>

                </div>

            @endif

        </div>

        <div class="table-res-hero-overlay"
             aria-hidden="true"></div>

        <div class="container table-res-hero-container">

            <div class="table-res-hero-content">

                <span class="table-res-eyebrow">
                    MIN AYEYAR · RESERVATION
                </span>

                <h1 class="table-res-hero-title">
                    စားပွဲကြိုတင်
                    <span>မှာယူရန်</span>
                </h1>

                <div class="table-res-gold-line"></div>

                <p class="table-res-hero-description">
                    မိသားစု၊ မိတ်ဆွေများနှင့်အတူ
                    အမှတ်တရ စားသောက်ချိန်လေးများကို
                    အေးချမ်းသပ်ရပ်စွာ ဖြတ်သန်းနိုင်ဖို့
                    သင့်စားပွဲကို ကြိုတင်မှာယူလိုက်ပါ။
                </p>

                <a href="#reservation-booking"
                   class="table-res-btn-gold">

                    စားပွဲကြိုတင်မှာယူရန်

                    <i class="fa-solid fa-arrow-right"
                       aria-hidden="true"></i>

                </a>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 2 - INTRODUCTION
    ====================================== -->

    <section class="table-res-intro">

        <div class="container text-center">

            <span class="table-res-eyebrow">
                RESERVE YOUR TABLE
            </span>

            <h2 class="table-res-section-title">
                သင့်အတွက် သင့်တော်သော
                စားသောက်ချိန်လေးတစ်ခု
            </h2>

            <div class="table-res-gold-line mx-auto"></div>

            <p class="table-res-intro-text">
                ကြိုတင်မှာယူလိုသည့် ရက်စွဲ၊ အချိန်နှင့်
                ဧည့်သည်အရေအတွက်ကို ရွေးချယ်ပြီး
                Booking Request တင်နိုင်ပါသည်။
                မင်းဧရာအဖွဲ့မှ နေရာရရှိနိုင်မှုကို
                စစ်ဆေးပြီး အတည်ပြုပေးပါမည်။
            </p>

        </div>

    </section>


    <!-- =====================================
         SECTION 3 - RESERVATION BOOKING
    ====================================== -->

    <section class="table-res-booking"
             id="reservation-booking">

        <div class="container">

            <div class="row g-5 align-items-start">

                <!-- LEFT INFORMATION -->

                <div class="col-lg-5">

                    <div class="table-res-information">

                        <span class="table-res-eyebrow">
                            RESERVATION DETAILS
                        </span>

                        <h2 class="table-res-info-title">
                            ကြိုတင်မှာယူမှု
                            အချက်အလက်များ
                        </h2>

                        <div class="table-res-gold-line"></div>

                        <p class="table-res-info-description">
                            သင့်စားပွဲကြိုတင်မှာယူမှုကို
                            အဆင်ပြေချောမွေ့စေရန်
                            အောက်ပါအချက်အလက်များ
                            ဖြည့်သွင်းပေးပါ။
                        </p>


                        <div class="table-res-steps">

                            <div class="table-res-step">

                                <div class="table-res-step-icon">
                                    <i class="fa-regular fa-calendar-days"></i>
                                </div>

                                <div>
                                    <strong>ရက်စွဲရွေးချယ်ပါ</strong>

                                    <p>
                                        လာရောက်စားသောက်လိုသည့်
                                        ရက်စွဲကို ရွေးပါ။
                                    </p>
                                </div>

                            </div>


                            <div class="table-res-step">

                                <div class="table-res-step-icon">
                                    <i class="fa-regular fa-clock"></i>
                                </div>

                                <div>
                                    <strong>အချိန်ရွေးချယ်ပါ</strong>

                                    <p>
                                        သင့်အတွက် အဆင်ပြေသော
                                        အချိန်ကို ရွေးပါ။
                                    </p>
                                </div>

                            </div>


                            <div class="table-res-step">

                                <div class="table-res-step-icon">
                                    <i class="fa-solid fa-users"></i>
                                </div>

                                <div>
                                    <strong>လူဦးရေသတ်မှတ်ပါ</strong>

                                    <p>
                                        စားသောက်မည့် ဧည့်သည်
                                        အရေအတွက်ကို ဖြည့်ပါ။
                                    </p>
                                </div>

                            </div>


                            <div class="table-res-step">

                                <div class="table-res-step-icon">
                                    <i class="fa-solid fa-clipboard-check"></i>
                                </div>

                                <div>
                                    <strong>Booking Request တင်ပါ</strong>

                                    <p>
                                        ဆက်သွယ်ရန်အချက်အလက်များ
                                        ဖြည့်ပြီး တင်သွင်းပါ။
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="table-res-event-note">

                            <i class="fa-solid fa-champagne-glasses"
                               aria-hidden="true"></i>

                            <div>

                                <h3>
                                    သီးသန့်အခမ်းအနား
                                    စီစဉ်လိုပါသလား?
                                </h3>

                                <p>
                                    မွေးနေ့၊ နှစ်ပတ်လည်နှင့်
                                    မိတ်ဆွေစုဝေးပွဲများအတွက်
                                    သီးသန့် Booking ပြုလုပ်နိုင်ပါသည်။
                                </p>

                                <a href="{{ route('event') }}">
                                    Private Event Booking

                                    <i class="fa-solid fa-arrow-right"
                                       aria-hidden="true"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- RIGHT RESERVATION FORM -->

                <div class="col-lg-7">

                    <div class="table-res-form-card">

                        <div class="table-res-form-header">

                            <span class="table-res-form-eyebrow">
                                TABLE RESERVATION
                            </span>

                            <h2>
                                စားပွဲကြိုတင်မှာယူရန်
                            </h2>

                            <p>
                                အောက်ပါအချက်အလက်များကို
                                ပြည့်စုံစွာ ဖြည့်သွင်းပါ။
                            </p>

                        </div>


                        <!-- SUCCESS MESSAGE -->

                        @if (session('reservation_booking_success'))

                            <div class="table-res-alert success"
                                 role="status">

                                <i class="fa-solid fa-circle-check"
                                   aria-hidden="true"></i>

                                <div>

                                    <strong>
                                        Booking Request လက်ခံရရှိပါပြီ။
                                    </strong>

                                    <p>
                                        သင့်စားပွဲကြိုတင်မှာယူမှုကို
                                        စစ်ဆေးနေပါသည်။
                                    </p>

                                    <span>
                                        Booking Reference
                                    </span>

                                    <b>
                                        {{ session('reservation_booking_success') }}
                                    </b>

                                    <p class="mb-0 mt-2">
                                        Admin အတည်ပြုပြီးမှ
                                        Booking Confirmed ဖြစ်ပါမည်။
                                    </p>

                                </div>

                            </div>

                        @endif


                        <!-- VALIDATION ERROR -->

                        @if ($errors->any())

                            <div class="table-res-alert error"
                                 role="alert">

                                <i class="fa-solid fa-circle-exclamation"
                                   aria-hidden="true"></i>

                                <div>
                                    ဖြည့်သွင်းထားသော အချက်အလက်များကို
                                    ပြန်လည်စစ်ဆေးပေးပါ။
                                </div>

                            </div>

                        @endif


                        <!-- RESERVATION FORM -->

                        <form
                            action="{{ route('reservation.store') }}"
                            method="POST"
                            id="tableReservationForm">

                            @csrf

                            <div class="row g-4">

                                <!-- NAME -->

                                <div class="col-md-6">

                                    <label for="contact_name"
                                           class="table-res-label">

                                        အမည် <span>*</span>

                                    </label>

                                    <input
                                        type="text"
                                        id="contact_name"
                                        name="contact_name"
                                        class="table-res-input @error('contact_name') invalid @enderror"
                                        value="{{ old('contact_name') }}"
                                        placeholder="သင့်အမည်"
                                        autocomplete="name"
                                        maxlength="120"
                                        required>

                                    @error('contact_name')
                                        <span class="table-res-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- PHONE -->

                                <div class="col-md-6">

                                    <label for="phone"
                                           class="table-res-label">

                                        ဖုန်းနံပါတ် <span>*</span>

                                    </label>

                                    <input
                                        type="tel"
                                        id="phone"
                                        name="phone"
                                        class="table-res-input @error('phone') invalid @enderror"
                                        value="{{ old('phone') }}"
                                        placeholder="09..."
                                        autocomplete="tel"
                                        maxlength="25"
                                        required>

                                    @error('phone')
                                        <span class="table-res-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- EMAIL -->

                                <div class="col-12">

                                    <label for="email"
                                           class="table-res-label">

                                        Email

                                        <small>(ရှိပါက)</small>

                                    </label>

                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        class="table-res-input @error('email') invalid @enderror"
                                        value="{{ old('email') }}"
                                        placeholder="your@email.com"
                                        autocomplete="email"
                                        maxlength="255">

                                    @error('email')
                                        <span class="table-res-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- DATE -->

                                <div class="col-md-6">

                                    <label for="reservation_date"
                                           class="table-res-label">

                                        ရက်စွဲ <span>*</span>

                                    </label>

                                    <input
                                        type="date"
                                        id="reservation_date"
                                        name="reservation_date"
                                        class="table-res-input @error('reservation_date') invalid @enderror"
                                        value="{{ old('reservation_date') }}"
                                        min="{{ now('Asia/Yangon')->toDateString() }}"
                                        required>

                                    @error('reservation_date')
                                        <span class="table-res-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- TIME -->

                                <div class="col-md-6">

                                    <label for="reservation_time"
                                           class="table-res-label">

                                        အချိန် <span>*</span>

                                    </label>

                                    <input
                                        type="time"
                                        id="reservation_time"
                                        name="reservation_time"
                                        class="table-res-input @error('reservation_time') invalid @enderror"
                                        value="{{ old('reservation_time') }}"
                                        required>

                                    @error('reservation_time')
                                        <span class="table-res-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- GUESTS -->

                                <div class="col-12">

                                    <label for="guest_count"
                                           class="table-res-label">

                                        ဧည့်သည်အရေအတွက်
                                        <span>*</span>

                                    </label>

                                    <select
                                        id="guest_count"
                                        name="guest_count"
                                        class="table-res-input @error('guest_count') invalid @enderror"
                                        required>

                                        <option value="">
                                            ဧည့်သည်အရေအတွက်ရွေးချယ်ပါ
                                        </option>

                                        @for ($count = 1; $count <= 7; $count++)

                                            <option
                                                value="{{ $count }}"
                                                @selected(old('guest_count') == $count)>

                                                {{ $count }} ဦး

                                            </option>

                                        @endfor

                                    </select>

                                    @error('guest_count')
                                        <span class="table-res-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- SPECIAL REQUESTS -->

                                <div class="col-12">

                                    <label for="special_requests"
                                           class="table-res-label">

                                        ထပ်မံဖြည့်စွက်လိုသည်များ

                                        <small>(ရှိပါက)</small>

                                    </label>

                                    <textarea
                                        id="special_requests"
                                        name="special_requests"
                                        rows="5"
                                        maxlength="2000"
                                        class="table-res-input table-res-textarea @error('special_requests') invalid @enderror"
                                        placeholder="စားပွဲနေရာ၊ အစားအသောက် သို့မဟုတ် အခြားလိုအပ်ချက်များကို ဖော်ပြနိုင်ပါသည်။">{{ old('special_requests') }}</textarea>

                                    @error('special_requests')
                                        <span class="table-res-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <!-- SUBMIT BUTTON -->

                                <div class="col-12">

                                    <button
                                        type="submit"
                                        class="table-res-submit">

                                        Booking Request တင်ရန်

                                        <i class="fa-solid fa-arrow-right"
                                           aria-hidden="true"></i>

                                    </button>

                                    <p class="table-res-disclaimer">
                                        Booking Request တင်သွင်းခြင်းသည်
                                        စားပွဲအတည်ပြုပြီးခြင်း မဟုတ်ပါ။
                                        ဆိုင်ဘက်မှ အတည်ပြုပြီးမှ
                                        Reservation Confirmed ဖြစ်ပါမည်။
                                    </p>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         SECTION 4 - BOOKING PROCESS
    ====================================== -->

    <section class="table-res-process">

        <div class="container">

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="table-res-process-card">

                        <i class="fa-regular fa-calendar-check"
                           aria-hidden="true"></i>

                        <h3>ကြိုတင်မှာယူမှု</h3>

                        <p>
                            သင့်ရက်စွဲ၊ အချိန်နှင့်
                            ဧည့်သည်အရေအတွက်ကို
                            ကြိုတင်တင်သွင်းနိုင်ပါသည်။
                        </p>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="table-res-process-card">

                        <i class="fa-solid fa-clipboard-check"
                           aria-hidden="true"></i>

                        <h3>အတည်ပြုစစ်ဆေးခြင်း</h3>

                        <p>
                            ဆိုင်ဘက်မှ နေရာရရှိနိုင်မှုကို
                            စစ်ဆေးပြီး
                            Booking အတည်ပြုပါမည်။
                        </p>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="table-res-process-card">

                        <i class="fa-solid fa-utensils"
                           aria-hidden="true"></i>

                        <h3>စားသောက်မှုအတွေ့အကြုံ</h3>

                        <p>
                            အတည်ပြုထားသော
                            ရက်စွဲနှင့်အချိန်တွင်
                            လာရောက်စားသောက်နိုင်ပါသည်။
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>


<!-- ==========================================
     RESERVATION PAGE STYLES
========================================== -->

<style>

.table-res-page {
    --res-bg: #47232B;
    --res-gold: #B99A5B;
    --res-cream: #F6EFE3;

    background: var(--res-bg);
    color: var(--res-cream);
    overflow: hidden;
}

.table-res-page,
.table-res-page input,
.table-res-page select,
.table-res-page textarea,
.table-res-page button {
    font-family: 'Noto Sans Myanmar', sans-serif;
}

.table-res-eyebrow {
    display: block;
    margin-bottom: 18px;

    color: var(--res-gold);

    font-family: Georgia, serif;
    font-size: 11px;
    letter-spacing: 3px;
}

.table-res-gold-line {
    width: 65px;
    height: 2px;

    margin: 22px 0;
    background: var(--res-gold);
}

.table-res-section-title {
    max-width: 760px;
    margin: 0 auto;

    color: var(--res-cream);

    font-family: 'Noto Serif Myanmar', serif;
    font-size: clamp(29px, 3.5vw, 42px);
    font-weight: 700;
    line-height: 1.9;
}

/* HERO */

.table-res-hero {
    position: relative;
    display: flex;
    align-items: center;

    min-height: 570px;
    overflow: hidden;

    background: var(--res-bg);
    border-bottom: 1px solid rgba(185,154,91,0.2);
}

.table-res-hero-media {
    position: absolute;
    inset: 0 0 0 auto;

    width: 68%;
    height: 100%;
}

.table-res-hero-media img {
    display: block;
    width: 100%;
    height: 100%;

    object-fit: cover;
}

.table-res-hero-decoration {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 100%;
    height: 100%;

    color: rgba(185,154,91,0.35);
    font-size: 150px;

    background:
        radial-gradient(
            ellipse at center,
            #64363B 0%,
            #35171D 75%
        );
}

.table-res-hero-overlay {
    position: absolute;
    inset: 0;

    background:
        linear-gradient(
            90deg,
            #47232B 0%,
            #47232B 26%,
            rgba(71,35,43,0.94) 40%,
            rgba(71,35,43,0.55) 60%,
            rgba(71,35,43,0.05) 100%
        );

    pointer-events: none;
}

.table-res-hero-container {
    position: relative;
    z-index: 1;
}

.table-res-hero-content {
    max-width: 670px;
    padding: 165px 0 90px;
}

.table-res-hero-title {
    margin: 0;

    color: var(--res-cream);

    font-family: 'Noto Serif Myanmar', serif;
    font-size: clamp(36px, 4vw, 54px);
    font-weight: 700;
    line-height: 1.85;
}

.table-res-hero-title span {
    display: block;
    color: var(--res-gold);
}

.table-res-hero-description {
    max-width: 550px;
    margin: 0 0 30px;

    color: #E5D8CD;

    font-size: 14px;
    line-height: 2.5;
}

.table-res-btn-gold {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 16px;

    padding: 15px 26px;

    background: var(--res-gold);
    border: 1px solid var(--res-gold);
    border-radius: 4px;

    color: #241713;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;

    transition: background-color .3s ease;
}

.table-res-btn-gold:hover {
    background: #D7B97C;
    color: #241713;
}

/* INTRO */

.table-res-intro {
    padding: 85px 0 40px;
}

.table-res-intro-text {
    max-width: 680px;
    margin: 0 auto;

    color: #E1D1C4;
    font-size: 14px;
    line-height: 2.4;
}

/* BOOKING AREA */

.table-res-booking {
    padding: 55px 0 100px;
}

.table-res-information {
    padding-top: 20px;
}

.table-res-info-title {
    color: var(--res-cream);

    font-family: 'Noto Serif Myanmar', serif;
    font-size: clamp(28px, 3vw, 38px);
    font-weight: 700;
    line-height: 1.9;
}

.table-res-info-description {
    color: #E0D0C3;
    font-size: 14px;
    line-height: 2.4;
}

/* LEFT STEPS */

.table-res-steps {
    margin-top: 38px;
}

.table-res-step {
    display: flex;
    align-items: flex-start;
    gap: 20px;

    padding: 20px 0;

    border-bottom: 1px solid rgba(185,154,91,.2);
}

.table-res-step-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;
    width: 48px;
    height: 48px;

    border: 1px solid rgba(185,154,91,.45);
    border-radius: 50%;

    color: var(--res-gold);
    font-size: 18px;
}

.table-res-step strong {
    display: block;
    margin-bottom: 7px;

    color: var(--res-cream);
    font-size: 14px;
}

.table-res-step p {
    margin: 0;

    color: #D8C6B9;
    font-size: 12px;
    line-height: 2.2;
}

/* PRIVATE EVENT LINK */

.table-res-event-note {
    display: flex;
    align-items: flex-start;
    gap: 16px;

    margin-top: 38px;
    padding: 24px;

    border: 1px solid rgba(185,154,91,.3);
    border-radius: 6px;

    background: rgba(255,255,255,.025);
}

.table-res-event-note > i {
    margin-top: 7px;
    color: var(--res-gold);
    font-size: 22px;
}

.table-res-event-note h3 {
    color: var(--res-cream);

    font-family: 'Noto Serif Myanmar', serif;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.9;
}

.table-res-event-note p {
    color: #D8C6B9;
    font-size: 12px;
    line-height: 2.2;
}

.table-res-event-note a {
    display: inline-flex;
    align-items: center;
    gap: 10px;

    color: var(--res-gold);
    font-size: 12px;
    text-decoration: none;
}

.table-res-event-note a:hover {
    color: #D7B97C;
}

/* FORM CARD */

.table-res-form-card {
    padding: 42px;

    background: #F6EFE3;

    border: 1px solid #D9C6A7;
    border-radius: 8px;

    box-shadow: 0 18px 45px rgba(0,0,0,.13);
}

.table-res-form-header {
    margin-bottom: 30px;
}

.table-res-form-eyebrow {
    display: block;
    margin-bottom: 12px;

    color: #92733E;
    font-family: Georgia, serif;
    font-size: 11px;
    letter-spacing: 2px;
}

.table-res-form-header h2 {
    margin-bottom: 12px;

    color: #47232B;

    font-family: 'Noto Serif Myanmar', serif;
    font-size: 28px;
    font-weight: 700;
    line-height: 1.8;
}

.table-res-form-header p {
    margin: 0;

    color: #76665B;
    font-size: 13px;
    line-height: 2.2;
}

/* INPUT LABELS */

.table-res-label {
    display: block;
    margin-bottom: 10px;

    color: #47232B;
    font-size: 13px;
    font-weight: 700;
}

.table-res-label > span {
    color: #A77D36;
}

.table-res-label small {
    color: #84766E;
    font-size: 11px;
    font-weight: 400;
}

/* INPUTS */

.table-res-input {
    display: block;

    width: 100%;
    min-height: 52px;

    padding: 13px 15px;

    background: #FFFFFF;

    border: 1px solid #D9C6B6;
    border-radius: 4px;

    color: #47232B;
    font-size: 13px;

    outline: none;

    transition: border-color .25s ease,
                box-shadow .25s ease;
}

.table-res-input::placeholder {
    color: #9B8C83;
}

.table-res-input:focus {
    border-color: #B99A5B;

    box-shadow: 0 0 0 3px rgba(185,154,91,.15);
}

.table-res-input.invalid {
    border-color: #B75656;
}

.table-res-textarea {
    resize: vertical;
    min-height: 130px;
}

/* ERRORS */

.table-res-error {
    display: block;
    margin-top: 8px;

    color: #A44444;
    font-size: 12px;
    line-height: 1.8;
}

/* SUBMIT */

.table-res-submit {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;

    width: 100%;
    padding: 16px 25px;

    background: #47232B;

    border: 1px solid #47232B;
    border-radius: 4px;

    color: #F6EFE3;
    font-size: 14px;
    font-weight: 700;

    cursor: pointer;

    transition: background-color .3s ease;
}

.table-res-submit:hover {
    background: #60323D;
}

.table-res-disclaimer {
    margin: 15px 0 0;

    color: #84766E;
    font-size: 11px;
    line-height: 2.2;
    text-align: center;
}

/* SUCCESS / ERROR FEEDBACK */

.table-res-alert {
    display: flex;
    align-items: flex-start;
    gap: 15px;

    padding: 20px;
    margin-bottom: 27px;

    border: 1px solid;
    border-radius: 6px;

    font-size: 13px;
    line-height: 2;
}

.table-res-alert > i {
    margin-top: 4px;
    font-size: 22px;
}

.table-res-alert strong,
.table-res-alert b,
.table-res-alert span {
    display: block;
}

.table-res-alert p {
    margin: 9px 0;
    font-size: 12px;
}

.table-res-alert b {
    font-family: Georgia, serif;
    font-size: 17px;
    overflow-wrap: anywhere;
}

.table-res-alert.success {
    background: #E5F4EB;
    border-color: #A0CDB2;
    color: #28774B;
}

.table-res-alert.error {
    background: #FBE8E8;
    border-color: #E4A5A5;
    color: #A44444;
}

/* PROCESS CARDS */

.table-res-process {
    padding: 0 0 85px;
}

.table-res-process-card {
    height: 100%;

    padding: 32px 26px;

    background: rgba(255,255,255,.025);

    border: 1px solid rgba(185,154,91,.27);
    border-radius: 6px;

    text-align: center;
}

.table-res-process-card > i {
    display: block;
    margin-bottom: 22px;

    color: var(--res-gold);
    font-size: 29px;
}

.table-res-process-card h3 {
    margin-bottom: 14px;

    color: var(--res-cream);

    font-family: 'Noto Serif Myanmar', serif;
    font-size: 19px;
    font-weight: 700;
    line-height: 1.9;
}

.table-res-process-card p {
    margin: 0;

    color: #D8C6B9;
    font-size: 12px;
    line-height: 2.2;
}

/* TABLET */

@media (max-width: 991.98px) {

    .table-res-hero-media {
        width: 82%;
    }

    .table-res-hero-content {
        padding: 155px 0 80px;
    }

    .table-res-form-card {
        padding: 34px;
    }

}

/* MOBILE */

@media (max-width: 767.98px) {

    .table-res-hero {
        min-height: 500px;
    }

    .table-res-hero-media {
        width: 100%;
    }

    .table-res-hero-overlay {
        background:
            linear-gradient(
                180deg,
                rgba(71,35,43,.85) 0%,
                rgba(71,35,43,.88) 45%,
                #47232B 100%
            );
    }

    .table-res-hero-content {
        padding: 145px 0 70px;
    }

    .table-res-hero-title {
        font-size: 30px;
    }

    .table-res-hero-description {
        font-size: 13px;
    }

    .table-res-btn-gold {
        width: 100%;
    }

    .table-res-intro {
        padding: 55px 0 20px;
    }

    .table-res-section-title {
        font-size: 28px;
    }

    .table-res-booking {
        padding: 40px 0 70px;
    }

    .table-res-information {
        padding-top: 0;
    }

    .table-res-form-card {
        padding: 25px 20px;
    }

    .table-res-form-header h2 {
        font-size: 23px;
    }

    .table-res-process {
        padding-bottom: 55px;
    }

}

/* SMALL MOBILE */

@media (max-width: 575.98px) {

    .table-res-form-card {
        padding: 24px 16px;
    }

    .table-res-hero-title {
        font-size: 27px;
    }

}

</style>

@endsection
