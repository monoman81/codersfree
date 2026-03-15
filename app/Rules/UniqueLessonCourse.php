<?php

namespace App\Rules;

use App\Models\Lesson;
use Closure;
use Illuminate\Support\Str;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class UniqueLessonCourse implements ValidationRule
{

    public int $courseId;

    public function __construct(int $courseId)
    {
        $this->courseId = $courseId;
    }

    /**
     * Run the validation rule.
     *
     * @param Closure(string, ?string=): PotentiallyTranslatedString $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $slug = Str::slug($value);
        $lesson = Lesson::whereSlug($slug)->whereHas('section', function($query) {
            $query->where('course_id', $this->courseId);
        })->first();
        if ($lesson) {
            $fail("Ya existe una leccion con este nombre en el curso");
        }
    }
}
