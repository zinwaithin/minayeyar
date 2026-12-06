<?php

namespace App\Http\Controllers;

use App\Models\EventBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Validation\ValidationException;

class EventBookingController extends Controller
{
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Validate Customer Data
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'event_type' => [
                'required',
                'in:birthday,anniversary,celebration,gathering',
            ],

            'event_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . now('Asia/Yangon')->toDateString(),
            ],

            'event_time' => [
                'required',
                'date_format:H:i',
            ],

            'guest_count' => [
                'required',
                'integer',
                'min:2',
                'max:20',
            ],

            'contact_name' => [
                'required',
                'string',
                'max:120',
            ],

            'phone' => [
                'required',
                'string',
                'max:25',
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

        ]);


        /*
        |--------------------------------------------------------------------------
        | 2. Validate Event Date and Time
        |--------------------------------------------------------------------------
        */

        $eventDateTime = Carbon::parse(
            $validated['event_date'] . ' ' .
            $validated['event_time'],
            'Asia/Yangon'
        );

        if ($eventDateTime->lessThanOrEqualTo(
            now('Asia/Yangon')
        )) {

            throw ValidationException::withMessages([
                'event_time' =>
                    'အနာဂတ်ရက်စွဲနှင့် အချိန်ကို ရွေးချယ်ပေးပါ။',
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | 3. Generate Duplicate Protection Key
        |--------------------------------------------------------------------------
        */

        $bookingData = [

            'event_type' =>
                $validated['event_type'],

            'event_date' =>
                $validated['event_date'],

            'event_time' =>
                $validated['event_time'],

            'guest_count' =>
                (int) $validated['guest_count'],

            'contact_name' =>
                $validated['contact_name'],

            'phone' =>
                $validated['phone'],

            'email' =>
                $validated['email'] ?? null,

            'special_requests' =>
                $validated['special_requests'] ?? null,

        ];

        $fingerprint = hash(
            'sha256',
            json_encode(
                $bookingData,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            )
        );

        $lockName = 'event-booking:' . $fingerprint;


        /*
        |--------------------------------------------------------------------------
        | 4. Prevent Duplicate Booking Submissions
        |--------------------------------------------------------------------------
        */

        try {

            $booking = Cache::store('database')
                ->lock($lockName, 30)
                ->block(5, function () use ($validated) {

                    /*
                     * Check for an identical booking
                     * submitted within the last 2 minutes.
                     */

                    $existingBooking = EventBooking::query()

                        ->where(
                            'event_type',
                            $validated['event_type']
                        )

                        ->where(
                            'event_date',
                            $validated['event_date']
                        )

                        ->whereTime(
                            'event_time',
                            $validated['event_time'] . ':00'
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


                    /*
                     * Return existing booking if found.
                     */

                    if ($existingBooking) {
                        return $existingBooking;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | 5. Generate Unique Booking Reference
                    |--------------------------------------------------------------------------
                    */

                    do {

                        $bookingReference = 'EV-'
                            . now('Asia/Yangon')->format('Ymd')
                            . '-'
                            . Str::upper(Str::random(10));

                    } while (
                        EventBooking::where(
                            'booking_reference',
                            $bookingReference
                        )->exists()
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | 6. Save New Booking to Database
                    |--------------------------------------------------------------------------
                    */

                    return EventBooking::create([

                        'booking_reference' =>
                            $bookingReference,

                        'event_type' =>
                            $validated['event_type'],

                        'event_date' =>
                            $validated['event_date'],

                        'event_time' =>
                            $validated['event_time'],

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
                ->to(route('event') . '#event-booking')
                ->withInput()
                ->withErrors([
                    'booking' =>
                        'Booking Request ကို ဆောင်ရွက်နေပါသည်။ ထပ်မံတင်သွင်းမီ စစ်ဆေးပေးပါ။',
                ]);

        }


        /*
        |--------------------------------------------------------------------------
        | 7. Redirect with Booking Reference
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->to(route('event') . '#event-booking')
            ->with(
                'event_booking_success',
                $booking->booking_reference
            );
    }
}
