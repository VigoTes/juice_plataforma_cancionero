

const LOADER = {
  show: function (msj = null) {
    this.setMessage(msj);
    $('.loader').show();
  },
  hide: function (msj = null) {
    this.setMessage(msj);
    $('.loader').hide();
  },
  showSlow: function (msj = null) {
    this.setMessage(msj);
    $('.loader').fadeIn('slow');
  },
  hideSlow: function (msj = null) {
    this.setMessage(msj);
    $('.loader').fadeOut('slow');
  },
  showFast: function (msj = null) {
    this.setMessage(msj);
    $('.loader').fadeIn('fast');
  },
  hideFast: function (msj = null) {
    this.setMessage(msj);
    $('.loader').fadeOut('fast');
  },
  setMessage: function (msj) {
    document.getElementById('loader_mensaje').innerHTML = msj;
  }

};

