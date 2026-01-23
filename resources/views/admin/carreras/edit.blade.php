<x-layouts.app>

    {{-- Breadcrumbs + Header --}}
    <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <flux:breadcrumbs class="mb-2">
                <flux:breadcrumbs.item :href="route('admin.dashboard')">Dashboard</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('admin.carreras.index')">Carreras</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Editar</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <h1 class="text-2xl font-bold text-blue-900">Editar Carrera</h1>
            <p class="text-sm text-gray-500">Modifica los datos de la carrera académica</p>
        </div>

        <a href="{{ route('admin.carreras.index') }}"
           class="inline-flex items-center gap-1 rounded-lg bg-gray-200 text-gray-700 px-4 py-2 text-sm font-medium
                  hover:bg-gray-300 transition">
            <x-icon name="arrow-left" class="w-4 h-4"/>
            Volver
        </a>
    </div>

    {{-- Formulario --}}
    <div class="bg-white shadow-xl rounded-2xl border border-gray-200 p-6 max-w-3xl mx-auto">

        {{-- Errores --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
                <p class="font-semibold text-red-700 mb-2">Corrige los siguientes errores:</p>
                <ul class="list-disc pl-5 space-y-1 text-red-600 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.carreras.update', $carrera) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nombre --}}
            <flux:input label="Nombre" name="nombre" placeholder="Escriba el nombre del PNF"
                        value="{{ old('nombre', $carrera->nombre) }}"/>
            
            {{-- Descripción --}}
            <flux:textarea label="Descripción" name="descripcion" rows="4" placeholder="Escriba una pequeña descripción del PNF">
                {{ old('descripcion', $carrera->descripcion) }}
            </flux:textarea>

            {{-- Acciones --}}
            <div class="flex justify-end gap-2 pt-4 border-t">
                <button type="submit"
                        class="inline-flex items-center gap-1 rounded-lg bg-blue-900 text-white px-4 py-2 text-sm font-medium
                               hover:bg-blue-800 transition">
                    <x-icon name="pencil" class="w-4 h-4"/>
                    Guardar Cambios
                </button>
            </div>
        </form>

    </div>

</x-layouts.app>


