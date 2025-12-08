<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\HotelRoom;
use App\Models\RoomInventory;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        return view('booking.index');
    }

    public function createHotelBooking($id)
    {
        $hotel = Hotel::with('location')->findOrFail($id);

        // defaults (optional) - you can prefill with today's date + tomorrow
        $defaultCheckIn = now()->addDays(1)->format('Y-m-d');
        $defaultCheckOut = now()->addDays(2)->format('Y-m-d');

        return view('frontend.booking.create', compact('hotel','defaultCheckIn','defaultCheckOut'));
    }

    public function create(Request $request, $hotelRoomId) {
        $room = HotelRoom::with('hotel')->findOrFail($hotelRoomId);
        return view('bookings.create', compact('room'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'booking_type' => ['required', Rule::in(['hotel','flight','bus','cab','package'])],
            'item_id' => 'nullable|integer',
            'check_in' => 'nullable|date',
            'check_out' => 'nullable|date|after_or_equal:check_in',
            'passengers' => 'nullable',
            'total_amount' => 'required|numeric|min:0',
        ]);

        // normalize passengers: if array => json, if text => try decode or store as text
        $passengers = $data['passengers'] ?? null;
        if (is_array($passengers)) {
            $passengersJson = json_encode($passengers);
        } elseif ($passengers && $this->isJson($passengers)) {
            $passengersJson = $passengers;
        } else {
            // allow comma separated names
            $passengersJson = $passengers ? json_encode(['names' => explode(',', $passengers)]) : null;
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'booking_type' => $data['booking_type'],
            'item_id' => $data['item_id'] ?? null,
            'check_in' => $data['check_in'] ?? null,
            'check_out' => $data['check_out'] ?? null,
            'passengers' => $passengersJson,
            'total_amount' => $data['total_amount'],
            'status' => 'pending',
            'payment_id' => null,
        ]);

        return redirect()->route('user.bookings')->with('success','Booking confirmed (pending).');
    }

    public function myBookings()
    {
        $bookings = Booking::where('user_id', Auth::id())->with('hotel')->latest()->paginate(12);
        return view('frontend.booking.my_bookings', compact('bookings'));
    }

    public function show(Booking $booking){
        $this->authorize('view',$booking);
        return view('bookings.show', compact('booking'));
    }

     private function isJson($string) {
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    
}
