<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class NotFoundPageTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{0: string, 1: string}> */
    public static function unknownUrls(): array
    {
        return [
            'adresse inconnue' => ['/page-inconnue', 'Cette clé n’ouvre aucune porte'],
            'service inconnu' => ['/service/inconnu', 'Cette clé n’ouvre aucune porte'],
            'adresse inconnue du garage' => ['/garage-3k-auto-services/inconnu', 'Vous avez pris la mauvaise sortie'],
            'prestation inconnue du garage' => ['/garage-3k-auto-services/prestations/inconnu', 'Vous avez pris la mauvaise sortie'],
        ];
    }

    #[DataProvider('unknownUrls')]
    public function test_unknown_url_shows_the_404_page_of_its_company(string $url, string $title): void
    {
        $this->withHeader('Accept-Language', 'fr')->get($url)
            ->assertNotFound()
            ->assertSee($title)
            ->assertSee('noindex, nofollow');
    }

    public function test_404_page_keeps_the_visitor_language(): void
    {
        $this->withSession(['locale' => 'en'])->get('/page-inconnue')
            ->assertNotFound()
            ->assertSee('This key doesn’t open any door');
    }
}
