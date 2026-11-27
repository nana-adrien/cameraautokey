<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Testimonial;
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
}
