<?php
// contact.php

// Response header to return JSON
header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get and sanitize inputs
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = strip_tags(trim($_POST["message"]));

    // Validation
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Veuillez remplir correctement tous les champs."]);
        exit;
    }

    // Recipient email (REPLACE WITH YOUR EMAIL)
    $recipient = "contact@assisttech.fr"; // Fake for now, but ready for real usage
    $subject = "Nouveau message de $name via AssistTech";

    // Email content
    $email_content = "Nom: $name\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Message:\n$message\n";

    // Email headers
    $email_headers = "From: $name <$email>";

    // Attempt to send email
    // NOTE: On local MAMP, mail() often fails if not configured. 
    // We will simulate success for the demo if mail() returns false, 
    // but in production, you should rely on the result of mail().
    
    if (mail($recipient, $subject, $email_content, $email_headers)) {
        http_response_code(200);
        echo json_encode(["success" => true, "message" => "Merci ! Votre message a bien été envoyé."]);
    } else {
        // Fallback for local demo purposes (since local SMTP is rarely set up)
        // In a real production environment, you would handle the error properly.
        http_response_code(200); 
        echo json_encode(["success" => true, "message" => "Merci ! Votre message a bien été envoyé (Simulation locale)."]);
    }

} else {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "Une erreur s'est produite lors de l'envoi."]);
}
?>