<?php
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name        = trim($_POST['name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $phone            = trim($_POST['phone'] ?? '');
    $reservation_date = trim($_POST['date'] ?? '');
    $guests           = intval($_POST['guests'] ?? 0);
    $preferred_meal   = trim($_POST['meal'] ?? '');
    $special_requests = trim($_POST['requests'] ?? '');

    if (empty($full_name) || empty($email) || empty($phone) || empty($reservation_date) || $guests < 1) {
        die("Please fill in all required fields. <a href='../html/index.html#reservation'>Go back</a>");
    }

    $stmt = $conn->prepare(
        "INSERT INTO reservations (full_name, email, phone, reservation_date, guests, preferred_meal, special_requests) 
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssiss", $full_name, $email, $phone, $reservation_date, $guests, $preferred_meal, $special_requests);

    if ($stmt->execute()) {
        $safe_name = htmlspecialchars($full_name);
        $safe_date = htmlspecialchars($reservation_date);
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Reservation Confirmed | Mama Njeri's Kitchen</title>
            <link rel='stylesheet' href='../css/style.css'>
        </head>
        <body style='display:grid; place-items:center; min-height:100vh; padding:20px;'>
            <div class='info-panel' style='max-width:520px; text-align:center;'>
                <p class='eyebrow' style='color:var(--green-light);'>Asante Sana!</p>
                <h2>Reservation Received</h2>
                <p>Thank you, <strong>{$safe_name}</strong>. Your table for <strong>{$guests}</strong> on <strong>{$safe_date}</strong> has been recorded.</p>
                <a class='button' href='../html/index.html'>Return to Website</a>
            </div>
        </body>
        </html>";
    } else {
        echo "Error saving reservation: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../html/index.html");
    exit();
}
?>