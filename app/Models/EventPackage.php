<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventPackage extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'price_per_pax',
        'min_pax',
        'description',
        'facilities_included',
        'is_active',
    ];

    /**
     * Get attributes to cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_per_pax' => 'decimal:2',
            'min_pax' => 'integer',
            'facilities_included' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get reservations for package.
     *
     * @return HasMany<Reservation, $this>
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'package_id');
    }
}
