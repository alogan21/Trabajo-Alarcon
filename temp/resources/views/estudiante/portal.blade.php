<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Espacio - Estudiante</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .shadow { box-shadow: none !important; border: 1px solid #e5e7eb; }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen">
    <nav class="bg-indigo-700 text-white px-6 py-4 flex justify-between items-center shadow no-print">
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

    <main class="max-w-5xl mx-auto py-8 px-4 space-y-6">
        <!-- Panel Resumen Personal -->
        @if ($estudiante)
            <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-indigo-600">
                    <span class="text-xs uppercase text-gray-500 font-semibold">Total Matrículas</span>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $resumen['total'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-600">
                    <span class="text-xs uppercase text-gray-500 font-semibold">Cursos Activos</span>
                    <p class="text-2xl font-bold text-green-700 mt-1">{{ $resumen['activas'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-600">
                    <span class="text-xs uppercase text-gray-500 font-semibold">Finalizados</span>
                    <p class="text-2xl font-bold text-blue-700 mt-1">{{ $resumen['finalizadas'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-amber-500">
                    <span class="text-xs uppercase text-gray-500 font-semibold">Créditos Válidos</span>
                    <p class="text-2xl font-bold text-amber-600 mt-1">{{ $resumen['creditos'] }}</p>
                </div>
            </section>
        @endif

        <!-- Ficha del Estudiante -->
        <section class="bg-white p-6 rounded-lg shadow">
            <div class="flex justify-between items-center border-b pb-2 mb-4">
                <h2 class="text-xl font-semibold text-indigo-800">Mi Perfil Académico</h2>
                @if ($estudiante)
                    <button onclick="window.print()" class="no-print bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1.5 rounded border border-indigo-200 transition">
                        Imprimir Constancia
                    </button>
                @endif
            </div>

            @if ($estudiante)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                    <div class="bg-gray-50 p-3 rounded">
                        <span class="text-gray-500 block text-xs uppercase">Código de Estudiante</span>
                        <span class="font-semibold text-base">{{ $estudiante->codigo_estudiante }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <span class="text-gray-500 block text-xs uppercase">Nombre Completo</span>
                        <span class="font-semibold text-base">{{ $estudiante->nombres }} {{ $estudiante->apellidos }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <span class="text-gray-500 block text-xs uppercase">DNI</span>
                        <span class="font-semibold text-base">{{ $estudiante->dni }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <span class="text-gray-500 block text-xs uppercase">Correo Institucional</span>
                        <span class="font-semibold text-base">{{ $estudiante->email }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <span class="text-gray-500 block text-xs uppercase">Teléfono</span>
                        <span class="font-semibold text-base">{{ $estudiante->telefono ?? 'No registrado' }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <span class="text-gray-500 block text-xs uppercase">Fecha de Nacimiento</span>
                        <span class="font-semibold text-base">{{ $estudiante->fecha_nacimiento ?? 'No registrada' }}</span>
                    </div>
                </div>
            @else
                <div class="bg-amber-50 border-l-4 border-amber-500 text-amber-800 p-4 text-sm">
                    Tu cuenta de usuario está activa, pero tu correo aún no está vinculado a un registro en el perfil de estudiantes.
                </div>
            @endif
        </section>

        <!-- Únicamente sus propios cursos matriculados + Filtros -->
        <section class="bg-white p-6 rounded-lg shadow">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b pb-3 mb-4">
                <h2 class="text-xl font-semibold text-indigo-800">Mis Cursos Matriculados</h2>

                @if ($estudiante)
                    <form method="GET" action="{{ route('estudiante.portal') }}" class="flex flex-wrap items-center gap-2 text-sm no-print">
                        <select name="periodo" class="border border-gray-300 rounded px-2.5 py-1.5 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Todos los periodos</option>
                            <option value="2026-I" @selected(request('periodo') === '2026-I')>2026-I</option>
                            <option value="2026-II" @selected(request('periodo') === '2026-II')>2026-II</option>
                        </select>

                        <select name="estado" class="border border-gray-300 rounded px-2.5 py-1.5 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Todos los estados</option>
                            <option value="activa" @selected(request('estado') === 'activa')>Activa</option>
                            <option value="finalizada" @selected(request('estado') === 'finalizada')>Finalizada</option>
                            <option value="anulada" @selected(request('estado') === 'anulada')>Anulada</option>
                        </select>

                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded font-medium transition">
                            Filtrar
                        </button>

                        @if (request()->filled('periodo') || request()->filled('estado'))
                            <a href="{{ route('estudiante.portal') }}" class="text-gray-500 hover:text-gray-700 underline text-xs px-1">
                                Limpiar
                            </a>
                        @endif
                    </form>
                @endif
            </div>

            @if ($estudiante && $matriculas->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50 text-xs uppercase text-gray-600">
                                <th class="py-3 px-4">Cód. Matrícula</th>
                                <th class="py-3 px-4">Curso</th>
                                <th class="py-3 px-4">Créditos</th>
                                <th class="py-3 px-4">Periodo</th>
                                <th class="py-3 px-4">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-sm">
                            @foreach ($matriculas as $matricula)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-3 px-4 font-mono text-gray-700">{{ $matricula->codigo }}</td>
                                    <td class="py-3 px-4">
                                        <span class="font-semibold block">{{ $matricula->curso->nombre }}</span>
                                        <span class="text-xs text-gray-500">{{ $matricula->curso->codigo }} — {{ $matricula->curso->descripcion }}</span>
                                    </td>
                                    <td class="py-3 px-4">{{ $matricula->curso->creditos }}</td>
                                    <td class="py-3 px-4">{{ $matricula->periodo }}</td>
                                    <td class="py-3 px-4">
                                        @if ($matricula->estado === 'activa')
                                            <span class="bg-green-100 text-green-800 text-xs px-2.5 py-1 rounded-full font-medium capitalize">Activa</span>
                                        @elseif ($matricula->estado === 'finalizada')
                                            <span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded-full font-medium capitalize">Finalizada</span>
                                        @else
                                            <span class="bg-red-100 text-red-800 text-xs px-2.5 py-1 rounded-full font-medium capitalize">{{ $matricula->estado }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-sm">No se encontraron cursos matriculados con los filtros seleccionados.</p>
            @endif
        </section>
    </main>
</body>
</html>