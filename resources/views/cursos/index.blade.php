@extends('layouts.app')

@section('title', 'Cursos')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">Cursos</h1>
    <a href="{{ route('cursos.create') }}" class="bg-gray-900 text-white px-4 py-2 text-sm font-medium hover:bg-gray-800">
        Nuevo Curso
    </a>
</div>

<div class="bg-white border border-gray-200">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Descripción</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Precio</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Inicio</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($cursos as $curso)
            <tr>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $curso->id }}</td>
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $curso->nombre }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($curso->descripcion, 50) }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">${{ number_format($curso->precio, 2) }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ date('d/m/Y', strtotime($curso->fecha_inicio)) }}</td>
                <td class="px-6 py-4 text-sm font-medium space-x-2">
                    <a href="{{ route('cursos.show', $curso) }}" class="text-gray-600 hover:text-gray-900">Ver</a>
                    <a href="{{ route('cursos.edit', $curso) }}" class="text-gray-600 hover:text-gray-900">Editar</a>
                    <form action="{{ route('cursos.destroy', $curso) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('¿Eliminar este curso?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection