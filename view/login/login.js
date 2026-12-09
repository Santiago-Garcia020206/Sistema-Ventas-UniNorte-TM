$("#login_form").on("submit", function(e){
    e.preventDefault();
    $.post("../../controller/login.php?op=login", $(this).serialize(), function(){
        window.location = "../home/";
    }, "json").fail(function(xhr){
        var msg = (xhr.responseJSON && xhr.responseJSON.message) || "No se pudo iniciar sesión.";
        Swal.fire({title: "Acceso denegado", text: msg, icon: "error"});
    });
});

$("#btnVerClave").on("click", function(){
    var i = $("#usu_clave"), mostrar = i.attr("type") === "password";
    i.attr("type", mostrar ? "text" : "password");
    $(this).find("i").attr("class", mostrar ? "fa fa-eye-slash" : "fa fa-eye");
});

$("#lnkPrimerUsuario").on("click", function(e){
    e.preventDefault();
    $("#modalprimero").modal("show");
});

$("#primero_form").on("submit", function(e){
    e.preventDefault();
    $.post("../../controller/login.php?op=primer_usuario", $(this).serialize(), function(){
        Swal.fire({title: "Usuario creado", text: "Ya puede iniciar sesión.", icon: "success"})
            .then(function(){ window.location.reload(); });
    }, "json").fail(function(xhr){
        Swal.fire({title: "Error", text: (xhr.responseJSON && xhr.responseJSON.message) || "No se pudo crear el usuario.", icon: "error"});
    });
});
