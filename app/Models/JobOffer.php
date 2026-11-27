<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobOffer extends Model
{
    use HasFactory, HasTranslations;

    public const COMPANIES = [
        'cak' => 'CAMER AUTO KEY',
        '3k' => '3K Auto Services',
    ];

    protected $fillable = [
        'company', 'title', 'title_en', 'slug', 'contract_type', 'contract_type_en',
        'location', 'location_en', 'summary', 'summary_en',
        'description', 'description_en', 'requirements', 'requirements_en', 'closes_at', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'closes_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    /**
     * Offres publiées dont la date limite n'est pas dépassée.
     */
    public function scopeOpen(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(fn (Builder $q) => $q->whereNull('closes_at')->orWhereDate('closes_at', '>=', today()));
    }

    public function isOpen(): bool
    {
        return static::query()->open()->whereKey($this->getKey())->exists();
    }

    public function companyLabel(): string
    {
        return self::COMPANIES[$this->company] ?? $this->company;
    }

    /**
     * Nom lisible de l'entreprise, utilisé dans les listes de l'administration.
     */
    protected function companyName(): Attribute
    {
        return Attribute::get(fn (): string => $this->companyLabel());
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
