<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    // Show all table reservations
    public function index()
    {
        $reservations = Reservation::latest()
            ->paginate(10);

        return view(
            'admin.reservations.index',
            compact('reservations')
        );
    }

    // Confirm or decline pending reservations
    public function updateStatus(
        Request $request,
        Reservation $reservation
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['confirmed', 'declined']),
            ],
        ]);

        $updated = Reservation::whereKey($reservation->id)
            ->where('status', 'pending')
            ->update([
                'status' => $validated['status'],
            ]);

        if ($updated === 0) {
            return redirect()
                ->route('admin.reservations.index')
                ->with(
                    'error',
                    'ဤ Reservation ကို စီမံဆောင်ရွက်ပြီးသား ဖြစ်ပါသည်။'
                );
        }

        $message = $validated['status'] === 'confirmed'
            ? 'စားပွဲကြိုတင်မှာယူမှုကို အတည်ပြုပြီးပါပြီ။'
            : 'စားပွဲကြိုတင်မှာယူမှုကို ပယ်ချပြီးပါပြီ။ Delete Button ဖြင့် အပြီးဖျက်နိုင်ပါသည်။';

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', $message);
    }

    // Permanently delete declined reservations only
    public function destroy(Reservation $reservation)
    {
        $deleted = Reservation::whereKey($reservation->id)
            ->where('status', 'declined')
            ->delete();

        if ($deleted === 0) {
            return redirect()
                ->route('admin.reservations.index')
                ->with(
                    'error',
                    'Declined ဖြစ်နေသော Reservation များကိုသာ ဖျက်နိုင်ပါသည်။'
                );
        }

        return redirect()
            ->route('admin.reservations.index')
            ->with(
                'success',
                'Table Reservation ကို Database မှ အပြီးဖျက်ပြီးပါပြီ။'
            );
    }
}
