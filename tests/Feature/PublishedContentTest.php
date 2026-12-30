<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublishedContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_faq_page_lists_only_published_questions_in_position_order(): void
    {
        Faq::create(['question' => 'Deuxième question ?', 'answer' => 'B', 'position' => 2, 'is_published' => true]);
        Faq::create(['question' => 'Première question ?', 'answer' => 'A', 'position' => 1, 'is_published' => true]);
        Faq::create(['question' => 'Question brouillon ?', 'answer' => 'C', 'position' => 0, 'is_published' => false]);

        $this->get(route('faq'))
            ->assertOk()
            ->assertSeeInOrder(['Première question ?', 'Deuxième question ?'])
            ->assertDontSee('Question brouillon ?');
    }

    public function test_home_page_hides_unpublished_testimonials(): void
    {
        Testimonial::create(['name' => 'Client Visible', 'city' => 'Douala', 'content' => 'Très bon service.', 'rating' => 5, 'is_published' => true]);
        Testimonial::create(['name' => 'Client Masqué', 'city' => 'Douala', 'content' => 'En attente.', 'rating' => 4, 'is_published' => false]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Client Visible')
            ->assertDontSee('Client Masqué');
    }

    public function test_each_company_shows_only_its_own_testimonials(): void
    {
        $this->get(route('garage'))->assertOk()->assertDontSee('class="testimonials-section"', false);

        Testimonial::create(['company' => 'cak', 'name' => 'Client Clés', 'city' => 'Douala', 'content' => 'Clé refaite.', 'rating' => 5, 'is_published' => true]);
        Testimonial::create(['company' => '3k', 'name' => 'Client Garage', 'city' => 'Douala', 'content' => 'Vidange rapide.', 'rating' => 5, 'is_published' => true]);

        $this->get(route('garage'))->assertSee('Client Garage')->assertDontSee('Client Clés');
        $this->get(route('home'))->assertSee('Client Clés')->assertDontSee('Client Garage');
    }

    public function test_admin_can_add_a_garage_testimonial(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true, 'role' => User::ROLE_ADMIN]));

        $this->get(route('admin.testimonials.create'))->assertOk()->assertSee('3K Auto Services');
        $this->post(route('admin.testimonials.store'), ['company' => '3k', 'name' => 'Client Garage', 'city' => 'Douala', 'content' => 'Vidange rapide.', 'rating' => 5, 'is_published' => 1])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('testimonials', ['name' => 'Client Garage', 'company' => '3k']);
    }
}
