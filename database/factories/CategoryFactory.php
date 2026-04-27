<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $names = ['General', 'Tech', 'Design', 'News', 'Help', ' random', 'Offtopic', 'Introductions', 'Feedback', 'Announcements'];

        return [
            'name' => $this->faker->unique()->randomElement($names),
            'color' => $this->faker->safeHexColor(),
        ];
    }
}