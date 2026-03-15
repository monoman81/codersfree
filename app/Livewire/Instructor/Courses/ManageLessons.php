<?php

namespace App\Livewire\Instructor\Courses;

use App\Events\VideoUploaded;
use App\Models\Lesson;
use App\Rules\UniqueLessonCourse;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ManageLessons extends Component
{

    use WithFileUploads;

    public $section;

    public $lessons;

    public $orderLessons;

    public $video;

    public $url;

    public $lessonCreate = [
        'open' => false,
        'name' => null,
        'platform' => 1,
        'video_original_name' => null,
    ];

    public $lessonEdit = [
        'id' => null,
        'name' => null,
    ];

    public function rules(): array
    {
        $rules = [
            'lessonCreate.name' => ['required', new UniqueLessonCourse($this->section->course_id)],
            'lessonCreate.platform' => 'required',
        ];
        if ($this->lessonCreate['platform'] == 1)
            $rules['video'] = 'required|mimes:mp4,mov,avi,wmv,flv,3gp';
        else
        {
            //$patron = "regex:/^(?:https?://)?(?:www\.)?(?:youtu\.be/|youtube\.com/(?:embed/|v/|watch\?v=))([\w-]{10,12})/";
            $rules['url'] = ['required', 'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})(\S+)?$/'];
        }
        return $rules;
    }

    public function getLessons(): void
    {
        $this->lessons = Lesson::where('section_id', $this->section->id)
            ->orderBy('position', 'asc')
            ->get();
    }

    public function store(): void
    {
        $this->validate();
        if ($this->lessonCreate['platform'] == 1)
        {
            $this->lessonCreate['video_original_name'] = $this->video->getClientOriginalName();
            $lesson = $this->section->lessons()->create($this->lessonCreate);
            $this->dispatch('uploadVideo', $lesson->id)->self();
        }
        elseif ($this->lessonCreate['platform'] == 2)
        {
            $this->lessonCreate['video_original_name'] = $this->url;
            $lesson = $this->section->lessons()->create($this->lessonCreate);
            VideoUploaded::dispatch($lesson);
        }
        $this->reset(['url', 'lessonCreate'] );
        $this->dispatch('refreshOrderLessons');
        $this->getLessons();
    }

    public function edit(int $lessonId): void
    {
        $lesson = Lesson::find($lessonId);
        $this->lessonEdit = [
            'id' => $lesson->id,
            'name' => $lesson->name,
        ];
    }

    public function update(): void
    {
        $this->validate([
            'lessonEdit.name' => ['required'],
        ]);
        Lesson::find($this->lessonEdit['id'])->update([
            'name' => $this->lessonEdit['name'],
        ]);
        $this->reset(['lessonEdit'] );
        $this->getLessons();
    }

    public function destroy(Lesson $lesson): void
    {
        $lesson->delete();
        $this->dispatch('refreshOrderLessons');
        $this->getLessons();
    }

    #[On('uploadVideo')]
    public function uploadVideo(int $lessonId): void
    {
        $lesson = Lesson::find($lessonId);
        $lesson->video_path = $this->video->store('courses/lessons');
        $lesson->save();
        VideoUploaded::dispatch($lesson);
        $this->reset('video');
    }

    public function render()
    {
        return view('livewire.instructor.courses.manage-lessons');
    }
}
