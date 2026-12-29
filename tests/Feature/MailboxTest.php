<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\User;
use App\Services\ImapClient;
use App\Support\MailboxConfig;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

class MailboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_emails_of_both_addresses_arrive_in_the_dashboard(): void
    {
        $this->configureFromEnv();
        $this->mock(ImapClient::class, function (MockInterface $imap): void {
            $this->allowConnection($imap);
            $imap->shouldReceive('login')->once()->with('boutique@example.com', 'secret-boutique');
            $imap->shouldReceive('login')->once()->with('garage@example.com', 'secret-garage');
            $imap->shouldReceive('search')->twice()->andReturn([5], [9]);
            $imap->shouldReceive('fetch')->with(5, \Mockery::any())->andReturn($this->email('<1@x>', 'Double de clé'));
            $imap->shouldReceive('fetch')->with(9, \Mockery::any())->andReturn($this->email('<2@x>', 'Vidange'));
        });

        $this->artisan('mailboxes:sync')->assertSuccessful();

        $this->assertDatabaseHas('contact_messages', ['mailbox' => 'shop', 'type' => 'email', 'subject' => 'Double de clé', 'email' => 'client@example.com', 'read_at' => null]);
        $this->assertDatabaseHas('contact_messages', ['mailbox' => 'garage', 'subject' => 'Vidange']);
        $this->actingAsAdmin()->get(route('admin.messages.index'))->assertSee('Double de clé')->assertSee('Vidange')->assertSee('E-mail reçu');
    }

    public function test_only_new_emails_are_added_and_deleted_ones_do_not_come_back(): void
    {
        $this->configureFromEnv(garage: false);
        $this->mock(ImapClient::class, function (MockInterface $imap): void {
            $this->allowConnection($imap);
            $imap->shouldReceive('login');
            $imap->shouldReceive('search')->once()->with(\Mockery::pattern('/^SINCE /'))->andReturn([5]);
            $imap->shouldReceive('search')->once()->with('UID 6:*')->andReturn([5]);
            $imap->shouldReceive('fetch')->once()->andReturn($this->email('<1@x>', 'Unique'));
        });

        $this->artisan('mailboxes:sync');
        ContactMessage::query()->delete();
        $this->artisan('mailboxes:sync')->assertSuccessful();

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_one_failing_mailbox_does_not_block_the_other(): void
    {
        $this->configureFromEnv();
        $this->mock(ImapClient::class, function (MockInterface $imap): void {
            $this->allowConnection($imap);
            $imap->shouldReceive('login')->with('boutique@example.com', \Mockery::any())->andThrow(new RuntimeException('Mot de passe refusé.'));
            $imap->shouldReceive('login')->with('garage@example.com', \Mockery::any());
            $imap->shouldReceive('search')->andReturn([1]);
            $imap->shouldReceive('fetch')->andReturn($this->email('<1@x>', 'Vidange'));
        });

        $this->actingAsAdmin()->post(route('admin.settings.mailboxes.sync'))->assertSessionHas('error');

        $this->assertDatabaseHas('contact_messages', ['mailbox' => 'garage']);
        $this->get(route('admin.settings.mailboxes.edit'))->assertSee('Mot de passe refusé.')->assertSee('Connectée');
    }

    public function test_address_comes_from_the_env_until_the_dashboard_sets_one(): void
    {
        $this->configureFromEnv();
        $this->get(route('contact', ['entreprise' => '3k']))->assertSee('mailto:garage@example.com', false);

        $this->actingAsAdmin()->saveMailbox('garage', ['address' => 'atelier@example.com'])->assertSessionHasNoErrors();
        $this->get(route('contact', ['entreprise' => '3k']))->assertSee('mailto:atelier@example.com', false);
        $this->withSession(['locale' => 'en'])->get(route('contact', ['entreprise' => '3k']))->assertSee('mailto:atelier@example.com', false);

        $this->saveMailbox('garage', ['address' => '']);
        $this->assertSame('garage@example.com', Setting::get('garage_email'));
    }

    public function test_password_is_encrypted_kept_when_empty_and_never_displayed(): void
    {
        $this->actingAsAdmin()->saveMailbox('shop', ['address' => 'boutique@example.com', 'password' => 'abcd efgh ijkl mnop']);
        $this->saveMailbox('shop', ['address' => 'boutique@example.com', 'password' => '']);

        $this->assertSame('abcdefghijklmnop', MailboxConfig::password('shop'));
        $this->assertStringNotContainsString('abcdefghijklmnop', DB::table('settings')->where('key', 'mailbox_shop_password')->value('value'));
        $this->assertArrayNotHasKey('mailbox_shop_password', Setting::all_values());
        $this->get(route('admin.settings.mailboxes.edit'))->assertOk()->assertDontSee('abcdefghijklmnop');

        $this->saveMailbox('shop', ['address' => 'boutique@example.com', 'remove_password' => '1']);
        $this->assertFalse(MailboxConfig::configured('shop'));
    }

    public function test_server_follows_the_address_unless_one_is_entered(): void
    {
        $this->actingAsAdmin()->saveMailbox('shop', ['address' => 'contact@gmail.com', 'host' => '']);
        $this->assertSame('imap.gmail.com', MailboxConfig::host('shop'));

        $this->saveMailbox('shop', ['address' => 'contact@camerautokey.com', 'host' => '']);
        $this->assertSame('mail79.lwspanel.com', MailboxConfig::host('shop'));

        $this->saveMailbox('garage', ['address' => 'contact@3kautoservices.com', 'host' => '']);
        $this->assertSame('mail99.lwspanel.com', MailboxConfig::host('garage'));

        $this->saveMailbox('shop', ['address' => 'contact@camerautokey.com', 'host' => 'mail80.lwspanel.com']);
        $this->assertSame('mail80.lwspanel.com', MailboxConfig::host('shop'));
    }

    public function test_opening_the_messages_checks_the_mailboxes(): void
    {
        $this->configureFromEnv(garage: false);
        $this->mock(ImapClient::class, function (MockInterface $imap): void {
            $this->allowConnection($imap);
            $imap->shouldReceive('login')->once();
            $imap->shouldReceive('search')->once()->andReturn([]);
        });

        $this->actingAsAdmin()->get(route('admin.messages.index'))->assertOk();
        $this->get(route('admin.messages.index'))->assertOk();
    }

    public function test_public_form_cannot_pretend_to_be_a_received_email(): void
    {
        $this->post(route('contact.send'), ['type' => 'email', 'name' => 'X', 'email' => 'x@example.com', 'message' => 'Bonjour à tous'])
            ->assertSessionHasErrors('type');
    }

    private function configureFromEnv(bool $garage = true): void
    {
        config(['services.mailboxes.shop' => ['address' => 'boutique@example.com', 'password' => 'secret-boutique']]);

        if ($garage) {
            config(['services.mailboxes.garage' => ['address' => 'garage@example.com', 'password' => 'secret-garage']]);
        }
    }

    private function allowConnection(MockInterface $imap): void
    {
        $imap->shouldReceive('connect', 'close');
        $imap->shouldReceive('openInbox')->andReturn(1);
    }

    private function email(string $id, string $subject): string
    {
        return "From: Client <client@example.com>\r\nSubject: $subject\r\nMessage-ID: $id\r\n\r\nBonjour";
    }

    private function actingAsAdmin(): static
    {
        return $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    /** @param array<string, string> $data */
    private function saveMailbox(string $mailbox, array $data): TestResponse
    {
        return $this->put(route('admin.settings.mailboxes.update', $mailbox), $data);
    }
}
