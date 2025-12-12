<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyTravels - Booking</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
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

        /* Booking Container */
        .booking-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
            min-height: calc(100vh - 70px);
        }

        .booking-card {
            background: rgba(26, 26, 26, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 40px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        .booking-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .booking-header h2 {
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

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: var(--platinum);
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--glass-border);
            border-radius: 5px;
            color: var(--platinum);
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        /* Payment Section */
        .payment-section {
            margin-top: 30px;
            padding: 25px;
            background: rgba(30, 30, 30, 0.7);
            border-radius: 8px;
            border: 1px solid var(--glass-border);
        }

        .payment-section h4 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--gold);
            margin-bottom: 20px;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .payment-methods {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .payment-method {
            flex: 1;
            padding: 15px;
            border: 1px solid var(--glass-border);
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .payment-method:hover {
            border-color: var(--gold);
        }

        .payment-method.active {
            border-color: var(--gold);
            background: rgba(212, 175, 55, 0.1);
        }

        .payment-method i {
            font-size: 1.8rem;
            margin-bottom: 10px;
            color: var(--platinum);
        }

        .card-details {
            margin-top: 20px;
            display: none;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-icons {
            display: flex;
            gap: 10px;
            margin: 15px 0;
        }

        .card-icon {
            width: 40px;
            opacity: 0.5;
            transition: all 0.2s ease;
        }

        .card-icon.active {
            opacity: 1;
            transform: scale(1.1);
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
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
        }

        .action-button:hover {
            background: var(--dark-emerald);
            transform: translateY(-2px);
        }

        /* New Receipt Modal Styles */
        .receipt-modal .modal-content {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            color: #333;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        }
        
        .receipt-header {
            background: linear-gradient(90deg, var(--emerald) 0%, var(--dark-emerald) 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .receipt-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none"/><path d="M0,0 L100,100 M100,0 L0,100" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>');
        }
        
        /* GOLD STYLING FOR RECEIPT HEADER */
        .receipt-header h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 2px;
            position: relative;
            color: #D4AF37 !important;
        }
        
        .receipt-header p {
            opacity: 0.9;
            margin: 10px 0 0;
            font-size: 1.1rem;
            color: #D4AF37 !important;
        }
        
        .receipt-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            animation: bounce 1s ease infinite;
            color: #D4AF37 !important;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .receipt-body {
            padding: 40px;
        }
        
        .receipt-details {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px dashed rgba(0, 0, 0, 0.1);
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: 600;
            color: #555;
        }
        
        .detail-value {
            font-weight: 500;
            color: #333;
            text-align: right;
        }
        
        .receipt-total {
            background: linear-gradient(90deg, var(--emerald) 0%, var(--dark-emerald) 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.3rem;
            font-weight: 600;
        }
        
        .status-badge {
            background: #28a745;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }
        
        .receipt-footer {
            padding: 25px 40px;
            background: #f8f9fa;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .print-button {
            background: var(--emerald);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .print-button:hover {
            background: var(--dark-emerald);
            transform: translateY(-2px);
        }
        
        .close-button {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .close-button:hover {
            background: #545b62;
        }
        
        /* Logo Styles for Receipt */
        .logo-container {
            position: relative;
            z-index: 2;
            margin-bottom: 20px;
        }

        .logo-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            max-width: 300px;
            margin: 0 auto;
        }

        .logo-wrapper i {
            font-size: 2.5rem;
            color: #D4AF37 !important;
        }

        .logo-text {
            text-align: left;
        }

        .logo-text .company-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: #D4AF37 !important;
        }

        .logo-text .company-tagline {
            font-size: 0.9rem;
            opacity: 0.9;
            color: #D4AF37 !important;
        }

        /* Print-only elements */
        .company-info-print {
            display: none;
        }

        .receipt-footer-print {
            display: none;
        }

        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }
            
            .receipt-modal,
            .receipt-modal * {
                visibility: visible;
            }
            
            .receipt-modal {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                margin: 0;
                padding: 20px;
                background: white !important;
                box-shadow: none !important;
                border: none !important;
            }
            
            .modal-dialog {
                max-width: 100% !important;
                margin: 0 !important;
            }
            
            .modal-content {
                border: none !important;
                box-shadow: none !important;
                background: white !important;
            }
            
            /* Hide unnecessary elements in print */
            .receipt-footer,
            .modal-header .btn-close,
            .receipt-watermark,
            .receipt-icon,
            .status-badge,
            .logo-container {
                display: none !important;
            }
            
            /* Show print-only elements */
            .company-info-print {
                display: block !important;
                text-align: center;
                margin-bottom: 30px;
                padding-bottom: 20px;
                border-bottom: 2px solid #333;
            }
            
            .receipt-footer-print {
                display: block !important;
                margin-top: 40px;
                padding-top: 20px;
                border-top: 1px solid #ddd;
            }
            
            /* Adjust receipt header for print - MAINTAIN GOLD COLOR */
            .receipt-header {
                background: white !important;
                padding: 20px !important;
                border-bottom: 2px solid #ddd !important;
            }
            
            .receipt-header h3 {
                color: #D4AF37 !important;
                margin-top: 10px !important;
            }
            
            .receipt-header p {
                color: #D4AF37 !important;
            }
            
            /* Adjust receipt details for print */
            .receipt-details {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }
            
            .detail-row {
                border-bottom: 1px solid #eee !important;
            }
            
            /* Adjust receipt total for print */
            .receipt-total {
                background: #333 !important;
                color: white !important;
                border: 1px solid #333 !important;
            }
        }

        /* Watermark for receipt */
        .receipt-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 8rem;
            color: rgba(0, 0, 0, 0.03);
            font-weight: 900;
            white-space: nowrap;
            pointer-events: none;
            z-index: 1;
            font-family: 'Cormorant Garamond', serif;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .booking-card {
                padding: 30px;
            }
            
            .payment-methods {
                flex-direction: column;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .receipt-header h3 {
                font-size: 2rem;
            }
            
            .receipt-body {
                padding: 20px;
            }
            
            .receipt-footer {
                flex-direction: column;
                gap: 15px;
            }
            
            .receipt-footer button {
                width: 100%;
            }
            
            .logo-wrapper {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .logo-text {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark luxury-navbar">
        <div class="container">
            <a class="navbar-brand" href="main.php">
                <i class="fas fa-crown me-2"></i>MyTravel
            </a>
        </div>
    </nav>

    <!-- Booking Form -->
    <div class="booking-container">
        <div class="booking-card">
            <div class="booking-header">
                <h2>Complete Your Booking</h2>
                <div class="gold-divider"></div>
                <p>Reserve your premium transportation experience</p>
            </div>

            <form id="booking-form">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Contact Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter phone number" required>
                </div>
                
                <div class="form-group">
                    <label for="service">Service Type</label>
                    <select id="service" name="service" required>
                        <option value="" disabled selected>Select service</option>
                        <option value="premium-van">Premium Van Service</option>
                        <option value="family-van">Family Vacation Van</option>
                        <option value="airport">Airport Concierge</option>
                        <option value="group">Group Transportation</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="passengers">Passengers</label>
                        <input type="number" id="passengers" name="passengers" min="1" placeholder="Number of passengers" required>
                    </div>
                    <div class="form-group">
                        <label for="luggage">Numbers of Luggage</label>
                        <input type="number" id="luggage" name="luggage" min="1" placeholder="Number of Luggage" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="date">Booking Date</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                </div>
                
                <div class="payment-section">
                    <h4><i class="fas fa-credit-card"></i> Payment Information</h4>
                    
                    <div class="payment-methods">
                        <div class="payment-method" id="debit-method">
                            <i class="far fa-credit-card"></i>
                            <div>Debit Card</div>
                        </div>
                        <div class="payment-method" id="credit-method">
                            <i class="fas fa-credit-card"></i>
                            <div>Credit Card</div>
                        </div>
                        <div class="payment-method" id="paypal-method">
                            <i class="fab fa-paypal"></i>
                            <div>PayPal</div>
                        </div>
                    </div>
                    
                    <input type="hidden" id="payment_method" name="payment_method" value="">
                    
                    <div id="card-details" class="card-details">
                        <div class="card-icons">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" class="card-icon" alt="Visa">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="card-icon" alt="Mastercard">
                        </div>
                        
                        <div class="form-group">
                            <label for="card-number">Card Number</label>
                            <input type="text" id="card-number" name="card_number" placeholder="1234 5678 9012 3456" 
                                   pattern="[0-9\s]{13,19}" maxlength="19">
                        </div>
                        
                        <div class="form-group">
                            <label for="card-name">Cardholder Name</label>
                            <input type="text" id="card-name" name="card_name" placeholder="As shown on card">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="expiry-date">Expiry Date</label>
                                <input type="text" id="expiry-date" name="expiry_date" placeholder="MM/YY" 
                                       pattern="(0[1-9]|1[0-2])\/[0-9]{2}" maxlength="5">
                            </div>
                            
                            <div class="form-group">
                                <label for="cvv">CVV</label>
                                <div style="position: relative;">
                                    <input type="text" id="cvv" name="cvv" placeholder="123" 
                                           pattern="[0-9]{3,4}" maxlength="4">
                                    <i class="fas fa-question-circle" 
                                       style="position: absolute; right: 10px; top: 12px; color: var(--platinum); opacity: 0.7;" 
                                       title="3-digit code on back of card"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" class="action-button" data-bs-toggle="modal" data-bs-target="#receiptModal">
                    <i class="fas fa-lock me-2"></i>COMPLETE BOOKING
                </button>
            </form>
        </div>
    </div>

    <!-- New Receipt Modal -->
    <div class="modal fade receipt-modal" id="receiptModal" tabindex="-1" aria-labelledby="receiptLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- Watermark -->
                <div class="receipt-watermark">MYTRAVEL</div>
                
                <!-- Receipt Header with Logo -->
                <div class="receipt-header">
                    <!-- Logo Section -->
                    <div class="logo-container">
                        <div class="logo-wrapper">
                            <i class="fas fa-crown"></i>
                            <div class="logo-text">
                                <div class="company-name">MyTravel</div>
                                <div class="company-tagline">Premium Transportation Services</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="receipt-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Booking Confirmed!</h3>
                    <p>Your premium transportation has been reserved</p>
                    <div class="status-badge">
                        <i class="fas fa-check"></i>PAYMENT SUCCESSFUL
                    </div>
                </div>
                
                <!-- Receipt Body -->
                <div class="receipt-body">
                    <!-- Company Info for Print -->
                    <div class="company-info-print">
                        <div style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: #333; margin-bottom: 10px;">
                            <i class="fas fa-crown me-2" style="color: #D4AF37;"></i>MyTravel
                        </div>
                        <div style="color: #666; font-size: 0.9rem; margin-bottom: 10px;">
                            Premium Transportation Services
                        </div>
                        <div style="color: #666; font-size: 0.8rem;">
                            123 Luxury Street, Kuala Lumpur, 50450 Malaysia<br>
                            Phone: +60 12-345 6789 • Email: contact@mytravel.com • Website: www.mytravel.com
                        </div>
                        <hr style="border-color: #ddd; margin: 20px 0;">
                        <div style="font-size: 0.9rem; color: #D4AF37; font-weight: 600;">
                            BOOKING CONFIRMED
                        </div>
                    </div>
                    
                    <div class="receipt-details">
                        <div class="detail-row">
                            <span class="detail-label">Booking Reference</span>
                            <span class="detail-value" id="receipt-reference">MT-<span id="reference-number">0000</span></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Booking Date & Time</span>
                            <span class="detail-value" id="receipt-booking-time"></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Full Name</span>
                            <span class="detail-value" id="receipt-name"></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Email Address</span>
                            <span class="detail-value" id="receipt-email"></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Contact Number</span>
                            <span class="detail-value" id="receipt-phone"></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Service Type</span>
                            <span class="detail-value" id="receipt-service"></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Number of Passengers</span>
                            <span class="detail-value" id="receipt-passengers"></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Number of Luggage</span>
                            <span class="detail-value" id="receipt-luggage"></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Booking Date</span>
                            <span class="detail-value" id="receipt-date"></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Payment Method</span>
                            <span class="detail-value" id="receipt-payment"></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Payment Status</span>
                            <span class="detail-value text-success">Completed</span>
                        </div>
                    </div>
                    
                    <!-- Total Amount -->
                    <div class="receipt-total">
                        <span>Total Amount:</span>
                        <span id="receipt-amount"></span>
                    </div>
                    
                    <!-- Terms -->
                    <div class="mt-4">
                        <p class="text-muted small">
                            <i class="fas fa-info-circle me-2"></i>
                            Please present this receipt at the time of service. 
                            Cancellations must be made at least 24 hours in advance for a full refund.
                        </p>
                    </div>
                    
                    <!-- Footer for Print -->
                    <div class="receipt-footer-print">
                        <div class="row">
                            <div class="col-6">
                                <div style="font-weight: 600; color: #333; margin-bottom: 5px;">MyTravel</div>
                                <div style="font-size: 0.8rem; color: #666;">
                                    123 Luxury Street,<br>
                                    Kuala Lumpur, 50450<br>
                                    Malaysia
                                </div>
                            </div>
                            <div class="col-6 text-end">
                                <div style="font-weight: 600; color: #333; margin-bottom: 5px;">Contact</div>
                                <div style="font-size: 0.8rem; color: #666;">
                                    Phone: +60 12-345 6789<br>
                                    Email: contact@mytravel.com<br>
                                    Website: www.mytravel.com
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-4" style="font-size: 0.7rem; color: #999;">
                            This is an official receipt. Thank you for choosing MyTravel!
                        </div>
                        <div class="text-center mt-2" style="font-size: 0.7rem; color: #999;">
                            Receipt ID: <span id="print-reference-number">MT-0000</span> • Generated on: <span id="print-date"></span>
                        </div>
                    </div>
                </div>
                
                <!-- Receipt Footer -->
                <div class="receipt-footer">
                    <button type="button" class="print-button" onclick="printReceipt()">
                        <i class="fas fa-print"></i> Print Receipt
                    </button>
                    <button type="button" class="close-button" data-bs-dismiss="modal" onclick="window.location.href='main.php'">
                        <i class="fas fa-home me-2"></i> Back to Home
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Generate random reference number
        function generateReferenceNumber() {
            return Math.floor(1000 + Math.random() * 9000);
        }

        // Payment Method Selection
        const paymentMethods = document.querySelectorAll('.payment-method');
        const paymentInput = document.getElementById('payment_method');
        const cardDetails = document.getElementById('card-details');
        
        paymentMethods.forEach(method => {
            method.addEventListener('click', function() {
                // Remove active class from all methods
                paymentMethods.forEach(m => m.classList.remove('active'));
                
                // Add active class to clicked method
                this.classList.add('active');
                
                // Set payment method value
                const methodId = this.id.replace('-method', '');
                paymentInput.value = methodId;
                
                // Show/hide card details
                if (methodId === 'debit' || methodId === 'credit') {
                    cardDetails.style.display = 'block';
                } else {
                    cardDetails.style.display = 'none';
                }
            });
        });

        // Format Card Number
        document.getElementById('card-number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '');
            if (value.length > 0) {
                value = value.match(new RegExp('.{1,4}', 'g')).join(' ');
            }
            e.target.value = value;
            
            // Highlight card type
            const number = value.replace(/\s+/g, '');
            const icons = document.querySelectorAll('.card-icon');
            icons.forEach(icon => icon.classList.remove('active'));
            
            if (/^4/.test(number)) {
                icons[0].classList.add('active'); // Visa
            } else if (/^5[1-5]/.test(number)) {
                icons[1].classList.add('active'); // Mastercard
            }
        });

        // Format Expiry Date
        document.getElementById('expiry-date').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            if (value.length > 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // Populate receipt modal with form data
        document.querySelector('.action-button').addEventListener('click', function() {
            // Validate form
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const serviceSelect = document.getElementById('service');
            const passengers = document.getElementById('passengers').value;
            const luggage = document.getElementById('luggage').value;
            const date = document.getElementById('date').value;
            const paymentMethod = paymentInput.value;
            
            if (!name || !email || !phone || !serviceSelect.value || !passengers || !luggage || !date) {
                alert('Please fill in all required fields');
                return;
            }
            
            if (!paymentMethod) {
                alert('Please select a payment method');
                return;
            }
            
            if ((paymentMethod === 'debit' || paymentMethod === 'credit') && 
                (!document.getElementById('card-number').value || 
                !document.getElementById('card-name').value || 
                !document.getElementById('expiry-date').value || 
                !document.getElementById('cvv').value)) {
                alert('Please complete all card details');
                return;
            }
            
            // Generate reference number
            const refNumber = generateReferenceNumber();
            document.getElementById('reference-number').textContent = refNumber;
            document.getElementById('print-reference-number').textContent = 'MT-' + refNumber;
            
            // Set current date and time
            const now = new Date();
            const options = { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            const formattedDate = now.toLocaleDateString('en-US', options);
            document.getElementById('receipt-booking-time').textContent = formattedDate;
            document.getElementById('print-date').textContent = formattedDate;
            
            // Populate receipt details
            document.getElementById('receipt-name').textContent = name;
            document.getElementById('receipt-email').textContent = email;
            document.getElementById('receipt-phone').textContent = phone;
            
            const serviceText = serviceSelect.options[serviceSelect.selectedIndex].text;
            document.getElementById('receipt-service').textContent = serviceText;
            
            document.getElementById('receipt-passengers').textContent = passengers;
            document.getElementById('receipt-luggage').textContent = luggage;
            document.getElementById('receipt-date').textContent = new Date(date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            const paymentText = document.querySelector(`#${paymentMethod}-method div`).textContent;
            document.getElementById('receipt-payment').textContent = paymentText;
            
            // Calculate amount based on service
            let amount = '';
            switch(serviceSelect.value) {
                case 'premium-van': amount = 'RM 280.00'; break;
                case 'family-van': amount = 'RM 350.00'; break;
                case 'airport': amount = 'RM 170.00'; break;
                case 'group': amount = 'RM 180.00'; break;
                default: amount = 'RM 0.00';
            }
            document.getElementById('receipt-amount').textContent = amount;
        });

        // Add today's date as minimum for date input
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('date').min = today;
        });

        // Print receipt function
        function printReceipt() {
            window.print();
        }
    </script>
</body>
</html>