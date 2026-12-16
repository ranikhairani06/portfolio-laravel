<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectTableSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::query()->pluck('id')->all();

        for ($i = 1; $i <= 20; $i++) {
            $title = 'Project Contoh Ke-'.$i;

            Project::firstOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'short_description' => 'Ringkasan singkat untuk project contoh ke-'.$i.'.',
                    'description' => 'Ini adalah deskripsi lengkap untuk project contoh ke-'.$i.'.',
                    'status' => 'published',
                    'is_featured' => $i <= 6,
                    'category_id' => $categoryIds ? $categoryIds[($i - 1) % count($categoryIds)] : null,
                ]
            );
        }
    }
}
