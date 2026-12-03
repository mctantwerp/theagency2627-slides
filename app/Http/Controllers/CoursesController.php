<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Contracts\View\View;

class CoursesController
{
    public function show(Course $course): View
    {
        return view('courses.show', [
            'course' => $course,
            'decks' => $course->decks()->forCatalog()->get(),
        ]);
    }
}
