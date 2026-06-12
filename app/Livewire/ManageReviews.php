<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Review;
use Livewire\Component;

class ManageReviews extends Component
{
    public $course;
    public $reviews;

    public $reviewEdit = [
        "open" => false,
        "id" => null,
        "rating" => null,
        "comment" => null
    ];

    public function mount(): void
    {
        $this->reviews = Review::where("course_id", $this->course->id)->with("user")->get();
    }

    public function edit(Review $review): void
    {
        $this->reviewEdit = [
            "open" => true,
            "id" => $review->id,
            "rating" => $review->rating,
            "comment" => $review->comment
        ];
    }

    public function updateReview(): void
    {
        $this->validate([
            "reviewEdit.rating" => "required",
            "reviewEdit.comment" => "required"
        ]);
        $review = Review::find($this->reviewEdit["id"]);
        $review->update([
            "rating" => $this->reviewEdit["rating"],
            "comment" => $this->reviewEdit["comment"]
        ]);
        $this->reviews = Review::where("course_id", $this->course->id)->with("user")->get();
        $this->reset("reviewEdit");
    }

    public function delete(Review $review): void
    {
        $review->delete();
        $this->reviews = Review::where("course_id", $this->course->id)->with("user")->get();
    }

    public function render(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\View\View
    {
        return view('livewire.manage-reviews');
    }
}
