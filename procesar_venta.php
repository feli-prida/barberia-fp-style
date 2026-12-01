<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cliente  = trim($_POST['cliente'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $servicio = trim($_POST['servicio'] ?? '');
    $precio   = (float) ($_POST['precio'] ?? 0);
    $dia      = trim($_POST['dia'] ?? '');
    $hora     = trim($_POST['hora'] ?? '');

    if ($cliente === '' || $telefono === '' || $servicio === '' || $dia === '' || $hora === '') {
        echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><title>Faltan datos | F.P STYLE</title><link rel='stylesheet' href='style.css'></head><body>";
        echo "<header><span class='badge-marca'>EST. BARBERÍA</span><h1>F.P STYLE</h1><p>Completá todos los campos</p></header>";
        echo "<main class='contenedor'><div class='resumen-reserva'><p>Elegí día, horario y completá tus datos.</p></div>";
        echo "<a href='reserva.html' class='btn-agregar' style='text-decoration:none; display:inline-block;'>Volver</a></main></body></html>";
        exit;
    }

    $archivo = __DIR__ . '/turnos.json';
    $turnos = [];

    if (file_exists($archivo)) {
        $data = json_decode(file_get_contents($archivo), true);
        if (is_array($data)) {
            $turnos = $data;
        }
    }

    foreach ($turnos as $t) {
        if ($t['dia'] === $dia && $t['hora'] === $hora) {
            echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><title>Horario ocupado | F.P STYLE</title><link rel='stylesheet' href='style.css'></head><body>";
            echo "<header><span class='badge-marca'>EST. BARBERÍA</span><h1>F.P STYLE</h1><p>Ese horario ya está ocupado</p></header>";
            echo "<main class='contenedor'><div class='resumen-reserva'><p>El <strong>$dia</strong> a las <strong>$hora</strong> ya está reservado.</p></div>";
            echo "<a href='reserva.html' class='btn-agregar' style='text-decoration:none; display:inline-block;'>Elegir otro horario</a></main></body></html>";
            exit;
        }
    }

    $turnos[] = [
        'cliente'  => $cliente,
        'telefono' => $telefono,
        'servicio' => $servicio,
        'precio'   => $precio,
        'dia'      => $dia,
        'hora'     => $hora
    ];

    file_put_contents($archivo, json_encode($turnos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    $clienteSafe  = htmlspecialchars($cliente, ENT_QUOTES, 'UTF-8');
    $telefonoSafe = htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8');
    $servicioSafe = htmlspecialchars($servicio, ENT_QUOTES, 'UTF-8');
    $diaSafe      = htmlspecialchars($dia, ENT_QUOTES, 'UTF-8');
    $horaSafe     = htmlspecialchars($hora, ENT_QUOTES, 'UTF-8');

    echo "<!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Turno Confirmado | F.P STYLE</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <header>
            <span class='badge-marca'>EST. BARBERÍA</span>
            <h1>F.P STYLE</h1>
            <p>¡Turno confirmado!</p>
        </header>
        <main class='contenedor'>
            <div class='resumen-reserva'>
                <h3>Comprobante de Reserva</h3>
                <p><strong>Cliente:</strong> $clienteSafe</p>
                <p><strong>Teléfono:</strong> $telefonoSafe</p>
                <p><strong>Servicio:</strong> $servicioSafe</p>
                <p><strong>Día y Hora:</strong> $diaSafe a las $horaSafe hs</p>
                <p><strong>Total:</strong> $" . number_format($precio, 0, ',', '.') . "</p>
            </div>
            <a href='index.html' class='btn-agregar' style='text-decoration:none; display:inline-block;'>Volver al inicio</a>
        </main>
    </body>
    </html>";
} else {
    header('Location: index.html');
    exit;
}
?>