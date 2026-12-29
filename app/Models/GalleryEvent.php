<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryEvent extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'category',
        'event_date',
        'pax_count',
        'image_path',
        'caption',
        'is_featured',
    ];

    /**
     * Get attributes to cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'pax_count' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Human-friendly category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'WEDDING' => 'Wedding & Engagement',
            'CORPORATE' => 'Corporate Gathering',
            'BIRTHDAY' => 'Birthday & Anniversary',
            'GALA_DINNER' => 'Gala Dinner',
            'OTHER' => 'Special Event',
            default => $this->category,
        };
    }
}
