<?php

namespace App\Http\Controllers\Admin;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class ReservationController extends Controller
{
    /**
     * Lista todas las reservas
     */
    public function index()
    {
        $reservations = Reservation::orderBy('created_at', 'desc')->paginate(10);  // ← Aquí está el cambio
        return view('admin.reservations.index', compact('reservations'));
    }

    public function createPaymentIntent(Request $request)
{
    Stripe::setApiKey(env('STRIPE_KEY'));

    $request->validate([
        'amount' => 'required|numeric|min:1', // en centavos
        'currency' => 'required|string|size:3',
        'metadata' => 'array',
    ]);

    try {
        $intent = PaymentIntent::create([
            'amount' => $request->amount, // ej. 20000 = 200.00 €
            'currency' => $request->currency ?? 'eur',
            'metadata' => $request->metadata ?? [],
        ]);

        return response()->json([
            'clientSecret' => $intent->client_secret,
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 400);
    }
}


    /**
     * Muestra detalle de una reserva
     */
    public function show($id)
    {
        $reservation = Reservation::findOrFail($id);
        return view('admin.reservations.show', compact('reservation'));
    }

    
    public function exportCsv()
{
    $reservations = Reservation::orderBy('created_at', 'desc')->get();

    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="reservas-' . now()->format('Y-m-d') . '.csv"',
    ];

    $callback = function () use ($reservations) {
        $file = fopen('php://output', 'w');
        fputcsv($file, ['Fecha', 'Nombre', 'Email', 'Personas', 'Paquete', 'Estado']);

        foreach ($reservations as $res) {
            fputcsv($file, [
                $res->created_at->format('d/m/Y H:i'),
                $res->name,
                $res->email,
                $res->people,
                $res->package ?: 'Personalizado',
                ucfirst($res->status),
            ]);
        }

        fclose($file);
    };

    return Response::stream($callback, 200, $headers);
}

public function exportPdf()
{
    $reservations = Reservation::orderBy('created_at', 'desc')->get();

    $pdf = Pdf::loadView('admin.reservations.pdf-export', compact('reservations'))
              ->setPaper('a4', 'landscape');

    return $pdf->download('reservas-' . now()->format('Y-m-d') . '.pdf');
}


    /**
     * Actualiza el estado (pendiente, confirmada, cancelada)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pendiente,confirmada,cancelada'
        ]);

        $reservation = Reservation::findOrFail($id);
        $reservation->status = $request->status;
        $reservation->save();

        return back()->with('success', 'Estado de la reserva actualizado');
    }

    /**
     * Elimina una reserva
     */
    public function destroy($id)
    {
        Reservation::findOrFail($id)->delete();
        return back()->with('success', 'Reserva eliminada correctamente');
    }
}