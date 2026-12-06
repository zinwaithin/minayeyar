<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventBooking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventBookingController extends Controller
{
    // Show all event bookings
    public function index()
    {
        $bookings = EventBooking::latest()
            ->paginate(10);

        return view(
            'admin.event-bookings.index',
            compact('bookings')
        );
    }

    // Confirm or decline pending bookings
    public function updateStatus(
        Request $request,
        EventBooking $eventBooking
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['confirmed', 'declined']),
            ],
        ]);

        $updated = EventBooking::whereKey($eventBooking->id)
            ->where('status', 'pending')
            ->update([
                'status' => $validated['status'],
            ]);

        if ($updated === 0) {
            return redirect()
                ->route('admin.event-bookings.index')
                ->with(
                    'error',
                    'ဤ Booking ကို စီမံဆောင်ရွက်ပြီးသား ဖြစ်ပါသည်။'
                );
        }

        $message = $validated['status'] === 'confirmed'
            ? 'Booking ကို အောင်မြင်စွာ အတည်ပြုပြီးပါပြီ။'
            : 'Booking ကို ပယ်ချပြီးပါပြီ။ Delete လုပ်လိုပါက Delete Button ကို နှိပ်နိုင်ပါသည်။';

        return redirect()
            ->route('admin.event-bookings.index')
            ->with('success', $message);
    }

    // Permanently delete declined bookings only
    public function destroy(EventBooking $eventBooking)
    {
        $deleted = EventBooking::whereKey($eventBooking->id)
            ->where('status', 'declined')
            ->delete();

        if ($deleted === 0) {
            return redirect()
                ->route('admin.event-bookings.index')
                ->with(
                    'error',
                    'Declined ဖြစ်နေသော Booking များကိုသာ ဖျက်နိုင်ပါသည်။'
                );
        }

        return redirect()
            ->route('admin.event-bookings.index')
            ->with(
                'success',
                'Event Booking ကို Database မှ အပြီးဖျက်ပြီးပါပြီ။'
            );
    }
}
