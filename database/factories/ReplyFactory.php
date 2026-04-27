<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReplyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => rand(1, 10),
            'thread_id' => rand(1, 10),
            'reply_id' => null,
            'body' => fake()->text(),
        ];
    }
}