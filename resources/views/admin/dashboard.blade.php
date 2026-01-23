<x-layouts.app>
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">

        {{-- HEADER --}}
        <div>
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('admin.dashboard')">
                    Dashboard
                </flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <h1 class="mt-2 text-2xl font-bold text-blue-900 dark:text-white">
                Dashboard
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Vista general del sistema
            </p>
        </div>

        {{-- STATS --}}
        @php
            $subjectsCount = \App\Models\Subject::count();
            $teachersCount = \App\Models\User::where('role', 'teacher')->count();
            $studentsCount = \App\Models\User::where('role', 'student')->count();
            $carrerasCount = \App\Models\Carrera::count();
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Materias --}}
            <div class="bg-white dark:bg-zinc-800 rounded-xl shadow p-6 flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Materias</p>
                    <p class="mt-1 text-2xl font-bold text-blue-900 dark:text-white">
                        {{ $subjectsCount }}
                    </p>
                </div>
                <x-icon name="clipboard-document-list" class="w-10 h-10 text-blue-600" />
            </div>

            {{-- Profesores --}}
            <div class="bg-white dark:bg-zinc-800 rounded-xl shadow p-6 flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Profesores</p>
                    <p class="mt-1 text-2xl font-bold text-blue-900 dark:text-white">
                        {{ $teachersCount }}
                    </p>
                </div>
                <x-icon name="user-circle" class="w-10 h-10 text-emerald-600" />
            </div>

            {{-- Carreras --}}
            <div class="bg-white dark:bg-zinc-800 rounded-xl shadow p-6 flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Carreras</p>
                    <p class="mt-1 text-2xl font-bold text-blue-900 dark:text-white">
                        {{ $carrerasCount }}
                    </p>
                </div>
                <x-icon name="academic-cap" class="w-10 h-10 text-indigo-600" />
            </div>

            {{-- Estudiantes --}}
            <div class="bg-white dark:bg-zinc-800 rounded-xl shadow p-6 flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Estudiantes</p>
                    <p class="mt-1 text-2xl font-bold text-blue-900 dark:text-white">
                        {{ $studentsCount }}
                    </p>
                </div>
                <x-icon name="users" class="w-10 h-10 text-purple-600" />
            </div>
        </div>

        {{-- CHART
        @php
            $fakeData = [
                ['materia' => 'Matemáticas', 'estudiantes' => 25],
                ['materia' => 'Física', 'estudiantes' => 18],
                ['materia' => 'Química', 'estudiantes' => 22],
                ['materia' => 'Programación', 'estudiantes' => 30],
                ['materia' => 'Historia', 'estudiantes' => 12],
            ];
        @endphp

        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold text-blue-900 dark:text-white mb-4">
                Estudiantes por materia
            </h3>

            <canvas id="studentsChart" class="w-full h-64"></canvas>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                new Chart(document.getElementById('studentsChart'), {
                    type: 'bar',
                    data: {
                        labels: @json(array_column($fakeData, 'materia')),
                        datasets: [{
                            data: @json(array_column($fakeData, 'estudiantes')),
                            backgroundColor: [
                                'rgba(37, 99, 235, 0.75)', // Azul corporativo
                                'rgba(15, 118, 110, 0.75)', // Teal sobrio
                                'rgba(88, 28, 135, 0.75)', // Morado elegante
                                'rgba(180, 83, 9, 0.75)', // Ámbar oscuro (no chillón)
                                'rgba(153, 27, 27, 0.75)', // Rojo institucional
                            ],
                            borderRadius: 6
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            });
        </script> --}}

    </div>
</x-layouts.app>
