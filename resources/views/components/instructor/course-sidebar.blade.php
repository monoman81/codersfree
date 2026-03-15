@props(['course'])

@php
    $links = [
        [
            'name' => 'Informacion del Curso',
            'url' => route('instructor.courses.edit', $course),
            'active' => request()->routeIs('instructor.courses.edit')
        ],
        [
            'name' => 'Video Promocional',
            'url' => route('instructor.courses.video', $course),
            'active' => request()->routeIs('instructor.courses.video')
        ],
        [
            'name' => 'Metas',
            'url' => route('instructor.courses.goals', $course),
            'active' => request()->routeIs('instructor.courses.goals')
        ],
        [
            'name' => 'Requerimientos del Curso',
            'url' => route('instructor.courses.requirements', $course),
            'active' => request()->routeIs('instructor.courses.requirements')
        ],
        [
            'name' => 'Curriculum',
            'url' => route('instructor.courses.curriculum', $course),
            'active' => request()->routeIs('instructor.courses.curriculum')
        ]
    ];
@endphp
<x-container class=" py-8">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        <aside class="col-span-1">
            <h1 class="font-semibold text-xl mb-4">Edicion del curso</h1>
            <nav>
                <ul class="space-y-2">
                    @foreach($links as $link)
                        <li class="border-l-4 pl-3 {{ $link['active'] ? 'border-indigo-400' : 'border-transparent' }}">
                            <a href="{{ $link['url'] }}">{{ $link['name'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </aside>
        <div class="col-span-1 lg:col-span-4">
            <div class="card">
                {{ $slot }}
            </div>
        </div>
    </div>
</x-container>

