<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Validate customer input
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'reservation_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . now('Asia/Yangon')->toDateString(),
            ],

            'reservation_time' => [
                'required',
                'date_format:H:i',
            ],

            'guest_count' => [
                'required',
                'integer',
                'min:1',
                'max:7',
            ],

            'contact_name' => [
                'required',
                'string',
                'max:120',
            ],

            'phone' => [
                'required',
                'string',
                'regex:/^[0-9+()\-\s]{7,25}$/',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'special_requests' => [
                'nullable',
                'string',
                'max:2000',
            ],

        ], [

            'reservation_date.required' =>
                'ရက်စွဲကို ရွေးချယ်ပေးပါ။',

            'reservation_date.after_or_equal' =>
                'ယနေ့ သို့မဟုတ် နောင်လာမည့်ရက်ကို ရွေးပါ။',

            'reservation_time.required' =>
                'အချိန်ကို ရွေးချယ်ပေးပါ။',

            'guest_count.required' =>
                'ဧည့်သည်အရေအတွက် ဖြည့်ပေးပါ။',

            'guest_count.min' =>
                'ဧည့်သည်အနည်းဆုံး ၁ ဦး ရှိရပါမည်။',

            'guest_count.max' =>
                'ဧည့်သည် ၇ ဦးအထိသာ ကြိုတင်မှာယူနိုင်ပါသည်။',

            'contact_name.required' =>
                'အမည် ဖြည့်ပေးပါ။',

            'phone.required' =>
                'ဖုန်းနံပါတ် ဖြည့်ပေးပါ။',

            'phone.regex' =>
                'မှန်ကန်သော ဖုန်းနံပါတ် ဖြည့်ပေးပါ။',

            'email.email' =>
                'မှန်ကန်သော Email Address ဖြည့်ပေးပါ။',

        ]);


        /*
        |--------------------------------------------------------------------------
        | 2. Validate reservation date and time
        |--------------------------------------------------------------------------
        */

        $reservationDateTime = Carbon::parse(
            $validated['reservation_date'] . ' ' .
            $validated['reservation_time'],
            'Asia/Yangon'
        );

        if ($reservationDateTime->lessThanOrEqualTo(
            now('Asia/Yangon')
        )) {
            throw ValidationException::withMessages([
                'reservation_time' =>
                    'အနာဂတ်ရက်စွဲနှင့် အချိန်ကို ရွေးပါ။',
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | 3. Generate duplicate protection key
        |--------------------------------------------------------------------------
        |
        | Identical form data produces the same key.
        | Different booking details produce a different key.
        |
        */

        $bookingData = [
            'contact_name' => $validated['contact_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'reservation_date' => $validated['reservation_date'],
            'reservation_time' => $validated['reservation_time'],
            'guest_count' => (int) $validated['guest_count'],
            'special_requests' => $validated['special_requests'] ?? null,
        ];

        $fingerprint = hash(
            'sha256',
            json_encode(
                $bookingData,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            )
        );

        $lockName = 'table-reservation:' . $fingerprint;


        /*
        |--------------------------------------------------------------------------
        | 4. Prevent concurrent duplicate submissions
        |--------------------------------------------------------------------------
        |
        | Only one request with the same details can
        | execute this block at a time.
        |
        */

        try {

            $reservation = Cache::store('database')
                ->lock($lockName, 30)
                ->block(5, function () use ($validated) {

                    /*
                     * Check for the same booking submitted
                     * within the previous two minutes.
                     */

                    $existingReservation = Reservation::query()
                        ->where(
                            'reservation_date',
                            $validated['reservation_date']
                        )
                        ->whereTime(
                            'reservation_time',
                            $validated['reservation_time']
                        )
                        ->where(
                            'guest_count',
                            $validated['guest_count']
                        )
                        ->where(
                            'contact_name',
                            $validated['contact_name']
                        )
                        ->where(
                            'phone',
                            $validated['phone']
                        )
                        ->where(
                            'email',
                            $validated['email'] ?? null
                        )
                        ->where(
                            'special_requests',
                            $validated['special_requests'] ?? null
                        )
                        ->where(
                            'created_at',
                            '>=',
                            now()->subMinutes(2)
                        )
                        ->latest('id')
                        ->first();

                    if ($existingReservation) {
                        return $existingReservation;
                    }


                    /*
                     * Generate booking reference
                     */

                    do {

                        $bookingReference = 'RS-'
                            . now('Asia/Yangon')->format('Ymd')
                            . '-'
                            . Str::upper(Str::random(10));

                    } while (
                        Reservation::where(
                            'booking_reference',
                            $bookingReference
                        )->exists()
                    );


                    /*
                     * Save new reservation
                     */

                    return Reservation::create([

                        'booking_reference' => $bookingReference,

                        'reservation_date' =>
                            $validated['reservation_date'],

                        'reservation_time' =>
                            $validated['reservation_time'],

                        'guest_count' =>
                            $validated['guest_count'],

                        'contact_name' =>
                            $validated['contact_name'],

                        'phone' =>
                            $validated['phone'],

                        'email' =>
                            $validated['email'] ?? null,

                        'special_requests' =>
                            $validated['special_requests'] ?? null,

                    ]);

                });

        } catch (LockTimeoutException $exception) {

            return redirect()
                ->to(route('reservation') . '#reservation-booking')
                ->withInput()
                ->withErrors([
                    'reservation' =>
                        'Booking တင်သွင်းမှုကို ဆောင်ရွက်နေပါသည်။ ခဏအကြာတွင် ပြန်စစ်ဆေးပေးပါ။',
                ]);

        }


        /*
        |--------------------------------------------------------------------------
        | 5. Display booking reference
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->to(route('reservation') . '#reservation-booking')
            ->with(
                'reservation_booking_success',
                $reservation->booking_reference
            );
    }
}
