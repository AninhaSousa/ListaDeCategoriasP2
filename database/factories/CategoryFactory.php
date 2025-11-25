<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition()
    {
        return [
            'nome' => $this->faker->words(2, true),
            'descricao' => $this->faker->optional()->paragraph(),
        ];
    }
}
