<div>

    <div class="mb-6" x-data="actionLessons">
        <ul class="space-y-4" id="lessons" x-ref="lessons">
            @foreach($lessons as $lesson)
                <li wire:key="lesson-{{ $lesson->id }}" data-id="{{ $lesson->id }}">
                    <div class="bg-white rounded-lg shadow-lg px-6 py-4">
                        @if($lessonEdit['id'] === $lesson->id)
                            <form wire:submit="update">
                                <div class="flex items-center space-x-2">
                                    <x-label>
                                        Leccion:
                                    </x-label>
                                    <x-input wire:model="lessonEdit.name" class="flex-1"></x-input>
                                </div>
                                <div class="flex justify-end mt-4 space-x-2">
                                    <x-button>Actualizar</x-button>
                                    <x-danger-button wire:click="$set('lessonEdit.id', null)">Cancelar</x-danger-button>
                                </div>
                            </form>
                        @else
                            <div
                                x-data="{
                                    open: false
                                }"
                            >
                                <div class="md:flex md:items-center">
                                    <h1 class="md:flex-1 truncate handle cursor-move">
                                        <i class="fas fa-play-circle text-blue-600"></i>
                                        Leccion {{ $orderLessons->search($lesson->id) + 1 }}:
                                        <span class="font-semibold">{{ $lesson->name }}</span>
                                    </h1>
                                    <div class="md:shrink-0 space-x-3 md:ml-4">
                                        <button wire:click="edit({{ $lesson->id }})">
                                            <i class="fas fa-edit hover:text-indigo-600 transition-colors"></i>
                                        </button>
                                        <button x-on:click="destroyLesson({{ $lesson->id }})">
                                            <i class="far fa-trash-alt hover:text-red-600 transition-colors"></i>
                                        </button>
                                        <button x-on:click="open = !open">
                                            <i class="fas hover:text-blue-600 transition-colors"
                                                :class="{
                                                    'fa-chevron-up': open,
                                                    'fa-chevron-down': !open
                                                }"
                                            >
                                            </i>
                                        </button>
                                    </div>
                                </div>
                                <div x-show="open" x-cloak class="mt-4">
                                    @livewire('instructor.courses.manage-lesson-content', ['lesson' => $lesson], key('section-'.$section->id.'-lesson-'.$lesson->id))
                                </div>
                            </div>
                        @endif

                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    {{--  Creacion  --}}
    <div x-data="{
        open: @entangle('lessonCreate.open'),
        platform: @entangle('lessonCreate.platform')
    }">
        <div x-on:click="open = !open"
             class="h-6 w-12 -ml-4 bg-indigo-200 hover:bg-indigo-400 flex items-center justify-center cursor-pointer"
             style="clip-path: polygon(75% 0%, 100% 50%, 75% 100%, 0% 100%, 0 51%, 0% 0%);">
            <i class="-ml-2 text-sm fas fa-plus transition duration-300"
               :class="{
                    'transform rotate-45': open,
                    'transform rotate-0': !open
                }">
            </i>
        </div>
        <form wire:submit="store" class="mt-4 bg-white rounded-lg shadow-lg" x-show="open" x-cloak>
            <div class="p-6">
                <div class="mb-2">
                    <x-input wire:model="lessonCreate.name" class="w-full" placeholder="Ingrese el nombre de la leccion" />
                    <x-input-error for="lessonCreate.name" />
                </div>
                <div>
                    <x-label class="mb-1">Plataformas</x-label>
                    <div class="md:flex md:items-center md:space-x-4 space-y-4 md:space-y-0">
                        <div class="md:flex md:items-center md:space-x-4 space-y-4 md:space-y-0">
                            <button
                                type="button"
                                class="inline-flex flex-col justify-center items-center w-full md:w-20 h-24 border rounded"
                                :class="platform == 1 ? 'border-indigo-500 text-indigo-500': 'border-gray-300'"
                                x-on:click="platform=1"
                            >
                                <i class="fas fa-video text-2xl"></i>
                                <span class="text-small mt-2">
                                Video
                            </span>
                            </button>
                            <button
                                type="button"
                                class="inline-flex flex-col justify-center items-center w-full md:w-20 h-24 border rounded"
                                :class="platform == 2 ? 'border-indigo-500 text-indigo-500': 'border-gray-300'"
                                x-on:click="platform=2"
                            >
                                <i class="fab fa-youtube text-2xl"></i>
                                <span class="text-small mt-2">
                                Youtube
                            </span>
                            </button>
                        </div>
                        <p>
                            Primero debes de elegir una plataforma para subir tu contenido
                        </p>
                    </div>
                    <div class="mt-2" x-show="platform == 1" x-cloak>
                        <x-label>Video</x-label>
                        <x-progress-indicators wire:model="video" />
                    </div>
                    <div class="mt-2" x-show="platform == 2" x-cloak>
                        <x-label>Video</x-label>
                        <x-input wire:model="url" type="text" placeholder="Ingrese la url de youtube." class="w-full" />
                    </div>
                </div>
            </div>
            <div class="flex justify-end px-6 py-4 bg-gray-100">
                <x-button>Guardar</x-button>
                <x-danger-button class="ml-2" x-on:click="open=false">Cancelar</x-danger-button>
            </div>
        </form>
    </div>
</div>

@pushonce('js')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.7/Sortable.min.js"></script>

    <script>

        document.addEventListener('alpine:init', () => {
            Alpine.data('actionLessons', () => ({
                init() {
                    console.log('action Init...');
                    new Sortable(this.$refs.lessons, {
                        group: 'lessons',
                        animation: 150,
                        handle: '.handle',
                        ghostClass: 'blue-background-class',
                        store: {
                            set: sortable => {
                                Livewire.dispatch('sortLessons', {
                                    data: sortable.toArray(),
                                    sectionId: {{ $section->id }}
                                });
                            }
                        }
                    });
                },
                destroyLesson(lessonId) {
                    Swal.fire({
                        title: 'Estas seguro?',
                        text: 'Esta cambio es permanente. No se podra revertir!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Si, eliminalo!',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            @this.call('destroy', lessonId);
                            Swal.fire({
                                title: 'Bien Hecho',
                                text: 'La leccion fue eliminada correctamente.',
                                icon: 'success'
                            });
                        }
                    });
                }

            }));
        })

    </script>

@endpushonce
