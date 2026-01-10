<x-layouts.app>

    <div class="mb-8 flex justify-between items-center">
        <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item :href="route('admin.dashboard')">
                Dashboard
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="route('admin.carreras.index')">
                PNF
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item>
                Editar
            </flux:breadcrumbs.item>
        </flux:breadcrumbs>

    </div>


    {{-- FORMULARIO --}}
    <div class="card">
        <form action="{{ route('admin.carreras.update', $carrera->id) }}" method="POST">

            @csrf
            @method('PUT')

            <flux:input label="Nombre" name="nombre" placeholder="Escriba el nombre del PNF" value="{{ old('name', $carrera->nombre)}}"
            class="mb-4">
            </flux:input>

            <flux:textarea 
            name="descripcion" 
            label="Descripción" 
            rows="auto" 
            placeholder="Escriba una pequeña descripción del PNF">
                {{ old('descripcion', $carrera->descripcion) }}
            </flux:textarea>

            <div class="flex justify-end mb-4">
                <button type="submit" class="button-primary mt-4">
                Enviar
            </button>

            </div>

    </div>

    </form>
    </div>



</x-layouts.app>
