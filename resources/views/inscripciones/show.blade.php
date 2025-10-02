@extends('layouts.app')

@section('title', 'Detalle de Inscripción')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Detalle de Inscripción</h1>
        <a href="{{ route('inscripciones.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg">Volver</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600 font-semibold">ID:</p>
                <p class="text-lg">{{ $inscripcion->id }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Fecha:</p>
                <p class="text-lg">{{ date('d/m/Y', strtotime($inscripcion->fecha)) }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Curso:</p>
                <p class="text-lg">{{ $inscripcion->curso->nombre }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Persona:</p>
                <p class="text-lg">{{ $inscripcion->persona->nombres }} {{ $inscripcion->persona->apellidos }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Documento:</p>
                <p class="text-lg">{{ $inscripcion->persona->numero_documento }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Monto:</p>
                <p class="text-lg text-green-600 font-bold">${{ number_format($inscripcion->monto, 2) }}</p>
            </div>
        </div>

        <div class="mt-6 flex space-x-4">
            <a href="{{ route('inscripciones.edit', $inscripcion) }}" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg">Editar</a>
            <form action="{{ route('inscripciones.destroy', $inscripcion) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
            </form>
        </div>
    </div>
</div>
@endsection