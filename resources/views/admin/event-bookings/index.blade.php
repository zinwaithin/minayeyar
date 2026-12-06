@extends('layouts.admin')

@section('title', 'Event Bookings | MIN AYEYAR')
@section('page_title', 'Event Bookings')

@section('content')

@php
    $eventTypes = [
        'birthday' => 'မွေးနေ့',
        'anniversary' => 'နှစ်ပတ်လည်',
        'celebration' => 'ဂုဏ်ပြုပွဲ',
        'gathering' => 'သီးသန့်စုဝေးပွဲ',
    ];
@endphp

<div class="admin-event-page">

    <!-- PAGE HEADER -->
    <div class="admin-event-heading">

        <div>
            <h2>Event Booking Management</h2>

            <p>
                သီးသန့်အခမ်းအနား Booking Request များကို
                စစ်ဆေးပြီး စီမံခန့်ခွဲရန်။
            </p>
        </div>

        <span class="admin-event-total">
            Total: {{ $bookings->total() }}
        </span>

    </div>


    <!-- SUCCESS MESSAGE -->
    @if (session('success'))

        <div class="admin-event-alert success"
             role="status">

            <i class="fa-solid fa-circle-check"></i>

            <span>{{ session('success') }}</span>

        </div>

    @endif


    <!-- ERROR MESSAGE -->
    @if (session('error'))

        <div class="admin-event-alert error"
             role="alert">

            <i class="fa-solid fa-circle-exclamation"></i>

            <span>{{ session('error') }}</span>

        </div>

    @endif

    @if ($errors->any())

        <div class="admin-event-alert error"
             role="alert">

            {{ $errors->first() }}

        </div>

    @endif


    <!-- BOOKINGS CARD -->
    <div class="admin-event-card">

        <div class="admin-event-card-header">

            <h3>All Event Bookings</h3>

            <p>
                Pending, Confirmed နှင့် Declined Booking များကို
                စီမံခန့်ခွဲနိုင်ပါသည်။
            </p>

        </div>


        <div class="table-responsive">

            <table class="table admin-event-table">

                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Event Type</th>
                        <th>Date & Time</th>
                        <th>Guests</th>
                        <th>Requests</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($bookings as $booking)

                        @php
                            $statusClass = match ($booking->status) {
                                'pending' => 'pending',
                                'confirmed' => 'confirmed',
                                'declined' => 'declined',
                                default => 'other',
                            };
                        @endphp

                        <tr>

                            <!-- REFERENCE -->
                            <td>
                                <strong class="admin-event-ref">
                                    {{ $booking->booking_reference }}
                                </strong>
                            </td>


                            <!-- CUSTOMER -->
                            <td>

                                <strong class="admin-event-name">
                                    {{ $booking->contact_name }}
                                </strong>

                                <span class="admin-event-detail">
                                    {{ $booking->phone }}
                                </span>

                                @if ($booking->email)

                                    <span class="admin-event-detail">
                                        {{ $booking->email }}
                                    </span>

                                @endif

                            </td>


                            <!-- EVENT TYPE -->
                            <td>
                                {{ $eventTypes[$booking->event_type] ?? $booking->event_type }}
                            </td>


                            <!-- DATE / TIME -->
                            <td>

                                <strong class="admin-event-name">
                                    {{ $booking->event_date->format('d M Y') }}
                                </strong>

                                <span class="admin-event-detail">
                                    {{ substr($booking->event_time, 0, 5) }}
                                </span>

                            </td>


                            <!-- GUESTS -->
                            <td>
                                {{ $booking->guest_count }}
                            </td>


                            <!-- REQUESTS -->
                            <td>

                                <p class="admin-event-request">
                                    {{ $booking->special_requests ?: '—' }}
                                </p>

                            </td>


                            <!-- STATUS -->
                            <td>

                                <span class="admin-event-status {{ $statusClass }}">
                                    {{ ucfirst($booking->status) }}
                                </span>

                            </td>


                            <!-- ACTIONS -->
                            <td>

                                @if ($booking->status === 'pending')

                                    <div class="admin-event-actions">

                                        <!-- CONFIRM -->
                                        <form
                                            action="{{ route('admin.event-bookings.update-status', $booking) }}"
                                            method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="hidden"
                                                name="status"
                                                value="confirmed">

                                            <button
                                                type="submit"
                                                class="admin-event-btn confirm"
                                                onclick="return confirm('ဤ Booking ကို အတည်ပြုမလား?')">

                                                <i class="fa-solid fa-check"></i>
                                                Confirm

                                            </button>

                                        </form>


                                        <!-- DECLINE -->
                                        <form
                                            action="{{ route('admin.event-bookings.update-status', $booking) }}"
                                            method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="hidden"
                                                name="status"
                                                value="declined">

                                            <button
                                                type="submit"
                                                class="admin-event-btn decline"
                                                onclick="return confirm('ဤ Booking ကို ပယ်ချမလား?')">

                                                <i class="fa-solid fa-xmark"></i>
                                                Decline

                                            </button>

                                        </form>

                                    </div>


                                @elseif ($booking->status === 'declined')

                                    <!-- DELETE DECLINED BOOKING -->
                                    <form
                                        action="{{ route('admin.event-bookings.destroy', $booking) }}"
                                        method="POST"
                                        onsubmit="return confirm('ဤ Declined Booking ကို Database မှ အပြီးဖျက်မလား? ပြန်လည်ရယူ၍မရပါ။')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="admin-event-btn delete">

                                            <i class="fa-solid fa-trash-can"
                                               aria-hidden="true"></i>

                                            Delete

                                        </button>

                                    </form>


                                @elseif ($booking->status === 'confirmed')

                                    <span class="admin-event-processed">

                                        <i class="fa-solid fa-lock"></i>

                                        Processed

                                    </span>


                                @else

                                    <span class="admin-event-processed">
                                        No action
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="admin-event-empty">

                                <i class="fa-solid fa-inbox"></i>

                                <p>
                                    Event Booking မရှိသေးပါ။
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->
        @if ($bookings->hasPages())

            <div class="admin-event-pagination">
                {{ $bookings->links('pagination::bootstrap-5') }}
            </div>

        @endif

    </div>

