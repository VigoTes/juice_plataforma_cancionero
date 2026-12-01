
  <div class="obs-diagnostico-grid">

    {{-- ── Mapa interactivo (reutiliza el componente de Oportunidades) ── --}}
    <div class="ge-map-visual" style="min-width:0;">
      <div class="ge-map-container" style="position:relative; width:100%; margin:0 auto;">
        @include('ComponentesUI.mapa_peru')
      </div>
    </div>

    {{-- ── Panel de datos (reactivo) ── --}}
    <div style="display:flex; flex-direction:column;">
      <div style="display:flex; align-items:center; justify-content:end; flex-wrap:wrap; margin-bottom:16px;">
        <div>
          @include('public.partials.ui-select', [
              'id' => 'filtro-region-diag',
              'options' => $regionesOpciones,
              'selected' => 'Todas',
              'syncGroup' => 'region-diag',
          ])
        </div>
      </div>
      <div class="obs-resumen-wrapper" id="diag-panel">

        {{-- ── 3 KPI cards superiores ── --}}
        <div class="grid-3-cols">

          {{-- KPI 1: Población joven --}}
          <div class="obs-kpi-card card card-sm">
            <div class="obs-kpi-card-head">
              <span class="obs-kpi-icon icon-box"><i class="fa-solid fa-users"></i></span>
              <span class="obs-kpi-label">Población joven<br>(15–29 años)</span>
            </div>
            <div class="obs-kpi-value-lg" id="diag-pob-total">—</div>
            <div style="font-size:12px; color:var(--slate-light); margin-top:2px;">
              <span id="diag-pob-pct">—</span> de la región
            </div>
          </div>

          {{-- KPI 2: Tasa de informalidad --}}
          <div class="obs-kpi-card card card-sm">
            <div class="obs-kpi-card-head">
              <span class="obs-kpi-icon icon-box">
                <i class="fa-solid fa-circle-exclamation"></i>
              </span>
              <span class="obs-kpi-label">Tasa de<br>informalidad</span>
            </div>
            <div class="obs-kpi-value-lg" id="diag-informalidad">—</div>
          </div>

          {{-- KPI 3: Tasa de NINIs --}}
          <div class="obs-kpi-card card card-sm">
            <div class="obs-kpi-card-head">
              <span class="obs-kpi-icon icon-box">
                <i class="fa-solid fa-user-slash"></i>
              </span>
              <span class="obs-kpi-label">Tasa de<br>NINIs</span>
            </div>
            <div class="obs-kpi-value-lg" id="diag-ninis">—</div>
          </div>

        </div>

        {{-- ── 2 cards grandes inferiores ── --}}
        <div class="grid-2-cols">

          {{-- Card grande izquierda: Brecha salarial --}}
          <div class="obs-leyenda-block card card-sm card-col" style="padding:16px 18px;">
            <h4 class="obs-inner-title">
              <i class="fa-solid fa-scale-unbalanced-flip me-3"></i>
              Brecha Salarial (S/ /mes)
            </h4>

            {{-- Barra Hombre --}}
            <div style="margin-bottom:10px;">
              <div style="display:flex; justify-content:space-between; font-size:12px; color:var(--slate); margin-bottom:4px;">
                <span><i class="fa-solid fa-mars me-1" style="color:var(--blue-600);"></i> Hombre</span>
                <strong id="diag-sal-h" style="color:var(--ink);">—</strong>
              </div>
              <div class="bar-track">
                <div id="diag-bar-h"
                  style="height:100%; background:var(--blue-600); border-radius:6px; transition:width .5s ease; width:0%;"></div>
              </div>
            </div>

            {{-- Barra Mujer --}}
            <div style="margin-bottom:14px;">
              <div style="display:flex; justify-content:space-between; font-size:12px; color:var(--slate); margin-bottom:4px;">
                <span><i class="fa-solid fa-venus me-1" style="color:#ec4899;"></i> Mujer</span>
                <strong id="diag-sal-m" style="color:var(--ink);">—</strong>
              </div>
              <div class="bar-track">
                <div id="diag-bar-m" style="height:100%; background:#ec4899; border-radius:6px; transition:width .5s ease; width:0%;">
                </div>
              </div>
            </div>

            {{-- Chip de diferencia --}}
            <div
              style="display:flex; align-items:center; gap:8px; padding:8px 10px; border-radius:8px; background:var(--sky-100); font-size:12px;">
              <i class="fa-solid fa-arrow-down-long" style="color:#e63946;"></i>
              <span style="color:var(--slate);">Brecha salarial:</span>
              <strong id="diag-brecha" style="color:#e63946;">—</strong>
            </div>
          </div>

          {{-- Card grande derecha: Empleo formal vs informal --}}
          <div class="obs-regiones-block card card-sm card-col" style="padding:16px 18px;">
            <h4 class="obs-inner-title">
              <i class="fa-solid fa-chart-pie"></i>
              Empleo Formal vs Informal
            </h4>

            {{-- Barra de proporción apilada --}}
            <div class="bar-track" style="display:flex; margin-bottom:12px;">
              <div id="diag-emp-bar-formal" style="height:100%; background:var(--teal-500); transition:width .5s ease; width:0%;"
                title="Formal"></div>
              <div id="diag-emp-bar-informal" style="height:100%; background:#f59e0b; transition:width .5s ease; width:0%;"
                title="Informal"></div>
            </div>

            {{-- Leyenda de proporción --}}
            <div style="display:flex; justify-content:space-between; font-size:12px; color:var(--slate); margin-bottom:14px;">
              <span><span
                  style="display:inline-block;width:10px;height:10px;border-radius:2px;background:var(--teal-500);margin-right:4px;"></span>Formal
                <strong id="diag-emp-formal-pct" style="color:var(--ink);">—</strong></span>
              <span><span
                  style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#f59e0b;margin-right:4px;"></span>Informal
                <strong id="diag-emp-informal-pct" style="color:var(--ink);">—</strong></span>
            </div>

            {{-- Detalle informalidad --}}
            <div
              style="font-size:11px; color:var(--slate-light); border-top:1px solid var(--line); padding-top:10px; display:flex; flex-direction:column; gap:6px;">
              <div style="display:flex; justify-content:space-between;">
                <span><i class="fa-solid fa-city me-1" style="color:#f59e0b;"></i> Inf. urbana</span>
                <strong id="diag-inf-urbana" style="color:var(--ink);">—</strong>
              </div>
              <div style="display:flex; justify-content:space-between;">
                <span><i class="fa-solid fa-tree me-1" style="color:#84cc16;"></i> Inf. rural</span>
                <strong id="diag-inf-rural" style="color:var(--ink);">—</strong>
              </div>
            </div>

          </div>{{-- /card grande derecha --}}

        </div>{{-- /obs-resumen-bottom-grid --}}
      </div>{{-- /obs-resumen-wrapper --}}
    </div>

  </div>{{-- /obs-diagnostico-grid --}}

