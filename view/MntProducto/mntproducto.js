var tabla;

function alerta(titulo, texto, icono){
    return Swal.fire({title: titulo, text: texto, icon: icono});
}

$(document).ready(function(){
    tabla = $('#producto_data').DataTable({
        dom: 'frtip',
        ajax: {
            url: '../../controller/producto.php?op=listar&estado=' + ESTADO_INICIAL,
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

    $("#producto_form").on("submit", guardaryeditar);

    $("#filtroEstado").on("change", function(){
        tabla.ajax.url('../../controller/producto.php?op=listar&estado=' + $(this).val()).load();
    });
});

function guardaryeditar(e){
    e.preventDefault();
    $.ajax({
        url: "../../controller/producto.php?op=guardaryeditar",
        type: "POST",
        data: new FormData($("#producto_form")[0]),
        contentType: false,
        processData: false,
        dataType: "json"
    }).done(function(){
        var edito = $('#prod_id').val() !== '';
        $('#modalmantenimiento').modal('hide');
        tabla.ajax.reload(null, false);
        alerta('Registro guardado', edito ? 'El producto se actualizó correctamente.' : 'El producto se registró correctamente.', 'success');
    }).fail(function(xhr){
        var msg = xhr.responseJSON && xhr.responseJSON.message;
        alerta('Error', msg || 'No se pudo guardar el producto.', 'error');
    });
}

function editar(prod_id){
    $.post("../../controller/producto.php?op=mostrar", {prod_id: prod_id}, function(data){
        $('#prod_id').val(data.prod_id);
        $('#prod_nom').val(data.prod_nom);
        $('#mdltitulo').text('Editar Registro');
        $('#modalmantenimiento').modal('show');
    }, 'json').fail(function(xhr){
        alerta('Error', (xhr.responseJSON && xhr.responseJSON.message) || 'No se pudo cargar el producto.', 'error');
    });
}

function eliminar(prod_id){
    Swal.fire({
        title: 'Eliminar producto', text: '¿Desea eliminar este registro?', icon: 'warning',
        showCancelButton: true, confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar', reverseButtons: true
    }).then(function(r){
        if (!r.isConfirmed) return;
        $.post("../../controller/producto.php?op=eliminar", {prod_id: prod_id}, function(){
            tabla.ajax.reload(null, false);
            alerta('Eliminado', 'El registro se eliminó correctamente.', 'success');
        }, 'json').fail(function(){
            alerta('Error', 'No se pudo eliminar el producto.', 'error');
        });
    });
}

function restaurar(prod_id){
    Swal.fire({
        title: 'Restaurar producto', text: '¿Desea volver a activar este producto?', icon: 'question',
        showCancelButton: true, confirmButtonText: 'Sí, restaurar', cancelButtonText: 'Cancelar', reverseButtons: true
    }).then(function(r){
        if (!r.isConfirmed) return;
        $.post("../../controller/producto.php?op=restaurar", {prod_id: prod_id}, function(){
            tabla.ajax.reload(null, false);
            alerta('Restaurado', 'El producto vuelve a estar activo.', 'success');
        }, 'json').fail(function(xhr){
            alerta('No se pudo restaurar', (xhr.responseJSON && xhr.responseJSON.message) || 'Ocurrió un error inesperado.', 'error');
        });
    });
}

$(document).on("click", "#btnNuevo", function(){
    $("#producto_form")[0].reset();
    $('#prod_id').val('');
    $('#mdltitulo').text('Nuevo Registro');
    $('#modalmantenimiento').modal('show');
});