</div>

@endsection


@push('styles')

<style>
/* ==========================================
   ADMIN EVENT BOOKING MANAGEMENT
========================================== */

.admin-event-page {
    color: #47232B;
}

/* PAGE HEADER */

.admin-event-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
}

.admin-event-heading h2 {
    margin-bottom: 10px;
    color: #47232B;
    font-size: 26px;
    font-weight: 700;
}

.admin-event-heading p {
    margin: 0;
    color: #81736B;
    font-size: 13px;
    line-height: 2;
}

.admin-event-total {
    padding: 10px 18px;
    background: #FFFFFF;
    border: 1px solid #E8DBCA;
    border-radius: 30px;
    color: #8A6A39;
    font-size: 13px;
    font-weight: 700;
}

/* ALERTS */

.admin-event-alert {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    margin-bottom: 22px;
    border: 1px solid;
    border-radius: 6px;
    font-size: 13px;
    line-height: 2;
}

.admin-event-alert.success {
    background: #E5F4EB;
    border-color: #9AC9AD;
    color: #28774B;
}

.admin-event-alert.error {
    background: #FBE8E8;
    border-color: #E5A5A5;
    color: #A44444;
}

/* MAIN CARD */

.admin-event-card {
    background: #FFFFFF;
    border: 1px solid #E8DBCA;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(71,35,43,.04);
}

.admin-event-card-header {
    padding: 28px;
    border-bottom: 1px solid #E8DBCA;
}

.admin-event-card-header h3 {
    margin-bottom: 10px;
    color: #47232B;
    font-size: 19px;
    font-weight: 700;
}

