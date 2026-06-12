<x-admin-layout :breadcrumb="[
        [
            'name' => 'Dashboard',
            'url' => '#'
        ],
        [
            'name' => 'Projects',
        ],
    ]"
>
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="card">
            <div class="flex gap-4">
                <img class="size-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                <div>
                    <p class="text-lg font-semibold">
                        Bienvenido, {{ auth()->user()->name }}
                    </p>
                    <form action="{{ route("logout") }}" method="POST">
                        @csrf
                        <button class="text-sm hover:text-blue-500">
                            Cerrar Sesion
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="h-full flex items-center justify-center">
                <p class="text-xl font-semibold">
                    Coders Free
                </p>
            </div>

        </div>
    </div>
</x-admin-layout>
