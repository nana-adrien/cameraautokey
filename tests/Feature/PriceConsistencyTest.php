<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Faq;
use App\Support\Pricing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PriceConsistencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_brand_pages_show_the_same_key_prices_as_the_home_page(): void
    {
        $brand = Brand::create(['name' => 'Toyota', 'slug' => 'toyota', 'category' => 'auto', 'description' => 'Marque japonaise.', 'is_active' => true]);
        $prices = Pricing::keyRows();

        $this->assertCount(6, $prices);
        $this->get(route('home'))->assertOk()->assertSeeInOrder($prices);
        $this->get(route('brands.show', $brand))->assertOk()->assertSeeInOrder($prices);
    }

    public function test_faq_price_is_corrected_without_touching_a_rewritten_answer(): void
    {
        $original = Faq::create(['question' => 'Prix ?', 'answer' => 'Comptez à partir de 25 000 FCFA pour la copie d’une clé mécanique. Suite.', 'answer_en' => 'Copying a mechanical key starts at 25,000 FCFA. More.', 'position' => 1, 'is_published' => true]);
        $rewritten = Faq::create(['question' => 'Promo ?', 'answer' => 'Notre promotion à 25 000 FCFA.', 'position' => 2, 'is_published' => true]);

        (require glob(database_path('migrations/*_align_faq_key_price_with_price_list.php'))[0])->up();

        $this->assertSame('Comptez à partir de 30 000 FCFA pour la copie d’une clé mécanique. Suite.', $original->fresh()->answer);
        $this->assertSame('Copying a mechanical key starts at 30,000 FCFA. More.', $original->fresh()->answer_en);
        $this->assertSame('Notre promotion à 25 000 FCFA.', $rewritten->fresh()->answer);
    }
}
