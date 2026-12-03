<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            'general' => ['0.0', 'General', 'violet'],
            'programming-principles' => ['2.1', 'Programming principles', 'orange'],
            'web-production' => ['2.1', 'Web production', 'teal'],
            'web-development-basics' => ['2.2', 'Web Development Basics', 'lime'],
            'advanced-web-development' => ['2.3', 'Advanced Web Development', 'green'],
            'the-agency' => ['3.1', 'The Agency', 'blue'],
            'bachelor-project' => ['3.3', 'Bachelor project', 'pink'],
        ];

        $position = 0;

        foreach ($courses as $slug => [$code, $name, $color]) {
            Course::firstOrCreate(['slug' => $slug], [
                'code' => $code,
                'name' => $name,
                'color' => $color,
                'position' => ++$position,
            ]);
        }
    }
}
