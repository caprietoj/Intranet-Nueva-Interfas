@extends('adminlte::page')

@section('title', 'Editar Rol')

@section('content_header')
    <h1>Editar Rol</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nombre del Rol</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $role->name) }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                @include('admin.roles._module_selector', ['selectedModules' => old('modules', $selectedModules)])

                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@stop

@section('css')
<style>
    .module-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 10px;
        max-height: 520px;
        overflow-y: auto;
        padding: 2px;
    }
    .module-card {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 0;
        padding: 10px 12px;
        border: 1px solid #e3e7ee;
        border-radius: 6px;
        background: #fff;
        cursor: pointer;
        font-weight: 400;
        transition: border-color .15s ease, background-color .15s ease;
    }
    .module-card:hover { border-color: #b9c4d4; background: #f8fafc; }
    .module-card input[type="checkbox"] {
        margin-top: 3px;
        accent-color: #364E76;
        flex: 0 0 auto;
    }
    .module-card:has(input:checked) {
        border-color: #364E76;
        background: #eef2f8;
    }
    .module-info { display: flex; flex-direction: column; line-height: 1.3; }
    .module-name { font-size: 13px; font-weight: 600; color: #2b3a55; }
    .module-desc { font-size: 11.5px; color: #6c7a90; margin-top: 2px; }
</style>
@stop
