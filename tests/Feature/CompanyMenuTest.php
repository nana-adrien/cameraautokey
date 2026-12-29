<?php

namespace Tests\Feature;

use App\Models\JobOffer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CompanyMenuTest extends TestCase
{
    use RefreshDatabase;

    private const SHOP_MENU = '/<ul class="nav-links".*?Devenir intervenant.*?<\/header>/s';

    private const GARAGE_MENU = '/<ul class="nav-links".*?Rendez-vous.*?<\/header>/s';

    /** @return array<string, array{0: string, 1: array<string, string>}> */
    public static function shopPages(): array
    {
        return [
            'accueil' => ['home', []],
            'contact' => ['contact', []],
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
