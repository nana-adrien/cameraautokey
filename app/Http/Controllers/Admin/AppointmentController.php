<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.appointments.index', [
            'appointments' => Appointment::query()
                ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
            'counts' => Appointment::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(Appointment $appointment): View
    {
        if (! $appointment->read_at) {
            $appointment->update(['read_at' => now()]);
        }

        return view('admin.appointments.show', compact('appointment'));
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $appointment->update($request->validate(['status' => ['required', Rule::in(Appointment::STATUSES)]]));

        return back()->with('success', __('admin.appointments.updated'));
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return redirect()->route('admin.appointments.index')->with('success', __('admin.appointments.deleted'));
    }
}
