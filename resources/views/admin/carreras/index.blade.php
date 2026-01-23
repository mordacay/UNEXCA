<x-layouts.app>

    {{-- HEADER + SEARCH --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('admin.dashboard')">Dashboard</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('admin.carreras.index')">Carreras</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <h1 class="mt-2 text-2xl font-bold text-blue-900">Carreras</h1>
            <p class="text-sm text-gray-500">Gestión de las carreras académicas del sistema</p>
        </div>

        <div class="flex w-full gap-2 sm:w-auto">
            {{-- SEARCH --}}
            <form method="GET" class="w-full sm:w-64">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar carrera..."
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                              focus:border-blue-700 focus:ring focus:ring-blue-200">
            </form>

            <a href="{{ route('admin.carreras.create') }}"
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
                    <th class="px-6 py-3 font-medium text-gray-900">ID</th>
                    <th class="px-6 py-3 font-medium text-gray-900">Nombre</th>
                    <th class="px-6 py-3 font-medium text-right text-gray-900">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse ($carreras as $carrera)
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4 font-medium text-gray-900">{{ $carrera->id }}</td>
                        <td class="px-6 py-4">{{ $carrera->nombre }}</td>

                        {{-- ACTION BUTTONS --}}
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center gap-2">

                                {{-- VER --}}

                                <a href="{{ route('admin.carreras.show', $carrera) }}"
                                   class="inline-flex items-center gap-1 rounded-lg border border-gray-300 px-3 py-1.5
                                          text-xs font-medium text-gray-700 hover:bg-gray-200 transition">
                                    <x-icon name="eye" class="w-4 h-4"/>
                                    Ver
                                </a>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                            No hay carreras registradas
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if (method_exists($carreras, 'links'))
        <div class="mt-4">
            {{ $carreras->links() }}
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
                    confirmButtonColor: '#1e3a8a', // azul oscuro corporativo
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
