<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            'PHP',
            'Laravel',
            'JavaScript',
            'HTML',
            'CSS',
            'MySQL',
            'Python',
            'Java',
            'Kotlin',
            'React',
            'Bootstrap',
            'Firebase',
        ];

        foreach ($skills as $skill) {
            Skill::firstOrCreate(
                ['slug' => Str::slug($skill)],
                ['name' => $skill]
            );
        }
    }
}
