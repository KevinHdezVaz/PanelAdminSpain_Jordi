<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewReservationMail; // crearás este mailable

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'people' => 'required|integer|min:4|max:10',
            'package' => 'nullable|string',
            'dates' => 'nullable|string',
            'message' => 'required|string',
        ]);

        $reservation = Reservation::create($data);

        // Envío de email a Jordi
        Mail::to('jordi@gravelemporda360.com')->send(new NewReservationMail($reservation));

        return response()->json(['message' => 'Reserva recibida con éxito'], 201);
    }
}