<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container">
        <h2>Mensajes recibidos</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Mensaje</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $mensajes = [];
                    if (\Illuminate\Support\Facades\Storage::exists('mensajes.json')) {
                        $mensajes = json_decode(\Illuminate\Support\Facades\Storage::get('mensajes.json'), true);
                    }
                @endphp
                @foreach ($mensajes as $msg)
                <tr>
                    <td>{{ $msg['nombre'] }}</td>
                    <td>{{ $msg['email'] }}</td>
                    <td>{{ $msg['mensaje'] }}</td>
                    <td>{{ $msg['fecha'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
