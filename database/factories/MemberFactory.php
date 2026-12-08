<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->firstName().' '.fake()->lastName();

        return [
            'name' => $name,
            'nim' => fake()->unique()->numerify('##########'),
            'email' => Str::slug($name, '.').fake()->unique()->numerify('###').'@university.edu',
            'phone_num' => fake()->numerify('08##########'),
            'address' => fake()->address(),
            'status' => fake()->randomElement(['active', 'active', 'active', 'non-active']),
        ];
    }
}
