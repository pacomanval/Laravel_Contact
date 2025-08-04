<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Formulario de Contacto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Contacto</h2>
    <form id="formularioContacto">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Correo Electrónico</label>
            <input type="email" class="form-control" id="email" name="email">
        </div>
        <div class="mb-3">
            <label for="mensaje" class="form-label">Mensaje</label>
            <textarea class="form-control" id="mensaje" name="mensaje" rows="4"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enviar</button>
        <div id="alerta" class="mt-3"></div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    });

    $('#formularioContacto').submit(function (e) {
        e.preventDefault();
        let nombre = $('#nombre').val().trim();
        let email = $('#email').val().trim();
        let mensaje = $('#mensaje').val().trim();

        if (!nombre || !email || !mensaje) {
            $('#alerta').html('<div class="alert alert-warning">Todos los campos son obligatorios.</div>');
            return;
        }

        $.ajax({
            url: '/guardar_mensaje',
            method: 'POST',
            data: { nombre, email, mensaje },
            success: function (response) {
                $('#alerta').html('<div class="alert alert-success">Mensaje guardado con éxito.</div>');
                $('#formularioContacto')[0].reset();
            },
            error: function () {
                $('#alerta').html('<div class="alert alert-danger">Ocurrió un error al guardar el mensaje.</div>');
            }
        });
    });
</script>
</body>
</html>
