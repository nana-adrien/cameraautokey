<?php

namespace Tests\Feature;

use App\Models\JobOffer;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Un domaine par entreprise (GARAGE_DOMAIN rempli). */
class CompanyDomainsTest extends TestCase
{
    use RefreshDatabase;

    private const SHOP = 'https://camerautokey.com';

    private const GARAGE = 'https://3kautoservices.com';

    /** Les routes dépendent de ces réglages : à définir avant leur chargement. */
    public function createApplication(): Application
    {
        $app = require Application::inferBasePath().'/bootstrap/app.php';

        $this->traitsUsedByTest = class_uses_recursive(static::class);

        $app->afterBootstrapping(LoadConfiguration::class, fn () => config([
            'app.url' => self::SHOP,
            'garage.domain' => '3kautoservices.com',
        ]));

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }

    public function test_each_domain_shows_its_own_company(): void
    {
        $this->get(self::SHOP.'/')->assertOk()
            ->assertSee('<link rel="canonical" href="'.self::SHOP.'">', false)
            ->assertSee('href="'.self::GARAGE.'" class="nav-swap"', false);

        $this->get(self::GARAGE.'/')->assertOk()
            ->assertSee('<link rel="canonical" href="'.self::GARAGE.'">', false)
            ->assertSee('href="'.self::SHOP.'" class="nav-swap"', false)
            ->assertSee('Boulevard de la République, Akwa');

        $this->get(self::GARAGE.'/prestations/freinage')->assertOk();
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function redirects(): array
    {
        return [
            'ancienne adresse du garage' => [self::SHOP.'/garage-3k-auto-services', self::GARAGE],
            'ancienne prestation' => [self::SHOP.'/garage-3k-auto-services/prestations/freinage', self::GARAGE.'/prestations/freinage'],
            'www de la boutique' => ['https://www.camerautokey.com/services?a=1', self::SHOP.'/services?a=1'],
            'www du garage' => ['https://www.3kautoservices.com/', self::GARAGE.'/'],
            'http vers https' => ['http://3kautoservices.com/prestations/freinage', self::GARAGE.'/prestations/freinage'],
            'recrutement du garage' => [self::SHOP.'/recrutement?entreprise=3k', self::GARAGE.'/recrutement?entreprise=3k'],
            'recrutement de la boutique' => [self::GARAGE.'/recrutement?entreprise=cak', self::SHOP.'/recrutement?entreprise=cak'],
        ];
    }

    #[DataProvider('redirects')]
    public function test_other_addresses_redirect_permanently(string $from, string $to): void
    {
        $response = $this->get($from)->assertStatus(301);

        $this->assertSame($to, $response->headers->get('Location'));
    }

    public function test_garage_job_offer_lives_on_the_garage_domain(): void
    {
        $offer = JobOffer::factory()->create(['company' => '3k']);
        $path = '/recrutement/'.$offer->getRouteKey();

        $this->get(self::SHOP.$path)->assertRedirect(self::GARAGE.$path);
        $this->get(self::GARAGE.$path)->assertOk();
    }

    public function test_each_domain_has_its_own_sitemap(): void
    {
        $this->get(self::GARAGE.'/sitemap.xml')->assertOk()
            ->assertSee('<loc>'.self::GARAGE.'/prestations/freinage</loc>', false)
            ->assertDontSee(self::SHOP);

        $this->get(self::SHOP.'/sitemap.xml')->assertOk()
            ->assertSee('<loc>'.self::SHOP.'/services</loc>', false)
            ->assertDontSee(self::GARAGE);
    }

    public function test_unknown_garage_url_and_admin_are_not_served_on_the_garage_domain(): void
    {
        $this->get(self::GARAGE.'/inconnu')->assertNotFound()->assertSee('Vous avez pris la mauvaise sortie');
        $this->get(self::GARAGE.'/admin/login')->assertNotFound();
        $this->get(self::SHOP.'/admin/login')->assertOk();
    }
}
