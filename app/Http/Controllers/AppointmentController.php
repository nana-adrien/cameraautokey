<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Services\TelegramNotifier;
use App\Support\Garage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Demande de rendez-vous au garage : coordonnées du client et véhicule. */
class AppointmentController extends Controller
{
    public function create(Request $request): View
    {
        return view('pages.garage.appointment', ['selectedService' => $request->query('prestation')]);
    }

    public function store(Request $request, TelegramNotifier $telegram): RedirectResponse
    {
        $appointment = Appointment::create($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[\d\s+().-]{8,}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'brand_model' => ['required', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'between:1950,'.(now()->year + 1)],
            'plate' => ['nullable', 'string', 'max:20'],
            'service' => ['nullable', Rule::in(Garage::slugs())],
            'preferred_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
            'preferred_period' => ['nullable', Rule::in(Appointment::PERIODS)],
            'message' => ['nullable', 'string', 'max:2000'],
        ]));

        $telegram->sendAppointment($appointment);

        return redirect()->route('garage.appointment')->with('appointment_sent', true);
    }
}
