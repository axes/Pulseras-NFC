$(function () {
  const tabla = $('#tablaFichas');
  if (tabla.length) {
    tabla.DataTable({
      pageLength: 10,
      lengthChange: false,
      ordering: true,
      language: {
        url: "https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json"
      }
    });
  }
});


$(function () {
  const visitas = $('#tablaVisitas');
  if (visitas.length) {
    visitas.DataTable({
      pageLength: 10,
      lengthChange: false,
      ordering: true,
      order: [[2, 'desc']],
      language: {
        url: "https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json"
      }
    });
  }
});