<?php

namespace App\Livewire\Instructor\Courses;

use App\Models\Lesson;
use App\Models\Section;
use Livewire\Attributes\On;
use Livewire\Component;

class ManageSections extends Component
{

    public $course;

    public $name;

    public $sections;

    public $sectionEdit = [
        'id' => null,
        'name' => null,
    ];

    public $sectionPositionCreate = [

    ];

    public $orderLessons;

    public function mount(): void
    {
        $this->getSections();
    }

    #[On('refreshOrderLessons')]
    public function getSections(): void
    {
        $this->sections = Section::where('course_id', $this->course->id)
            ->with(['lessons' => function ($query) {
                $query->orderBy('position');
            }])
            ->orderBy('position')
            ->get();
        $this->orderLessons = $this->sections->pluck('lessons')->collapse()->pluck('id');
    }

    public function store(): void
    {
        $this->validate([
            'name' => 'required',
        ]);
        $this->course->sections()->create([
            'name' => $this->name,
        ]);
        $this->reset('name');
        $this->getSections();
    }

    public function edit(Section $section): void
    {
        $this->sectionEdit = [
            'id' => $section->id,
            'name' => $section->name
        ];
    }

    public function update(): void
    {
        $this->validate([
            'sectionEdit.name' => 'required',
        ]);
        Section::find($this->sectionEdit['id'])->update([
            'name' => $this->sectionEdit['name'],
        ]);
        $this->reset('sectionEdit');
        $this->getSections();
    }

    public function destroy(Section $section): void
    {
        $section->delete();
        $this->getSections();
    }

    public function storePosition(int $sectionId): void
    {
        $this->validate([
            "sectionPositionCreate.{$sectionId}.name" => "required",
        ]);
        $position = Section::where("id", $sectionId)->value("position"); //value(position);
        Section::where("course_id", $this->course->id)
            ->where("position", ">=", $position)
            ->increment("position");
        $this->course->sections()->create([
            'name' => $this->sectionPositionCreate[$sectionId]['name'],
            'position' => $position,
        ]);
        $this->getSections();
        $this->reset("sectionPositionCreate.{$sectionId}");
        $this->dispatch("close-section-position-create");
    }

    public function sortSections(array $data): void
    {
        foreach ($data as $index => $sectionId)
        {
            Section::find($sectionId)->update([
                'position' => $index + 1,
            ]);
        }
        $this->getSections();
    }

    #[On('sortLessons')]
    public function sortLessons(array $data, int $sectionId): void
    {
        foreach ($data as $index => $lessonId)
        {
            Lesson::find($lessonId)->update([
                'position' => $index + 1,
                'section_id' => $sectionId
            ]);
        }
        $this->getSections();
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
    {
        return view('livewire.instructor.courses.manage-sections');
    }
}
