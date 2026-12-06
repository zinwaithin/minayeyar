@extends('layouts.admin')

@section('title', 'Table Reservations | MIN AYEYAR')
@section('page_title', 'Table Reservations')

@section('content')

<div class="admin-reservations-page">

    <!-- PAGE HEADER -->
    <div class="res-page-heading">

        <div>
            <h2>Table Reservation Management</h2>

            <p>
                စားပွဲကြိုတင်မှာယူမှုများကို
                စစ်ဆေးပြီး စီမံခန့်ခွဲရန်။
            </p>
        </div>

        <span class="res-total">
            Total: {{ $reservations->total() }}
        </span>

    </div>


    <!-- SUCCESS MESSAGE -->
    @if (session('success'))

        <div class="res-alert res-alert-success"
             role="status">

            <i class="fa-solid fa-circle-check"></i>

            {{ session('success') }}

        </div>

    @endif


    <!-- ERROR MESSAGE -->
    @if (session('error'))

        <div class="res-alert res-alert-error"
             role="alert">

            <i class="fa-solid fa-circle-exclamation"></i>

            {{ session('error') }}

        </div>

    @endif

    @if ($errors->any())

        <div class="res-alert res-alert-error"
             role="alert">

            {{ $errors->first() }}

        </div>

    @endif


    <!-- RESERVATION CARD -->
    <div class="res-table-card">

        <div class="res-table-heading">

            <h3>All Table Reservations</h3>

            <p>
                Customer များထံမှ ရရှိထားသော
                Reservation Request များ
            </p>

        </div>


        <div class="table-responsive">

            <table class="table res-table">

                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Date & Time</th>
                        <th>Guests</th>
                        <th>Special Requests</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($reservations as $reservation)

                        @php
                            $statusClass = match ($reservation->status) {
                                'pending' => 'pending',
                                'confirmed' => 'confirmed',
                                'declined' => 'declined',
                                default => 'other',
                            };
                        @endphp

                        <tr>

                            <!-- REFERENCE -->
                            <td>
                                <strong class="res-reference">
                                    {{ $reservation->booking_reference }}
                                </strong>
                            </td>


                            <!-- CUSTOMER -->
                            <td>

                                <strong class="res-customer">
                                    {{ $reservation->contact_name }}
                                </strong>

                                <span class="res-detail">
                                    {{ $reservation->phone }}
                                </span>

                                @if ($reservation->email)

                                    <span class="res-detail">
                                        {{ $reservation->email }}
                                    </span>

                                @endif

                            </td>


                            <!-- DATE & TIME -->
                            <td>

                                <strong class="res-customer">
                                    {{ $reservation->reservation_date->format('d M Y') }}
                                </strong>

                                <span class="res-detail">
                                    {{ substr($reservation->reservation_time, 0, 5) }}
                                </span>

                            </td>


                            <!-- GUEST COUNT -->
                            <td>
                                {{ $reservation->guest_count }}
                            </td>


                            <!-- SPECIAL REQUESTS -->
                            <td>

                                <p class="res-request">
                                    {{ $reservation->special_requests ?: '—' }}
                                </p>

                            </td>


                            <!-- STATUS -->
                            <td>

                                <span class="res-status {{ $statusClass }}">
                                    {{ ucfirst($reservation->status) }}
                                </span>

                            </td>


                            <!-- ACTIONS -->
                            <td>

                                @if ($reservation->status === 'pending')

                                    <div class="res-actions">

                                        <!-- CONFIRM -->
                                        <form
                                            action="{{ route('admin.reservations.update-status', $reservation) }}"
                                            method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="hidden"
                                                name="status"
                                                value="confirmed">

                                            <button
                                                type="submit"
                                                class="res-action-btn res-confirm"
                                                onclick="return confirm('ဤစားပွဲ Booking ကို အတည်ပြုမလား?')">

                                                <i class="fa-solid fa-check"></i>
                                                Confirm

                                            </button>

                                        </form>


                                        <!-- DECLINE -->
                                        <form
                                            action="{{ route('admin.reservations.update-status', $reservation) }}"
                                            method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="hidden"
                                                name="status"
                                                value="declined">

                                            <button
                                                type="submit"
                                                class="res-action-btn res-decline"
                                                onclick="return confirm('ဤစားပွဲ Booking ကို ပယ်ချမလား?')">

                                                <i class="fa-solid fa-xmark"></i>
                                                Decline

                                            </button>

                                        </form>

                                    </div>


                                @elseif ($reservation->status === 'declined')

                                    <!-- DELETE DECLINED RESERVATION -->
                                    <form
                                        action="{{ route('admin.reservations.destroy', $reservation) }}"
                                        method="POST"
                                        onsubmit="return confirm('ဤ Declined Reservation ကို Database မှ အပြီးဖျက်မလား? ပြန်လည်ရယူ၍မရပါ။')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="res-action-btn res-delete">

                                            <i class="fa-solid fa-trash-can"></i>

                                            Delete

                                        </button>

                                    </form>


                                @elseif ($reservation->status === 'confirmed')

                                    <span class="res-processed">

                                        <i class="fa-solid fa-lock"></i>

                                        Processed

                                    </span>


                                @else

                                    <span class="res-processed">
                                        No action
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="res-empty">

                                <i class="fa-solid fa-inbox"></i>

                                <p>
                                    Table Reservation မရှိသေးပါ။
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->
        @if ($reservations->hasPages())

            <div class="res-pagination">
                {{ $reservations->links('pagination::bootstrap-5') }}
            </div>

        @endif

    </div>

