<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasTranslations;

    public const CATEGORIES = [
        'auto' => 'Automobiles',
        'pl' => 'Poids lourds',
        'moto' => 'Motos',
    ];

    protected $fillable = ['name', 'slug', 'category', 'description', 'description_en', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('name');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** URL du logo (public/images/brands/{slug}.svg) ou null si aucun logo n'est disponible. */
    public function logoUrl(): ?string
    {
        return is_file(public_path("images/brands/{$this->slug}.svg")) ? asset("images/brands/{$this->slug}.svg") : null;
    }

    public function categoryLabel(): string
    {
        $key = 'services.brands.category_'.$this->category;

        return __($key) !== $key ? __($key) : (self::CATEGORIES[$this->category] ?? (string) $this->category);
    }
}
