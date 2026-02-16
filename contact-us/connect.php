<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contact_form_db"; // The database you created

// Load Composer's autoloader for PHPMailer

// require '/vendor/autoload.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $conn->real_escape_string($_POST['your-name']);
    $phone = $conn->real_escape_string($_POST['your-phone']);
    $email = $conn->real_escape_string($_POST['your-email']);
    $message = $conn->real_escape_string($_POST['your-message']);

    // Validate required fields
    if (empty($name) || empty($email) || empty($message)) {
        echo "All required fields must be filled out.";
        exit;
    }

    // Prepare and execute SQL query
    $sql = "INSERT INTO form_submissions (name, phone, email, message) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $phone, $email, $message);

    if ($stmt->execute()) {
        // Insert successful, now send an email notification using PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->SMTPDebug = 0;                      // Enable verbose debug output
            $mail->isSMTP();                                            // Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                     // Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
            $mail->Username   = 'info@pinkline-kenyaltd.co.ke';    // SMTP username
            $mail->Password   = 'NQ+fH&_7l.rm';                 // SMTP password
            $mail->SMTPSecure = 'ssl';                                 // Enable implicit TLS encryption
            $mail->Port       = 465;                                   // TCP port to connect to
        
            // Recipients
            $mail->setFrom('info@pinkline-kenyaltd.co.ke', ' info@pinkline-kenyaltd.co.ke');
            $mail->addAddress('info@pinkline-kenyaltd.co.ke');     // Add a recipient
            $mail->addReplyTo($email, $name);
            $mail->addCC('vinnykututa@gmail.com');
            $mail->addCC('alexkututa@gmail.com');

            // Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = "New Message from Contact Form";
            $mail->Body    = "NAME: $name<br>EMAIL: $email<br>PHONE: $phone<br>MESSAGE: $message";
            $mail->AltBody = "NAME: $name\nEMAIL: $email\nPHONE: $phone\nMESSAGE: $message";

            $mail->send();
            echo "Message sent successfully!";
        } catch (Exception $e) {
            echo "Error sending email: " . $mail->ErrorInfo;
        }
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>


<style>

