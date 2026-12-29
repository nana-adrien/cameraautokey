<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\JobOffer;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_render_with_site_branding(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $order = $this->makeOrder();
        $message = ContactMessage::create([
            'type' => 'contact',
            'name' => 'Marie Test',
            'email' => 'marie@example.com',
            'message' => 'Bonjour, je souhaite un devis.',
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Voir les statistiques');

        $this->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->reference);

        $this->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('Télécharger le PDF');

        $this->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Tous');

        $this->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertSee('Télécharger le PDF');

        $this->get(route('admin.analytics'))
            ->assertOk()
            ->assertSee('Statistiques visiteurs');
    }

    public function test_login_page_uses_site_logo_and_favicon(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('CAMER AUTO KEY')
            ->assertSee('images/favicon-64.png')
            ->assertSee('admin.css?v=13');
    }

    public function test_confirmation_page_offers_pdf_download(): void
    {
        $order = $this->makeOrder();

        $this->get(URL::signedRoute('orders.confirmation', $order))
            ->assertOk()
            ->assertSee('Télécharger ma demande (PDF)');
    }

    public function test_admin_can_download_message_pdf(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $message = ContactMessage::create([
            'type' => 'contact',
            'name' => 'Marie Test',
            'email' => 'marie@example.com',
            'message' => 'Bonjour, je souhaite un devis.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.messages.pdf', $message));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $response->assertHeader('Content-Disposition', 'attachment; filename="message-'.$message->id.'.pdf"');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_delete_buttons_ask_for_a_translated_confirmation(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $order = $this->makeOrder();
        $message = ContactMessage::create([
            'type' => 'contact',
            'name' => 'Marie Test',
            'email' => 'marie@example.com',
            'message' => 'Bonjour, je souhaite un devis.',
        ]);

        $this->actingAs($admin);

        foreach ([route('admin.orders.show', $order), route('admin.messages.show', $message)] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('data-confirm="Supprimer', false)
                ->assertDontSee('confirm(__(', false);
        }
    }

    public function test_dashboard_lists_everything_waiting_for_an_action(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->makeOrder()->forceFill(['emergency' => true])->save();
        ContactMessage::create([
            'type' => 'professionnel',
            'name' => 'Garage Akwa',
            'email' => 'pro@example.com',
            'message' => 'Nous cherchons un partenaire.',
        ]);
        $offer = JobOffer::factory()->create(['title' => 'Technicien clés auto']);
        JobApplication::factory()->for($offer)->create(['name' => 'Paul Candidat']);
        JobApplication::factory()->for($offer)->create(['read_at' => now()]);
        JobOffer::factory()->create(['is_published' => false]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('À traiter maintenant')
            ->assertSee('Jean Test')
            ->assertSee('Urgence')
            ->assertSee('Garage Akwa')
            ->assertSee('Paul Candidat · Technicien clés auto')
            ->assertSee('Technicien clés auto')
            ->assertSee('1 brouillon(s)')
            ->assertSee(route('admin.job-offers.create'));
    }

    public function test_dashboard_shows_empty_inbox_when_nothing_is_waiting(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Rien en attente')
            ->assertSee('Aucune offre en ligne');
    }

    public function test_admin_dashboard_and_forms_can_be_shown_in_english(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->makeOrder();

        $this->actingAs($admin)->withHeader('Accept-Language', 'en-US,en;q=0.9');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('To handle now')
            ->assertSee('Pending requests')
            ->assertDontSee('À traiter maintenant');

        $this->get(route('admin.job-offers.create'))
            ->assertOk()
            ->assertSee('Job title')
            ->assertSee('Job title — English')
            ->assertDontSee('Intitulé du poste');

        $this->get(route('admin.orders.index'))->assertOk()->assertSee('Pending');
    }

    public function test_admin_language_switcher_is_shown(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('locale.switch', 'en'), false)
            ->assertSee('À traiter maintenant');
    }

    private function makeOrder(): Order
    {
        return Order::create([
            'vehicle_type' => 'auto',
            'need' => 'double',
            'key_type' => 'transponder',
            'desired_key' => 'generic',
            'quantity' => 1,
            'warranty_extension' => false,
            'emergency' => false,
            'plate' => 'LT 123 AB',
            'brand_model' => 'Toyota Corolla',
            'year' => 2015,
            'customer_name' => 'Jean Test',
            'customer_phone' => '+237 600 00 00 00',
            'customer_email' => 'jean@example.com',
            'address' => 'Rue 1',
            'district' => 'Akwa',
            'city' => 'Douala',
            'notes' => 'Clé perdue.',
            'estimated_price' => 40000,
        ]);
    }

    public function test_long_form_is_split_into_steps_without_losing_a_field(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $html = $this->get(route('admin.job-offers.create'))->assertOk()->getContent();

        $this->assertSame(4, substr_count($html, '<fieldset data-step='));
        foreach (['company', 'title', 'slug', 'contract_type', 'location', 'closes_at', 'summary', 'description', 'requirements', 'is_published'] as $field) {
            $this->assertSame(1, substr_count($html, 'name="'.$field.'"'), $field);
        }
    }
}
