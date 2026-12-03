<?php
declare(strict_types=1);

interface CanalAlerta
{
    public function enviar(string $destinatario, string $mensaje): string;
}

class correoElectronico implements CanalAlerta
{
    public function enviar(string $destinatario, string $mensaje): string
    {
        return "Correo enviado a $destinatario con el mensaje: $mensaje";
    }
}

class Sms implements CanalAlerta
{
    public function enviar(string $destinatario, string $mensaje): string
    {
        return "Enviando SMS a {$destinatario}: {$mensaje}";
    }
}

class Whatsapp implements CanalAlerta
{
    public function enviar(string $destinatario, string $mensaje): string
    {
        return "Enviando WhatsApp a {$destinatario}: {$mensaje}";
    }
}

function procesarAlerta(
    string $tipo,
    CanalAlerta $canal,
    string $destinatario,
    string $mensaje
): void {
    $resultado = $canal->enviar($destinatario, $mensaje);
    echo '<article class="alerta-card">';
    echo '<div class="alerta-icono" aria-hidden="true">&#10003;</div>';
    echo '<div><h2>' . htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8') . '</h2>';
    echo '<p>' . htmlspecialchars($resultado, ENT_QUOTES, 'UTF-8') . '</p></div>';
    echo '</article>';
}

$email = new correoElectronico();
$sms = new Sms();
$whatsapp = new Whatsapp();


  <section class="alertas" aria-label="Resultados de alertas">

procesarAlerta('Correo electrónico', $email, 'john@example.com', '¡Hola, John! Este es un mensaje de prueba.');
procesarAlerta('SMS', $sms, '1234567890', '¡Hola! Este es un mensaje de prueba.');
procesarAlerta('WhatsApp', $whatsapp, '9876543210', '¡Hola! Este es un mensaje de prueba.');
            ?>
   