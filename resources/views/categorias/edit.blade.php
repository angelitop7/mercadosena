@extends('layout')
@section('title','Registro Categoria')
@section('content')

<h3 class="mt-4 mb-3">Editar Categoría</h3>

<form id="form" action="{{ route('categorias.update', $datos->id)}}" method="POST">
@csrf
@method('PUT')

    <div class="row">
        <div class="col-md-4">
            <input type="text"
                   name="nombre"
                   class="form-control"
                   placeholder="Ingrese nombre"
                   value="{{ old('nombre') }}">

            @error('nombre')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <br>

    <div class="row">
        <div class="col-md-4">
            <input type="text"
                   name="descripcion"
                   class="form-control"
                   placeholder="Ingrese descripción"
                   value="{{ old('descripcion') }}">

            @error('descripcion')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <br>

    <input type="text" name="nombre" class="form-control" placeholder="Nombre categoria" value="{{ old('nombre', $datos->nombre) }}">
@endsection

@section('js')
<script src="{{ url('js/jquery.validate.min.js') }}"></script>
<script src="{{ url('js/localization/messages_es.min.js') }}"></script>

<script>
$("#form").validate({
    rules: {
        nombre: {
            required: true,
            maxlength: 50
        },
        descripcion: {
            required: true,
            maxlength: 150
        }
    }
});
</script>
@endsection