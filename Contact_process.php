<?php
include "connection.php";

$name = $_POST["name"];
$email = $_POST["email"];
$subject = $_POST["subject"];
$message = $_POST["message"];

// Simple validation
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    header("Location: contact.php?error=1");
    exit();
}

$sql = "INSERT INTO contact_us (name, email, subject, message)
        VALUES ('$name', '$email', '$subject', '$message')";

if ($conn->query($sql) === TRUE) {
    header("Location: contact.php?success=1");
} else {
    header("Location: contact.php?error=1");
}

$conn->close();
exit();
?>
