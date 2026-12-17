@extends('adminlte::page')

@section('title', 'Retroalimentación')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-comments text-primary"></i> Retroalimentación</h1>
        <a href="{{ route('performance-evaluations.show', $performanceEvaluation) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a la Evaluación
        </a>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">
                    <i class="fas fa-user"></i>
                    {{ $performanceEvaluation->user->name }}
                </h3>
                <div class="card-tools">
                    @if($performanceEvaluation->status === 'completed')
                        <span class="badge badge-light"><i class="fas fa-check-circle"></i> Completada</span>
                    @else
                        <span class="badge badge-warning"><i class="fas fa-clock"></i> Pendiente de Retroalimentación</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Evaluador:</strong> {{ $performanceEvaluation->evaluator->name ?? 'No asignado' }}</p>
                        <p><strong>Período:</strong>
                            {{ $performanceEvaluation->evaluation_period_start->format('d/m/Y') }} -
                            {{ $performanceEvaluation->evaluation_period_end->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Puntaje final:</strong>
                            {{ $performanceEvaluation->final_average_score ? number_format($performanceEvaluation->final_average_score, 2) : '-' }}
                        </p>
                        <p><strong>Nivel de desempeño:</strong>
                            {{ $performanceEvaluation->performance_level ?? '-' }}
                        </p>
                    </div>
                </div>

                @if($performanceEvaluation->supervisor_observations)
                <hr>
                <h5><i class="fas fa-clipboard-check text-info"></i> Observaciones del Supervisor</h5>
                <div class="alert alert-light border">
                    {!! nl2br(e($performanceEvaluation->supervisor_observations)) !!}
                </div>
                @endif
            </div>
        </div>

        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-pen"></i>
                    Observaciones de la Retroalimentación
                </h3>
            </div>
            <form action="{{ route('performance-evaluations.store-feedback', $performanceEvaluation) }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Registra aquí las observaciones, acuerdos y compromisos surgidos después de realizada la
                        retroalimentación. Al guardar, la evaluación quedará marcada como <strong>completada</strong>.
                    </div>

                    <div class="form-group">
                        <label for="feedback_observations"><strong>Observaciones</strong></label>
                        <textarea id="feedback_observations"
                                  name="feedback_observations"
                                  rows="8"
                                  maxlength="5000"
                                  class="form-control @error('feedback_observations') is-invalid @enderror"
                                  placeholder="Escribe las observaciones surgidas en la retroalimentación...">{{ old('feedback_observations', $performanceEvaluation->feedback_observations ?: $suggestedObservations) }}</textarea>
                        @error('feedback_observations')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Máximo 5000 caracteres.</small>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i>
                        {{ $performanceEvaluation->status === 'completed' ? 'Actualizar Observaciones' : 'Guardar y Completar Evaluación' }}
                    </button>
                    <a href="{{ route('performance-evaluations.show', $performanceEvaluation) }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar-check"></i>
                    Sesiones de Retroalimentación
                </h3>
            </div>
            <div class="card-body">
                @forelse($feedbackSessions as $session)
                    <div class="border-bottom pb-2 mb-2">
                        <p class="mb-1">
                            <strong>{{ $session->formatted_datetime }}</strong>
                        </p>
                        <span class="badge
                            @if($session->status === 'programada') badge-warning
                            @elseif($session->status === 'realizada') badge-success
                            @else badge-secondary @endif">
                            {{ ucfirst($session->status) }}
                        </span>
                        @if($session->location)
                            <p class="mb-0 text-muted"><small>{{ $session->location }}</small></p>
                        @endif
                        <a href="{{ route('feedback-sessions.show', $session) }}" class="btn btn-sm btn-outline-primary mt-2">
                            <i class="fas fa-eye"></i> Ver Detalles
                        </a>
                    </div>
                @empty
                    <p class="text-muted mb-2">No hay sesiones de retroalimentación programadas.</p>
                    @if(auth()->id() === $performanceEvaluation->evaluator_id || auth()->user()->hasRole('admin'))
                        <a href="{{ route('feedback-sessions.create', $performanceEvaluation) }}" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-calendar-plus"></i> Programar Sesión
                        </a>
                    @endif
                @endforelse
            </div>
        </div>

        @if($performanceEvaluation->feedback_completed_at)
        <div class="card card-secondary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history"></i>
                    Registro
                </h3>
            </div>
            <div class="card-body">
                <p class="mb-1">
                    <strong>Registrada el:</strong><br>
                    {{ $performanceEvaluation->feedback_completed_at->format('d/m/Y H:i') }}
                </p>
                @if($performanceEvaluation->feedbackCompletedBy)
                    <p class="mb-0">
                        <strong>Registrada por:</strong><br>
                        {{ $performanceEvaluation->feedbackCompletedBy->name }}
                    </p>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@stop
