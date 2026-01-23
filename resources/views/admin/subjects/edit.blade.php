<x-layouts.app>

    {{-- HEADER --}}
    <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <flux:breadcrumbs class="mb-2">
                <flux:breadcrumbs.item :href="route('admin.dashboard')">Dashboard</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('admin.subjects.index')">Materias</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Editar</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <h1 class="text-2xl font-bold text-blue-900">
                Editar Materia
            </h1>
            <p class="text-sm text-gray-500">
                Modifica los datos de la materia académica
            </p>
        </div>

        <a href="{{ route('admin.subjects.index') }}"
           class="inline-flex items-center gap-1 rounded-lg bg-gray-200 text-gray-700 px-4 py-2 text-sm font-medium
                  hover:bg-gray-300 transition">
            <x-icon name="arrow-left" class="w-4 h-4"/>
            Volver
        </a>
    </div>

    {{-- FORMULARIO --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        {{-- Errores --}}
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

        <form action="{{ route('admin.subjects.update', $subject) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Datos básicos --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:input label="Código" name="codigo" placeholder="Ej: MAT-101"
                            value="{{ old('codigo', $subject->codigo) }}"/>
                <flux:input label="Nombre" name="nombre" placeholder="Ej: Matemáticas I"
                            value="{{ old('nombre', $subject->nombre) }}"/>
            </div>

            {{-- Descripción --}}
            <div>
                <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3"
                          class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                                 focus:border-blue-700 focus:ring focus:ring-blue-200"
                          placeholder="Descripción de la materia">{{ old('descripcion', $subject->descripcion) }}</textarea>
            </div>

            {{-- Selecciones --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:select label="Carrera" name="carrera_id">
                    <option value="">Seleccione una carrera</option>
                    @foreach ($carreras as $carrera)
                        <option value="{{ $carrera->id }}" @selected(old('carrera_id', $subject->carrera_id) == $carrera->id)>
                            {{ $carrera->nombre }}
                        </option>
                    @endforeach
                </flux:select>

                <flux:select label="Trayecto" name="trayecto_id">
                    <option value="">Seleccione un trayecto</option>
                    @foreach ($trayectos as $trayecto)
                        <option value="{{ $trayecto->id }}" @selected(old('trayecto_id', $subject->trayecto_id) == $trayecto->id)>
                            {{ $trayecto->nombre }}
                        </option>
                    @endforeach
                </flux:select>

                <flux:select label="Semestre" name="semestre_id">
                    <option value="">Seleccione un semestre</option>
                    @foreach ($semestres as $semestre)
                        <option value="{{ $semestre->id }}" @selected(old('semestre_id', $subject->semestre_id) == $semestre->id)>
                            {{ $semestre->nombre }}
                        </option>
                    @endforeach
                </flux:select>

                <flux:select label="Docente" name="teacher_id">
                    <option value="">Seleccione un docente</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected(old('teacher_id', $subject->teacher_id) == $teacher->id)>
                            {{ $teacher->user->name }} {{ $teacher->user->apellido }}
                        </option>
                    @endforeach
                </flux:select>
            </div>

            {{-- Acciones --}}
            <div class="flex justify-end gap-2 pt-4 border-t">
                <button type="submit"
                        class="inline-flex items-center gap-1 rounded-lg bg-blue-900 text-white px-4 py-2 text-sm font-medium
                               hover:bg-blue-800 transition">
                    <x-icon name="pencil" class="w-4 h-4"/>
                    Actualizar Materia
                </button>
            </div>
        </form>
    </div>

</x-layouts.app>
