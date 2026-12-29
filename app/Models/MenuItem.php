<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'category',
        'price',
        'description',
        'image_path',
        'is_available',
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
            'is_available' => 'boolean',
        ];
    }

    /**
     * Category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'APPETIZER' => 'Appetizer & Starter',
            'MAIN_COURSE' => 'Main Course',
            'DESSERT' => 'Dessert & Pastry',
            'BEVERAGE' => 'Beverage (Non-Alcohol)',
            'SIGNATURE' => 'Chef Signature',
            default => $this->category,
        };
    }
}
