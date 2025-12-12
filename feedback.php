<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You | MyTravel</title>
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

        /* Thank You Container */
        .thankyou-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
            min-height: calc(100vh - 70px);
        }

        .thankyou-card {
            background: rgba(26, 26, 26, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 60px 40px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .thankyou-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
        }

        .thankyou-icon {
            font-size: 4rem;
            color: var(--gold);
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .thankyou-header h2 {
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

        .thankyou-content p {
            color: var(--platinum);
            opacity: 0.8;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .action-button {
            padding: 14px 30px;
            background: var(--emerald);
            color: var(--platinum);
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            letter-spacing: 1px;
            text-decoration: none;
            display: inline-block;
        }

        .action-button:hover {
            background: var(--dark-emerald);
            transform: translateY(-2px);
        }

        .home-button {
            display: inline-block;
            padding: 14px 30px;
            background: var(--onyx);
            color: var(--platinum);
            border: 1px solid var(--gold);
            border-radius: 5px;
            font-size: 16px;
            text-align: center;
            text-decoration: none;
            margin-top: 15px;
            transition: all 0.3s ease;
            margin-left: 15px;
        }

        .home-button:hover {
            background: var(--gold);
            color: var(--onyx);
            transform: translateY(-2px);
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

        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .social-links a {
            color: var(--platinum);
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: var(--gold);
        }

        .copyright {
            font-size: 0.9rem;
            color: rgba(229, 228, 226, 0.6);
        }

        @media (max-width: 768px) {
            .thankyou-card {
                padding: 40px 30px;
            }
            
            .thankyou-header h2 {
                font-size: 1.8rem;
            }
            
            .action-button, .home-button {
                display: block;
                width: 100%;
                margin-left: 0;
                margin-top: 15px;
            }
        }
    </style>
</head>
<body>
    <!--  Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark luxury-navbar">
        <div class="container">
            <a class="navbar-brand" href="main.html">
                <i class="fas fa-crown me-2"></i>MyTravel
            </a>
        </div>
    </nav>

    <!-- Thank You  -->
    <div class="thankyou-container">
        <div class="thankyou-card">
            <div class="thankyou-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <div class="thankyou-header">
                <h2>Thank You</h2>
                <div class="gold-divider"></div>
            </div>
            
            <div class="thankyou-content">
                <p>Your valuable feedback has been received by our luxury concierge team. We truly appreciate you taking the time to share your experience with MyTravel.</p>
                <p>Your insights help us maintain our gold standard of premium transportation services. A member of our team may follow up with you if additional information is required.</p>
                
                <div class="button-group">
                    <a href="contactus.php" class="action-button">CONTACT US</a>
                    <a href="main.php" class="home-button">RETURN HOME</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-logo">
                <i class="fas fa-crown me-2"></i>TULIP TRAVELS
            </div>
            <div class="footer-links">
                <a href="main.php">Home</a>
                <a href="#service">Services</a>
                <a href="aboutus.php">About</a>
                <a href="contactus.php">Contact</a>
            </div>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="https://wa.me/+60193177485"><i class="fab fa-whatsapp"></i></a>
            </div>
            <div class="copyright">
                &copy; 2025 Tulip Travels. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>