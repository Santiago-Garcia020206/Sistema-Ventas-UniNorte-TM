var tabla;

function alerta(titulo, texto, icono){
    return Swal.fire({title: titulo, text: texto, icon: icono});
}

$(document).ready(function(){
    tabla = $('#usuario_data').DataTable({
        dom: 'frtip',   // 'f' = cuadro de búsqueda: filtra mientras se escribe (nombre o sesión)
        ajax: {
            url: '../../controller/usuario.php?op=listar',
            type: 'get',
            dataType: 'json',
            error: function(xhr){
                if (xhr.status === 401) { window.location = '../login/'; return; }
                console.log(xhr.responseText);
            }
        },
        destroy: true,
        responsive: true,
        info: true,
        pageLength: 10,
        order: [[0, 'asc']],
        columnDefs: [{ orderable: false, targets: [5, 6] }],
        language: {
            sProcessing: "Procesando...", sLengthMenu: "Mostrar _MENU_ registros",
            sZeroRecords: "No se encontraron resultados", sEmptyTable: "Ningún dato disponible en esta tabla",
            sInfo: "Mostrando un total de _TOTAL_ registros", sInfoEmpty: "Mostrando un total de 0 registros",
            sInfoFiltered: "(filtrado de un total de _MAX_ registros)", sSearch: "Buscar:",
            sLoadingRecords: "Cargando...",
            oPaginate: { sFirst: "Primero", sLast: "Último", sNext: "Siguiente", sPrevious: "Anterior" }
        }
    });
    $('#usuario_data_filter input').attr('placeholder', 'Ingrese nombre o sesión...');

    $("#usuario_form").on("submit", guardaryeditar);
});

function guardaryeditar(e){
    e.preventDefault();
    var nuevo = $('#usu_id').val() === '';
    var nom = $.trim($('#usu_nom').val()), ses = $.trim($('#usu_sesion').val()), cla = $('#usu_clave').val();

    // Validaciones en el cliente (el servidor las repite)
    if (nom === '' || ses === '' || (nuevo && cla === '')) {
        alerta('Campos incompletos', 'Complete todos los campos obligatorios.', 'warning'); return;
    }
    if (cla !== '' && cla.length < 6) {
        alerta('Contraseña corta', 'La contraseña debe tener al menos 6 caracteres.', 'warning'); return;
    }

    $.ajax({
        url: "../../controller/usuario.php?op=guardaryeditar",
        type: "POST",
        data: new FormData($("#usuario_form")[0]),
        contentType: false,
        processData: false,
        dataType: "json"
    }).done(function(){
        $('#modalmantenimiento').modal('hide');
        tabla.ajax.reload(null, false);
        alerta('Registro guardado', nuevo ? 'El usuario se registró correctamente.' : 'El usuario se actualizó correctamente.', 'success');
    }).fail(function(xhr){
        var msg = xhr.responseJSON && xhr.responseJSON.message;
        alerta('No se pudo guardar', msg || 'Ocurrió un error inesperado.', 'error');
    });
}

function prepararModal(titulo, esNuevo){
    $('#mdltitulo').text(titulo);
    $('#usu_clave').val('').attr('type', 'password').prop('required', false);
    $('#btnVerClave i').attr('class', 'fa fa-eye');
    if (esNuevo) {
        $('#lblclave').html('Contraseña <span class="tx-danger">*</span>');
        $('#usu_clave').attr('placeholder', 'Ingrese Contraseña');
        $('#ayudaclave').text('Mínimo 6 caracteres.');
    } else {
        $('#lblclave').text('Nueva Contraseña');
        $('#usu_clave').attr('placeholder', 'Deje en blanco si no desea cambiar');
        $('#ayudaclave').text('Deje en blanco para mantener la contraseña actual.');
    }
}

function editar(usu_id){
    $.post("../../controller/usuario.php?op=mostrar", {usu_id: usu_id}, function(data){
        $("#usuario_form")[0].reset();
        $('#usu_id').val(data.usu_id);
        $('#usu_nom').val(data.usu_nom);
        $('#usu_sesion').val(data.usu_sesion);
        prepararModal('Editar Usuario', false);
        $('#modalmantenimiento').modal('show');
    }, 'json').fail(function(xhr){
        alerta('Error', (xhr.responseJSON && xhr.responseJSON.message) || 'No se pudo cargar el usuario.', 'error');
    });
}

function eliminar(usu_id){
    Swal.fire({
        title: 'Eliminar usuario', text: '¿Desea eliminar este usuario?', icon: 'warning',
        showCancelButton: true, confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar', reverseButtons: true
    }).then(function(r){
        if (!r.isConfirmed) return;
        $.post("../../controller/usuario.php?op=eliminar", {usu_id: usu_id}, function(){
            tabla.ajax.reload(null, false);
            alerta('Eliminado', 'El usuario se eliminó correctamente.', 'success');
        }, 'json').fail(function(xhr){
            alerta('No se pudo eliminar', (xhr.responseJSON && xhr.responseJSON.message) || 'Ocurrió un error inesperado.', 'error');
        });
    });
}

$(document).on("click", "#btnNuevo", function(){
    $("#usuario_form")[0].reset();
    $('#usu_id').val('');
    prepararModal('Nuevo Registro', true);
    $('#modalmantenimiento').modal('show');
});

$(document).on("click", "#btnVerClave", function(){
    var i = $('#usu_clave'), mostrar = i.attr('type') === 'password';
    i.attr('type', mostrar ? 'text' : 'password');
    $(this).find('i').attr('class', mostrar ? 'fa fa-eye-slash' : 'fa fa-eye');
});
