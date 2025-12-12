<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyTravel | Bus Booking</title>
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
            --accent: #e74c3c;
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
            overflow-x: hidden;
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

        /* Page Content */
        .page-content {
            margin-top: 76px;
            padding: 40px 0;
            min-height: calc(100vh - 200px);
        }

        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            text-align: center;
            margin-bottom: 20px;
            color: var(--platinum);
            font-weight: 700;
        }

        .page-subtitle {
            text-align: center;
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 40px;
            line-height: 1.6;
            color: rgba(229, 228, 226, 0.8);
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            margin-bottom: 30px;
            color: var(--platinum);
            font-weight: 600;
            text-align: center;
        }

        /* Booking Container */
        .booking-container {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 40px;
            border: 1px solid var(--glass-border);
        }

        .booking-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            margin-bottom: 25px;
            color: var(--gold);
            font-weight: 600;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            color: var(--platinum);
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid var(--glass-border);
            color: var(--platinum);
            padding: 12px 15px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--gold);
            color: var(--platinum);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }

        .search-btn {
            background: var(--gold);
            color: var(--onyx);
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 10px;
        }

        .search-btn:hover {
            background: transparent;
            color: var(--gold);
            border: 1px solid var(--gold);
        }

        /* Bus Listings */
        .bus-listing {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid var(--glass-border);
        }

        .bus-time {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--glass-border);
        }

        .time-slot {
            text-align: center;
            flex: 1;
        }

        .time-value {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--gold);
            margin-bottom: 5px;
        }

        .duration {
            text-align: center;
            font-size: 1.1rem;
            color: var(--platinum);
            font-weight: 500;
        }

        .bus-route {
            margin-bottom: 20px;
            padding: 0 15px;
        }

        .route-point {
            margin-bottom: 8px;
            font-size: 1.1rem;
            color: var(--platinum);
        }

        .bus-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--glass-border);
        }

        .bus-info h4 {
            font-size: 1.4rem;
            color: var(--gold);
            margin-bottom: 5px;
            font-weight: 600;
        }

        .buy-btn {
            background: var(--gold);
            color: var(--onyx);
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 1.1rem;
        }

        .buy-btn:hover {
            background: transparent;
            color: var(--gold);
            border: 1px solid var(--gold);
        }

        .divider {
            height: 1px;
            background: var(--glass-border);
            margin: 30px 0;
        }

        .return-section {
            text-align: center;
            margin-top: 40px;
        }

        .return-btn {
            background: transparent;
            color: var(--platinum);
            border: 1px solid var(--glass-border);
            padding: 12px 40px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 1.1rem;
        }

        .return-btn:hover {
            background: var(--gold);
            color: var(--onyx);
            border-color: var(--gold);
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

        @media (max-width: 768px) {
            .page-title {
                font-size: 2.5rem;
            }
            
            .bus-time {
                flex-direction: column;
                gap: 15px;
            }
            
            .bus-details {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- nav bar -->
    <nav class="navbar navbar-expand-lg navbar-dark luxury-navbar fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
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
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="vehicles.php">Vehicle</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="page-content">
        <div class="container">
            <h1 class="page-title">EXPERIENCE MY TRAVEL</h1>
            <p class="page-subtitle">Discover Malaysia in unparalleled comfort with our premium transportation services. From corporate travel to special occasions, we enjoy excellence at every turn.</p>
            
            <!-- Booking Container -->
            <div class="booking-container">
                <h3 class="booking-title">Book Your Journey</h3>
                <form>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">From</label>
                                <input type="text" class="form-control" placeholder="Departure location">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">To</label>
                                <input type="text" class="form-control" placeholder="Destination">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Departure Date</label>
                                <input type="date" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Passengers</label>
                                <select class="form-control">
                                    <option>1 Passenger</option>
                                    <option>2 Passengers</option>
                                    <option>3 Passengers</option>
                                    <option>4+ Passengers</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="search-btn">Search Buses</button>
                </form>
            </div>
            
            <h2 class="section-title">Available Bus :</h2>
            
            <!-- Bus 1 -->
            <div class="bus-listing">
                <div class="bus-time">
                    <div class="time-slot">
                        <div class="time-value">10:00 AM</div>
                    </div>
                    <div class="duration">5 Hours</div>
                    <div class="time-slot">
                        <div class="time-value">3:00 PM</div>
                    </div>
                </div>
                
                <div class="bus-route">
                    <div class="route-point">Reminal Berespain,</div>
                    <div class="route-point">Sistem Bulit Brothers,</div>
                    <div class="route-point">Fulau pineng</div>
                </div>
                
                <div class="bus-details">
                    <div class="bus-info">
                        <h4>1 Bus A:20 Sets</h4>
                    </div>
                    <a href="booking.php" class="buy-btn">Buy</a>
                </div>
            </div>
            
            <div class="divider"></div>
            
            <!-- Bus 2 -->
            <div class="bus-listing">
                <div class="bus-time">
                    <div class="time-slot">
                        <div class="time-value">10:30 AM</div>
                    </div>
                    <div class="duration">5 Hours</div>
                    <div class="time-slot">
                        <div class="time-value">3:30 PM</div>
                    </div>
                </div>
                
                <div class="bus-route">
                    <div class="route-point">Reminal Berespain,</div>
                    <div class="route-point">Sistem Bulit Brothers,</div>
                    <div class="route-point">Fulau pineng</div>
                </div>
                
                <div class="bus-details">
                    <div class="bus-info">
                        <h4>2 Bus A:20 Sets</h4>
                    </div>
                    <a href="booking.php" class="buy-btn">Buy</a>
                </div>
            </div>
            
            <div class="return-section">
                <a href="main.php" class="return-btn">Return</a>
            </div>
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
                <a href="#services">Services</a>
                <a href="aboutus.php">About</a>
                <a href="contactus.php">Contact</a>
            </div>
            
            <div class="copyright">
                &copy; 2020 MyTravel. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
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