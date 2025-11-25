<x-layouts.app>

    <div class="mb-8 flex justify-between items-center">
        <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item :href="route('admin.dashboard')">
                Dashboard
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="route('admin.carreras.index')">
                Carreras
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item>
                Nuevo
            </flux:breadcrumbs.item>
        </flux:breadcrumbs>

    </div>


    {{-- FORMULARIO --}}
    <div class="card">
        <form action="{{ route('admin.carreras.store') }}" method="POST">

            @csrf

            <flux:input label="Nombre" name="nombre" placeholder="Escriba el nombre del PNF" value="{{ old('name')}}"
            class="mb-4">
            </flux:input>

            <flux:textarea rows="auto" label="Descripción" name="descripcion" value="{{ old('descripcion')}}" 
            placeholder="Escriba una pequeña descripción del PNF"/>

            <div class="flex justify-end mb-4">
                <button type="submit" class="button-primary mt-4">
                Enviar
            </button>

            </div>

    </div>

    </form>
    </div>



</x-layouts.app>
