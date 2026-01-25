<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewReservationToAdmin;
use App\Mail\ReservationConfirmationToClient;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:50',
            'people' => 'required|integer|min:4|max:10',
            'package' => 'nullable|string|max:255',
            'dates' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $reservation = Reservation::create($data);

        // Email a Jordi
        Mail::to('jordi@gravelemporda360.com')->send(new NewReservationToAdmin($reservation));

        // Email de confirmación al cliente
        Mail::to($data['email'])->send(new ReservationConfirmationToClient($reservation));

        return response()->json(['message' => 'Reserva recibida con éxito'], 201);
    }
}