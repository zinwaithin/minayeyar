<?php

namespace App\Http\Controllers;

use App\Models\EventBooking;
use App\Models\Reservation;

class AdminController extends Controller
{
    public function index()
    {
        // Event Booking Statistics
        $totalEventBookings = EventBooking::count();

        $pendingEventBookings = EventBooking::where(
            'status',
            'pending'
        )->count();

        // Table Reservation Statistics
        $totalReservations = Reservation::count();

        $pendingReservations = Reservation::where(
            'status',
            'pending'
        )->count();

        // Combined Pending Requests
        $totalPendingRequests =
            $pendingEventBookings + $pendingReservations;

        // Latest Event Bookings
        $recentEventBookings = EventBooking::latest()
            ->take(5)
            ->get();

        // Latest Table Reservations
        $recentReservations = Reservation::latest()
            ->take(5)
            ->get();

        return view('admin.index', compact(
            'totalEventBookings',
            'pendingEventBookings',
            'totalReservations',
            'pendingReservations',
            'totalPendingRequests',
            'recentEventBookings',
            'recentReservations'
        ));
    }
}
