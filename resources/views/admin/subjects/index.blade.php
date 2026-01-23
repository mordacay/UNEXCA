<x-layouts.app>

    {{-- HEADER + SEARCH --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('admin.dashboard')">Dashboard</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('admin.subjects.index')">Materias</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <h1 class="mt-2 text-2xl font-bold text-blue-900">
                Materias
            </h1>
            <p class="text-sm text-gray-500">
                Gestión de las materias académicas del sistema
            </p>
        </div>

        <div class="flex w-full gap-2 sm:w-auto">
            {{-- SEARCH --}}
            <form method="GET" class="w-full sm:w-64">
                <div class="relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Buscar Materia..."
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                               focus:border-blue-700 focus:ring focus:ring-blue-200"
                    >
                    <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                        <x-icon name="magnifying-glass" class="w-4 h-4 text-gray-400"/>
                    </div>
                </div>
            </form>

            <a href="{{ route('admin.subjects.create') }}"
               class="inline-flex items-center gap-1 rounded-lg bg-blue-900 text-white px-4 py-2 text-sm font-medium
                      hover:bg-blue-800 transition">
                <x-icon name="plus" class="w-4 h-4"/>
                Nuevo
            </a>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="relative overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="bg-blue-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 font-semibold text-blue-900">Código</th>
                    <th class="px-6 py-3 font-semibold text-blue-900">Nombre</th>
                    <th class="px-6 py-3 font-semibold text-blue-900">Carrera</th>
                    <th class="px-6 py-3 font-semibold text-blue-900 text-right">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse ($subjects as $subject)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-blue-900">
                            {{ $subject->codigo }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $subject->nombre }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $subject->carrera->nombre ?? '-' }}
                        </td>

                        {{-- ACTION BUTTONS --}}
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center gap-2">

                                {{-- VER --}}
                                <a href="{{ route('admin.subjects.show', $subject) }}"
                                   class="inline-flex items-center gap-1 rounded-lg border border-blue-900
                                          px-3 py-1.5 text-xs font-medium text-blue-900
                                          hover:bg-blue-100 transition">
                                    <x-icon name="eye" class="w-4 h-4"/>
                                    Ver
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                            No hay materias registradas
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if (method_exists($subjects, 'links'))
        <div class="mt-4">
            {{ $subjects->links() }}
        </div>
    @endif

</x-layouts.app>
