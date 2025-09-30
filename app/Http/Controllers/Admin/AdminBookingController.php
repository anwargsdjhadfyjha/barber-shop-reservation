<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Service;

class AdminBookingController extends Controller
{
    // List all bookings
    public function index()
    {
        $bookings = Booking::with('service')->get()->map(function($b){
            return [
                'id' => $b->id,
                'customer_name' => $b->customer_name,
                'customer_phone' => $b->customer_phone,
                'service_name' => $b->service->name,
                'booking_time' => $b->booking_time,
                'status' => $b->status
            ];
        });
        return response()->json($bookings);
    }

    // Delete booking
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();
        return response()->json(['message' => 'Booking deleted']);
    }

    // Update status
    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = $request->status;
        $booking->save();
        return response()->json(['message' => 'Status updated']);
    }
}
