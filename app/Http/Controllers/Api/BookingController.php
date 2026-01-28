<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Package;

class BookingController extends Controller
{
    // GET /api/bookings
    public function index(Request $request)
    {
        $bookings = Booking::with('package', 'participants')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($bookings);
    }

    // POST /api/bookings
    public function store(Request $request)
    {
        $request->validate([
            'package_id' => 'required',
            'tanggal' => 'required|date',
            'jumlah_orang' => 'required|integer|min:1',
        ]);

        $package = Package::findOrFail($request->package_id);

        $total = $package->harga_mulai * $request->jumlah_orang;

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'package_id' => $request->package_id,
            'tanggal' => $request->tanggal,
            'jumlah_orang' => $request->jumlah_orang,
            'total' => $total,
            'status' => 'active',
        ]);

        return response()->json($booking, 201);
    }

    // GET /api/bookings/{id}
    public function show(Request $request, $id)
    {
        $booking = Booking::with('package', 'participants')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json($booking);
    }

    // PATCH /api/bookings/{id}/cancel
    public function cancel(Request $request, $id)
    {
        $booking = Booking::where('user_id', $request->user()->id)->findOrFail($id);
        $booking->status = 'cancelled';
        $booking->save();

        return response()->json([
            'message' => 'Booking cancelled',
            'data' => $booking
        ]);
    }

    // DELETE /api/bookings/{id}
    public function destroy(Request $request, $id)
    {
        $booking = Booking::where('user_id', $request->user()->id)->findOrFail($id);
        $booking->delete();

        return response()->json(['message' => 'Booking deleted']);
    }
}
