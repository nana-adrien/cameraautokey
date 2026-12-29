<?php

namespace Tests\Feature;

use App\Models\JobOffer;
use App\Support\Garage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CompanyMenuTest extends TestCase
{
    use RefreshDatabase;

    private const SHOP_MENU = '/<ul class="nav-links".*?Ma clé.*?<\/header>/s';

    private const GARAGE_MENU = '/<ul class="nav-links".*?Rendez-vous.*?<\/header>/s';

    /** @return array<string, array{0: string, 1: array<string, string>}> */
    public static function shopPages(): array
    {
        return [
            'accueil' => ['home', []],
            'contact' => ['contact', []],
            'à propos' => ['about', []],
            'professionnels' => ['professionals', []],
            'devenir intervenant' => ['become-technician', []],
            'FAQ' => ['faq', []],
            'mentions légales' => ['legal', []],
            'toutes les offres' => ['careers.index', []],
            'offres CAMER AUTO KEY' => ['careers.index', ['entreprise' => 'cak']],
        ];
    }

    /** @return array<string, array{0: string, 1: array<string, string>}> */
    public static function garagePages(): array
    {
        return [
            'accueil du garage' => ['garage', []],
            'prestation' => ['garage.service', ['slug' => 'freinage']],
            'offres du garage' => ['careers.index', ['entreprise' => '3k']],
            'contact du garage' => ['contact', ['entreprise' => '3k']],
            'à propos du garage' => ['about', ['entreprise' => '3k']],
            'professionnels du garage' => ['professionals', ['entreprise' => '3k']],
            'devenir intervenant du garage' => ['become-technician', ['entreprise' => '3k']],
            'FAQ du garage' => ['garage.faq', []],
            'rendez-vous' => ['garage.appointment', []],
            'réalisations' => ['garage.gallery', []],
            'mentions légales du garage' => ['legal', ['entreprise' => '3k']],
        ];
    }

    /** @param array<string, string> $parameters */
    #[DataProvider('shopPages')]
    public function test_key_shop_pages_show_the_shop_menu(string $route, array $parameters): void
    {
        $this->assertShopMenu(route($route, $parameters));
    }

    /** @param array<string, string> $parameters */
    #[DataProvider('garagePages')]
    public function test_garage_pages_show_the_garage_menu(string $route, array $parameters): void
    {
        $this->assertGarageMenu(route($route, $parameters));
    }

    public function test_job_offer_shows_the_menu_of_its_company(): void
    {
        $this->assertGarageMenu(route('careers.show', JobOffer::factory()->create(['company' => '3k'])));
        $this->assertShopMenu(route('careers.show', JobOffer::factory()->create(['company' => 'cak'])));
    }

    public function test_shared_pages_are_in_both_menus(): void
    {
        foreach (['home' => [], 'garage' => ['entreprise' => '3k']] as $home => $parameters) {
            preg_match('/<ul class="nav-links".*?<\/header>/s', $this->get(route($home))->assertOk()->getContent(), $menu);

            // Les mentions légales sont dans le pied de page, pas dans le menu.
            foreach (array_diff(Garage::SHARED_ROUTES, ['legal']) as $route) {
                $this->assertStringContainsString('href="'.route($route, $parameters).'"', $menu[0]);
            }
        }
    }

    public function test_footer_follows_the_displayed_company(): void
    {
        $garage = $this->footer(route('contact', ['entreprise' => '3k']));
        $this->assertStringContainsString('href="tel:+237678120047"', $garage);
        $this->assertStringContainsString('Ndogsimbi, derrière', $garage);
        $this->assertStringContainsString('href="'.route('garage.service', 'freinage').'"', $garage);
        $this->assertStringContainsString('href="'.route('legal', ['entreprise' => '3k']).'"', $garage);
        $this->assertMatchesRegularExpression('/© Copyright \d{4} 3K AUTO SERVICES SARL/', $garage);
        $this->assertStringNotContainsString('href="'.route('orders.track').'"', $garage);
        $this->assertStringNotContainsString('href="'.route('brands.index').'"', $garage);
        $this->assertStringNotContainsString('facebook.com/camerautokeyy', $garage);

        $shop = $this->footer(route('contact'));
        $this->assertStringContainsString('href="tel:+237694028596"', $shop);
        $this->assertStringContainsString('href="'.route('brands.index').'"', $shop);
        $this->assertStringContainsString('facebook.com/camerautokeyy', $shop);
        $this->assertMatchesRegularExpression('/© Copyright \d{4} CAMER AUTO KEY/', $shop);
        $this->assertStringNotContainsString('href="'.route('garage.service', 'freinage').'"', $shop);
    }

    public function test_message_sent_from_the_garage_names_the_garage(): void
    {
        $this->get(route('contact', ['entreprise' => '3k']))->assertSee('name="company" value="3K AUTO SERVICES SARL"', false)
            ->assertSee('<div class="breadcrumb"><a href="'.route('garage').'"', false);
        $this->get(route('contact'))->assertDontSee('name="company"', false);
    }

    public function test_workshop_menu_opens_the_gallery_with_existing_photos(): void
    {
        $this->get(route('garage'))->assertSee('<a href="'.route('garage.gallery').'"', false)->assertDontSee('#atelier"', false);

        $page = $this->get(route('garage.gallery'))->assertOk();

        foreach (array_merge(...array_values(Garage::gallery())) as $photo) {
            $page->assertSee($photo['caption']);
            $this->assertFileExists(public_path('images/photos/'.$photo['file']));
            $this->assertFileExists(public_path('images/photos/thumbs/'.$photo['file']));
            $this->assertTrue($photo['service'] === null || Garage::service($photo['service']) !== null);
        }
    }

    public function test_shared_link_preview_shows_the_logo_of_the_company(): void
    {
        $shop = asset('images/og/logo-camer-auto-key.jpg');
        $garage = asset('images/og/logo-3k-auto-services.jpg');

        $this->get(route('home'))->assertSee('<meta property="og:image" content="'.$shop.'">', false);
        $this->get(route('contact'))->assertSee('<meta property="og:image" content="'.$shop.'">', false);
        $this->get(route('garage'))->assertSee('<meta property="og:image" content="'.$garage.'">', false);
        $this->get(route('contact', ['entreprise' => '3k']))->assertSee('<meta property="og:image" content="'.$garage.'">', false);

        $this->get(route('contact', ['entreprise' => '3k']))->assertSee('| 3K Auto Services</title>', false);

        $this->assertFileExists(public_path(config('seo.og_image')));
        $this->assertFileExists(public_path(config('seo.og_image_garage')));
    }

    public function test_legal_notice_is_complete_in_both_languages(): void
    {
        foreach (['fr', 'en'] as $locale) {
            $this->withSession(['locale' => $locale])->get(route('legal'))->assertOk()
                ->assertSee(['CAMER AUTO KEY', '3K AUTO SERVICES SARL', 'Ligne Web Services', '2024/017'])
                ->assertDontSee(['À compléter', 'To be completed', ':email', 'pages.legal.']);
        }
    }

    public function test_footer_credits_the_configured_author_on_both_sites(): void
    {
        config(['app.author' => ['name' => 'Studio Test', 'url' => 'https://studio.example/']]);

        foreach ([route('home'), route('garage')] as $url) {
            $this->get($url)->assertSee('href="https://studio.example/"', false)->assertSeeInOrder(['Powered by', 'Studio Test']);
        }

        config(['app.author.name' => '']);
        $this->get(route('home'))->assertDontSee('Powered by');
    }

    public function test_garage_has_its_own_faq_page(): void
    {
        $this->get(route('garage.faq'))->assertOk()->assertSee('Où se trouve le garage')->assertSee('"@type":"FAQPage"', false);
        $this->get(route('faq'))->assertOk()->assertDontSee('Où se trouve le garage');
    }

    public function test_application_sent_from_the_garage_names_the_garage(): void
    {
        $this->get(route('become-technician', ['entreprise' => '3k']))->assertSee('name="subject" value="3K AUTO SERVICES SARL"', false);
        $this->get(route('become-technician'))->assertDontSee('name="subject"', false);
    }

    private function footer(string $url): string
    {
        preg_match('/<footer class="site-footer">.*?<\/footer>/s', $this->get($url)->assertOk()->getContent(), $footer);

        return $footer[0];
    }

    private function assertShopMenu(string $url): void
    {
        $html = $this->get($url)->assertOk()->getContent();

        $this->assertMatchesRegularExpression(self::SHOP_MENU, $html);
        $this->assertDoesNotMatchRegularExpression(self::GARAGE_MENU, $html);
        $this->assertStringContainsString('href="'.route('garage').'" class="nav-swap"', $html);
    }

    private function assertGarageMenu(string $url): void
    {
        $html = $this->get($url)->assertOk()->getContent();

        $this->assertMatchesRegularExpression(self::GARAGE_MENU, $html);
        $this->assertDoesNotMatchRegularExpression(self::SHOP_MENU, $html);
        $this->assertStringContainsString('href="'.route('home').'" class="nav-swap"', $html);
    }
}
