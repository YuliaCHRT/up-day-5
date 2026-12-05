<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Room::insert([
            [
                'title' => 'Аудитория А-101',
                'type' => 'audience',
                'description' => 'Просторный зал на 100 человек с проектором',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Коворкинг "Точка роста"',
                'type' => 'coworking',
                'description' => 'Уютное пространство для нетворкинга до 30 человек',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Кинозал "Премьер"',
                'type' => 'cinema',
                'description' => 'Зал с проектором и объёмным звуком на 50 мест',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
