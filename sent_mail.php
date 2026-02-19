<?php


error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // If using Composer

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = strip_tags(trim($_POST["phone"]));

    if (empty($name) || empty($email)) {
        http_response_code(400);
        echo "Please fill in all required fields.";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Invalid email address.";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; 
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ravirajsahu312@gmail.com'; // Your Gmail
        $mail->Password   = '...';   // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender & Recipient
        $mail->setFrom($email, $name);
        $mail->addAddress("ravirajsahu312@gmail.com");
        $mail->addReplyTo($email, $name);

        // Email Content
        $mail->isHTML(false);
        $mail->Subject = "New Test Ride Booking from";
        $mail->Body    = "Name: $name\nEmail: $email\nPhone: $phone";

        $mail->send();

        http_response_code(200);
        echo json_encode([
    "success" => true,
    "message" => "Thank you! Your booking request has been sent."
]);
exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
    "success" => false,
    "message" => $mail->ErrorInfo
]);
exit;
    }
}
?>
