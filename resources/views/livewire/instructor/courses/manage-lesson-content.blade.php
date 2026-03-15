<div class="space-y-3">
    {{-- Video --}}

    @if ($editVideo)
        <div x-data="{
            platform: @entangle('platform')
        }">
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
            <div>
                <div class="mt-2" x-show="platform == 1" x-cloak>
                    <x-label>Video</x-label>
                    <x-progress-indicators wire:model="video" />
                </div>
                <div class="mt-2" x-show="platform == 2" x-cloak>
                    <x-label>Video</x-label>
                    <x-input wire:model="url" type="text" placeholder="Ingrese la url de youtube." class="w-full" />
                </div>
            </div>
            <div class="flex justify-end space-x-2 mt-4">
                <x-button wire:click="saveVideo">Actualizar</x-button>
                <x-danger-button wire:click="$set('editVideo', false)">Cancelar</x-danger-button>
            </div>
        </div>
    @else
        <div>
            <h2 class="font-semibold text-lg mb-1">
                Video del curso
            </h2>
            @if ($lesson->is_processed)
                <div>
                    <div class="md:flex md:items-center mb-2">
                        <img class="w-full md:w-20 aspect-video object-cover object-center" src="{{ $lesson->image }}" alt="{{ $lesson->name }}">
                        <p class="text-sm truncate md:flex-1 md:ml-4">
                            {{ $lesson->video_original_name }}
                        </p>
                    </div>
                </div>

            @else
                <div>
                    <table class="table-auto w-full">
                        <thead class="border-b border-gray-200">
                        <tr class="font-bold">
                            <td class="px-4 py-2">Nombre del archivo</td>
                            <td class="px-4 py-2">Tipo</td>
                            <td class="px-4 py-2">Estado</td>
                            <td class="px-4 py-2">Fecha</td>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td class="px-4 py-2">{{ $lesson->video_original_name }}</td>
                            <td class="px-4 py-2">Video</td>
                            <td class="px-4 py-2">Procesando</td>
                            <td class="px-4 py-2">{{ $lesson->created_at->format('d/m/Y') }}</td>
                        </tr>
                        </tbody>
                    </table>
                    <p class="mt-2">
                        El video se esta procesando
                    </p>
                </div>
            @endif
            <x-button wire:click="$set('editVideo', true)">
                Video
            </x-button>
        </div>
    @endif
    <hr>
    <div>
        <h2 class="font-semibold text-lg mb-1">
            Descripcion de la leccion
        </h2>
        @if ($editDescription)
            <form wire:submit="saveDescription">
                <div class="mb-4 ckeditor">
{{--                    <x-textarea--}}
{{--                        x-data--}}
{{--                        x-init="--}}
{{--                             ClassicEditor.create($refs.editor)--}}
{{--                             .then(editor => {--}}
{{--                                editor.model.document.on('change:data', () => {--}}
{{--                                    $dispatch('input', editor.getData())--}}
{{--                                })--}}
{{--                             })--}}
{{--                             .catch(error => {--}}
{{--                                console.log(error)--}}
{{--                             })--}}
{{--                        "--}}
{{--                        wire:ignore--}}
{{--                        wire:key="editor"--}}
{{--                        x-ref="editor"--}}
{{--                        wire:model.defer="description"--}}
{{--                    >--}}
{{--                        {!! $description !!}--}}
{{--                    </x-textarea>--}}
                    <x-ckeditor wire:model="description" />
                </div>
                <div class="flex justify-end">
                    <x-button>
                        Actualizar
                    </x-button>
                </div>
            </form>
        @else
            <div class="text-gray-600 ckeditor mb-2">
                {!! $lesson->description ?? "Aun no se ha escrito ninguna descripcion" !!}
            </div>
            <x-button wire:click="$set('editDescription', true)">
                Description
            </x-button>
        @endif
    </div>
    <hr>
    <div class="md:space-y-2">
{{--        <button class="flex items-center space-x-2"--}}
{{--            x-data="{--}}
{{--                active: @entangle('is_published')--}}
{{--            }"--}}
{{--            x-on:click="active = !active"--}}
{{--        >--}}
{{--            <i class="fas text-2xl" :class="{--}}
{{--                'fa-toggle-on text-blue-600': active,--}}
{{--                'fa-toggle-off text-grey-600': !active--}}
{{--            }">--}}
{{--            </i>--}}
{{--            <span class="text-small">Publicado</span>--}}
{{--        </button>--}}
        <x-toggle label="Publicado" wire:model="is_published"></x-toggle>
        <x-toggle label="Vista Previa" wire:model="is_preview"></x-toggle>
    </div>
</div>

@pushonce('js')
    <script src="{{ asset('vendor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>
    <script>
        {{--document.addEventListener('alpine:init', () => {--}}
        {{--    Alpine.data('actionDescription', () => ({--}}
        {{--        --}}{{--content: @entangle('description'),--}}
        {{--        // content: this.$wire.entangle('description'),--}}
        {{--        init() {--}}
        {{--            // console.log(content);--}}
        {{--            ClassicEditor.create(this.$refs.editor)--}}
        {{--                .then(editor => {--}}
        {{--                    // editor.setData(content);--}}
        {{--                    editor.model.document.on('change:data', () => {--}}
        {{--                        this.$dispatch('input', editor.getData());--}}
        {{--                    });--}}
        {{--                })--}}
        {{--                .catch(error => console.log(error));--}}
        {{--        }--}}
        {{--    }))--}}
        {{--});--}}


    </script>

@endpushonce
