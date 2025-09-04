@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Crear Nuevo Estudiante</h2>
    
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('estudiantes.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
        </div>
        <div class="form-group">
            <label>Apellido:</label>
            <input type="text" name="apellido" class="form-control" value="{{ old('apellido') }}" required>
        </div>
        <div class="form-group">
            <label>CI:</label>
            <input type="number" name="ci" class="form-control" value="{{ old('ci') }}" required>
        </div>
        <div class="form-group">
            <label>Edad:</label>
            <input type="number" name="edad" class="form-control" value="{{ old('edad') }}" required min="1" max="120">
        </div>
        <div class="form-group">
            <label>Fecha Nacimiento:</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento') }}" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label>Estado:</label>
            <select name="estado" class="form-control">
                <option value="1" selected>Activo</option>
                <option value="0">Inactivo</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection