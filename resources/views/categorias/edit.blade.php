@extends('layout')
@section('title','Editar Categoria')
@section('content')

<h3 class="mt-4 mb-3">Editar Categoría</h3>

<form id="form" action="{{ route('categorias.update', $datos->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-4">
            <input type="text" name="nombre" class="form-control"
                   placeholder="Nombre categoría"
                   value="{{ old('nombre', $datos->nombre) }}">
            @error('nombre')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-4">
            <input type="text" name="descripcion" class="form-control"
                   placeholder="Descripción"
                   value="{{ old('descripcion', $datos->descripcion) }}">
            @error('descripcion')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <br>
    <button class="btn btn-success">Guardar</button>
    <a href="{{ url('categorias') }}" class="btn btn-secondary">Cancelar</a>
</form>

@stop()