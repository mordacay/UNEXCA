<x-layouts.app>

    <div class="mb-8 flex justify-between items-center">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item :href="route('admin.dashboard')">
                Dashboard
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="route('admin.carreras.index')">
                Carreras
            </flux:breadcrumbs.item>
        </flux:breadcrumbs>

        <a href="{{route('admin.carreras.create')}}" class="btn btn-blue text-xs">Nuevo</a>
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
                            Name
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Edit
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($carreras as $carrera)
                        <tr class="bg-neutral-primary-soft border-b  border-default">
                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                {{ $carrera->id }}
                            </th>
                            <td class="px-6 py-4">
                                {{ $carrera->nombre }}
                            </td>

                            <td class="px-6 py-4">
                                <a href="#" class="btn btn-orange text-xs">Edit</a>
                                <a href="#" class="btn btn-red text-xs">Delet</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>



    </div>
</x-layouts.app>
