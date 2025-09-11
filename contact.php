<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "bahasbookss@gmail.com"; // Your email
    $from = $_POST['email'];
    $name = $_POST['firstname'] . " " . $_POST['lastname'];
    $service = $_POST['service'];
    $message = $_POST['message'];

    $subject = "New Contact Form Submission from $name";
    $body = "Name: $name\nEmail: $from\nService: $service\n\nMessage:\n$message";
    //$headers = "From: $from";
    $headers = "From: help@bahasbooks.com\r\n";
    // Try sending
    if (mail($to, $subject, $body, $headers)) {
        // Auto-reply to user
        $replySubject = "We received your message - BahasBooks";
        $replyBody = "Hi $name,\n\nThanks for contacting us about $service. Our team will reply shortly.\n\nRegards,\nBahasBooks";
        mail($from, $replySubject, $replyBody, "From: $to");

        echo json_encode(["status" => "success", "message" => "✅ Message sent successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "❌ Failed to send message. Please try again."]);
    }
}
?>
