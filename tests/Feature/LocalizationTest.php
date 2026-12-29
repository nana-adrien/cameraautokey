<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Faq;
use App\Models\JobOffer;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\EnglishContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_french_browser_gets_french_home_page(): void
    {
        $this->withHeader('Accept-Language', 'fr-FR,fr;q=0.9')
            ->get(route('home'))
            ->assertOk()
            ->assertSee('lang="fr-CM"', false)
            ->assertSee('Refaire ma clé')
            ->assertDontSee('Remake my key');
    }

    public function test_switching_to_english_translates_the_home_page(): void
    {
        $this->get(route('locale.switch', 'en'))
            ->assertRedirect()
            ->assertCookie('locale', 'en');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('lang="en-CM"', false)
            ->assertSee(__('home.hero.cta', [], 'en'))
            ->assertSee(__('common.nav.about', [], 'en'))
            ->assertDontSee('Refaire ma clé');
    }

    public function test_english_browser_gets_english_on_first_visit(): void
    {
        $this->withHeader('Accept-Language', 'en-US,en;q=0.9')
            ->get(route('home'))
            ->assertSee('lang="en-CM"', false);
    }

    public function test_unsupported_locale_is_rejected(): void
    {
        $this->get('/lang/de')->assertNotFound();
    }

    public function test_database_content_uses_english_with_french_fallback(): void
    {
        $translated = Faq::create(['question' => 'Question FR ?', 'question_en' => 'English question?', 'answer' => 'Réponse', 'position' => 0, 'is_published' => true]);
        $untranslated = Faq::create(['question' => 'Seulement en français ?', 'answer' => 'Oui', 'position' => 1, 'is_published' => true]);

        app()->setLocale('en');

        $this->assertSame('English question?', $translated->tr('question'));
        $this->assertSame('Seulement en français ?', $untranslated->tr('question'));
    }

    public function test_english_content_seeder_never_overwrites_admin_translations(): void
    {
        $service = Service::create([
            'title' => 'Codage de clé', 'title_en' => 'My own title', 'slug' => 'programmation-cle-automobile',
            'icon' => '💻', 'excerpt' => 'Résumé', 'content' => 'Contenu', 'price_from' => 40000, 'position' => 0,
        ]);

        (new EnglishContentSeeder)->run();

        $service->refresh();
        $this->assertSame('My own title', $service->title_en);
        $this->assertNotEmpty($service->excerpt_en);
    }

    public function test_admin_can_save_english_settings(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $values = Setting::all_values();

        $this->actingAs($admin)
            ->put(route('admin.settings.update', 'home'), array_merge($values, ['en' => ['hero_title' => 'Lost your car key?']]))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        app()->setLocale('en');
        $this->assertSame('Lost your car key?', Setting::translated('hero_title'));
    }

    public function test_every_public_page_renders_in_english(): void
    {
        $service = Service::create([
            'title' => 'Codage de clé', 'slug' => 'programmation-cle-automobile', 'icon' => '💻',
            'excerpt' => 'Résumé', 'content' => 'Contenu', 'price_from' => 40000, 'position' => 0,
        ]);
        $brand = Brand::create(['name' => 'Toyota', 'slug' => 'toyota', 'category' => 'auto']);
        $offer = JobOffer::factory()->create(['title_en' => 'Key technician']);

        $pages = [
            route('home'), route('services.index'), route('services.show', $service), route('brands.index'),
            route('brands.show', $brand), route('garage'), route('garage.service', 'freinage'), route('about'),
            route('professionals'), route('become-technician'), route('careers.index'), route('careers.show', $offer),
            route('faq'), route('garage.faq'), route('garage.gallery'), route('garage.appointment'), route('about', ['entreprise' => '3k']), route('contact'), route('orders.track'), route('terms'), route('legal'),
        ];

        $this->withHeader('Accept-Language', 'en-US,en;q=0.9');

        foreach ($pages as $url) {
            $this->get($url)->assertOk()->assertSee('lang="en-CM"', false);
        }

        $this->get(route('careers.show', $offer))->assertSee('Key technician');
    }

    public function test_validation_errors_are_in_french_on_the_french_site(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.send'), ['type' => 'contact'])
            ->assertSessionHasErrors(['name' => 'Le champ nom est obligatoire.']);
    }
}
