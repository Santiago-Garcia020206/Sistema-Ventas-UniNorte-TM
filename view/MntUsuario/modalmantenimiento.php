<div id="modalmantenimiento" class="modal fade" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" id="usuario_form" autocomplete="off">
                <div class="modal-header">
                    <h4 class="modal-title" id="mdltitulo"></h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="usu_id" name="usu_id">

                    <div class="form-group">
                        <label class="form-label" for="usu_nom">Nombre <span class="tx-danger">*</span></label>
                        <input type="text" class="form-control" id="usu_nom" name="usu_nom" maxlength="150" placeholder="Ingrese Nombre" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="usu_sesion">Usuario (Sesión) <span class="tx-danger">*</span></label>
                        <input type="text" class="form-control" id="usu_sesion" name="usu_sesion" maxlength="150" placeholder="Ingrese Usuario" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="usu_clave" id="lblclave">Contraseña <span class="tx-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="usu_clave" name="usu_clave" autocomplete="new-password" placeholder="Ingrese Contraseña">
                            <span class="input-group-btn">
                                <button type="button" class="btn btn-default" id="btnVerClave" title="Mostrar/ocultar"><i class="fa fa-eye"></i></button>
                            </span>
                        </div>
                        <small class="form-text text-muted" id="ayudaclave">Mínimo 6 caracteres.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-rounded btn-primary" id="btnGuardar">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
