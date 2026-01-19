<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Article;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        return [
            'designation' => $this->faker->sentence(3),
            'reference'   => $this->faker->regexify('[A-Z]{3}-[0-9]{3}-[A-Z]{3}'),
            'description' => $this->faker->paragraph(),
            'prix'        => $this->faker->randomFloat(2, 10, 500),
            'qte_stock'   => $this->faker->numberBetween(10, 1000),
            'slug'        => $this->faker->slug(3, true),
        ];
    }
}
