@extends('layouts.admin')

@section('title', 'Dashboard | MIN AYEYAR')
@section('page_title', 'Dashboard')

@section('content')

@php
    $eventTypes = [
        'birthday' => 'မွေးနေ့',
        'anniversary' => 'နှစ်ပတ်လည်',
        'celebration' => 'ဂုဏ်ပြုပွဲ',
        'gathering' => 'သီးသန့်စုဝေးပွဲ',
    ];
@endphp

<div class="admin-dashboard">

    <div class="dashboard-heading">

        <h2>Welcome to MIN AYEYAR</h2>

        <p>Restaurant Booking Management Dashboard</p>

    </div>


    <!-- SUMMARY CARDS -->
    <div class="row g-4">

        <!-- EVENT BOOKINGS -->
        <div class="col-md-6 col-xl-4">

            <div class="dashboard-stat-card">

                <div class="dashboard-stat-icon">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>

                <span>Event Bookings</span>

                <h3>{{ number_format($totalEventBookings) }}</h3>

                <p>
                    Pending: {{ $pendingEventBookings }}
                </p>

            </div>

        </div>


        <!-- TABLE RESERVATIONS -->
        <div class="col-md-6 col-xl-4">

            <div class="dashboard-stat-card">

                <div class="dashboard-stat-icon">
                    <i class="fa-solid fa-utensils"></i>
                </div>

                <span>Table Reservations</span>

                <h3>{{ number_format($totalReservations) }}</h3>

                <p>
                    Pending: {{ $pendingReservations }}
                </p>

            </div>

        </div>


        <!-- PENDING REQUESTS -->
        <div class="col-md-6 col-xl-4">

            <div class="dashboard-stat-card">

                <div class="dashboard-stat-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <span>Pending Requests</span>

                <h3>{{ number_format($totalPendingRequests) }}</h3>

                <p>
                    အတည်ပြုရန် စောင့်ဆိုင်းနေသော
                    Booking စုစုပေါင်း
                </p>

            </div>

        </div>

    </div>


    <!-- RECENT EVENT BOOKINGS -->
    <section class="dashboard-panel">

        <div class="dashboard-panel-header">

            <div>
                <h3>Recent Event Bookings</h3>
                <p>နောက်ဆုံးတင်ထားသော Event Booking များ</p>
            </div>

            <a href="{{ route('admin.event-bookings.index') }}"
               class="dashboard-view-link">

                View All
                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

        <div class="table-responsive">

            <table class="table dashboard-data-table">

                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Event Type</th>
                        <th>Date & Time</th>
                        <th>Guests</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($recentEventBookings as $booking)

                        <tr>

                            <td>
                                <strong class="dashboard-reference">
                                    {{ $booking->booking_reference }}
                                </strong>
                            </td>

                            <td>
                                <strong>{{ $booking->contact_name }}</strong>
                                <small>{{ $booking->phone }}</small>
                            </td>

                            <td>
                                {{ $eventTypes[$booking->event_type] ?? $booking->event_type }}
                            </td>

                            <td>
                                {{ $booking->event_date->format('d M Y') }}
                                <small>
                                    {{ substr($booking->event_time, 0, 5) }}
                                </small>
                            </td>

                            <td>{{ $booking->guest_count }}</td>

                            <td>
                                <span class="dashboard-status dashboard-status-{{ in_array($booking->status, ['pending', 'confirmed', 'declined'], true) ? $booking->status : 'other' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="dashboard-empty">
                                Event Booking မရှိသေးပါ။
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    <!-- RECENT TABLE RESERVATIONS -->
    <section class="dashboard-panel">

        <div class="dashboard-panel-header">

            <div>
                <h3>Recent Table Reservations</h3>

                <p>
                    နောက်ဆုံးတင်ထားသော
                    စားပွဲကြိုတင်မှာယူမှုများ
                </p>
            </div>

            <a href="{{ route('admin.reservations.index') }}"
               class="dashboard-view-link">

                View All
                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

        <div class="table-responsive">

            <table class="table dashboard-data-table">

                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Date & Time</th>
                        <th>Guests</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($recentReservations as $reservation)

                        <tr>

                            <td>
                                <strong class="dashboard-reference">
                                    {{ $reservation->booking_reference }}
                                </strong>
                            </td>

                            <td>
                                <strong>
                                    {{ $reservation->contact_name }}
                                </strong>

                                <small>
                                    {{ $reservation->phone }}
                                </small>
                            </td>

                            <td>
                                {{ $reservation->reservation_date->format('d M Y') }}

                                <small>
                                    {{ substr($reservation->reservation_time, 0, 5) }}
                                </small>
                            </td>

                            <td>
                                {{ $reservation->guest_count }}
                            </td>

                            <td>
                                <span class="dashboard-status dashboard-status-{{ in_array($reservation->status, ['pending', 'confirmed', 'declined'], true) ? $reservation->status : 'other' }}">

                                    {{ ucfirst($reservation->status) }}

                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="dashboard-empty">

                                Table Reservation မရှိသေးပါ။

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

