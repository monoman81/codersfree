<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Goal;
use App\Models\Lesson;
use App\Models\Requirement;
use App\Models\Section;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::factory(30)->create()->each(function (Course $course) {
            Goal::factory(6)->create([
                'course_id' => $course->id
            ]);
            Requirement::factory(6)->create([
                'course_id' => $course->id
            ]);
            Section::factory(5)->create([
                'course_id' => $course->id
            ])->each(function (Section $section) {
                Lesson::factory(5)->create([
                    'section_id' => $section->id
                ]);
            });
        });
    }
}
