<?php

namespace App\Livewire;

use App\Enums\CourseStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\Level;
use Livewire\Component;
use Livewire\WithPagination;

class CourseFilter extends Component
{

    use WithPagination;

    public $categories;

    public $levels;

    public $selectedCategories = [];

    public $selectedLevels = [];

    public $selectedPrice = [];

    public $search = "";

    public function mount(): void
    {
        $this->categories = Category::all();
        $this->levels = Level::all();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\View\View
    {
        $courses = Course::where('status', CourseStatus::PUBLICADO)
            ->when($this->selectedCategories, function ($query) {
                $query->whereIn('category_id', $this->selectedCategories);
            })
            ->when($this->selectedLevels, function ($query) {
                $query->whereIn('level_id', $this->selectedLevels);
            })
            ->when($this->selectedPrice, function ($query) {
                if (count($this->selectedPrice) == 1) {
                    if ($this->selectedPrice[0] == "free")
                        $query->where('price_id', 1);
                    else
                        $query->where('price_id', '!=', 1);
                }
            })
            ->when($this->search, function ($query) {
                $query->where('title', 'LIKE', '%'.$this->search.'%');
            })
            ->paginate(8);
        return view('livewire.course-filter', compact('courses'));
    }
}
