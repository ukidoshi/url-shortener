<?php

namespace Database\Factories;

use App\Models\Link;
use App\Models\LinkVisit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class LinkVisitFactory extends Factory
{
    protected $model = LinkVisit::class;

    public function definition(): array
    {
        return [
            'link_id' => Link::factory(),
            'ip_address' => $this->faker->ipv4(),
            'visited_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
