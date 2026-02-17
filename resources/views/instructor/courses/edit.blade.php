<x-instructor-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Curso: {{ $course->title }}
        </h2>
    </x-slot>
    <x-instructor.course-sidebar :course="$course">
        <form action="{{ route('instructor.courses.update', $course) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <p class="text-3xl font-semibold">Informacion del curso</p>
            <hr class="mt-2 mb-6">
            <x-validation-errors class="mb-4" />
            <div class="mb-4">
                <x-label value="Titulo del curso" class="mb-1" />
                <x-input class="w-full" value="{{ old('title', $course->title) }}" name="title" />
            </div>
            @empty($course->published_at)
                <div class="mb-4">
                    <x-label value="Slug del curso" class="mb-1" />
                    <x-input class="w-full" value="{{ old('slug', $course->slug) }}" name="slug" />
                </div>
            @endempty
            <div class="mb-4">
                <x-label value="Resumen" class="mb-1" />
                <x-textarea class="w-full" name="summary">{{ old('summary', $course->summary) }}</x-textarea>
            </div>
            <div class="mb-4 ckeditor">
                <x-label value="Descripcion del Curso" class="mb-1" />
                <x-textarea id="editor" class="w-full" name="description">{{ old('description', $course->description) }}</x-textarea>
            </div>
            <div class="grid md:grid-cols-3 gap-4 mb-8">
                <div>
                    <x-label class="mb-1">Categoria</x-label>
                    <x-select name="category_id" class="w-full">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $course->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
                <div>
                    <x-label class="mb-1">Nivel</x-label>
                    <x-select name="level_id" class="w-full">
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}" @selected(old('level_id', $course->level_id) == $level->id)>
                                {{ $level->name }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
                <div>
                    <x-label class="mb-1">Precio ($)</x-label>
                    <x-select name="price_id" class="w-full">
                        @foreach($prices as $price)
                            <option value="{{ $price->id }}" @selected(old('price_id', $course->price_id) == $price->id)>
                                @if ($price->value == 0)
                                    Gratis
                                @else
                                    {{ $price->value }} US$ (nivel {{ $loop->index }})
                                @endif
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>
            <div>
                <p class="text-2xl font-semibold mb-2">Imagen del curso</p>
                <div class="grid md:grid-cols-2 gap-4">
                    <figure>
                        <img class="w-full aspect-video object-cover object-center" src="{{ $course->image }}" alt="" id="imgPreview">
                    </figure>
                    <div>
                        <p class="mb-2">
                            Instrucciones: Lorem ipsum dolor sit amet, consectetur adipisicing elit. Debitis dolores illo
                            natus perspiciatis vitae. Deserunt dicta fuga modi quas, quos saepe. Commodi
                            dolorum facilis neque repellat soluta temporibus, veniam vitae!
                        </p>
                        <label>
                            <span class="btn btn-blue md:hidden cursor-pointer">Selecciona una imagen</span>
                            <input class="hidden md:block" type="file" accept="image/*" name="image" onchange="preview_image(event, '#imgPreview')">
                        </label>
                        <div class="flex md:justify-end w-full md:w-auto mt-4">
                            <x-button>Guardar Cambios</x-button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </x-instructor.course-sidebar>
    @push('js')
        <script src="{{ asset('vendor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>
        <script>
            ClassicEditor.create(document.querySelector('#editor')).catch(error => console.log(error))
        </script>
    @endpush
</x-instructor-layout>
