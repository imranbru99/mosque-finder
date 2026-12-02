<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\MasjidCard::query()->updateOrCreate(
            ['masjid_name' => 'Masjid 1'],
            [
                'masjid_name' => 'Masjid 1',
                'city_name' => 'City 1',
                'jumuah_time' => 'Jumuah 1',
                'sisters_space' => true,
                'madhhab' => 'hanafi',
                'visited_on' => '2026-12-02',
                'directions' => 'Notes for directions on record 1.'
            ]
        );
        \App\Models\MasjidCard::query()->updateOrCreate(
            ['masjid_name' => 'Masjid 2'],
            [
                'masjid_name' => 'Masjid 2',
                'city_name' => 'City 2',
                'jumuah_time' => 'Jumuah 2',
                'sisters_space' => false,
                'madhhab' => 'maliki',
                'visited_on' => '2026-12-03',
                'directions' => 'Notes for directions on record 2.'
            ]
        );
        \App\Models\MasjidCard::query()->updateOrCreate(
            ['masjid_name' => 'Masjid 3'],
            [
                'masjid_name' => 'Masjid 3',
                'city_name' => 'City 3',
                'jumuah_time' => 'Jumuah 3',
                'sisters_space' => true,
                'madhhab' => 'shafii',
                'visited_on' => '2026-12-04',
                'directions' => 'Notes for directions on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Masjidnear Masjid',
                'reach' => 'desk1@mosque-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Masjidnear Masjid',
                'reach' => 'desk2@mosque-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Masjidnear Masjid',
                'reach' => 'desk3@mosque-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
