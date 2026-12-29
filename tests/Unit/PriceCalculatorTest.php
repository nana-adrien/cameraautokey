<?php

namespace Tests\Unit;

use App\Services\PriceCalculator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PriceCalculatorTest extends TestCase
{
    /** @return array<string, array{array<string, mixed>, int}> */
    public static function estimates(): array
    {
        return [
            'double mécanique' => [['key_type' => 'simple'], 30000],
            'origine : plafonné au maximum annoncé' => [['key_type' => 'simple', 'desired_key' => 'original'], 60000],
            'moto : jamais sous le minimum annoncé' => [['key_type' => 'transponder', 'vehicle_type' => 'moto'], 55000],
            'camion' => [['key_type' => 'remote', 'vehicle_type' => 'pl'], 115000],
            'clés perdues : supplément en plus de la clé' => [['key_type' => 'transponder', 'need' => 'lost'], 105000],
            'mains libres : sans maximum' => [['key_type' => 'smart', 'desired_key' => 'original'], 135000],
            'deux clés, garantie et urgence' => [['key_type' => 'card', 'quantity' => 2, 'warranty_extension' => true, 'emergency' => true], 199500],
        ];
    }

    /** @param  array<string, mixed>  $data */
    #[DataProvider('estimates')]
    public function test_estimate_follows_the_announced_ranges(array $data, int $expected): void
    {
        $this->assertSame($expected, (new PriceCalculator)->estimate($data + [
            'vehicle_type' => 'auto', 'need' => 'double', 'desired_key' => 'generic',
            'quantity' => 1, 'warranty_extension' => false, 'emergency' => false,
        ]));
    }
}
