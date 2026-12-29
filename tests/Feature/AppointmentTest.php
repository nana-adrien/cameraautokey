<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_button_opens_the_form_with_the_service_preselected(): void
    {
        $this->get(route('garage'))->assertSee('href="'.route('garage.appointment').'" class="nav-cta"', false);
        $this->get(route('garage.service', 'freinage'))->assertSee(route('garage.appointment', ['prestation' => 'freinage']), false);
        $this->get(route('garage.appointment', ['prestation' => 'freinage']))->assertOk()->assertSee('value="freinage" selected', false);
    }

    public function test_visitor_request_is_saved_and_shown_in_the_dashboard(): void
    {
        $this->post(route('garage.appointment.store'), $this->validData(['status' => 'confirmed']))
            ->assertRedirect(route('garage.appointment'))->assertSessionHas('appointment_sent');

        $appointment = Appointment::sole();
        $this->assertSame('pending', $appointment->status);

        $this->actingAs($this->admin());
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Awa Ngono')->assertSee('Rendez-vous garage');
        $this->get(route('admin.appointments.index'))->assertOk()->assertSee('Toyota Hilux (2018)')->assertSee('Freinage')->assertSee('Matin');
        $this->get(route('admin.appointments.index', ['status' => 'completed']))->assertDontSee('Awa Ngono');
        $this->get(route('admin.appointments.show', $appointment))->assertOk()->assertSee('Bruit au freinage');
        $this->assertNotNull($appointment->fresh()->read_at);
    }

    /** @return array<string, array{0: string, 1: mixed}> */
    public static function invalidFields(): array
    {
        return [
            'nom absent' => ['name', ''],
            'téléphone absent' => ['phone', ''],
            'téléphone sans chiffres' => ['phone', 'appelez-moi'],
            'véhicule absent' => ['brand_model', ''],
            'date passée' => ['preferred_date', '2020-01-01'],
            'prestation inconnue' => ['service', 'inconnue'],
        ];
    }

    #[DataProvider('invalidFields')]
    public function test_invalid_request_is_refused(string $field, mixed $value): void
    {
        $this->post(route('garage.appointment.store'), $this->validData([$field => $value]))->assertSessionHasErrors($field);

        $this->assertDatabaseEmpty('appointments');
    }

    public function test_only_contact_and_vehicle_are_required(): void
    {
        $this->post(route('garage.appointment.store'), ['name' => 'Awa', 'phone' => '690000000', 'brand_model' => 'Kia Rio'])->assertSessionHasNoErrors();

        $this->actingAs($this->admin())->get(route('admin.appointments.show', Appointment::sole()))->assertOk()->assertSee('Kia Rio');
    }

    public function test_admin_can_change_the_status_and_delete(): void
    {
        $appointment = Appointment::factory()->create();
        $this->actingAs($this->admin());

        $this->put(route('admin.appointments.update', $appointment), ['status' => 'confirmed'])->assertSessionHasNoErrors();
        $this->assertSame('confirmed', $appointment->fresh()->status);
        $this->put(route('admin.appointments.update', $appointment), ['status' => 'autre'])->assertSessionHasErrors('status');

        $this->delete(route('admin.appointments.destroy', $appointment))->assertRedirect(route('admin.appointments.index'));
        $this->assertModelMissing($appointment);
    }

    public function test_telegram_receives_the_request_with_escaped_text(): void
    {
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true])]);
        foreach (['telegram_enabled' => '1', 'telegram_chat_id' => '-100123'] as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }
        config(['services.telegram.bot_token' => '123:abc']);

        $this->post(route('garage.appointment.store'), $this->validData(['name' => 'Awa <b>']))->assertSessionHasNoErrors();

        Http::assertSent(fn (Request $request): bool => str_contains((string) $request['text'], 'Awa &lt;b&gt;') && str_contains((string) $request['text'], 'Toyota Hilux'));
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validData(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Awa Ngono', 'phone' => '+237 690 00 00 00', 'email' => 'awa@example.com',
            'brand_model' => 'Toyota Hilux', 'year' => '2018', 'plate' => 'LT 123 AB', 'service' => 'freinage',
            'preferred_date' => now()->addDays(2)->toDateString(), 'preferred_period' => 'morning', 'message' => 'Bruit au freinage',
        ];
    }
}
