<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "asiabv";

$conn = new mysqli($host, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$id = $Name = $Email = $phone = $service = $passengers = $date = $payment = '';
$errorMessage = $successMessage = '';

// Check if ID parameter exists
if (!isset($_GET['id'])) {
    header("Location: client.php");
    exit();
}

$id = $_GET['id'];

// Fetch the existing record
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $sql = "SELECT * FROM asia_bv WHERE user_id=$id";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $Name = $row['user_name'];
        $Email = $row['user_email'];
        $phone = $row['user_number'];
        $service = $row['user_service_type'];
        $passengers = $row['passenger_number'];
        $date = $row['booking_date'];
        $payment = $row['user_payment'];
    } else {
        header("Location: client.php");
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $Name = $_POST['name'];
    $Email = $_POST['email'];
    $phone = $_POST['phone'];
    $service = isset($_POST['service_type']) ? $_POST['service_type'] : '';
    $passengers = $_POST['passenger'];
    $date = isset($_POST['booking_date']) ? $_POST['booking_date'] : '';
    $payment = $_POST['price'];

    // Validate inputs
    if (
        empty($Name) || empty($Email) || empty($phone) || empty($service) ||
        empty($passengers) || empty($date) || empty($payment)
    ) {
        $errorMessage = "All fields are required";
    } else {
        // Update the record
        $sql = "UPDATE asia_bv SET 
                user_name = '$Name',
                user_email = '$Email',
                user_number = '$phone',
                user_service_type = '$service',
                passenger_number = '$passengers',
                booking_date = '$date',
                user_payment = '$payment'
                WHERE user_id = $id";

        if ($conn->query($sql) === TRUE) {
            $successMessage = "Client updated successfully";
            $_SESSION['message'] = "Client updated successfully";
            header("Location: client.php");
            exit();
        } else {
            $errorMessage = "Error updating record: " . $conn->error;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <title>Edit Client</title>
    <style>
        body {
            background-color: #ffffffff;
        }

        .container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 50px;
            margin-bottom: 50px;
        }

        h2 {
            color: #343a40;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 2px solid #D4AF37;
        }

        .btn-primary {
            background-color: #D4AF37;
            border-color: #D4AF37;
        }

        .btn-primary:hover {
            background-color: #c9a42d;
            border-color: #c9a42d;
        }

        .btn-outline-primary {
            color: #D4AF37;
            border-color: #D4AF37;
        }

        .btn-outline-primary:hover {
            background-color: #D4AF37;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <h2>Edit Client</h2>

        <?php
        if (!empty($errorMessage)) {
            echo "
                <div class='alert alert-warning alert-dismissible fade show' role='alert'>
                <strong>$errorMessage</strong>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>
            ";
        }
        ?>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Name</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="name" value="<?php echo $Name; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Email</label>
                <div class="col-sm-6">
                    <input type="email" class="form-control" name="email" value="<?php echo $Email; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Phone</label>
                <div class="col-sm-6">
                    <input type="tel" class="form-control" name="phone" value="<?php echo $phone; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Service Type</label>
                <div class="col-sm-6">
                    <select class="form-control" name="service_type">
                        <option value="premium-van" <?php echo ($service == 'premium-van') ? 'selected' : ''; ?>>Premium
                            Van</option>
                        <option value="family-van" <?php echo ($service == 'family-van') ? 'selected' : ''; ?>>Family Van
                        </option>
                        <option value="airport" <?php echo ($service == 'airport') ? 'selected' : ''; ?>>Airport Transfer
                        </option>
                        <option value="group" <?php echo ($service == 'group') ? 'selected' : ''; ?>>Group Transportation
                        </option>
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Passenger number</label>
                <div class="col-sm-6">
                    <input type="number" class="form-control" name="passenger" value="<?php echo $passengers; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Booking Date</label>
                <div class="col-sm-6">
                    <input type="date" class="form-control" name="booking_date" value="<?php echo $date; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Price (RM)</label>
                <div class="col-sm-6">
                    <input type="number" step="0.01" class="form-control" name="price" value="<?php echo $payment; ?>">
                </div>
            </div>

            <?php
            if (!empty($successMessage)) {
                echo "
                    <div class='row mb-3'>
                        <div class='offset-sm-3 col-sm-6'>
                            <div class='alert alert-success alert-dismissible fade show' role='alert'>
                                <strong>$successMessage</strong>
                                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                            </div>
                        </div>
                    </div>
                ";
            }
            ?>
            <div class="row mb-3">
                <div class="offset-sm-3 col-sm-3 d-grid">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
                <div class="col-sm-3 d-grid">
                    <a class="btn btn-outline-primary" href="client.php" role="button">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>