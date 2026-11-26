<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    use HasFactory;

    // Konstanta aura: lanjutan "Choose Your Aura" (Demo 2) dan Modul 3
    public const CATEGORIES = ['anime', 'drama', 'manga', 'novel'];

    public const HIGH_ENERGY_GENRES = ['action', 'adventure', 'sports', 'supernatural', 'mecha', 'martial arts'];

    public const MELANCHOLY_GENRES = ['drama', 'romance', 'slice of life', 'psychological', 'tragedy'];

    public const BINGE_MAX_UNITS = 24;

    // "media" tidak punya bentuk jamak, jadi nama tabel ditulis eksplisit
    protected $table = 'media';

    protected $fillable = [
        'title', 'category', 'genres', 'rating', 'synopsis', 'total_units', 'creator',
    ];

    protected $casts = [
        'rating'      => 'float',
        'total_units' => 'integer',
    ];

    // ---------- Accessor & Mutator (Bab 2.4) ----------
    // Mutator: genre disimpan sebagai JSON huruf kecil. Accessor: dibaca sebagai array.
    protected function genres(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value ? json_decode($value, true) : [],
            set: fn ($value) => json_encode(array_values(array_unique(
                array_map(fn ($genre) => strtolower(trim($genre)), (array) $value)
            ))),
        );
    }

    // ---------- Relationship (Bab 4.3) ----------
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user')->withTimestamps();
    }

    // ---------- Query Scope (Bab 2.4) ----------
    public function scopeSearch(Builder $query, ?string $title): Builder
    {
        return $title ? $query->where('title', 'like', "%{$title}%") : $query;
    }

    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        return $category ? $query->where('category', $category) : $query;
    }

    public function scopeAura(Builder $query, ?string $aura): Builder
    {
        $genres = match ($aura) {
            'high-energy' => self::HIGH_ENERGY_GENRES,
            'melancholy'  => self::MELANCHOLY_GENRES,
            default       => null,
        };

        if ($genres !== null) {
            return $query->where(function (Builder $q) use ($genres) {
                foreach ($genres as $genre) {
                    $q->orWhereJsonContains('genres', $genre);
                }
            });
        }

        if ($aura === 'binge-mode') {
            return $query->where('total_units', '>', 0)
                         ->where('total_units', '<=', self::BINGE_MAX_UNITS);
        }

        return $query;
    }

    // ---------- Perilaku dari Modul 3 (polymorphism: Watch vs Read) ----------
    public function getUnitLabel(): string
    {
        return match ($this->category) {
            'anime', 'drama' => 'episodes',
            'manga'          => 'chapters',
            'novel'          => 'volumes',
            default          => 'units',
        };
    }

    public function getActionLabel(): string
    {
        return in_array($this->category, ['anime', 'drama'], true) ? 'Watch' : 'Read';
    }
}
