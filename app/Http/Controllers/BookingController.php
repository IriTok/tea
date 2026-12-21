<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Format;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create()
    {
        $formats = Format::all();
        $user = Auth::user();

        $availableDates = [];
        $start = Carbon::today();
        for ($i = 0; $i < 14; $i++) {
            $availableDates[] = $start->copy()->addDays($i)->format('Y-m-d');
        }

        $breadcrumbs = [
            'Главная' => route('home'),
            'Забронировать' => null,
        ];

        return view('booking', compact('formats', 'user', 'availableDates', 'breadcrumbs'));
    }

    public function availableTimes(Request $request)
    {
        $date = $request->query('date');

        $booked = Booking::whereDate('date', $date)
            ->pluck('date')
            ->map(fn($d) => Carbon::parse($d)->format('H:i'))
            ->toArray();

        $times = [];
        for ($h = 10; $h <= 22; $h++) {
            $times[] = sprintf('%02d:00', $h);
            $times[] = sprintf('%02d:30', $h);
        }

        $available = array_values(array_diff($times, $booked));

        return response()->json($available);
    }

    public function store(Request $request)
    {
        $request->validate([
            'format_id' => 'required|exists:formats,id',
            'quantity' => 'required|integer|min:1|max:6',
            'date' => 'required|date_format:Y-m-d',
            'time' => 'required|date_format:H:i',
        ], [
            'format_id.required' => 'Выберите формат церемонии'
        ]);

        $format = Format::findOrFail($request->format_id);

        $datetime = Carbon::createFromFormat('Y-m-d H:i', $request->date . ' ' . $request->time);

        Booking::create([
            'user_id' => Auth::id(),
            'format_id' => $format->id,
            'quantity' => $request->quantity,
            'total' => $format->price * $request->quantity,
            'date' => $datetime,
        ]);

        return redirect()->route('profile.bookings')->with('success', 'Бронь оформлена');
    }

    public function history()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with('format')
            ->orderBy('date', 'desc')
            ->get();

        $breadcrumbs = [
            'Главная' => route('home'),
            'Записи' => null,
        ];

        return view('profile.bookings', compact('bookings', 'breadcrumbs'));
    }

    public function cancel($id)
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);
        $booking->delete();

        return redirect()->back()->with('success', 'Бронь отменена');
    }
}