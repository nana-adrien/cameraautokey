<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AccountLinkNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\ConfiguresDomains;
use Tests\TestCase;

/** Administration sur son propre sous-domaine (ADMIN_DOMAIN rempli). */
class AdminDomainTest extends TestCase
{
    use ConfiguresDomains, RefreshDatabase;

    private const SHOP = 'https://camerautokey.com';

    private const ADMIN = 'https://console.camerautokey.com';

    /** @return array<string, string> */
    protected function domainConfig(): array
    {
        return ['app.url' => self::SHOP, 'app.admin_domain' => 'console.camerautokey.com', 'seo.indexing' => '1'];
    }

    public function test_guest_is_sent_to_the_login_page_of_the_subdomain(): void
    {
        $this->get(self::ADMIN.'/')->assertRedirect(self::ADMIN.'/login');
        $this->get(self::ADMIN.'/login')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_every_console_page_requires_a_signed_in_account(): void
    {
        $public = ['admin.login', 'admin.password.request', 'admin.password.reset', 'admin.invitation.show', 'admin.email.confirm'];
        $pages = collect(Route::getRoutes()->getRoutes())->filter(fn ($route) => str_starts_with((string) $route->getName(), 'admin.')
            && in_array('GET', $route->methods(), true) && ! in_array($route->getName(), $public, true));

        $this->assertGreaterThan(20, $pages->count());

        foreach ($pages as $page) {
            $this->get(self::ADMIN.'/'.ltrim(preg_replace(['/\{section\?\}/', '/\{[^}]+\}/'], ['shop', '1'], $page->uri()), '/'))->assertRedirect(self::ADMIN.'/login');
        }
    }

    public function test_admin_can_log_in_and_browse_on_the_subdomain(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'password' => 'mot-de-passe-solide']);

        $this->post(self::ADMIN.'/login', ['email' => $admin->email, 'password' => 'mot-de-passe-solide'])
            ->assertRedirect(self::ADMIN);
        $this->get(self::ADMIN.'/')->assertOk()->assertSee('href="'.self::ADMIN.'/orders', false);
        $this->get(self::ADMIN.'/services')->assertOk();
    }

    public function test_old_admin_addresses_redirect_to_the_subdomain(): void
    {
        $this->get(self::SHOP.'/admin')->assertRedirect(self::ADMIN);
        $this->get(self::SHOP.'/admin/orders?status=pending')->assertRedirect(self::ADMIN.'/orders?status=pending');
    }

    public function test_public_pages_stay_off_the_subdomain(): void
    {
        $this->get(self::SHOP.'/')->assertOk();
        $this->get(self::SHOP.'/garage-3k-auto-services')->assertOk();
        $this->get(self::ADMIN.'/contact')->assertRedirect(self::SHOP.'/contact');
        $this->get(self::ADMIN.'/garage-3k-auto-services')->assertNotFound();
        $this->get(self::ADMIN.'/recrutement')->assertRedirect(self::SHOP.'/recrutement');
        $this->get(self::ADMIN.'/robots.txt')->assertOk()->assertSee('Disallow: /'."\n", false)->assertDontSee('Sitemap');
    }

    public function test_password_reset_link_uses_the_configured_subdomain(): void
    {
        Notification::fake();
        $this->app['env'] = 'production';
        $user = User::factory()->create(['is_admin' => true]);

        $user->sendPasswordResetNotification('jeton');

        Notification::assertSentTo($user, AccountLinkNotification::class, fn (AccountLinkNotification $notification) => str_starts_with(
            (string) $notification->toMail($user)->actionUrl,
            self::ADMIN.'/reset-password/jeton',
        ));
    }
}
