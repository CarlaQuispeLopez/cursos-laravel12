@extends('layouts.app')

@section('title', 'Editar Curso')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-semibold text-gray-900 mb-6">Editar Curso</h1>

    <div class="bg-white border border-gray-200 p-6">
        <form action="{{ route('cursos.update', $curso) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $curso->nombre) }}" class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-gray-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                <textarea name="descripcion" rows="4" class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-gray-500" required>{{ old('descripcion', $curso->descripcion) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de Inicio</label>
                <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio', $curso->fecha_inicio) }}" class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-gray-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de Fin</label>
                <input type="date" name="fecha_fin" value="{{ old('fecha_fin', $curso->fecha_fin) }}" class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-gray-500" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Precio</label>
                <input type="number" step="0.01" name="precio" value="{{ old('precio', $curso->precio) }}" class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-gray-500" required>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('cursos.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">Cancelar</a>
                <button type="submit" class="bg-gray-900 text-white px-4 py-2 text-sm font-medium hover:bg-gray-800">Actualizar</button>
            </div>
        </form>
    </div>
</div>
@endsection