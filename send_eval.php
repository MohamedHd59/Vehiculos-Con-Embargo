<?php
// Configuration
$destinataire = "info@vendermicocheconembargo.com"; // REMPLACE PAR TON EMAIL
$sujet = "Nouvelle évaluation de véhicule";

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $nombre = htmlspecialchars($_POST['nombre']);
    $email = htmlspecialchars($_POST['email']);
    $telefono = htmlspecialchars($_POST['telefono']);
    $ciudad = htmlspecialchars($_POST['ciudad']);
    $marca = htmlspecialchars($_POST['marca']);
    $modelo = htmlspecialchars($_POST['modelo']);
    $kilometros = htmlspecialchars($_POST['kilometros']);
    $anio = htmlspecialchars($_POST['anio']);
    $estado = htmlspecialchars($_POST['estado']);
    
    // Date et heure
    $fecha = date("d/m/Y H:i:s");
    
    // Construire le message
    $message = "
    ======================================
    NUEVA EVALUACIÓN DE VEHÍCULO
    ======================================
    
    📋 INFORMACIÓN DEL CLIENTE:
    --------------------------
    Nombre: $nombre
    Email: $email
    Teléfono: $telefono
    Ciudad: $ciudad
    
    🚗 INFORMACIÓN DEL VEHÍCULO:
    ----------------------------
    Marca: $marca
    Modelo: $modelo
    Kilómetros: $kilometros km
    Año: $anio
    Estado: $estado
    
    📅 Fecha y hora: $fecha
    📍 IP del cliente: " . $_SERVER['REMOTE_ADDR'] . "
    
    ======================================
    Este mensaje fue enviado desde el formulario de evaluación en línea.
    ";
    
    // Entêtes de l'email
    $headers = "From: Vehiculos de Embargo <no-reply@vehiculosdeembargo.com>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Envoyer l'email
    if (mail($destinataire, $sujet, $message, $headers)) {
        // Redirection vers une page de confirmation
        header("Location: index.html?success=1#inicio");
        exit();
    } else {
        // En cas d'erreur
        header("Location: index.html?error=1#inicio");
        exit();
    }
} else {
    // Si accès direct au fichier
    header("Location: index.html");
    exit();
}
?>