<?php

namespace Database\Factories;

use App\Models\DiningPackage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<DiningPackage>
 */
class DiningPackageFactory extends Factory
{
    protected $model = DiningPackage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'price' => fake()->randomElement([750000, 1200000, 1850000, 2500000]),
            'min_pax' => 2,
            'max_pax' => 4,
            'description' => fake()->paragraph(),
            'menu_inclusions' => [
                'Welcome Mocktail',
                'Signature Appetizer',
                'Prime Cut Main Course',
                'Pastry Chef Dessert',
            ],
            'image_path' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80',
            'is_active' => true,
        ];
    }
}
