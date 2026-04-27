<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'isbn' => fake()->unique()->isbn13(),
            'title' => fake()->sentence(rand(2,6)),                                       // creamos la frase del titulo y pongo que genere de manera aleatoria titulos de entre 2 y 6 palabras.
            'author' => fake()->name(),
            'price' => fake()->randomFloat(2, 1, 80),
            'image_cover'=> 'img/' . fake()->numberBetween(1,10) . '.jpg',      //Elijo una de las 10 imagenes para la portada de forma aleatoria
            'stock' => fake()->numberBetween(1, 200),
        ];
    }
}
