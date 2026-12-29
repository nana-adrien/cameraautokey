<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_testimonials_section_only_appears_with_a_published_testimonial(): void
    {
        $testimonial = Testimonial::create(['name' => 'Marie Test', 'city' => 'Douala', 'content' => 'Clé refaite en une heure.', 'is_published' => false]);
        $this->get(route('home'))->assertOk()->assertDontSee('class="testimonials-section"', false);

        $testimonial->update(['is_published' => true]);
        $this->get(route('home'))->assertSee('class="testimonials-section"', false)->assertSee('Marie Test');
    }
}
