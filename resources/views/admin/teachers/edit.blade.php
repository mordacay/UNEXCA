<x-layouts.app>

    {{-- Breadcrumbs + Header --}}
    <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <flux:breadcrumbs class="mb-2">
                <flux:breadcrumbs.item :href="route('admin.dashboard')">Dashboard</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('admin.teachers.index')">Profesores</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Editar</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <h1 class="text-2xl font-bold text-blue-900">Editar Profesor</h1>
            <p class="text-sm text-gray-500">Actualiza los datos del docente</p>
        </div>

        <a href="{{ route('admin.teachers.index') }}"
            class="inline-flex items-center gap-1 rounded-lg bg-gray-200 text-gray-700 px-4 py-2 text-sm font-medium hover:bg-gray-300 transition">
            <x-icon name="arrow-left" class="w-4 h-4" />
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

        <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Datos personales --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:input label="Nombre" name="nombre" value="{{ old('nombre', $teacher->user->name) }}" />
                <flux:input label="Apellido" name="apellido" value="{{ old('apellido', $teacher->user->apellido)}}" />
            </div>

            {{-- Contacto --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:input label="Correo electrónico" name="email" type="email"
                    value="{{ old('email', $teacher->user->email) }}" />
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <flux:select label="Código" name="telefono_codigo">
                        <option value="">Seleccione</option>
                        @foreach (['0412', '0414', '0416', '0424', '0426'] as $codigo)
                            <option value="{{ $codigo }}" @selected(old('telefono_codigo', $teacher->telefono_codigo) === $codigo)>{{ $codigo }}
                            </option>
                        @endforeach
                    </flux:select>
                    <div class="md:col-span-2">
                        <flux:input label="Número de teléfono" name="telefono_numero"
                            value="{{ old('telefono_numero', $teacher->telefono_numero) }}" />
                    </div>
                </div>
            </div>

            {{-- Identificación --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <flux:select label="Tipo" name="cedula_tipo">
                    <option value="">Seleccione</option>
                    <option value="V" @selected(old('cedula_tipo', $teacher->cedula_tipo) === 'V')>V</option>
                    <option value="E" @selected(old('cedula_tipo', $teacher->cedula_tipo) === 'E')>E</option>
                    <option value="J" @selected(old('cedula_tipo', $teacher->cedula_tipo) === 'J')>J</option>
                </flux:select>
                <div class="md:col-span-2">
                    <flux:input label="Número de cédula" name="cedula_numero"
                        value="{{ old('cedula_numero', $teacher->cedula_numero) }}" />
                </div>
            </div>

            {{-- Estado --}}
            <div class="border rounded-xl p-4 bg-gray-50">
                <label class="flex items-center justify-between cursor-pointer">
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Estado del docente</p>
                        <p class="text-xs text-gray-500">
                            Determina si el profesor puede operar en el sistema
                        </p>
                    </div>

                    <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                        {{ old('is_active', $teacher->is_active) ? 'checked' : '' }} />

                    <div class="relative w-11 h-6 bg-gray-300 rounded-full peer peer-checked:bg-emerald-600 transition">
                        <div
                            class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:translate-x-5">
                        </div>
                    </div>
                </label>
            </div>


            {{-- Botón --}}
            <div class="flex justify-end pt-4 border-t">
                <button type="submit"
                    class="inline-flex items-center gap-1 rounded-lg bg-blue-900 text-white px-4 py-2 text-sm font-medium hover:bg-blue-800 transition">
                    <x-icon name="pencil" class="w-4 h-4" />
                    Actualizar docente
                </button>
            </div>
        </form>
    </div>

</x-layouts.app>
@push('js')
@endpush
