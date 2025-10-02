@extends('layouts.app')

@section('title', 'Editar Inscripción')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Editar Inscripción</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('inscripciones.update', $inscripcion) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Curso</label>
                <select name="curso_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    @foreach($cursos as $curso)
                        <option value="{{ $curso->id }}" {{ old('curso_id', $inscripcion->curso_id) == $curso->id ? 'selected' : '' }}>
                            {{ $curso->nombre }} - ${{ number_format($curso->precio, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Persona</label>
                <select name="persona_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    @foreach($personas as $persona)
                        <option value="{{ $persona->id }}" {{ old('persona_id', $inscripcion->persona_id) == $persona->id ? 'selected' : '' }}>
                            {{ $persona->nombres }} {{ $persona->apellidos }} - {{ $persona->numero_documento }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Fecha</label>
                <input type="date" name="fecha" value="{{ old('fecha', $inscripcion->fecha) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Monto</label>
                <input type="number" step="0.01" name="monto" value="{{ old('monto', $inscripcion->monto) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('inscripciones.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg">Cancelar</a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg">Actualizar</button>
            </div>
        </form>
    </div>
</div>
@endsection