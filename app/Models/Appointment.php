<?php

namespace App\Models;

use App\Support\Garage;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Demande de rendez-vous au garage 3K AUTO SERVICES. */
class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use HasFactory;

    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    public const PERIODS = ['morning', 'afternoon'];

    protected $fillable = [
        'name', 'phone', 'email', 'brand_model', 'year', 'plate', 'service',
        'preferred_date', 'preferred_period', 'message', 'status', 'read_at',
    ];

    protected $attributes = ['status' => 'pending'];

    protected function casts(): array
    {
        return ['preferred_date' => 'date', 'read_at' => 'datetime'];
    }

    public function statusLabel(): string
    {
        return __('common.appointments.statuses.'.$this->status);
    }

    public function serviceLabel(): ?string
    {
        return $this->service === null ? null : (Garage::service($this->service)['title'] ?? $this->service);
    }

    public function vehicleLabel(): string
    {
        return $this->brand_model.($this->year ? " ({$this->year})" : '').($this->plate ? " · {$this->plate}" : '');
    }

    /** Jour et moment souhaités, ou null si le client n'a pas de préférence. */
    public function slotLabel(): ?string
    {
        $period = $this->preferred_period ? __('common.appointments.periods.'.$this->preferred_period) : null;

        return implode(' · ', array_filter([$this->preferred_date?->translatedFormat('l j F Y'), $period])) ?: null;
    }
}
