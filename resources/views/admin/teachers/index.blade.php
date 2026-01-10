<x-layouts.app>

    <div class="mb-8 flex justify-between items-center">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item :href="route('admin.dashboard')">
                Dashboard
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="route('admin.teachers.index')">
                Profesores
            </flux:breadcrumbs.item>
        </flux:breadcrumbs>

        <a href="{{ route('admin.teachers.create') }}" class="btn btn-blue text-xs">Nuevo</a>
    </div>

    <div class="mt-8 flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

        {{-- TABLA --}}


        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-xl border border-default">
            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium bg-gray-200">
                    <tr>
                        <th scope="col" class=" px-6 py-3 font-medium">
                            ID
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            NAME
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            EDIT
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($teachers as $teacher)
                        <tr class="bg-neutral-primary-soft border-b  border-default">
                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                {{ $teacher->id }}
                            </th>
                            <td class="px-6 py-4">
                                {{ $teacher->nombre }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.teachers.edit', $teacher) }}"
                                        class="btn btn-orange text-xs"
                                        >Editar</a>
                                    <form class="delete-form" action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-red text-xs">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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
                    confirmButtonColor: '#3085d6',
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