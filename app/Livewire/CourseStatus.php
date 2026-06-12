<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Review;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CourseStatus extends Component
{
    public $course;
    public $sections;
    public $lessons;
    public $current;
    public $opened_lessons;
    public $completed = false;
    public $advance;

    public $review = [
        "open" => false,
        "rating" => 0,
        "comment" => ""
    ];

    public function mount(): void
    {
        $this->setOpenedLessons();
        $this->setCompleted();
        $this->setadvance();
    }

    public function updated($property, $value): void
    {
        if ($property === 'completed')
        {
            DB::table('course_lesson_user')
                ->where("lesson_id", $this->current->id)
                ->where("user_id", auth()->user()->id)
                ->update(["completed" => $value]);
            $this->setOpenedLessons();
            $this->setadvance();
        }
    }

    public function setOpenedLessons(): void
    {
        $this->opened_lessons = DB::table('course_lesson_user')
            ->where('user_id', auth()->user()->id)
            ->where('course_id', $this->course->id)
            ->whereIn('lesson_id', $this->lessons->pluck('id'))
            ->get();
    }

    public function setCompleted(): void
    {
        $this->completed = $this->opened_lessons
            ->where('user_id', auth()->user()->id)
            ->where('lesson_id', $this->current->id)
            ->where('completed', 1)
            ->count();
    }

    public function setAdvance(): void
    {
        $this->advance = round($this->opened_lessons
            ->where('completed', 1)
            ->count() * 100 / $this->lessons->count());
    }

    public function previousLesson(): void
    {
        $index = $this->lessons->pluck("id")->search($this->current->id);
        if ($index == 0)
            $lesson = $this->lessons->last();
        else
            $lesson = $this->lessons[$index - 1];
        $this->redirectRoute("courses.status",  [$this->course, $lesson['slug']]);
    }

    public function nextLesson(): void
    {
        $index = $this->lessons->pluck("id")->search($this->current->id);
        if ($index == $this->lessons->count() - 1)
            $lesson = $this->lessons->first();
        else
            $lesson = $this->lessons[$index + 1];
        $this->redirectRoute("courses.status",  [$this->course, $lesson['slug']]);
    }

    public function completedLesson(): void
    {
        DB::table('course_lesson_user')
            ->where("lesson_id", $this->current->id)
            ->where("user_id", auth()->user()->id)
            ->update(["completed" => true]);
        $this->nextLesson();
    }

    public function storeReview(): void
    {
        $this->validate([
            "review.rating" => "required",
            "review.comment" => "required"
        ]);

        Review::create([
            "user_id" => auth()->user()->id,
            "course_id" => $this->course->id,
            "rating" => $this->review['rating'],
            "comment" => $this->review['comment']
        ]);
        $this->reset("review");
    }

    public function render(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\View\View
    {
        return view('livewire.course-status');
    }
}