</div>

@endsection


@push('styles')

<style>
/* ==========================================
   ADMIN TABLE RESERVATIONS
========================================== */

.admin-reservations-page {
    color: #47232B;
}

/* PAGE HEADER */

.res-page-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
}

.res-page-heading h2 {
    margin-bottom: 10px;
    color: #47232B;
    font-size: 26px;
    font-weight: 700;
}

.res-page-heading p,
.res-table-heading p {
    margin: 0;
    color: #81736B;
    font-size: 13px;
    line-height: 2;
}

.res-total {
    padding: 10px 18px;
    background: #FFFFFF;
    border: 1px solid #E8DBCA;
    border-radius: 30px;
    color: #8A6A39;
    font-size: 13px;
    font-weight: 700;
}

/* ALERTS */

.res-alert {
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

.res-alert-success {
    background: #E5F4EB;
    border-color: #9AC9AD;
    color: #28774B;
}

.res-alert-error {
    background: #FBE8E8;
    border-color: #E5A5A5;
    color: #A44444;
}

/* MAIN CARD */

.res-table-card {
    background: #FFFFFF;
    border: 1px solid #E8DBCA;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(71,35,43,.05);
}

.res-table-heading {
    padding: 26px 28px;
    border-bottom: 1px solid #E8DBCA;
}

.res-table-heading h3 {
    margin-bottom: 10px;
    color: #47232B;
    font-size: 19px;
    font-weight: 700;
}

/* TABLE */

.res-table {
    width: 100%;
    margin: 0;
    vertical-align: middle;
}

.res-table thead th {
    padding: 18px 20px;
    background: #FAF7F1;
    color: #705E55;
    border-bottom: 1px solid #E8DBCA;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.res-table tbody td {
    padding: 19px 20px;
    background: #FFFFFF;
    color: #574B46;
    border-bottom: 1px solid #F0E7DB;
    font-size: 12px;
    line-height: 1.9;
    vertical-align: middle;
}

.res-table tbody tr:last-child td {
    border-bottom: none;
}

.res-table tbody tr:hover td {
    background: #FCF9F4;
}

/* DETAILS */

.res-reference {
    color: #8A6A39;
    font-family: Arial, sans-serif;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.res-customer {
    display: block;
    color: #47232B;
    font-size: 13px;
}

.res-detail {
    display: block;
    margin-top: 5px;
    color: #84766E;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.res-request {
    max-width: 240px;
    margin: 0;
    overflow-wrap: anywhere;
}

/* STATUS */

.res-status {
    display: inline-block;
    padding: 7px 13px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.res-status.pending {
    background: #FFF2D6;
    color: #966518;
}

.res-status.confirmed {
    background: #E5F4EB;
    color: #28774B;
}

.res-status.declined {
    background: #FBE8E8;
    color: #A44444;
}

.res-status.other {
    background: #EEEEEE;
    color: #555555;
}

/* ACTION BUTTONS */

.res-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 105px;
}

.res-actions form {
    margin: 0;
}

.res-action-btn {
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

/* CONFIRM */

.res-confirm {
    background: #28774B;
    border-color: #28774B;
    color: #FFFFFF;
}

.res-confirm:hover {
    background: #1D5A37;
}

/* DECLINE */

.res-decline {
    background: #FFFFFF;
    border-color: #D8A5A5;
    color: #A44444;
}

.res-decline:hover {
    background: #FBE8E8;
}

/* DELETE */

.res-delete {
    background: #A44444;
    border-color: #A44444;
    color: #FFFFFF;
}

.res-delete:hover {
    background: #822D2D;
    border-color: #822D2D;
}

/* PROCESSED */

.res-processed {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #8A7B72;
    font-size: 11px;
    white-space: nowrap;
}

/* EMPTY STATE */

.res-table tbody td.res-empty {
    padding: 65px 20px;
    text-align: center;
}

.res-empty i {
    display: block;
    margin-bottom: 15px;
    color: #B99A5B;
    font-size: 35px;
}

.res-empty p {
    margin: 0;
    color: #81736B;
}

/* PAGINATION */

.res-pagination {
    display: flex;
    justify-content: flex-end;
    padding: 24px;
    border-top: 1px solid #E8DBCA;
}

.res-pagination .pagination {
    margin: 0;
}

.res-pagination .page-link {
    color: #47232B;
}

.res-pagination .page-item.active .page-link {
    background: #B99A5B;
    border-color: #B99A5B;
    color: #241713;
}

/* RESPONSIVE */

@media (max-width: 767.98px) {
    .res-page-heading h2 {
        font-size: 22px;
    }

    .res-table-heading {
        padding: 20px;
    }

    .res-table thead th,
    .res-table tbody td {
        padding: 14px;
    }

    .res-pagination {
        justify-content: center;
    }
}
</style>

@endpush
