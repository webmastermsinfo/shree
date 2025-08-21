<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "info@shreejilinkcorporate.com";
    $subject = "Contact Form Submission";
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $message = htmlspecialchars($_POST["message"]);

    $body = "Name: $name\nEmail: $email\nPhone: $phone\nMessage:\n$message";
    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        header("Location: ../contact.php?success=1");
    } else {
        header("Location: ../contact.php?error=1");
    }
    exit;
}
?>