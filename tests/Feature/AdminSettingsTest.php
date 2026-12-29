<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\User;
use App\Services\TelegramNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    private const TOKEN = '123456789:AAabcdefghijklmnopqrstuvwxyz012345';

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_telegram_settings_from_the_admin_are_used_for_notifications(): void
    {
        config(['services.telegram.bot_token' => 'env-token', 'services.telegram.chat_id' => '1']);
        Http::fake(['*' => Http::response(['ok' => true])]);

        $this->saveTelegram()->assertSessionHasNoErrors();
        app(TelegramNotifier::class)->sendContactMessage($this->makeMessage());

        Http::assertSent(fn (Request $request) => str_contains($request->url(), 'bot'.self::TOKEN.'/')
            && str_contains($request->body(), '-1001234567890'));
    }

    public function test_telegram_token_is_encrypted_and_never_displayed(): void
    {
        $this->saveTelegram();

        $this->assertStringNotContainsString(self::TOKEN, DB::table('settings')->where('key', 'telegram_bot_token')->value('value'));
        $this->assertArrayNotHasKey('telegram_bot_token', Setting::all_values());
        $this->get(route('admin.settings.telegram.edit'))->assertOk()->assertDontSee(self::TOKEN);
    }

    public function test_empty_token_field_keeps_the_saved_token_until_it_is_removed(): void
    {
        $this->saveTelegram();
        $this->saveTelegram(['telegram_bot_token' => '', 'telegram_chat_id' => 'https://t.me/moncanal']);

        Http::fake(['*' => Http::response(['ok' => true])]);
        $this->post(route('admin.settings.telegram.test'))->assertSessionHas('success');
        Http::assertSent(fn (Request $request) => str_contains($request->url(), self::TOKEN) && $request['chat_id'] === '@moncanal');

        $this->saveTelegram(['telegram_bot_token' => '', 'remove_token' => '1']);
        $this->post(route('admin.settings.telegram.test'))->assertSessionHas('error');
    }

    public function test_notifications_can_be_turned_off(): void
    {
        Http::fake();
        $this->saveTelegram(['telegram_enabled' => '0']);

        app(TelegramNotifier::class)->sendContactMessage($this->makeMessage());

        Http::assertNothingSent();
    }

    public function test_detection_lists_groups_and_channels_seen_by_the_bot(): void
    {
        $this->saveTelegram();
        Http::fake(['*/getUpdates' => Http::response(['ok' => true, 'result' => [
            ['update_id' => 1, 'my_chat_member' => ['chat' => ['id' => -100111, 'title' => 'Équipe atelier', 'type' => 'supergroup']]],
            ['update_id' => 2, 'message' => ['chat' => ['id' => -100111, 'title' => 'Équipe atelier', 'type' => 'supergroup']]],
            ['update_id' => 3, 'channel_post' => ['chat' => ['id' => -100222, 'title' => 'Canal demandes', 'type' => 'channel']]],
        ]])]);

        $this->followingRedirects()->post(route('admin.settings.telegram.detect'))
            ->assertOk()
            ->assertSeeInOrder(['Équipe atelier', '-100111', 'Canal demandes', '-100222']);
    }

    public function test_telegram_refusal_is_explained_to_the_admin(): void
    {
        $this->saveTelegram();
        Http::fake(['*' => Http::response(['ok' => false, 'description' => 'Bad Request: chat not found'], 400)]);

        $this->followingRedirects()->post(route('admin.settings.telegram.test'))
            ->assertOk()
            ->assertSee('chat not found');
    }

    public function test_street_view_only_appears_once_a_link_is_saved(): void
    {
        $this->get(route('contact'))->assertOk()->assertDontSee('data-view="street"', false)->assertDontSee('Vue de test');

        $this->saveShop(['shop_street_url' => 'https://www.google.com/maps/@4.0501,9.7001,3a,75y,120.5h,80t/data=!3m6!1e1'])->assertSessionHasNoErrors();
        $this->get(route('contact'))->assertSee('data-view="street"', false)->assertSee('cbll=4.0501,9.7001&cbp=12,120.5,0,0,10');

        // Réenregistrer la page garde la vue ; vider le champ la retire.
        $this->saveShop(['shop_street_url' => Setting::get('shop_street_url')])->assertSessionHasNoErrors();
        $this->get(route('contact'))->assertSee('data-view="street"', false);
        $this->saveShop(['shop_street_url' => ''])->assertSessionHasNoErrors();
        $this->get(route('contact'))->assertDontSee('data-view="street"', false);
    }

    #[DataProvider('placeLinks')]
    public function test_place_is_read_from_what_google_maps_gives(string $input, string $target): void
    {
        $this->saveShop(['shop_place' => $input])->assertSessionHasNoErrors();

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('https://maps.google.com/maps?q='.rawurlencode($target).'&hl=fr')
            ->assertSee('https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($target));
    }

    /** @return array<string, array{string, string}> */
    public static function placeLinks(): array
    {
        return [
            'fiche du lieu' => ['https://www.google.com/maps/place/CAMER+AUTO+KEY/@4.05,9.70,17z/data=!3m1!4b1!4m6!3m5!1s0x1:0x2!8m2!3d4.0499!4d9.7013', '4.0499,9.7013'],
            'fiche sans position' => ['https://www.google.com/maps/place/CAMER+AUTO+KEY/', 'CAMER AUTO KEY'],
            'position partagée' => ['https://maps.google.com/?q=4.0499,9.7013', '4.0499,9.7013'],
            'code d’intégration' => ['<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.8!2d9.7013!3d4.0499&amp;hl=fr"></iframe>', '4.0499,9.7013'],
            'nom du lieu' => ['CAMER AUTO KEY, Akwa, Douala', 'CAMER AUTO KEY, Akwa, Douala'],
        ];
    }

    public function test_short_share_link_is_followed_to_the_place(): void
    {
        Http::fake(['maps.app.goo.gl/*' => Http::response('', 302, [
            'Location' => 'https://consent.google.com/ml?continue='.rawurlencode('https://maps.google.com?q=3K AUTO SERVICES, Douala&ftid=0x1:0x2'),
        ])]);

        $this->put(route('admin.settings.update', 'garage'), ['garage_place' => 'https://maps.app.goo.gl/AbC123'])->assertSessionHasNoErrors();

        $this->get(route('garage'))->assertOk()->assertSee('destination='.rawurlencode('3K AUTO SERVICES, Douala'));
        $this->get(route('admin.settings.edit', 'garage'))->assertSee('https://maps.app.goo.gl/AbC123');
    }

    public function test_saving_other_details_keeps_the_place(): void
    {
        $this->saveShop(['shop_place' => Setting::get('shop_maps_url')])->assertSessionHasNoErrors();

        $this->assertSame(Setting::DEFAULTS['shop_lat'], Setting::get('shop_lat'));
    }

    public function test_each_company_has_its_own_page_and_saving_one_leaves_the_other_untouched(): void
    {
        $this->get(route('admin.settings.edit', 'shop'))->assertOk()->assertSee('name="phone"', false)->assertDontSee('name="garage_phone"', false);
        $this->get(route('admin.settings.edit', 'garage'))->assertOk()->assertSee('name="garage_phone"', false)->assertDontSee('name="phone"', false);
        $this->get(route('admin.settings.edit', 'home'))->assertOk()->assertSee('name="hero_title"', false);

        $this->put(route('admin.settings.update', 'garage'), ['garage_phone' => '+237 600 00 00 01', 'phone' => '+237 600 00 00 02'])
            ->assertSessionHasNoErrors();

        $this->assertSame('+237 600 00 00 01', Setting::get('garage_phone'));
        $this->assertSame(Setting::DEFAULTS['phone'], Setting::get('phone'));
    }

    #[DataProvider('unusableLinks')]
    public function test_links_that_are_not_google_maps_are_refused_without_being_fetched(string $url): void
    {
        Http::fake();

        $this->saveShop(['shop_place' => $url])->assertSessionHasErrors('shop_place');
        $this->saveShop(['shop_street_url' => $url])->assertSessionHasErrors('shop_street_url');

        Http::assertNothingSent();
    }

    /** @return array<string, array{string}> */
    public static function unusableLinks(): array
    {
        return [
            'autre site' => ['https://evil.example/maps/@4.05,9.70,3a,75y,1h,90t'],
            'domaine imité' => ['https://www.google.com.evil.example/maps/@4.05,9.70,3a,75y,1h,90t'],
            'adresse interne' => ['http://127.0.0.1/maps?q=4.05,9.70'],
            'script' => ['javascript:alert(1)'],
        ];
    }

    public function test_saving_one_settings_block_leaves_the_other_blocks_untouched(): void
    {
        $this->saveShop(['phone' => '+237 600 00 00 00'])->assertSessionHasNoErrors();

        $this->put(route('admin.settings.update', 'shop'), ['group' => 'social', 'social_tiktok' => 'https://tiktok.com/@atelier'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('settings', ['key' => 'social_tiktok', 'value' => 'https://tiktok.com/@atelier']);
        $this->assertDatabaseHas('settings', ['key' => 'phone', 'value' => '+237 600 00 00 00']);
    }

    public function test_a_drawer_form_receives_its_validation_errors_as_json(): void
    {
        $this->putJson(route('admin.settings.update', 'shop'), ['group' => 'shop', 'company_name' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('company_name');
    }

    /** @param  array<string, string>  $data */
    private function saveShop(array $data): TestResponse
    {
        return $this->put(route('admin.settings.update', 'shop'), $data + ['company_name' => 'CAMER AUTO KEY', 'email' => 'contact@example.com']);
    }

    /** @param  array<string, string>  $data */
    private function saveTelegram(array $data = []): TestResponse
    {
        return $this->put(route('admin.settings.telegram.update'), $data + [
            'telegram_enabled' => '1',
            'telegram_bot_token' => self::TOKEN,
            'telegram_chat_id' => '-1001234567890',
        ]);
    }

    private function makeMessage(): ContactMessage
    {
        return ContactMessage::create(['type' => 'contact', 'name' => 'Marie', 'email' => 'marie@example.com', 'message' => 'Bonjour']);
    }
}