.admin-event-card-header p {
    margin: 0;
    color: #81736B;
    font-size: 12px;
    line-height: 2;
}

/* TABLE */

.admin-event-table {
    width: 100%;
    margin: 0;
    vertical-align: middle;
}

.admin-event-table thead th {
    padding: 18px 20px;
    background: #FAF7F1;
    color: #705E55;
    border-bottom: 1px solid #E8DBCA;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.admin-event-table tbody td {
    padding: 19px 20px;
    background: #FFFFFF;
    color: #574B46;
    border-bottom: 1px solid #F0E7DB;
    font-size: 12px;
    line-height: 1.9;
    vertical-align: middle;
}

.admin-event-table tbody tr:last-child td {
    border-bottom: none;
}

.admin-event-table tbody tr:hover td {
    background: #FCF9F4;
}

/* BOOKING INFORMATION */

.admin-event-ref {
    color: #8A6A39;
    font-family: Arial, sans-serif;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.admin-event-name {
    display: block;
    color: #47232B;
    font-size: 13px;
    font-weight: 700;
}

.admin-event-detail {
    display: block;
    margin-top: 5px;
    color: #84766E;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.admin-event-request {
    max-width: 240px;
    margin: 0;
    overflow-wrap: anywhere;
}

/* STATUS */

.admin-event-status {
    display: inline-block;
    padding: 7px 13px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.admin-event-status.pending {
    background: #FFF2D6;
    color: #966518;
}

.admin-event-status.confirmed {
    background: #E5F4EB;
    color: #28774B;
}

.admin-event-status.declined {
    background: #FBE8E8;
    color: #A44444;
}

.admin-event-status.other {
    background: #EEEEEE;
    color: #555555;
}

/* ACTION BUTTONS */

.admin-event-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 105px;
}

.admin-event-actions form {
    margin: 0;
}

.admin-event-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    width: 100%;
    min-width: 105px;
    padding: 9px 13px;
    border: 1px solid;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.admin-event-btn.confirm {
    background: #28774B;
    border-color: #28774B;
    color: #FFFFFF;
}

.admin-event-btn.confirm:hover {
    background: #1D5A37;
}

.admin-event-btn.decline {
    background: #FFFFFF;
    border-color: #D8A5A5;
    color: #A44444;
}

.admin-event-btn.decline:hover {
    background: #FBE8E8;
}

/* DELETE */

.admin-event-btn.delete {
    background: #A44444;
    border-color: #A44444;
    color: #FFFFFF;
}

.admin-event-btn.delete:hover {
    background: #822D2D;
    border-color: #822D2D;
}

.admin-event-processed {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #8A7B72;
    font-size: 11px;
    white-space: nowrap;
}

/* EMPTY STATE */

.admin-event-table tbody td.admin-event-empty {
    padding: 65px 20px;
    text-align: center;
}

.admin-event-empty i {
    display: block;
    margin-bottom: 15px;
    color: #B99A5B;
    font-size: 35px;
}

.admin-event-empty p {
    margin: 0;
    color: #81736B;
}

/* PAGINATION */

.admin-event-pagination {
    display: flex;
    justify-content: flex-end;
    padding: 24px;
    border-top: 1px solid #E8DBCA;
}

.admin-event-pagination .pagination {
    margin: 0;
}

.admin-event-pagination .page-link {
    color: #47232B;
}

.admin-event-pagination .page-item.active .page-link {
    background: #B99A5B;
    border-color: #B99A5B;
    color: #241713;
}

/* RESPONSIVE */

@media (max-width: 767.98px) {
    .admin-event-heading h2 {
        font-size: 22px;
    }

    .admin-event-card-header {
        padding: 20px;
    }

    .admin-event-table thead th,
    .admin-event-table tbody td {
        padding: 15px;
    }

    .admin-event-pagination {
        justify-content: center;
    }
}
</style>

@endpush
