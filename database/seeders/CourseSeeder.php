<?php

namespace Database\Seeders;

use App\Models\Branding;
use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            'general' => ['0.0', 'General', 'Violet'],
            'programming-principles' => ['2.1', 'Programming principles', 'Oranje'],
            'web-production' => ['2.1', 'Web production', 'Petrol'],
            'web-development-basics' => ['2.2', 'Web Development Basics', 'Limoen'],
            'advanced-web-development' => ['2.3', 'Advanced Web Development', 'Groen'],
            'the-agency' => ['3.1', 'The Agency', 'Blauw'],
            'bachelor-project' => ['3.3', 'Bachelor project', 'Roze'],
        ];

        // Courses follow the default branding; only their color is chosen here.
        $colorIds = Branding::default()->colors->pluck('id', 'name');
        $position = 0;

        foreach ($courses as $slug => [$code, $name, $color]) {
            Course::firstOrCreate(['slug' => $slug], [
                'code' => $code,
                'name' => $name,
                'branding_color_id' => $colorIds[$color] ?? null,
                'position' => ++$position,
            ]);
        }
    }
}
