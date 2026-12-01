<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Espacio - Estudiante</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen">
    <nav class="bg-indigo-700 text-white px-6 py-4 flex justify-between items-center shadow">
        <div class="flex items-center gap-2">
            <span class="font-bold text-lg">Portal Académico</span>
            <span class="bg-indigo-900 text-xs px-2.5 py-1 rounded uppercase tracking-wider">Estudiante</span>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm hidden sm:inline">{{ $user->name }} ({{ $user->email }})</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded text-sm font-medium transition">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto py-8 px-4 space-y-6">
        <!-- Ficha del Estudiante -->
        <section class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold text-indigo-800 border-b pb-2 mb-4">Mi Perfil Académico</h2>

            @if ($estudiante)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                    <div class="bg-gray-50 p-3 rounded">
                        <span class="text-gray-500 block text-xs uppercase">Código</span>
                        <span class="font-semibold text-base">{{ $estudiante->codigo }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <span class="text-gray-500 block text-xs uppercase">Estudiante</span>
                        <span class="font-semibold text-base">{{ $estudiante->nombre }} {{ $estudiante->apellido }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <span class="text-gray-500 block text-xs uppercase">Correo</span>
                        <span class="font-semibold text-base">{{ $estudiante->email }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <span class="text-gray-500 block text-xs uppercase">Carrera</span>
                        <span class="font-semibold text-base">{{ $estudiante->carrera }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <span class="text-gray-500 block text-xs uppercase">Ciclo</span>
                        <span class="font-semibold text-base">{{ $estudiante->ciclo }}° Ciclo</span>
                    </div>
                </div>
            @else
                <div class="bg-amber-50 border-l-4 border-amber-500 text-amber-800 p-4 text-sm">
                    Tu cuenta de usuario está activa, pero el administrador aún no ha registrado tu ficha académica ni tus matrículas.
                </div>
            @endif
        </section>

        <!-- Únicamente sus propios cursos matriculados -->
        <section class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold text-indigo-800 border-b pb-2 mb-4">Mis Cursos Matriculados</h2>

            @if ($estudiante && $estudiante->matriculas->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50 text-xs uppercase text-gray-600">
                                <th class="py-3 px-4">Código</th>
                                <th class="py-3 px-4">Asignatura</th>
                                <th class="py-3 px-4">Créditos</th>
                                <th class="py-3 px-4">Periodo</th>
                                <th class="py-3 px-4">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-sm">
                            @foreach ($estudiante->matriculas as $matricula)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-3 px-4 font-mono text-gray-700">{{ $matricula->curso->codigo }}</td>
                                    <td class="py-3 px-4 font-medium">{{ $matricula->curso->nombre }}</td>
                                    <td class="py-3 px-4">{{ $matricula->curso->creditos }}</td>
                                    <td class="py-3 px-4">{{ $matricula->periodo }}</td>
                                    <td class="py-3 px-4">
                                        <span class="bg-green-100 text-green-800 text-xs px-2.5 py-1 rounded-full font-medium">
                                            {{ $matricula->estado }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-sm">No tienes cursos matriculados en este periodo.</p>
            @endif
        </section>
    </main>
</body>
</html>