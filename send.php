<?php

// Gavėjo adresas (tavo paštas)
$to = "info@lukizmedia.lt";

// Tema
$subject = "Nauja žinutė iš kontaktų formos";

// Surenkame duomenis
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

// Laiško turinys
$body = "Vardas: $name\n";
$body .= "El. paštas: $email\n\n";
$body .= "Žinutė:\n$message\n";

// Headeriai
$headers = "From: noreply@lukizmedia.lt\r\n";
$headers .= "Reply-To: $email\r\n";

// Siunčiam
mail($to, $subject, $body, $headers);

// Po siuntimo meta į success puslapį
header("Location: success.html");
exit;

?>