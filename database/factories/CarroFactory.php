<?php

namespace Database\Factories;

use App\Models\Carro;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Carro>
 */
class CarroFactory extends Factory
{
    protected $model = Carro::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fabricantes = ['Toyota', 'Honda', 'Ford', 'Chevrolet', 'Volkswagen', 'Fiat', 'Hyundai', 'Nissan'];
        $modelos = ['Sedan LX', 'Hatch Sport', 'SUV Prime', 'Pickup Turbo', 'Coupe GT', 'City Plus'];
        $cores = ['Preto', 'Branco', 'Prata', 'Cinza', 'Vermelho', 'Azul'];

        return [
            'modelo' => fake()->randomElement($modelos),
            'cor' => fake()->randomElement($cores),
            'valor' => fake()->randomFloat(2, 50000, 300000),
            'fabricante' => fake()->randomElement($fabricantes),
            'anoFabricacao' => fake()->numberBetween(2010, (int) date('Y')),
        ];
    }
}
