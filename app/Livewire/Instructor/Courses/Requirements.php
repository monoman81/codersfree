<?php

namespace App\Livewire\Instructor\Courses;

use App\Models\Requirement;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Requirements extends Component
{

    public $course;

    public $requirements;

    #[Validate('required|string|max:255')]
    public $name;

    public function mount(): void
    {
        $this->requirements = Requirement::where('course_id', $this->course->id)->orderBy('position', 'asc')->get()->toArray();
    }

    public function store(): void
    {
        $this->validate();
        $this->course->requirements()->create([
            'name' => $this->name,
        ]);
        $this->reset('name');
        $this->requirements = Requirement::where('course_id', $this->course->id)->orderBy('position', 'asc')->get()->toArray();
    }

    public function update(): void
    {
        $this->validate([
            'requirements.*.name' => 'required|string|max:255',
        ]);
        foreach ($this->requirements as $requirement) {
            Requirement::find($requirement['id'])->update([
                'name' => $requirement['name'],
            ]);
        }
        $this->dispatch('swal', [
            'icon' => 'success',
            'title' => 'Bien Hecho',
            'text' => 'Los requerimientos se han actualizado correctamente',
        ]);
    }

    public function destroy(int $requirementId): void
    {
        Requirement::find($requirementId)->delete();
        $this->requirements = Requirement::where('course_id', $this->course->id)->orderBy('position', 'asc')->get()->toArray();
    }

    public function sortRequirements(array $data): void
    {
        foreach ($data as $index => $requirementId) {
            Requirement::find($requirementId)->update([
                'position' => $index + 1,
            ]);
        }
        $this->requirements = Requirement::where('course_id', $this->course->id)->orderBy('position', 'asc')->get()->toArray();
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
    {
        return view('livewire.instructor.courses.requirements');
    }
}
