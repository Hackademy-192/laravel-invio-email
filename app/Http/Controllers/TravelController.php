<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Mail\BookingMail;
use Illuminate\Support\Facades\Mail;

class TravelController extends Controller
{
    private function getTravels()
    {
        return [
            ["id" => 1, "destination" => "Parigi", "duration" => "4 giorni", "price" => 450],
            ["id" => 2, "destination" => "Santorini", "duration" => "7 giorni", "price" => 890],
            ["id" => 3, "destination" => "New York", "duration" => "6 giorni", "price" => 1290],
            ["id" => 4, "destination" => "Tokyo", "duration" => "10 giorni", "price" => 1850],
            ["id" => 5, "destination" => "Marrakech", "duration" => "5 giorni", "price" => 520],
            ["id" => 6, "destination" => "Reykjavik", "duration" => "5 giorni", "price" => 980],
        ];
    }

    public function index()
    {
        return view('travels.index', ['travels' => $this->getTravels()]);
    }

    public function show($id)
    {
        $travel = collect($this->getTravels())->firstWhere('id', (int) $id);

        if (!$travel) {
            abort(404);
        }

        return view('travels.show', ['travel' => $travel]);
    }

    public function booking()
    {
        return view('travels.booking', ['travels' => $this->getTravels()]);
    }

    public function book(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email',
            'travel_id' => 'required|integer',
        ]);

        $travel = collect($this->getTravels())->firstWhere('id', (int) $data['travel_id']);

        if (!$travel) {
            return back()->withErrors(['travel_id' => 'Viaggio non valido.'])->withInput();
        }

        Mail::to($data['email'])->send(new BookingMail($data, $travel));

        return redirect()->route('travels.booking')->with('success', 'Prenotazione inviata! Controlla la tua email.');
    }
}