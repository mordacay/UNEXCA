<x-layouts.app>

    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('admin.dashboard')">Dashboard</flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('admin.subjects.index')">Materias</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>Detalle</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="mt-6 max-w-5xl mx-auto">

        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-blue-900">{{ $subject->nombre }}</h1>
            <p class="text-sm text-gray-500">Detalles completos de la materia académica</p>
        </div>

        {{-- Card principal --}}
        <div class="bg-white shadow-xl rounded-2xl border border-gray-200 overflow-hidden">

            {{-- Información general --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-6 border-b border-gray-100">

                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Código</span>
                    <span class="text-gray-900 mt-1">{{ $subject->codigo }}</span>
                </div>

                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Carrera</span>
                    <span class="text-gray-900 mt-1">{{ $subject->carrera->nombre ?? '-' }}</span>
                </div>

                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Profesor</span>
                    <span class="text-gray-900 mt-1">{{ $subject->teacher->user->name ?? '-' }}
                        {{ $subject->teacher->user->apellido ?? '' }}</span>
                </div>

                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Trayecto</span>
                    <span class="text-gray-900 mt-1">{{ $subject->trayecto->nombre ?? '-' }}</span>
                </div>

                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Semestre</span>
                    <span class="text-gray-900 mt-1">{{ $subject->semestre->nombre ?? '-' }}</span>
                </div>

                <div class="sm:col-span-2 flex flex-col">
                    <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide">Descripción</span>
                    <div class="mt-2 p-4 bg-blue-50 border-l-4 border-blue-800 rounded-md text-gray-900 min-h-[80px]">
                        {{ $subject->descripcion ?? 'Sin descripción' }}
                    </div>
                </div>

            </div>

            {{-- Footer con acciones --}}
            <div class="p-6 flex flex-wrap gap-3 bg-gray-50 border-t border-gray-100">

                {{-- EDITAR --}}
                <a href="{{ route('admin.subjects.edit', $subject) }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-blue-800 px-4 py-2 text-sm font-medium text-blue-900 hover:bg-blue-100 transition">
                    <x-icon name="pencil" class="w-5 h-5 text-blue-900" />
                    Editar
                </a>

                {{-- ELIMINAR --}}
                <form class="delete-form inline" action="{{ route('admin.subjects.destroy', $subject) }}"
                    method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg border border-red-700 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-100 transition">
                        <x-icon name="trash" class="w-5 h-5 text-red-700" />
                        Eliminar
                    </button>
                </form>
                {{-- VOLVER --}}
                <a href="{{ route('admin.subjects.index') }}" class="inline-flex items-center gap-2 btn btn-gray">
                    <x-icon name="arrow-left" class="w-5 h-5" />
                    Volver
                </a>


            </div>
        </div>

    </div>

</x-layouts.app>
