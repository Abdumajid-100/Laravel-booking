<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'name' => $this->faker->company(),
            'url' => $this->faker->url(),
            'description' => $this->faker->paragraph(),
            'image' => 'default.jpg',
            'address' => $this->faker->address(),
            'phone' => $this->faker->phoneNumber(),
            'price' => $this->faker->randomFloat(2, 10, 500),
            'rating' => $this->faker->randomFloat(2, 1, 5),
            'is_active' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
