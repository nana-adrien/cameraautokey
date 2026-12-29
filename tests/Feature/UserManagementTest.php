<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AccountLinkNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'motdepasse2026';

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
    }

    public function test_invited_user_verifies_their_email_and_chooses_a_password(): void
    {
        $url = $this->invite();
        $user = User::where('email', 'paul@example.com')->sole();
        $this->assertFalse($user->canAccessAdmin());

        $this->get($url)->assertOk()->assertSee('paul@example.com');
        $this->post($url, ['password' => self::PASSWORD, 'password_confirmation' => self::PASSWORD])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.dashboard'))->assertOk();

        // Le lien ne sert qu'une fois.
        $this->post(route('admin.logout'));
        $this->post($url, ['password' => 'autrepasse2026', 'password_confirmation' => 'autrepasse2026']);
        $this->assertGuest();
        $this->post(route('admin.login.attempt'), ['email' => 'paul@example.com', 'password' => self::PASSWORD])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_altered_or_expired_invitation_is_refused(): void
    {
        $url = $this->invite();

        $this->get($url.'0')->assertForbidden();
        $this->travel(User::LINK_HOURS + 1)->hours();
        $this->get($url)->assertForbidden();
    }

    public function test_unverified_or_disabled_accounts_cannot_log_in(): void
    {
        $unverified = User::factory()->unverified()->create(['is_admin' => true]);
        $disabled = User::factory()->create(['is_admin' => true, 'is_active' => false]);

        foreach ([$unverified, $disabled] as $user) {
            $this->post(route('admin.login.attempt'), ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
            $this->assertGuest();
        }
    }

    public function test_disabling_an_account_closes_its_open_session(): void
    {
        $user = User::factory()->editor()->create();
        $this->actingAs($user)->get(route('admin.dashboard'))->assertOk();

        $user->update(['is_active' => false]);

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))->assertOk();
    }

    public function test_editor_cannot_reach_settings_or_users(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->get(route('admin.orders.index'))->assertOk()->assertDontSee(route('admin.users.index'));
        $this->get(route('admin.settings.edit'))->assertForbidden();
        $this->put(route('admin.settings.telegram.update'), ['telegram_chat_id' => '1'])->assertForbidden();
        $this->post(route('admin.users.store'), ['name' => 'X', 'email' => 'x@example.com', 'role' => 'admin'])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'x@example.com']);
    }

    public function test_new_email_replaces_the_old_one_only_after_confirmation(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->editor()->create(['email' => 'ancien@example.com']);

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => $user->name, 'email' => 'nouveau@example.com', 'role' => 'editor', 'is_active' => '1',
        ])->assertSessionHas('success');
        $this->assertSame('ancien@example.com', $user->refresh()->email);

        $url = null;
        Notification::assertSentOnDemand(AccountLinkNotification::class, function (AccountLinkNotification $notification, array $channels, AnonymousNotifiable $notifiable) use (&$url) {
            $url = $notification->url;

            return $notifiable->routes['mail'] === 'nouveau@example.com';
        });
        $this->get($url)->assertRedirect(route('admin.login'));

        $this->assertSame('nouveau@example.com', $user->refresh()->email);
        $this->assertNull($user->pending_email);
    }

    public function test_admin_cannot_remove_their_own_access(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $this->put(route('admin.users.update', $admin), ['name' => 'Moi', 'email' => $admin->email, 'role' => 'editor', 'is_active' => '0']);
        $this->delete(route('admin.users.destroy', $admin))->assertSessionHas('error');

        $admin->refresh();
        $this->assertSame('Moi', $admin->name);
        $this->assertTrue($admin->isAdministrator() && $admin->is_active);
    }

    public function test_admin_can_delete_another_user_and_resend_a_link(): void
    {
        $this->invite();
        $user = User::where('email', 'paul@example.com')->sole();

        $this->get(route('admin.users.index'))->assertOk()->assertSee('E-mail à vérifier');
        $this->post(route('admin.users.resend', $user));
        Notification::assertSentToTimes($user, AccountLinkNotification::class, 2);

        $this->delete(route('admin.users.destroy', $user))->assertSessionHas('success');
        $this->assertModelMissing($user);
    }

    public function test_forgotten_password_can_be_reset_by_email(): void
    {
        $user = User::factory()->editor()->create();

        $this->post(route('admin.password.email'), ['email' => $user->email])->assertSessionHas('success');
        $url = Notification::sent($user, AccountLinkNotification::class)->sole()->url;
        $this->get($url)->assertOk();

        $this->post(route('admin.password.update'), [
            'token' => basename((string) parse_url($url, PHP_URL_PATH)),
            'email' => $user->email,
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
        ])->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.attempt'), ['email' => $user->email, 'password' => self::PASSWORD]);
        $this->assertAuthenticatedAs($user);
    }

    public function test_reset_request_does_not_reveal_or_reach_inactive_accounts(): void
    {
        $disabled = User::factory()->create(['is_admin' => true, 'is_active' => false]);

        foreach ([$disabled->email, 'inconnu@example.com'] as $email) {
            $this->post(route('admin.password.email'), ['email' => $email])->assertSessionHas('success', __('admin.account.reset_sent'));
        }

        Notification::assertNothingSent();
    }

    public function test_changing_password_requires_the_current_one_and_keeps_the_session(): void
    {
        $user = User::factory()->editor()->create();
        $this->actingAs($user);
        $change = ['name' => 'Paul', 'password' => self::PASSWORD, 'password_confirmation' => self::PASSWORD];

        $this->put(route('admin.account.update'), $change + ['current_password' => 'faux'])->assertSessionHasErrors('current_password');
        $this->put(route('admin.account.update'), $change)->assertSessionHasErrors('current_password');
        $this->put(route('admin.account.update'), $change + ['current_password' => 'password'])->assertSessionHasNoErrors();

        $this->get(route('admin.account.edit'))->assertOk()->assertSee('Paul');
    }

    public function test_verification_email_is_written_in_french(): void
    {
        $html = (string) (new AccountLinkNotification('invitation', 'https://example.com/lien', 48))->toMail(new User)->render();

        $this->assertStringContainsString('Vérifier mon e-mail', $html);
        $this->assertStringContainsString('valable 48 heures', $html);
        $this->assertStringNotContainsString('having trouble', $html);
    }

    /** Invite Paul depuis l'administration et renvoie le lien reçu par e-mail. */
    private function invite(): string
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post(route('admin.users.store'), ['name' => 'Paul', 'email' => 'Paul@Example.com', 'role' => 'editor'])
            ->assertSessionHas('success');

        return Notification::sent(User::where('email', 'paul@example.com')->sole(), AccountLinkNotification::class)->sole()->url;
    }
}
