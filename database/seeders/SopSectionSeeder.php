<?php

namespace Database\Seeders;

use App\Models\SopSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class SopSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('data/sop_sections.json'));
        $sections = json_decode($json, true);

        foreach ($sections as $section) {
            SopSection::updateOrCreate(
                ['id' => $section['id']],
                [
                    'name' => $section['name'],
                    'sort_order' => $section['sort_order'],
                ]
            );
        }
    }
}
