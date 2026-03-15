<?php

namespace App\Livewire\Instructor\Courses;

use App\Events\VideoUploaded;
use App\Models\Lesson;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ManageLessonContent extends Component
{

    use WithFileUploads;

    public $lesson;

    public $editVideo = false;

    public $editDescription = false;

    public $platform;

    public $video;

    public $url;

    public $description;

    public $is_published;

    public $is_preview;

    public function mount(Lesson $lesson): void
    {
        $this->description = $lesson->description;
        $this->is_published = $lesson->is_published;
        $this->is_preview = $lesson->is_preview;
    }

    public function updated($property, $value): void
    {
        if ($property == "is_published")
        {
            $this->lesson->is_published = $value;
            $this->lesson->save();
        }
        if ($property == "is_preview")
        {
            $this->lesson->is_preview = $value;
            $this->lesson->save();
        }
    }

    public function saveVideo(): void
    {
        $rules = [
            'platform' => 'required',
        ];
        if ($this->platform == 1)
            $rules['video'] = 'required|mimes:mp4,mov,avi,wmv,flv,3gp';
        else
            $rules['url'] = ['required', 'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})(\S+)?$/'];

        $this->validate($rules);

        if ($this->lesson->platform == 1)
        {
            Storage::delete($this->lesson->video_path);
            Storage::delete($this->lesson->image_path);
        }
        $this->lesson->platform = $this->platform;
        $this->lesson->is_processed = false;
        if ($this->platform == 1)
        {
            $this->lesson->video_original_name = $this->video->getClientOriginalName();
            $this->lesson->save();
            $this->dispatch('uploadVideo', $this->lesson->id)->self();
        }
        else
        {
            $this->lesson->video_original_name = $this->url;
            $this->lesson->save();
            VideoUploaded::dispatch($this->lesson);
        }
        $this->reset('video', 'platform', 'url');
    }

    public function saveDescription(): void
    {
        $this->lesson->description = $this->description;
        $this->lesson->save();
        $this->reset('editDescription');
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

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
    {
        return view('livewire.instructor.courses.manage-lesson-content');
    }
}
