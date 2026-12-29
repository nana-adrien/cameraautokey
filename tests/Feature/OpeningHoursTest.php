<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\OpeningHours;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OpeningHoursTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_company_follows_its_own_closing_time(): void
    {
        $this->travelTo(Carbon::parse('2026-12-29 17:45', 'Africa/Douala'));

        $this->get(route('home'))->assertSee('class="tb-item tb-hours is-open"', false)->assertSee('8h00 – 18h00')
            ->assertSee('data-change-in="900"', false);
        $this->get(route('garage'))->assertSee('class="tb-item tb-hours is-closed"', false)->assertSee('8h00 – 17h30');
    }

    public function test_status_changes_exactly_at_opening_and_closing_time(): void
    {
        $hours = OpeningHours::parse('Ouvert de 8h00 à 17h30');

        foreach (['07:59' => false, '08:00' => true, '17:29' => true, '17:30' => false] as $time => $open) {
            $this->travelTo(Carbon::parse("2026-12-29 $time", 'Africa/Douala'));
            $this->assertSame($open, $hours->isOpen(), $time);
        }

        $this->assertSame((14 * 60 + 30) * 60, $hours->secondsUntilChange());
    }

    public function test_days_and_lunch_break_are_respected(): void
    {
        $hours = OpeningHours::parse('Du lundi au samedi, 8h-12h et 14h-18h');

        $this->travelTo(Carbon::parse('2026-12-29 13:00', 'Africa/Douala'));
        $this->assertFalse($hours->isOpen());

        $this->travelTo(Carbon::parse('2027-01-03 10:00', 'Africa/Douala')); // dimanche
        $this->assertFalse($hours->isOpen());
        $this->assertSame(22 * 3600, $hours->secondsUntilChange());
    }

    /** @return array<string, array{0: string}> */
    public static function ambiguousTexts(): array
    {
        return [
            'sans heures' => ['Sur rendez-vous'],
            'horaires selon le jour' => ['Lundi au vendredi 8h-18h, samedi 8h-13h'],
            'jour de fermeture' => ['8h à 18h, fermé le dimanche'],
            'heure isolée' => ['8h à 18h, urgences dès 6h'],
            'heures inversées' => ['18h à 8h'],
        ];
    }

    #[DataProvider('ambiguousTexts')]
    public function test_ambiguous_hours_are_shown_without_a_status(string $text): void
    {
        $this->assertNull(OpeningHours::parse($text));

        Setting::create(['key' => 'opening_hours', 'value' => $text]);
        $this->get(route('home'))->assertOk()->assertSee('class="tb-item tb-hours"', false)->assertSee($text);
    }

    public function test_top_bar_shows_the_email_of_each_company_without_the_switch(): void
    {
        Setting::create(['key' => 'email', 'value' => 'cles@example.com']);
        Setting::create(['key' => 'garage_email', 'value' => 'garage@example.com']);

        foreach (['home' => 'cles@example.com', 'garage' => 'garage@example.com'] as $route => $email) {
            preg_match('/<div class="topbar">.*?<header/s', $this->get(route($route))->assertOk()->getContent(), $bar);

            $this->assertStringContainsString("mailto:$email", $bar[0]);
            $this->assertStringNotContainsString('company-switch', $bar[0]);
        }
    }
}
