<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Receipt | Tulip Travels</title>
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
            --emerald: #1B5E20;
            --dark-emerald: #0D3011;
            --ruby: #9B111E;
            --dark-ruby: #7A0D18;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                url('https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: var(--platinum);
            min-height: 100vh;
        }

        /* Luxury Navbar */
        .luxury-navbar {
            background: linear-gradient(180deg, rgba(10, 10, 10, 0.9) 0%, rgba(10, 10, 10, 0.7) 100%) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            padding: 15px 0;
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

        /* Receipt Container */
        .receipt-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
            min-height: calc(100vh - 70px);
        }

        .receipt-card {
            background: rgba(26, 26, 26, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 40px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .receipt-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            color: var(--gold);
            margin-bottom: 15px;
            letter-spacing: 2px;
        }

        .gold-divider {
            width: 80px;
            height: 2px;
            background: var(--gold);
            margin: 15px auto;
            opacity: 0.7;
        }

        /* Receipt Content */
        .receipt-content {
            margin-bottom: 30px;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid var(--glass-border);
        }

        .receipt-item:last-child {
            border-bottom: none;
        }

        .receipt-label {
            font-weight: 500;
            color: var(--platinum);
            opacity: 0.8;
        }

        .receipt-value {
            font-weight: 600;
            color: var(--platinum);
            text-align: right;
        }

        .total-amount {
            font-size: 1.3rem;
            color: var(--gold);
            margin-top: 20px;
        }

        .payment-status {
            display: inline-block;
            padding: 5px 15px;
            background-color: var(--emerald);
            border-radius: 20px;
            font-weight: 600;
            color: white;
        }

        /* Buttons */
        .action-button {
            width: 100%;
            padding: 14px;
            background: var(--emerald);
            color: var(--platinum);
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            letter-spacing: 1px;
            text-align: center;
            display: block;
            text-decoration: none;
        }

        .action-button:hover {
            background: var(--dark-emerald);
            transform: translateY(-2px);
            color: var(--platinum);
        }

        .print-button {
            background: var(--carbon);
            border: 1px solid var(--gold);
            margin-top: 15px;
        }

        .print-button:hover {
            background: rgba(212, 175, 55, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .receipt-card {
                padding: 30px;
            }
        }

        @media print {
            body {
                background: none;
                color: #000;
            }

            .receipt-card {
                background: none;
                border: none;
                box-shadow: none;
                padding: 0;
            }

            .action-button,
            .navbar {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark luxury-navbar">
        <div class="container">
            <a class="navbar-brand" href="main.php">
                <i class="fas fa-crown me-2"></i>TULIP TRAVELS
            </a>
        </div>
    </nav>

    <!-- Receipt Content -->
    <div class="receipt-container">
        <div class="receipt-card">
            <div class="receipt-header">
                <h2>Booking Confirmation</h2>
                <div class="gold-divider"></div>
                <p>Your premium transportation is reserved</p>
            </div>

            <div class="receipt-content">
                <?php


                // Check if session data exists
                if (!isset($_SESSION['receipt'])) {
                    header("Location: booking.php");
                    exit();
                }

                $receipt = $_SESSION['receipt'];

                // Map service types to display names
                $service_types = [
                    'premium-van' => 'Premium Van Service',
                    'family-van' => 'Family Vacation Van',
                    'airport' => 'Airport Concierge',
                    'group' => 'Group Transportation'
                ];

                $service_name = $service_types[$receipt['service type']] ?? $receipt['service type'];
                ?>

                <div class="receipt-item">
                    <span class="receipt-label">Booking Reference:</span>
                    <span class="receipt-value">TT-<?= strtoupper(uniqid()) ?></span>
                </div>

                <div class="receipt-item">
                    <span class="receipt-label">Date:</span>
                    <span class="receipt-value"><?= date('F j, Y') ?></span>
                </div>

                <div class="receipt-item">
                    <span class="receipt-label">Full Name:</span>
                    <span class="receipt-value"><?= htmlspecialchars($receipt['name']) ?></span>
                </div>

                <div class="receipt-item">
                    <span class="receipt-label">Email:</span>
                    <span class="receipt-value"><?= htmlspecialchars($receipt['email']) ?></span>
                </div>

                <div class="receipt-item">
                    <span class="receipt-label">Contact Number:</span>
                    <span class="receipt-value"><?= htmlspecialchars($receipt['number']) ?></span>
                </div>

                <div class="receipt-item">
                    <span class="receipt-label">Service Type:</span>
                    <span class="receipt-value"><?= htmlspecialchars($service_name) ?></span>
                </div>

                <div class="receipt-item">
                    <span class="receipt-label">Passengers:</span>
                    <span class="receipt-value"><?= htmlspecialchars($receipt['passenger number']) ?></span>
                </div>

                <div class="receipt-item">
                    <span class="receipt-label">Booking Date:</span>
                    <span class="receipt-value"><?= date('F j, Y', strtotime($receipt['booking date'])) ?></span>
                </div>
                <div class="receipt-item">
                    <span class="receipt-label">Flight Information:</span>
                    <span class="receipt-value"><?= htmlspecialchars($service_name) ?></span>
                </div>
                

                <div class="receipt-item">
                    <span class="receipt-label">Payment Status:</span>
                    <span class="receipt-value">
                        <span class="payment-status">Success</span>
                    </span>
                </div>

                <div class="receipt-item total-amount">
                    <span class="receipt-label">Total Amount:</span>
                    <span class="receipt-value"><?= htmlspecialchars($receipt['amount']) ?></span>
                </div>
            </div>

            <a href="main.php" class="action-button">
                <i class="fas fa-home me-2"></i>BACK TO HOME
            </a>

            <button onclick="window.print()" class="action-button print-button">
                <i class="fas fa-print me-2"></i>PRINT RECEIPT
            </button>

            <p class="text-center mt-4" style="opacity: 0.7;">
                Thank you for choosing Tulip Travels. To confirm your bookings screenshot this and send this to admin, via whatsapp
                <a href="https://wa.me/+60193177485"><i class="fab fa-whatsapp"></i></a>
            </p>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>