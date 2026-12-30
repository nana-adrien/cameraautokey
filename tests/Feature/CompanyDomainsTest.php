<?php

namespace Tests\Feature;

use App\Models\JobOffer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\ConfiguresDomains;
use Tests\TestCase;

/** Un domaine par entreprise (GARAGE_DOMAIN rempli). */
class CompanyDomainsTest extends TestCase
{
    use ConfiguresDomains, RefreshDatabase;

    private const SHOP = 'https://camerautokey.com';

    private const GARAGE = 'https://3kautoservices.com';

    /** @return array<string, string> */
    protected function domainConfig(): array
    {
        return ['app.url' => self::SHOP, 'garage.domain' => '3kautoservices.com'];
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
        $this->get(self::GARAGE.'/faq')->assertOk()->assertSee('Où se trouve le garage');
        $this->get(self::SHOP.'/faq')->assertOk()->assertDontSee('Où se trouve le garage');
        $this->get(self::GARAGE.'/rendez-vous')->assertOk()->assertSee('action="'.self::GARAGE.'/rendez-vous"', false);
        $this->get(self::GARAGE.'/qui-sommes-nous?entreprise=3k')->assertOk();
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
            'contact du garage' => [self::SHOP.'/contact?entreprise=3k', self::GARAGE.'/contact?entreprise=3k'],
            'à propos du garage' => [self::SHOP.'/qui-sommes-nous?entreprise=3k', self::GARAGE.'/qui-sommes-nous?entreprise=3k'],
            'ancienne FAQ du garage' => [self::SHOP.'/garage-3k-auto-services/faq', self::GARAGE.'/faq'],
            'contact de la boutique' => [self::GARAGE.'/contact', self::SHOP.'/contact'],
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

    public function test_open_job_offers_are_listed_for_google_on_their_own_domain(): void
    {
        $garage = JobOffer::factory()->create(['company' => '3k', 'slug' => 'mecanicien', 'contract_type' => 'CDD 6 mois', 'closes_at' => now()->addMonth()]);
        JobOffer::factory()->create(['company' => 'cak', 'slug' => 'technicien-cles']);
        JobOffer::factory()->closed()->create(['company' => '3k', 'slug' => 'offre-fermee']);

        $this->get(self::GARAGE.'/sitemap.xml')->assertOk()
            ->assertSee('<loc>'.self::GARAGE.'/recrutement</loc>', false)
            ->assertSee('<loc>'.self::GARAGE.'/recrutement/mecanicien</loc>', false)
            ->assertDontSee('technicien-cles')->assertDontSee('offre-fermee');
        $this->get(self::SHOP.'/sitemap.xml')->assertOk()
            ->assertSee('<loc>'.self::SHOP.'/recrutement/technicien-cles</loc>', false)
            ->assertDontSee('mecanicien');

        $this->get(self::GARAGE.'/recrutement/mecanicien')->assertOk()
            ->assertSee('"@type":"JobPosting","title":"'.$garage->title.'"', false)
            ->assertSee('"employmentType":"TEMPORARY"', false)
            ->assertSee('"validThrough":"'.$garage->closes_at->toDateString(), false);
    }

    public function test_unknown_garage_url_and_admin_are_not_served_on_the_garage_domain(): void
    {
        $this->get(self::GARAGE.'/inconnu')->assertNotFound()->assertSee('Vous avez pris la mauvaise sortie');
        $this->get(self::GARAGE.'/admin/login')->assertNotFound();
        $this->get(self::SHOP.'/admin/login')->assertOk();
    }
}
