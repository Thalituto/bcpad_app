<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role' => fake()->jobTitle(),
            'photo' => 'assets/img/team/A.jpg',
            'group' => Member::GROUP_KEY,
            'position' => 0,
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the member belongs to the pools and services group.
     */
    public function pools(): static
    {
        return $this->state(fn (array $attributes) => [
            'group' => Member::GROUP_POOLS,
        ]);
    }

    /**
     * Indicate that the member is hidden from the site.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
