<?php
session_start();
header("Location: receipt.php");

$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "asiabv";

$conn = new mysqli($host, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST')  {
    $Name = $_POST['name'];
    $Email = $_POST['email'];
    $phone = $_POST['phone'];
    $service = $_POST['service'];
    $passengers = $_POST['passengers'];
    $date = $_POST['date'];
    $payment_method = $_POST['payment_method']; // Changed from $payment

    // Calculate amount based on service
    $amount = 170.00; // Default for Airport Concierge
    if ($service == 'premium-van') {
        $amount = 280.00;
    } elseif ($service == 'family-van') {
        $amount = 350.00;
    } elseif ($service == 'group') {
        $amount = 180.00;
    }

    $sql = "SELECT id, user_name, user_email, user_number, user_service_type, passenger_number, booking_date, user_payment FROM asia_bv";
        VALUES ("?, ?, ?, ?, ?, ?, ?");
        
    $stmt = $conn->prepare($sql); 

    if ($stmt) {
        $stmt->bind_param("ssssisd", $Name, $Email, $phone, $service, $passengers, $date, $amount);

        if ($stmt->execute()) {
            // Store receipt in session
            $_SESSION['receipt'] = [
                'name' => $Name,
                'email' => $Email,
                'number' => $phone,
                'service type' => $service,
                'passenger number' => $passengers,
                'booking date' => $date,
                'amount' => 'RM ' . number_format($amount, 2)
            ];
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
            
            header("Location: receipt.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>