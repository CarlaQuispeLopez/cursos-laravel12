@extends('layouts.app')

@section('title', 'Detalle de Persona')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Detalle de Persona</h1>
        <a href="{{ route('personas.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg">Volver</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600 font-semibold">Documento:</p>
                <p class="text-lg">{{ $persona->numero_documento }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Nombres:</p>
                <p class="text-lg">{{ $persona->nombres }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Apellidos:</p>
                <p class="text-lg">{{ $persona->apellidos }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Sexo:</p>
                <p class="text-lg">{{ $persona->sexo == 'M' ? 'Masculino' : 'Femenino' }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Fecha de Nacimiento:</p>
                <p class="text-lg">{{ date('d/m/Y', strtotime($persona->fecha_nacimiento)) }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Celular:</p>
                <p class="text-lg">{{ $persona->celular ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="mt-6 flex space-x-4">
            <a href="{{ route('personas.edit', $persona) }}" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg">Editar</a>
            <form action="{{ route('personas.destroy', $persona) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Inscripciones ({{ $persona->inscripciones->count() }})</h2>
        @if($persona->inscripciones->count() > 0)
            <table class="min-w-full">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-4 py-2 text-left">Curso</th>
                        <th class="px-4 py-2 text-left">Fecha</th>
                        <th class="px-4 py-2 text-left">Monto</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($persona->inscripciones as $inscripcion)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $inscripcion->curso->nombre }}</td>
                        <td class="px-4 py-2">{{ date('d/m/Y', strtotime($inscripcion->fecha)) }}</td>
                        <td class="px-4 py-2">${{ number_format($inscripcion->monto, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-600">No hay inscripciones para esta persona.</p>
        @endif
    </div>
</div>
@endsection