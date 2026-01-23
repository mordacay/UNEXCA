<x-layouts.app>

    {{-- HEADER + SEARCH --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('admin.dashboard')">Dashboard</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('admin.teachers.index')">Profesores</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <h1 class="mt-2 text-2xl font-bold text-blue-900">
                Profesores
            </h1>
            <p class="text-sm text-gray-500">
                Gestión del personal docente registrado en el sistema
            </p>
        </div>

        <div class="flex w-full gap-2 sm:w-auto">
            {{-- SEARCH --}}
            <form method="GET" class="w-full sm:w-64">
                <div class="relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Buscar profesor..."
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                               focus:border-blue-700 focus:ring focus:ring-blue-200"
                    >
                    <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                        <x-icon name="magnifying-glass" class="w-4 h-4 text-gray-400"/>
                    </div>
                </div>
            </form>

            <a href="{{ route('admin.teachers.create') }}"
               class="inline-flex items-center gap-1 rounded-lg bg-blue-900 text-white px-4 py-2 text-sm font-medium
                      hover:bg-blue-800 transition">
                <x-icon name="plus" class="w-4 h-4"/>
                Nuevo
            </a>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="relative overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">

        <table class="w-full text-sm text-left text-gray-700">
            <thead class="bg-blue-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 font-semibold text-blue-900">ID</th>
                    <th class="px-6 py-3 font-semibold text-blue-900">Nombre</th>
                    <th class="px-6 py-3 font-semibold text-blue-900">Apellido</th>
                    <th class="px-6 py-3 font-semibold text-blue-900 text-right">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse ($teachers as $teacher)
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4 font-medium text-blue-900">
                            {{ $teacher->id }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $teacher->user->name }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $teacher->user->apellido }}
                        </td>

                        {{-- ACTION BUTTONS --}}
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center gap-2">

                                {{-- VER --}}
                                <a href="{{ route('admin.teachers.show', $teacher) }}"
                                   class="inline-flex items-center gap-1 rounded-lg border border-blue-900
                                          px-3 py-1.5 text-xs font-medium text-blue-900
                                          hover:bg-blue-100 transition">
                                    <x-icon name="eye" class="w-4 h-4"/>
                                    Ver
                                </a>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-gray-400">
                            No hay profesores registrados
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if (method_exists($teachers, 'links'))
        <div class="mt-4">
            {{ $teachers->links() }}
        </div>
    @endif

</x-layouts.app>

@push('js')
<script>
    const forms = document.querySelectorAll('.delete-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡Esta acción no se puede deshacer!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if(result.isConfirmed){
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
