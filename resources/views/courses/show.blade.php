<x-app-layout>
    <x-container class="mt-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <div class="col-span-1 lg:col-span-2 order-2 lg:order-1">
{{--                Datos generales --}}
                <div class="mb-8">
                    <h1 class="text-3xl font-semibold mb-1">{{ $course->title }}</h1>
                    <p class="mb-2">{{ $course->summary }}</p>
                    <figure>
                        <img class="w-full aspect-video object-cover object-center" src="{{ $course->image }}" alt="{{ $course->name }}">
                    </figure>
                </div>
{{--                Objetivos --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4">Objetivos del curso</h2>
                    <div class="bg-white rounded-lg shadow p-6">
                        <ul class="grid grid-cols-1 lg:grid-cols-2 gap-4 text-gray-800">
                            @foreach ($course->goals as $goal)
                                <li class="flex space-x-4">
                                    <i class="fa-regular fa-circle-check text-lg"></i>
                                    <p>{{ $goal->name }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
{{--                Curriculum --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4">Temario del curso</h2>
                    <ul class="space-y-4">
                        @foreach ($course->sections as $section)
                            <li x-data="{ open: false }">
                                <div class="bg-white rounded-lg">
                                    <button class="flex flex-col lg:flex-row w-full p-4 bg-gray-50 text-left border-b" x-on:click="open = !open">
                                        <span class="text-xl semibold">{{ $section->name }}</span>
                                        <span class="lg:ml-auto">
                                            {{ $section->lessons->count() }} clases
                                        </span>
                                    </button>
                                    <div class="p-4" x-show="open" [x-cloak]>
                                        <ul>
                                            @foreach ($section->lessons as $lesson)
                                                <li>
                                                    <a href="{{ route("courses.status", [$course, $lesson]) }}" class="flex items-center">
                                                        <i class="far fa-play-circle text-blue-500 mr-2"></i>
                                                        <span class="text-sm font-semibold text-gray-600 hover:text-blue-800">
                                                            {{ $lesson->name }}
                                                        </span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

{{--                Requerimiento --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4">Requisitos del curso</h2>
                    <ul class="list-disc list-inside">
                        @foreach ($course->requirements as $requirement)
                            <li>{{ $requirement->name }}</li>
                        @endforeach
                    </ul>
                </div>

{{--                Descripcion --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4">Descripcion</h2>
                    <div>{!! $course->description !!}</div>
                </div>

                @if ($course->reviews->count() > 0)
                    <div>
                        @livewire("manage-reviews", ["course" => $course], key("manage_reviews"))
                    </div>
                @endif

            </div>
            <div class="col-span-1 order-1 lg:order-2">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="mb-4">
                        @can('enrolled', $course)
                            <p class="flex items-center mb-1">
                                <svg class="fill-current h-5 w-5 text-blue-500 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z" />
                                </svg>
                                <span class="font-semibold">
                                    Adquirido el {{ $course->dataOfAcquisition->format('d/m/Y') }}
                                </span>
                            </p>
                            <a href="{{ route('courses.status', $course) }}" class="block text-center uppercase btn btn-green w-full">
                                Continuar con el curso
                            </a>
                        @else
                            <p class="text-2xl font-semibold text-center mb-1">
                                @if ($course->price->value == 0)
                                    <span class="text-green-500">Gratis</span>
                                @else
                                    <span class="text-gray-700">
                                        {{ number_format($course->price->value, 2) }} USD
                                    </span>
                                @endif
                            </p>
                            @livewire("course-enrolled", ["course" => $course])
                        @endcan

                    </div>
                    <div>
                        <p class="font-semibold text-lg mb-1">Detalle del curso:</p>
                        <ul class="space-y-1">
                            <li>
                                <i class="far fa-calendar-alt inline-block w-6"></i> Ultima actualizacion {{ $course->updated_at->format("d/m/Y") }}
                            </li>
                            <li>
                                <i class="far fa-clock inline-block w-6"></i> Duracion: 3.7 horas
                            </li>
                            <li>
                                <i class="fas fa-chart-line inline-block w-6"></i> Nivel: {{ $course->level->name }}
                            </li>
                            <li>
                                <i class="fas fa-star inline-block w-6"></i> Calificacion: 5
                            </li>
                            <li>
                                <i class="fas fa-infinity inline-block w-6"></i> Acceso de por vida
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </x-container>
</x-app-layout>