{{-- ── Datos y lógica del panel de diagnóstico ── --}}
@push('scripts')
<script>
  window.diagnosticoData = @json($diagnosticoRegiones ?? []);

  (function() {
    'use strict';

    /* ── helpers ─────────────────────────────────── */
    const fmt = n => new Intl.NumberFormat('es-PE').format(n);
    const fmtPct = n => n.toFixed(1) + '%';
    const fmtSol = n => 'S/ ' + fmt(n);

    function el(id) {
      return document.getElementById(id);
    }

    /* ── renderer principal ─────────────────────── */
    function renderPanel(regionId) {
      const data = window.diagnosticoData;
      if (!data || data.length === 0) return;

      const record = regionId === null ?
        data.find(r => r.es_nacional) :
        data.find(r => r.id === regionId);

      if (!record) return;

      /* ── KPI 1: Población joven ── */
      const pj = record.poblacion_joven;
      const totalStr = pj.total >= 1e6 ?
        (pj.total / 1e6).toFixed(1) + 'M' :
        fmt(pj.total);
      
      if(el('diag-pob-total')) el('diag-pob-total').textContent = totalStr;
      if(el('diag-pob-pct')) el('diag-pob-pct').textContent = fmtPct(pj.porcentaje);

      /* ── KPI 2: Tasa de informalidad ── */
      if(el('diag-informalidad')) el('diag-informalidad').textContent = fmtPct(record.tasa_informalidad);

      /* ── KPI 3: Tasa de NINIs ── */
      if(el('diag-ninis')) el('diag-ninis').textContent = fmtPct(record.tasa_ninis);

      /* ── Brecha salarial ── */
      const sal = record.salarios;
      if(el('diag-sal-h')) el('diag-sal-h').textContent = fmtSol(sal.hombre);
      if(el('diag-sal-m')) el('diag-sal-m').textContent = fmtSol(sal.mujer);
      if(el('diag-brecha')) el('diag-brecha').textContent = fmtSol(sal.diferencia);

      const maxSal = Math.max(sal.hombre, sal.mujer);
      if(el('diag-bar-h')) el('diag-bar-h').style.width = ((sal.hombre / maxSal) * 100).toFixed(1) + '%';
      if(el('diag-bar-m')) el('diag-bar-m').style.width = ((sal.mujer / maxSal) * 100).toFixed(1) + '%';

      /* ── Empleo formal vs informal ── */
      const emp = record.empleo;
      const total = emp.formal + emp.informal;
      const pFormal = total > 0 ? (emp.formal / total * 100) : 0;
      const pInformal = total > 0 ? (emp.informal / total * 100) : 0;

      if(el('diag-emp-bar-formal')) el('diag-emp-bar-formal').style.width = pFormal.toFixed(1) + '%';
      if(el('diag-emp-bar-informal')) el('diag-emp-bar-informal').style.width = pInformal.toFixed(1) + '%';
      if(el('diag-emp-formal-pct')) el('diag-emp-formal-pct').textContent = pFormal.toFixed(1) + '%';
      if(el('diag-emp-informal-pct')) el('diag-emp-informal-pct').textContent = pInformal.toFixed(1) + '%';
      if(el('diag-inf-urbana')) el('diag-inf-urbana').textContent = fmtPct(emp.detalle_urbano_informal);
      if(el('diag-inf-rural')) el('diag-inf-rural').textContent = fmtPct(emp.detalle_rural_informal);
    }

    /* ── Escucha el evento del mapa ── */
    document.addEventListener('regionSelected', function(e) {
      const regionName = e.detail; // e.g. 'CAJAMARCA' o 'Todas'

      if (!regionName || regionName === 'Todas') {
        renderPanel(null); // resumen nacional
        return;
      }

      /* Normalizar: el mapa emite el nombre en MAYÚSCULAS (NOMBDEP) */
      const data = window.diagnosticoData || [];
      const match = data.find(r =>
        !r.es_nacional &&
        r.nombre.toUpperCase() === regionName.toUpperCase()
      );

      if (match) {
        renderPanel(match.id);
      }
    });

    /* ── Escucha el filtro manual ── */
    const regionSelect = el('filtro-region-diag');
    if (regionSelect) {
      regionSelect.addEventListener('change', function(e) {
        const val = e.target.value;
        if (!val || val === 'Todas') {
          renderPanel(null);
        } else {
          const data = window.diagnosticoData || [];
          const match = data.find(r => !r.es_nacional && r.nombre.toUpperCase() === val.toUpperCase());
          if (match) renderPanel(match.id);
        }
      });
    }

    /* ── Primer render al cargar: muestra resumen nacional ── */
    document.addEventListener('DOMContentLoaded', function() {
      renderPanel(null);
    });

  })();
</script>
@endpush
