<div id="modalmantenimiento" class="modal fade" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" id="producto_form" autocomplete="off">
                <div class="modal-header">
                    <h4 class="modal-title" id="mdltitulo"></h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="prod_id" name="prod_id">
                    <div class="form-group">
                        <label class="form-label" for="prod_nom">Nombre <span class="tx-danger">*</span></label>
                        <input type="text" class="form-control" id="prod_nom" name="prod_nom" maxlength="150" placeholder="Ingrese Nombre" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-rounded btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
