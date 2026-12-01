var ModalInvocable = new bootstrap.Modal(document.getElementById("ModalInvocable"), {});
ModalInvocable.limpiar = function () {
  document.getElementById('container_modal_invocado').innerHTML = "";
}
ModalInvocable.invocar = async function (ruta) {
  return await invocarHtmlEnID_async(ruta, "container_modal_invocado");
}

document.addEventListener('DOMContentLoaded', inicializarTooltips, false);

function inicializarTooltips() {

  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
  })
  console.log("ToolTips inicializados")
}


function confirmarCerrarSesion() {
  confirmarConMensaje("Cerrar Sesión", "¿Seguro que desea finalizar su sesión?", "warning", function () {
    location.href = "/admin/cerrar_sesion"
  });
}

function handleNavItemClick(element_nav) {
  guardarEstadoMenu(element_nav)
  return;



}

function guardarEstadoMenu(element) {
  let parent = element.parentElement;

  let rol = element.getAttribute("data-rolname");
  let estado = parent.classList.contains("menu-open") ? "closed" : "open";
  let url = "/admin/actualizar_estado_menu";
  let data = {
    'rol': rol,
    'estado': estado,
    '_token': getTokenCsrf()
  };

  $.post(url, data, function (response) {

    let obj = JSON.parse(response);
    console.log(obj);
  });

}

function getTokenCsrf() {
  return document.querySelector('meta[name="csrf-token"]').getAttribute('content')
}

function guardarEstadoSidebar() {
  // setTimeOut porque AdminLTE cambia la clase del body un instante después del clic
  setTimeout(function () {
    let estado = document.body.classList.contains("sidebar-collapse") ? "closed" : "open";

    let url = "/actualizar_estado_sidebar";
    let data = {
      'estado': estado,
      '_token': getTokenCsrf()
    };

    $.post(url, data, function (response) {
      let obj = JSON.parse(response);
      console.log(obj);
    });
  }, 300);
}

function goToRoute(route) {
  location.href = route;
}


var ctrl_presionado = false;

document.addEventListener("keydown", e => {
  if (e.key === "Control") ctrl_presionado = true;
});

document.addEventListener("keyup", e => {
  if (e.key === "Control") ctrl_presionado = false;
});


function handleBuscarMenu(element) {
  if (ctrl_presionado) {
    window.open(element.value, "_blank");
    setVal("select_menu_lateral", "");
    //actualizamos el select2
    $('#select_menu_lateral').selectpicker('refresh');
  } else {
    $('.loader').show();
    location.href = element.value;
  }
}

$(document).ready(function () {
  // Escuchar cuando el mouse sale del contenedor del sidebar
  $('.main-sidebar').on('mouseleave', function () {
    // Verificar si el menú está en modo colapsado
    if ($('body').hasClass('sidebar-collapse')) {
      // Forzar el cierre del Select2
      $('#select_menu_lateral').selectpicker('close');
    }
  });

});




