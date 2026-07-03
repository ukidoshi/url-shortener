<?php

namespace Database\Seeders;

use App\Models\Link;
use App\Models\LinkVisit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Администратор',
            'email' => 'admin@admin.com',
            'password' => bcrypt('admin'),
        ]);

        $links = Link::factory(15)->create([
            'user_id' => $user->id,
        ]);

        // траффик для ссылок
        foreach ($links as $link) {
            $visitsCount = rand(5, 120);

            LinkVisit::factory($visitsCount)->create([
                'link_id' => $link->id,
            ]);

            $link->update([
                'clicks_count' => $visitsCount,
            ]);
        }
    }
}