@endsection


@push('styles')

<style>
.admin-dashboard {
    color: #47232B;
}

.dashboard-heading {
    margin-bottom: 30px;
}

.dashboard-heading h2 {
    margin-bottom: 12px;
    color: #47232B;
    font-size: 27px;
    font-weight: 700;
}

.dashboard-heading p {
    margin: 0;
    color: #81736B;
    font-size: 13px;
}

/* SUMMARY */

.dashboard-stat-card {
    height: 100%;
    padding: 28px;
    background: #FFFFFF;
    border: 1px solid #E8DBCA;
    border-radius: 8px;
    box-shadow: 0 5px 20px rgba(71,35,43,.05);
}

.dashboard-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 52px;
    height: 52px;
    margin-bottom: 24px;

    background: #F6EFE3;
    border-radius: 8px;

    color: #B99A5B;
    font-size: 21px;
}

.dashboard-stat-card > span {
    display: block;
    color: #746760;
    font-size: 13px;
    font-weight: 700;
}

.dashboard-stat-card h3 {
    margin: 15px 0;
    color: #47232B;
    font-family: Georgia, serif;
    font-size: 38px;
    font-weight: 700;
}

.dashboard-stat-card p {
    margin: 0;
    color: #81736B;
    font-size: 12px;
    line-height: 2;
}

/* BOOKING PANELS */

.dashboard-panel {
    margin-top: 30px;
    background: #FFFFFF;
    border: 1px solid #E8DBCA;
    border-radius: 8px;
    overflow: hidden;
}

.dashboard-panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    padding: 25px 28px;
    border-bottom: 1px solid #E8DBCA;
}

.dashboard-panel-header h3 {
    margin-bottom: 9px;
    color: #47232B;
    font-size: 19px;
    font-weight: 700;
}

.dashboard-panel-header p {
    margin: 0;
    color: #81736B;
    font-size: 12px;
    line-height: 2;
}

.dashboard-view-link {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #8A6A39;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

.dashboard-view-link:hover {
    color: #47232B;
}

/* TABLES */

.dashboard-data-table {
    width: 100%;
    margin: 0;
    vertical-align: middle;
}

.dashboard-data-table thead th {
    padding: 18px 20px;
    background: #FAF7F1;
    color: #705E55;
    border-bottom: 1px solid #E8DBCA;
    font-size: 12px;
    white-space: nowrap;
}

.dashboard-data-table tbody td {
    padding: 20px;
    color: #574B46;
    background: #FFFFFF;
    border-bottom: 1px solid #F0E7DB;
    font-size: 12px;
    line-height: 1.8;
}

.dashboard-data-table tbody tr:last-child td {
    border-bottom: none;
}

.dashboard-data-table tbody tr:hover td {
    background: #FCF9F4;
}

.dashboard-data-table tbody td strong {
    display: block;
    color: #47232B;
    font-size: 12px;
}

.dashboard-data-table tbody td small {
    display: block;
    margin-top: 5px;
    color: #84766E;
}

.dashboard-data-table tbody td .dashboard-reference {
    color: #8A6A39;
    overflow-wrap: anywhere;
}

.dashboard-status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.dashboard-status-pending {
    background: #FFF2D6;
    color: #966518;
}

.dashboard-status-confirmed {
    background: #E5F4EB;
    color: #28774B;
}

.dashboard-status-declined {
    background: #FBE8E8;
    color: #A44444;
}

.dashboard-status-other {
    background: #EEEEEE;
    color: #555555;
}

.dashboard-data-table tbody td.dashboard-empty {
    padding: 45px 20px;
    text-align: center;
    color: #81736B;
}

@media (max-width: 767.98px) {
    .dashboard-heading h2 {
        font-size: 22px;
    }

    .dashboard-stat-card {
        padding: 23px;
    }

    .dashboard-panel-header {
        padding: 20px;
    }

    .dashboard-data-table thead th,
    .dashboard-data-table tbody td {
        padding: 15px;
    }
}
</style>

@endpush
