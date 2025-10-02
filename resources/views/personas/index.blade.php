@extends('layouts.app')

@section('title', 'Listado de Personas')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Personas</h1>
    <a href="{{ route('personas.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow">
        Nueva Persona
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Documento</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Nombres</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Apellidos</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Sexo</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Celular</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($personas as $persona)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">{{ $persona->id }}</td>
                <td class="px-6 py-4">{{ $persona->numero_documento }}</td>
                <td class="px-6 py-4">{{ $persona->nombres }}</td>
                <td class="px-6 py-4">{{ $persona->apellidos }}</td>
                <td class="px-6 py-4">{{ $persona->sexo }}</td>
                <td class="px-6 py-4">{{ $persona->celular }}</td>
                <td class="px-6 py-4 flex space-x-2">
                    <a href="{{ route('personas.show', $persona) }}" class="text-blue-600 hover:text-blue-800">Ver</a>
                    <a href="{{ route('personas.edit', $persona) }}" class="text-green-600 hover:text-green-800">Editar</a>
                    <form action="{{ route('personas.destroy', $persona) }}" method="POST" class="inline">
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