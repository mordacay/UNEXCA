<x-layouts.app>

    <div class="mb-8 flex justify-between items-center">
        <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item :href="route('admin.dashboard')">
                Dashboard
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="route('admin.teachers.index')">
                Profesores
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item>
                Editar
            </flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    {{-- FORMULARIO --}}
    <div class="card">
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
                <p class="font-semibold text-red-700 mb-2">
                    Corrige los siguientes errores:
                </p>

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
                <flux:input label="Nombre" name="nombre" placeholder="Ej: Juan"
                    value="{{ old('nombre', $teacher->nombre) }}" />

                <flux:input label="Apellido" name="apellido" placeholder="Ej: Pérez"
                    value="{{ old('apellido', $teacher->apellido) }}" />
            </div>

            {{-- Contacto --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:input label="Correo electrónico" name="email" type="email" placeholder="correo@ejemplo.com"
                    value="{{ old('email', $teacher->email) }}" />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <flux:select label="Código" name="telefono_codigo">
                        <option value="">Seleccione</option>
                        @foreach (['0412', '0414', '0416', '0424', '0426'] as $codigo)
                            <option value="{{ $codigo }}"
                                @selected(old('telefono_codigo', $teacher->telefono_codigo) === $codigo)>
                                {{ $codigo }}
                            </option>
                        @endforeach
                    </flux:select>

                    <div class="md:col-span-2">
                        <flux:input label="Número de teléfono" name="telefono_numero" placeholder="1234567"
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
                    <flux:input label="Número de cédula" name="cedula_numero" placeholder="12345678"
                        value="{{ old('cedula_numero', $teacher->cedula_numero) }}" />
                </div>
            </div>

            {{-- Acciones --}}
            <div class="flex justify-end pt-4 border-t">
                <button type="submit" class="button-primary">
                    Actualizar docente
                </button>
            </div>
        </form>
    </div>

</x-layouts.app>
