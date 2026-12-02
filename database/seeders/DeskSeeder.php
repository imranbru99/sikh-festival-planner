<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\GurpurabPlan::query()->updateOrCreate(
            ['gurpurab_name' => 'Gurpurab 1'],
            [
                'gurpurab_name' => 'Gurpurab 1',
                'falls_on' => '2026-12-02',
                'gurdwara_name' => 'Gurdwara 1',
                'nagar_kirtan' => true,
                'langar_menu' => 'Langar 1',
                'sevadars_needed' => 3,
                'plan' => 'Notes for plan on record 1.'
            ]
        );
        \App\Models\GurpurabPlan::query()->updateOrCreate(
            ['gurpurab_name' => 'Gurpurab 2'],
            [
                'gurpurab_name' => 'Gurpurab 2',
                'falls_on' => '2026-12-03',
                'gurdwara_name' => 'Gurdwara 2',
                'nagar_kirtan' => false,
                'langar_menu' => 'Langar 2',
                'sevadars_needed' => 7,
                'plan' => 'Notes for plan on record 2.'
            ]
        );
        \App\Models\GurpurabPlan::query()->updateOrCreate(
            ['gurpurab_name' => 'Gurpurab 3'],
            [
                'gurpurab_name' => 'Gurpurab 3',
                'falls_on' => '2026-12-04',
                'gurdwara_name' => 'Gurdwara 3',
                'nagar_kirtan' => true,
                'langar_menu' => 'Langar 3',
                'sevadars_needed' => 11,
                'plan' => 'Notes for plan on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Gurpurabplan Gurdwara',
                'reach' => 'desk1@sikh-festival-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Gurpurabplan Gurdwara',
                'reach' => 'desk2@sikh-festival-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Gurpurabplan Gurdwara',
                'reach' => 'desk3@sikh-festival-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
