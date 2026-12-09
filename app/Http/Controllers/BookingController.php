<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create() {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Войдите, чтобы продолжить');
        }
        return view('booking');
    }
}