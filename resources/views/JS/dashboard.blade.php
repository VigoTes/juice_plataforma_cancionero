<script>
  function dibujarPieReusable(canvas_id, data_pie) {

    verificarExistenciaElementoYTirarError(canvas_id);
    let pie_context = $('#' + canvas_id).get(0).getContext('2d')

    new Chart(pie_context, {
      type: "pie",
      data: {
        labels: data_pie.labels,
        datasets: [{
          backgroundColor: data_pie.colores,
          data: data_pie.valores
        }]
      },
      options: {
        title: {
          display: false,
        },

      }
    });
  }


  const OptionsHorizontalBarChart = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      labels: {
        render: 'value', // muestra el valor
        fontColor: '#000',
        position: 'outside'
      }
    },
    scales: {
      xAxes: [{
        display: true,
        ticks: {
          beginAtZero: true
        }
      }]
    }
  }

  function dibujarGraficoBarrasHorizontales(canvas_id, bar_data, title, labels_fieldname, values_fieldname, bg_color = '#d1d1d1') {
    const context = $('#' + canvas_id).get(0).getContext('2d')

    const labels = bar_data[labels_fieldname];
    const valores = bar_data[values_fieldname];

    var myBarChart = new Chart(context, {
      type: 'horizontalBar',
      data: {
        labels: labels,
        datasets: [{
          label: title,
          data: valores,
          backgroundColor: bg_color
        }]
      },
      options: OptionsHorizontalBarChart
    });
  }

  function filtrarSoloMayoresCero(lista, nombre_campo) {
    return lista.filter(e => e[nombre_campo] > 0);
  }




  const SpanishConfigDatatable = {
    "decimal": "",
    "emptyTable": "No hay información",
    "info": "Mostrando _START_ a _END_ de _TOTAL_ Registros",
    "infoEmpty": "Mostrando 0 to 0 of 0 Registros",
    "infoFiltered": "(Filtrado de _MAX_ total registros)",
    "infoPostFix": "",
    "thousands": ",",
    "lengthMenu": "Mostrar _MENU_ Registros",
    "loadingRecords": "Cargando...",
    "processing": "Procesando...",
    "search": "Buscar:",
    "zeroRecords": "Sin resultados encontrados",
    "paginate": {
      "first": "Primero",
      "last": "Ultimo",
      "next": "Siguiente",
      "previous": "Anterior"
    }
  }
</script>
