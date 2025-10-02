@extends('layouts.app')

@section('title', 'Listado de Inscripciones')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Inscripciones</h1>
    <a href="{{ route('inscripciones.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow">
        Nueva Inscripción
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Curso</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Persona</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Fecha</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Monto</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($inscripciones as $inscripcion)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">{{ $inscripcion->id }}</td>
                <td class="px-6 py-4">{{ $inscripcion->curso->nombre }}</td>
                <td class="px-6 py-4">{{ $inscripcion->persona->nombres }} {{ $inscripcion->persona->apellidos }}</td>
                <td class="px-6 py-4">{{ date('d/m/Y', strtotime($inscripcion->fecha)) }}</td>
                <td class="px-6 py-4">${{ number_format($inscripcion->monto, 2) }}</td>
                <td class="px-6 py-4 flex space-x-2">
                    <a href="{{ route('inscripciones.show', $inscripcion) }}" class="text-blue-600 hover:text-blue-800">Ver</a>
                    <a href="{{ route('inscripciones.edit', $inscripcion) }}" class="text-green-600 hover:text-green-800">Editar</a>
                    <form action="{{ route('inscripciones.destroy', $inscripcion) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection