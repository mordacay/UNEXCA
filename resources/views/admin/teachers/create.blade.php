<x-layouts.app>

    {{-- Breadcrumbs + Header --}}
    <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <flux:breadcrumbs class="mb-2">
                <flux:breadcrumbs.item :href="route('admin.dashboard')">Dashboard</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('admin.teachers.index')">Profesores</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Nuevo</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <h1 class="text-2xl font-bold text-blue-900">Crear Nuevo Profesor</h1>
            <p class="text-sm text-gray-500">Ingresa los datos del docente</p>
        </div>

        <a href="{{ route('admin.teachers.index') }}"
           class="inline-flex items-center gap-1 rounded-lg bg-gray-200 text-gray-700 px-4 py-2 text-sm font-medium hover:bg-gray-300 transition">
            <x-icon name="arrow-left" class="w-4 h-4"/>
            Volver
        </a>
    </div>

    {{-- FORMULARIO --}}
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

        <form action="{{ route('admin.teachers.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Datos personales --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:input label="Nombre" name="nombre" placeholder="Ej: Juan" value="{{ old('nombre') }}"/>
                <flux:input label="Apellido" name="apellido" placeholder="Ej: Pérez" value="{{ old('apellido') }}"/>

            </div>

            {{-- Contacto --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:input label="Correo electrónico" name="email" type="email" placeholder="correo@ejemplo.com" value="{{ old('email') }}"/>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <flux:select label="Código" name="telefono_codigo">
                        <option value="">Seleccione</option>
                        @foreach(['0412','0414','0416','0424','0426'] as $codigo)
                            <option value="{{ $codigo }}" @selected(old('telefono_codigo')===$codigo)>{{ $codigo }}</option>
                        @endforeach
                    </flux:select>

                    <div class="md:col-span-2">
                        <flux:input label="Número de teléfono" name="telefono_numero" placeholder="1234567" value="{{ old('telefono_numero') }}"/>
                    </div>
                </div>
            </div>

            {{-- Identificación --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <flux:select label="Tipo" name="cedula_tipo">
                    <option value="">Seleccione</option>
                    <option value="V" @selected(old('cedula_tipo')==='V')>V</option>
                    <option value="E" @selected(old('cedula_tipo')==='E')>E</option>
                    <option value="J" @selected(old('cedula_tipo')==='J')>J</option>
                </flux:select>

                <div class="md:col-span-2">
                    <flux:input label="Número de cédula" name="cedula_numero" placeholder="12345678" value="{{ old('cedula_numero') }}"/>
                </div>
            </div>

            {{-- Botón --}}
            <div class="flex justify-end pt-4 border-t">
                <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-blue-900 text-white px-4 py-2 text-sm font-medium hover:bg-blue-800 transition">
                    <x-icon name="plus" class="w-4 h-4"/>
                    Guardar docente
                </button>
            </div>

        </form>
    </div>

</x-layouts.app>
