<x-layouts.app>

    {{-- Breadcrumbs --}}
    <flux:breadcrumbs class="mb-4">
        <flux:breadcrumbs.item :href="route('admin.dashboard')">Dashboard</flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('admin.teachers.index')">Profesores</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>Detalle</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-blue-900">{{ $teacher->nombre }} {{ $teacher->apellido }}</h1>
        <p class="text-sm text-gray-500">Detalles completos del docente</p>
    </div>

    {{-- Card principal --}}
    <div class="bg-white shadow-xl rounded-2xl border border-gray-200 overflow-hidden max-w-4xl mx-auto">

        {{-- Información general --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-6 border-b border-gray-100">

            <div class="flex flex-col">
                <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Nombre</span>
                <span class="text-gray-900 mt-1">{{ $teacher->user->name }}</span>
            </div>

            <div class="flex items-center gap-2 mt-1">
                @if ($teacher->is_active)
                    <span
                        class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                        {{ $teacher->status_label }}
                    </span>
                @else
                    <span
                        class="inline-flex items-center gap-1 rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                        <span class="h-2 w-2 rounded-full bg-red-600"></span>
                        {{ $teacher->status_label }}
                    </span>
                @endif
            </div>


            <div class="flex flex-col">
                <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Apellido</span>
                <span class="text-gray-900 mt-1">{{ $teacher->user->apellido }}</span>
            </div>

            <div class="flex flex-col">
                <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Correo electrónico</span>
                <span class="text-gray-900 mt-1">{{ $teacher->user->email ?? '-' }}</span>
            </div>

            <div class="flex flex-col">
                <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Teléfono</span>
                <span class="text-gray-900 mt-1">{{ $teacher->telefono_codigo }}-{{ $teacher->telefono_numero }}</span>
            </div>

            <div class="flex flex-col">
                <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Cédula</span>
                <span class="text-gray-900 mt-1">{{ $teacher->cedula_tipo }}-{{ $teacher->cedula_numero }}</span>
            </div>

            <div class="flex flex-col">
                <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Creado</span>
                <span class="text-gray-900 mt-1">{{ $teacher->created_at->format('d/m/Y H:i') }}</span>
            </div>

            <div class="flex flex-col">
                <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Actualizado</span>
                <span class="text-gray-900 mt-1">{{ $teacher->updated_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        {{-- Footer con acciones --}}
        <div class="p-6 flex flex-wrap gap-3 bg-gray-50 border-t border-gray-100">

            {{-- EDITAR --}}
            <a href="{{ route('admin.teachers.edit', $teacher) }}"
                class="inline-flex items-center gap-2 rounded-lg border border-blue-800 px-4 py-2 text-sm font-medium text-blue-900 hover:bg-blue-100 transition">
                <x-icon name="pencil" class="w-5 h-5 text-blue-900" />
                Editar
            </a>

            {{-- ELIMINAR --}}
            <form class="delete-form inline" action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg border border-red-700 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-100 transition">
                    <x-icon name="trash" class="w-5 h-5 text-red-700" />
                    Eliminar
                </button>
            </form>

            {{-- VOLVER --}}
            <a href="{{ route('admin.teachers.index') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-gray-200 text-gray-700 px-4 py-2 text-sm font-medium hover:bg-gray-300 transition">
                <x-icon name="arrow-left" class="w-5 h-5" />
                Volver
            </a>
        </div>

    </div>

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
                    confirmButtonColor: '#1e3a8a',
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
