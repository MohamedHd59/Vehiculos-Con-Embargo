<?php
// send_email_simple.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "info@vendermicocheconembargo.com";
    $subject = "Nueva solicitud de evaluación";
    
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $modelo = $_POST['modelo_vehiculo'];
    $email = $_POST['email'];
    
    $message = "Nombre: $nombre\n";
    $message .= "Teléfono: $telefono\n";
    $message .= "Modelo: $modelo\n";
    $message .= "Email: $email\n\n";
    $message .= "Fecha: " . date('d/m/Y H:i:s');
    
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    
    if (mail($to, $subject, $message, $headers)) {
        echo '<div class="alert alert-success">¡Gracias! Te contactaremos pronto.</div>';
        // Rediriger après 3 secondes
        header("refresh:3;url=index.html");
    } else {
        echo '<div class="alert alert-danger">Error al enviar el formulario.</div>';
    }
}
?>