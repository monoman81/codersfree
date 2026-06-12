<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    public function index()
    {
        return view('courses.index');
    }

    public function show(Course $course)
    {
        //dd($course);
        return view('courses.show', compact('course'));
    }

    public function myCourses()
    {
        $courses = auth()->user()->courses_enrolled;
        return view('courses.my-courses', compact('courses'));
    }

    public function status(Course $course, Lesson $lesson = null)
    {

        $sections = Section::where("course_id", $course->id)
            ->whereHas('lessons', function ($query) {
                $query->where("is_published", true);
            })
            ->with('lessons', function($query) {
                $query->where("is_published", true)->orderBy("position");
            })
            ->orderBy("position")
            ->get();
        $lessons = $sections->pluck("lessons")->collapse();

//        $course->load(['sections' => function($query) {
//            $query->orderBy('position', 'asc')->with('lessons', function($query) {
//                $query->where('is_published', true)->orderBy('position', 'asc');
//            });
//        }]);
//        $lessons = $course->sections->pluck('lessons')->collapse();

        if (!$lesson)
        {
            $lesson = Lesson::whereHas('section', function($query) use ($course) {
                $query->where('course_id', $course->id);
            })->whereHas('users', function($query){
                $query->where('user_id', auth()->user()->id)
                    ->where('current', true);
            })->first();
        }

        if (!$lesson)
        {
            $lesson = $lessons->first();
            return redirect()->route('courses.status', [$course, $lesson]);
        }

        if (auth()->check())
        {
            DB::table("course_lesson_user")
                ->where("user_id", auth()->user()->id)
                ->where("course_id", $course->id)
                ->update([
                    "current" => false
                ]);

            DB::table("course_lesson_user")->updateOrInsert([
                "course_id" => $course->id,
                "lesson_id" => $lesson->id,
                "user_id" => auth()->user()->id
            ], [
                "current" => true,
                "created_at" => now(),
                "updated_at" => now()
            ]);
        }

        return view('courses.status', compact('course', 'sections', 'lessons', 'lesson'));
    }

}
