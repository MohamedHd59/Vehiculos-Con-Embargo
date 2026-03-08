<?php
// Configuration
$destinataire = "info@vendermicocheconembargo.com"; // VOTRE EMAIL

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // IDENTIFIER QUEL FORMULAIRE A ÉTÉ SOUMIS
    // ------------------------------------------------------------
    
    // 1. FORMULAIRE "TE LLAMAMOS" (Callback)
    // Seulement: nombre, telefono, privacy
    if (isset($_POST['nombre']) && isset($_POST['telefono']) && isset($_POST['privacy']) && !isset($_POST['email'])) {
        $form_type = "callback";
        $sujet = "📞 SOLICITUD DE LLAMADA - Vender Mi Coche con Embargo";
        
        // Récupérer les données
        $nombre = htmlspecialchars(trim($_POST['nombre']));
        $telefono = htmlspecialchars(trim($_POST['telefono']));
        $privacy = "Aceptada";
        
        // Date et heure
        $fecha = date("d/m/Y H:i:s");
        
        // Construire le message
        $message = "======================================\r\n";
        $message .= "SOLICITUD DE LLAMADA - FORMULARIO RÁPIDO\r\n";
        $message .= "======================================\r\n\r\n";
        
        $message .= "📋 INFORMACIÓN DEL CLIENTE:\r\n";
        $message .= "----------------------------\r\n";
        $message .= "Nombre: $nombre\r\n";
        $message .= "Teléfono: $telefono\r\n";
        $message .= "Política privacidad: $privacy\r\n\r\n";
        
        $message .= "📞 TIPO DE SOLICITUD:\r\n";
        $message .= "----------------------\r\n";
        $message .= "El cliente solicita que le llamen para una estimación\r\n";
        $message .= "personalizada de su vehículo.\r\n\r\n";
        
        $message .= "📅 Fecha y hora: $fecha\r\n";
        $message .= "📍 IP del cliente: " . $_SERVER['REMOTE_ADDR'] . "\r\n";
        $message .= "🌐 User Agent: " . $_SERVER['HTTP_USER_AGENT'] . "\r\n\r\n";
        
        $message .= "======================================\r\n";
        $message .= "Formulario: '¿Te llamamos?'\r\n";
        $message .= "======================================\r\n";
        
        // Redirection pour AJAX (géré par JavaScript)
        // Le JavaScript va gérer l'affichage des messages
        
    } 
    // 2. FORMULAIRE DE CONTACTO COMPLET
    // Avec: nombre, email, telefono, asunto, mensaje
    else if (isset($_POST['nombre']) && isset($_POST['email']) && isset($_POST['telefono']) && isset($_POST['mensaje'])) {
        $form_type = "contacto";
        $sujet = "📧 NUEVO MENSAJE DE CONTACTO - Vender Mi Coche con Embargo";
        
        // Récupérer les données
        $nombre = htmlspecialchars(trim($_POST['nombre']));
        $email = htmlspecialchars(trim($_POST['email']));
        $telefono = htmlspecialchars(trim($_POST['telefono']));
        $asunto = isset($_POST['asunto']) ? htmlspecialchars(trim($_POST['asunto'])) : 'Sin asunto';
        $mensaje = htmlspecialchars(trim($_POST['mensaje']));
        
        // Date et heure
        $fecha = date("d/m/Y H:i:s");
        
        // Construire le message
        $message = "======================================\r\n";
        $message .= "NUEVO MENSAJE DE CONTACTO - FORMULARIO WEB\r\n";
        $message .= "======================================\r\n\r\n";
        
        $message .= "📋 INFORMACIÓN DEL CONTACTO:\r\n";
        $message .= "----------------------------\r\n";
        $message .= "Nombre: $nombre\r\n";
        $message .= "Email: $email\r\n";
        $message .= "Teléfono: $telefono\r\n";
        $message .= "Asunto: $asunto\r\n\r\n";
        
        $message .= "📝 MENSAJE:\r\n";
        $message .= "-----------\r\n";
        $message .= wordwrap($mensaje, 70) . "\r\n\r\n";
        
        $message .= "📅 Fecha y hora: $fecha\r\n";
        $message .= "📍 IP del cliente: " . $_SERVER['REMOTE_ADDR'] . "\r\n";
        $message .= "🌐 User Agent: " . $_SERVER['HTTP_USER_AGENT'] . "\r\n\r\n";
        
        $message .= "======================================\r\n";
        $message .= "Formulario: Contacto principal\r\n";
        $message .= "======================================\r\n";
        
    } else {
        // Formulaire non reconnu
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Formulario no reconocido']);
            exit();
        } else {
            header("Location: index.html?error=invalid_form#contacto");
            exit();
        }
    }
    
    // ENVOYER L'EMAIL
    // ------------------------------------------------------------
    $headers = "From: Vehiculos de Embargo <no-reply@vendermicocheconembargo.com>\r\n";
    
    // Ajouter Reply-To seulement si on a l'email
    if ($form_type == "contacto" && !empty($email)) {
        $headers .= "Reply-To: $email\r\n";
    } else {
        $headers .= "Reply-To: no-reply@vendermicocheconembargo.com\r\n";
    }
    
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    
    // Essayer d'envoyer l'email
    $email_sent = mail($destinataire, $sujet, $message, $headers);
    
    // GÉRER LA RÉPONSE
    // ------------------------------------------------------------
    if ($email_sent) {
        // Succès
        if ($form_type == "callback") {
            // Réponse AJAX pour le formulaire callback
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true, 
                'message' => '✔ Tu envío se ha realizado con éxito. Te contactaremos pronto.'
            ]);
            exit();
        } else {
            // Redirection normale pour le formulaire contact
            header("Location: index.html?success=2#contacto");
            exit();
        }
    } else {
        // Échec
        if ($form_type == "callback") {
            // Réponse AJAX pour le formulaire callback
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false, 
                'message' => '❌ Error al enviar. Por favor, llama al 672 31 31 90'
            ]);
            exit();
        } else {
            // Redirection normale pour le formulaire contact
            header("Location: index.html?error=2#contacto");
            exit();
        }
    }
    
} else {
    // Si accès direct au fichier
    header("Location: index.html");
    exit();
}
?>