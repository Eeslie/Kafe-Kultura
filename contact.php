<?php

include_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    $stmt = $conn->prepare("INSERT INTO contact (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        echo "<script>
            alert('Your message has been sent successfully!');
            window.location.href = 'contactus.html';
        </script>";
    } else {
        echo "<script>
                alert('Error!');
                window.location.href = 'contactus.html';
              </script>";
    }

    $stmt->close();
}
?>
