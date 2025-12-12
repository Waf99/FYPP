<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: adminlogin.php");
    exit();
}

$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "asiabv";

// Create connection
$conn = new mysqli($host, $dbusername, $dbpassword, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//when the user tekan delete button, it will delete from database..
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM asia_bv WHERE user_id=$id";
    if ($conn->query($sql) === TRUE) {
        //if the database got deleted, and then the message will appear
        $_SESSION['message'] = "Record deleted successfully";
        header("Location: client.php");
        exit();
    } else {
        $_SESSION['error'] = "Error deleting record: " . $conn->error;
    }
}

// Fetch all records from phpmyadmin
$sql = "SELECT * FROM asia_bv";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Management | MyTravels</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;500&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --gold: #D4AF37;
            --platinum: #E5E4E2;
            --onyx: #0A0A0A;
            --carbon: #1A1A1A;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--onyx);
            color: var(--platinum);
            min-height: 100vh;
        }

        /* ============ LUXURY NAVBAR ============ */
        .luxury-navbar {
            background: linear-gradient(180deg, rgba(10,10,10,0.9) 0%, rgba(10,10,10,0.7) 100%) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            padding: 15px 0;
            transition: all 0.4s ease;
        }

        .luxury-navbar.scrolled {
            background: rgba(10,10,10,0.95);
            padding: 8px 0;
            box-shadow: 0 5px 30px rgba(0,0,0,0.3);
        }

        .navbar-brand {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--gold) !important;
            letter-spacing: 1px;
            position: relative;
            padding-right: 20px;
        }

        .navbar-brand::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 30px;
            width: 1px;
            background: var(--gold);
            opacity: 0.5;
        }

        .nav-link {
            font-weight: 400;
            color: var(--platinum) !important;
            letter-spacing: 0.5px;
            margin: 0 10px;
            position: relative;
            padding: 8px 0 !important;
            transition: all 0.3s ease;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .nav-link:hover::before,
        .nav-link.active::before {
            width: 100%;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--gold) !important;
        }

        .dropdown-menu {
            background: var(--carbon);
            border: 1px solid var(--glass-border);
            border-radius: 0;
            padding: 0;
            overflow: hidden;
            min-width: 220px;
        }

        .dropdown-item {
            color: var(--platinum);
            padding: 12px 20px;
            border-bottom: 1px solid var(--glass-border);
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: var(--gold);
            color: var(--onyx) !important;
        }

        .dropdown-divider {
            border-color: var(--glass-border);
            margin: 0;
        }

        .navbar-toggler {
            border: 1px solid var(--glass-border);
            padding: 0.5rem 0.75rem;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28212, 175, 55, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.15rem rgba(212, 175, 55, 0.25);
        }

        .dropdown-toggle::after {
            color: var(--gold);
            vertical-align: 0.18em;
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: rgba(10,10,10,0.95);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                padding: 20px;
                margin-top: 15px;
                border: 1px solid var(--glass-border);
                border-radius: 5px;
            }
            
            .nav-item {
                margin: 5px 0;
            }
            
            .dropdown-menu {
                background: transparent;
                border: none;
                padding-left: 15px;
            }
            
            .dropdown-item {
                border-bottom: none;
            }
        }

        .nav-icons {
            display: flex;
            align-items: center;
            margin-left: 20px;
        }
        
        .nav-icon {
            color: var(--platinum);
            font-size: 1.2rem;
            margin-left: 20px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-icon:hover {
            color: var(--gold);
            transform: translateY(-2px);
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--gold);
            color: var(--onyx);
            font-size: 0.6rem;
            font-weight: 700;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Logout Button Styles */
        .logout-btn {
            background: transparent;
            border: 2px solid var(--gold);
            color: var(--gold);
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-left: 10px;
        }

        .logout-btn:hover {
            background: var(--gold);
            color: var(--onyx);
        }

        /* Table Container */
        .table-container {
            padding: 100px 20px 50px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            margin-bottom: 30px;
            color: var(--platinum);
            position: relative;
            font-weight: 700;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 2px;
            background: var(--gold);
            margin: 15px 0 0;
        }

        .table-responsive {
            background: rgba(26, 26, 26, 0.7);
            backdrop-filter: blur(5px);
            border: 1px solid var(--glass-border);
            border-radius: 5px;
            overflow: hidden;
        }

        .table {
            color: var(--platinum);
            margin-bottom: 0;
        }

        .table th {
            background: rgba(212, 175, 55, 0.2);
            color: var(--gold);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            border-bottom: 1px solid var(--glass-border);
        }

        .table td {
            vertical-align: middle;
            border-bottom: 1px solid var(--glass-border);
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .table tr:hover td {
            background: rgb(188, 184, 200);
        }

        .action-btn {
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            margin-right: 5px;
        }

        .edit-btn {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .edit-btn:hover {
            background: rgba(59, 130, 246, 0.3);
            color: #3b82f6;
        }

        .delete-btn {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .delete-btn:hover {
            background: rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }

        .add-btn {
            background: var(--gold);
            color: var(--onyx);
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            display: inline-block;
        }

        .add-btn:hover {
            background: #c9a42d;
            color: var(--onyx);
        }

        .alert {
            border-left: 4px solid;
        }

        .alert-success {
            border-left-color: #10b981;
            background: rgba(16, 185, 129, 0.1);
        }

        .alert-danger {
            border-left-color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
        }

        /* Footer */
        footer {
            background: linear-gradient(rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.9)),
                url('https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            color: var(--platinum);
            padding: 30px 0;
            border-top: 1px solid var(--glass-border);
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            text-align: center;
        }

        .footer-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 20px;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: var(--platinum);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--gold);
        }

        .copyright {
            font-size: 0.9rem;
            color: rgba(229, 228, 226, 0.6);
        }
    </style>
</head>

<body>
    <!-- Navigation Bar - Same as main.php -->
    <nav class="navbar navbar-expand-lg navbar-dark luxury-navbar fixed-top">
        <div class="container">
            <a class="navbar-brand" href="main.php">
                <i class="fas fa-crown me-2"></i>MyTravel
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="main.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                     <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Destinations
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                            <li><a class="dropdown-item" href="#">Kuala Lumpur</a></li>
                            <li><a class="dropdown-item" href="#">Penang</a></li>
                            <li><a class="dropdown-item" href="#">Langkawi</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">All Destinations</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="aboutus.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contactus.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="vehicles.php">Vehicle</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" href="reviewadmin.php">View Reviews</a>
                    </li>
                </ul>

                
               <!-- admin Logout Button -->
                <div class="d-flex">
                    <a href="adminlogout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="table-container">
        <h2 class="section-title">Client Bookings</h2>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $_SESSION['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Service Type</th>
                        <th>Passengers</th>
                        <th>Booking Date</th>
                        <th>Amount (RM)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                
                                <td><?= $row['user_id'] ?></td>
                                <td><?= htmlspecialchars($row['user_name']) ?></td>
                                <td><?= htmlspecialchars($row['user_email']) ?></td>
                                <td><?= htmlspecialchars($row['user_number']) ?></td>
                                <td>
                                    <?php
                                    $service_types = [
                                        'premium-van' => 'Premium Van',
                                        'family-van' => 'Family Van',
                                        'airport' => 'Airport',
                                        'group' => 'Group'
                                    ];
                                    echo $service_types[$row['user_service_type']] ?? $row['user_service_type'];
                                    ?>
                                </td>
                                <td><?= $row['passenger_number'] ?></td>
                                <td><?= date('M j, Y', strtotime($row['booking_date'])) ?></td>
                                <td><?= number_format($row['user_payment'], 2) ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $row['user_id'] ?>" class="action-btn edit-btn">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="client.php?delete=<?= $row['user_id'] ?>" class="action-btn delete-btn"
                                        onclick="return confirm('Are you sure you want to delete this record?');">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center py-4">No bookings found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-logo">
                <i class="fas fa-crown me-2"></i>MyTravel
            </div>
            <div class="footer-links">
                <a href="main.php">Home</a>
                <a href="#service">Services</a>
                <a href="aboutus.php">About</a>
                <a href="contactus.php">Contact</a>
            </div>
           
            <div class="copyright">
                &copy; 2025 MyTravel. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.luxury-navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Smooth dropdown animations
        document.querySelectorAll('.dropdown').forEach(function(dropdown) {
            dropdown.addEventListener('show.bs.dropdown', function() {
                this.querySelector('.dropdown-menu').style.opacity = '0';
                this.querySelector('.dropdown-menu').style.transform = 'translateY(-10px)';
            });
            
            dropdown.addEventListener('shown.bs.dropdown', function() {
                this.querySelector('.dropdown-menu').style.opacity = '1';
                this.querySelector('.dropdown-menu').style.transform = 'translateY(0)';
                this.querySelector('.dropdown-menu').style.transition = 'all 0.3s ease';
            });
        });
    </script>
</body>

</html>

<?php $conn->close(); ?>