        <div class="mission-meta">Semana {{ $mision['semana_numero'] }} · Día {{ $mision['dia'] }}</div>
        <h2 class="section-title" style="margin-top: 5px;">{{ $mision['titulo_mision'] }}</h2>
        <p class="mission-objective">{{ $mision['objetivo'] }}</p>
        
        @if(!empty($mision['consejo_pro']))
            <div class="pro-tip-box">
                <i class="fa-solid fa-lightbulb pro-tip-icon"></i>
                <div class="pro-tip-content">
                    <h4>Consejo Pro</h4>
                    <p>{{ $mision['consejo_pro'] }}</p>
                </div>
            </div>
        @endif
        
        @if(!empty($mision['boton_accion_texto']))
            @php
                $btnIcon = 'fa-arrow-right';
                $targetAttr = '';
                if (($mision['boton_accion_tipo'] ?? '') === 'descargar') {
                    $btnIcon = 'fa-download';
                    $targetAttr = 'download';
                } elseif (($mision['boton_accion_tipo'] ?? '') === 'externo') {
                    $btnIcon = 'fa-arrow-up-right-from-square';
                    $targetAttr = 'target="_blank"';
                } elseif (($mision['boton_accion_tipo'] ?? '') === 'simulador') {
                    $btnIcon = 'fa-robot';
                }
            @endphp
            <div class="mission-action-bar">
                <a href="{{ $mision['boton_accion_url'] }}" {!! $targetAttr !!} class="btn btn-outline">
                    {{ $mision['boton_accion_texto'] }}
                </a>
            </div>
        @endif

        @if(!empty($mision['recursos_adicionales']) && count($mision['recursos_adicionales']) > 0)
            <div class="mission-resources">
                <h4>Recursos recomendados</h4>
                @foreach($mision['recursos_adicionales'] as $r)
                <a href="{{ $r['url'] }}" target="_blank" class="resource-link">
                    <i class="fa-solid fa-play-circle" style="color: var(--teal-500);"></i>
                    {{ $r['label'] }}
                </a>
                @endforeach
            </div>
        @endif

        @if($isCompleted)
            <div class="mission-complete-bar">
                <span class="mission-complete-text">¡Misión completada!</span>
                <button class="btn btn-outline" disabled><i class="fa-solid fa-check"></i> Completado</button>
            </div>
        @else
            <div class="mission-complete-bar">
                <span class="mission-complete-text">¿Terminaste las tareas de hoy?</span>
                <button class="btn btn-primary" id="btn-marcar-completado" onclick="marcarCompletado({{ $mision['dia'] }})">
                    <i class="fa-solid fa-check" style="margin-right: 6px;"></i> Marcar como completado
                </button>
            </div>
        @endif
