<?php

namespace Database\Factories;

use App\Models\Link;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class LinkFactory extends Factory
{
    protected $model = Link::class;

    public function definition(): array
    {
        $platforms = ['GitHub', 'YouTube', 'Яндекс.Диск', 'Резюме', 'VK', 'Telegram-канал', 'Прочее'];

        return [
            'user_id' => User::factory(),
            'original_url' => $this->faker->url(),
            'name' => 'Ссылка на ' . $this->faker->randomElement($platforms) . ' (' . $this->faker->word() . ')',
            'short_code' => Str::random(6),
            'clicks_count' => 0,
            'created_at' => $this->faker->dateTimeBetween('-40 days', '-31 days'),
        ];
    }
}
