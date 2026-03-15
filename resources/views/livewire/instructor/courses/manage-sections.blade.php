<div>
    <div x-data="action">
        @if($sections && count($sections) > 0)
            <ul class="mb-6 space-y-6" id="sections" x-ref="sections">
                @foreach($sections as $index => $section)
                    <li wire:key="section-{{ $section->id }}" data-id="{{ $section->id }}">

                        @include('instructor.sections.create-position')

                        <div class="bg-gray-100 rounded-lg shadow-lg px-6 py-4">
                            @if ($sectionEdit["id"] === $section->id)
                                @include('instructor.sections.edit')
                            @else
                                @include('instructor.sections.show')
                            @endif

                            <div class="mt-4">
                                @livewire('instructor.courses.manage-lessons', [
                                    "section" => $section,
                                    'lessons' => $section->lessons,
                                    'orderLessons' => $orderLessons
                                ], key('section-'.$section->id.'-position-'.$index.'-'.$orderLessons->join('-')))
                            </div>

                        </div>

                    </li>
                @endforeach
            </ul>
        @endif

        @include('instructor.sections.create')
    </div>

    @push('js')

        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.7/Sortable.min.js"></script>

    @endpush

</div>

@pushonce('js')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('action', () => ({
                orderLessons: @entangle('orderLessons'),
                init() {
                    new Sortable(this.$refs.sections, {
                        animation: 150,
                        handle: '.handle',
                        ghostClass: 'blue-background-class',
                        store: {
                            set: sortable => {
                                @this.call('sortSections', sortable.toArray())
                            }
                        }
                    })
                },
                destroySection(sectionId) {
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
                            @this.call('destroy', sectionId);
                            Swal.fire({
                                title: 'Bien Hecho',
                                text: 'La seccion fue eliminada correctamente.',
                                icon: 'success'
                            });
                        }
                    });
                }
            }))
        })
    </script>
@endpushonce
