<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class FormThrottleTest extends TestCase
{
    use RefreshDatabase;

    public function test_browsing_the_site_does_not_use_up_the_contact_form_quota(): void
    {
        for ($visit = 0; $visit < 10; $visit++) {
            $this->postJson(route('analytics.track'), ['path' => '/', 'event' => 'pageview']);
        }

        $message = ['type' => 'contact', 'name' => 'Awa', 'email' => 'awa@example.com', 'message' => 'Bonjour'];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('contact.send'), $message)->assertRedirect()->assertSessionHas('success');
        }

        $this->post(route('contact.send'), $message)->assertTooManyRequests();
    }

    public function test_every_throttled_route_has_its_own_counter(): void
    {
        $limits = collect(Route::getRoutes()->getRoutes())
            ->flatMap(fn ($route) => $route->gatherMiddleware())
            ->filter(fn ($middleware) => is_string($middleware) && str_starts_with($middleware, 'throttle:'));

        $this->assertNotEmpty($limits);
        $limits->each(fn (string $limit) => $this->assertCount(3, explode(',', $limit), "Compteur partagé : {$limit}"));
    }
}
