<div class="form-group">
    <label>Módulos asignados</label>
    <p class="text-muted small mb-2">Selecciona los módulos a los que tendrá acceso este rol.</p>

    @if ($errors->has('modules') || $errors->has('modules.*'))
        <div class="alert alert-danger py-2">
            {{ $errors->first('modules') ?: $errors->first('modules.*') }}
        </div>
    @endif

    <div class="module-grid">
        @foreach($modules as $slug => $module)
            <label class="module-card">
                <input type="checkbox"
                       name="modules[]"
                       value="{{ $slug }}"
                       {{ in_array($slug, $selectedModules ?? [], true) ? 'checked' : '' }}>
                <span class="module-info">
                    <span class="module-name">{{ $module['name'] }}</span>
                    @if(!empty($module['description']))
                        <span class="module-desc">{{ $module['description'] }}</span>
                    @endif
                </span>
            </label>
        @endforeach
    </div>
</div>
