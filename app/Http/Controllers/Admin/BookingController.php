<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Format;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'format'])->orderBy('id', 'desc')->get();

        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Брони' => null,
        ];

        return view('admin.bookings.index', compact('bookings', 'breadcrumbs'));
    }

    public function create()
    {
        $users = User::where('role', 'user')->get();
        $formats = Format::all();

        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Записи' => route('admin.categories.index'),
            'Создать' => null,
        ];

        return view('admin.bookings.create', compact('users', 'formats', 'breadcrumbs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'format_id' => 'required|exists:formats,id',
            'quantity' => 'required|integer|min:1|max:6',
            'date' => 'required|date',
        ]);

        $format = Format::findOrFail($request->format_id);

        Booking::create([
            'user_id' => $request->user_id,
            'format_id' => $request->format_id,
            'quantity' => $request->quantity,
            'total' => $format->price * $request->quantity,
            'date' => $request->date,
        ]);

        return redirect()->route('admin.bookings.index')->with('success', 'Бронь создана');
    }

    public function edit(Booking $booking)
    {
        $users = User::where('role', 'user')->get();
        $formats = Format::all();
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Записи' => route('admin.categories.index'),
            'Редактировать' => null,
        ];
        
        return view('admin.bookings.edit', compact('booking', 'users', 'formats', 'breadcrumbs'));
    }

    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'format_id' => 'required|exists:formats,id',
            'quantity' => 'required|integer|min:1|max:6',
            'date' => 'required|date',
        ]);

        $format = Format::findOrFail($request->format_id);

        $booking->update([
            'user_id' => $request->user_id,
            'format_id' => $request->format_id,
            'quantity' => $request->quantity,
            'total' => $format->price * $request->quantity,
            'date' => $request->date,
        ]);

        return redirect()->route('admin.bookings.index')->with('success', 'Бронь обновлена');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Бронь удалена');
    }
}