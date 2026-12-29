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

    public function test_street_view_and_map_of_each_company_are_shown_on_the_site(): void
    {
        $this->put(route('admin.settings.update', 'shop'), [
            'shop_street_url' => 'https://www.google.com/maps/@4.0501,9.7001,3a,75y,120.5h,80t/data=!3m6!1e1',
        ] + Setting::all_values())->assertSessionHasNoErrors();
        $this->put(route('admin.settings.update', 'garage'), [
            'garage_street_enabled' => '0',
            'garage_map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18&amp;hl=fr" width="600"></iframe>',
            'garage_email' => 'garage@example.com',
        ] + Setting::all_values())->assertSessionHasNoErrors();

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('cbll=4.0501,9.7001&cbp=12,120.5,0,0,10')
            ->assertSee('https://www.google.com/maps/embed?pb=!1m18&hl=fr');
        $this->get(route('garage'))
            ->assertOk()
            ->assertDontSee('data-view="street"', false)
            ->assertSee('mailto:garage@example.com', false);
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

    #[DataProvider('foreignEmbeds')]
    public function test_only_google_maps_can_be_embedded(string $url): void
    {
        $this->put(route('admin.settings.update', 'shop'), ['shop_map_embed' => $url] + Setting::all_values())
            ->assertSessionHasErrors('shop_map_embed');
    }

    /** @return array<string, array{string}> */
    public static function foreignEmbeds(): array
    {
        return [
            'autre site' => ['https://evil.example/maps/embed?pb=1'],
            'domaine imité' => ['https://www.google.com.evil.example/maps/embed?pb=1'],
            'script' => ['javascript:alert(1)'],
        ];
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
