@extends('adminlte::page')

@section('title', 'Redirigiendo a Presupuesto')

@section('content_header')
    <h1>Conectando con Sistema de Presupuesto</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body text-center">
            <p class="mt-3">Si no es redirigido automáticamente al sistema de presupuesto,
                <a href="{{ rtrim(config('app.presupuesto_url'), '/') }}/login" target="_blank">haga clic aquí</a>.
            </p>
        </div>
    </div>
@stop
