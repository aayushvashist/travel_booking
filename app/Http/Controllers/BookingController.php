<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\HotelRoom;
use App\Models\RoomInventory;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        return view('booking.index');
    }

    public function create(Request $request, $hotelRoomId) {
        $room = HotelRoom::with('hotel')->findOrFail($hotelRoomId);
        return view('bookings.create', compact('room'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_type' => 'required',
            'item_id'      => 'nullable',
            'check_in'     => 'nullable|date',
            'check_out'    => 'nullable|date|after_or_equal:check_in',
            'passengers'   => 'required',
            'total_amount' => 'required|numeric'
        ]);

        Booking::create([
            'user_id'       => Auth::id(),
            'booking_type'  => $validated['booking_type'],
            'item_id'       => $validated['item_id'],
            'check_in'      => $validated['check_in'] ?? null,
            'check_out'     => $validated['check_out'] ?? null,
            'passengers'    => $validated['passengers'], // JSON from front-end
            'total_amount'  => $validated['total_amount'],
            'status'        => 'pending'
        ]);

        return redirect()->back()->with('success', 'Booking successful!');
    }

    public function show(Booking $booking){
        $this->authorize('view',$booking);
        return view('bookings.show', compact('booking'));
    }

    public function myBookings(){
        $bookings = Auth::user()->bookings()->latest()->paginate(10);
        return view('bookings.index', compact('bookings'));
    }
}
