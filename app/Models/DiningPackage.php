<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiningPackage extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'price',
        'min_pax',
        'max_pax',
        'description',
        'menu_inclusions',
        'image_path',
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
            'price' => 'decimal:2',
            'min_pax' => 'integer',
            'max_pax' => 'integer',
            'menu_inclusions' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Reservations for this dining package.
     *
     * @return HasMany<TableReservation, $this>
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(TableReservation::class, 'dining_package_id');
    }
}
