<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyTravels | Vehicle Fleet</title>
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
            --accent: #1B5E20;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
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

        /* Full Page Hero */
        .full-page-hero {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1502877338535-766e1452684a?ixlib=rb-1.2.1&auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
            position: relative;
        }

        .hero-content {
            max-width: 800px;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4.5rem;
            margin-bottom: 20px;
            color: var(--gold);
            font-weight: 700;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            max-width: 700px;
            margin-bottom: 40px;
            opacity: 0.9;
            line-height: 1.6;
        }

        .view-fleet-btn {
            display: inline-block;
            background: var(--gold);
            color: var(--onyx);
            padding: 15px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid var(--gold);
            letter-spacing: 1px;
            font-size: 1.1rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.7);
            }
            70% {
                transform: scale(1.05);
                box-shadow: 0 0 0 10px rgba(212, 175, 55, 0);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(212, 175, 55, 0);
            }
        }

        .view-fleet-btn:hover {
            background: transparent;
            color: var(--gold);
            transform: translateY(-3px);
            animation: none;
        }

        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            color: var(--gold);
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0) translateX(-50%);
            }
            40% {
                transform: translateY(-10px) translateX(-50%);
            }
            60% {
                transform: translateY(-5px) translateX(-50%);
            }
        }

        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* Filter Section */
        .filter-section {
            background: var(--carbon);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 40px;
            backdrop-filter: blur(10px);
        }

        .filter-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            color: var(--gold);
            margin-bottom: 25px;
            text-align: center;
        }

        .filter-controls {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .filter-group {
            margin-bottom: 15px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--platinum);
            font-weight: 500;
        }

        .filter-select {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--glass-border);
            border-radius: 5px;
            color: var(--platinum);
            font-size: 16px;
        }

        .filter-select option {
            background: var(--carbon);
            color: var(--platinum);
        }

        .filter-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .filter-btn {
            padding: 12px 30px;
            background: var(--gold);
            color: var(--onyx);
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover {
            background: #c19c2e;
            transform: translateY(-2px);
        }

        .reset-btn {
            padding: 12px 30px;
            background: transparent;
            color: var(--gold);
            border: 1px solid var(--gold);
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .reset-btn:hover {
            background: rgba(212, 175, 55, 0.1);
        }

        /* Vehicle Grid */
        .vehicle-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .vehicle-card {
            background: var(--carbon);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .vehicle-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            border-color: var(--gold);
        }

        .vehicle-card.featured {
            border: 2px solid var(--gold);
            position: relative;
        }

        .featured-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--gold);
            color: var(--onyx);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 1;
        }

        .vehicle-image {
            height: 220px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .vehicle-card:hover .vehicle-image {
            transform: scale(1.05);
        }

        .vehicle-content {
            padding: 25px;
        }

        .vehicle-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }

        .vehicle-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            color: var(--gold);
            font-weight: 600;
            margin: 0;
        }

        .vehicle-category {
            background: rgba(212, 175, 55, 0.1);
            color: var(--gold);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .vehicle-price {
            font-size: 1.4rem;
            color: var(--platinum);
            margin-bottom: 15px;
        }

        .vehicle-price span {
            color: var(--gold);
            font-weight: 700;
            font-size: 1.6rem;
        }

        .vehicle-specs {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .spec-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: var(--platinum);
        }

        .spec-item i {
            color: var(--gold);
            font-size: 1rem;
        }

        .vehicle-features {
            margin-bottom: 25px;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-list li {
            margin-bottom: 8px;
            font-size: 0.95rem;
            position: relative;
            padding-left: 25px;
        }

        .feature-list li::before {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: var(--gold);
        }

        .vehicle-actions {
            display: flex;
            gap: 10px;
        }

        .book-btn {
            flex: 1;
            padding: 12px;
            background: var(--gold);
            color: var(--onyx);
            border: none;
            border-radius: 5px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .book-btn:hover {
            background: #c19c2e;
            color: var(--onyx);
            transform: translateY(-2px);
        }

        .details-btn {
            padding: 12px 20px;
            background: transparent;
            color: var(--gold);
            border: 1px solid var(--gold);
            border-radius: 5px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .details-btn:hover {
            background: rgba(212, 175, 55, 0.1);
            transform: translateY(-2px);
        }

        /* No Results */
        .no-results {
            text-align: center;
            padding: 60px 20px;
            grid-column: 1 / -1;
        }

        .no-results i {
            font-size: 4rem;
            color: var(--gold);
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .no-results h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            color: var(--platinum);
            margin-bottom: 10px;
        }

        /* Category Navigation */
        .category-nav {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 40px 0;
            flex-wrap: wrap;
        }

        .category-btn {
            padding: 10px 25px;
            background: var(--carbon);
            color: var(--platinum);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .category-btn:hover,
        .category-btn.active {
            background: var(--gold);
            color: var(--onyx);
            border-color: var(--gold);
        }

        /* Statistics */
        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 60px 0;
        }

        .stat-card {
            background: var(--carbon);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: var(--gold);
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 15px;
        }

        .stat-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            color: var(--gold);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stat-label {
            color: var(--platinum);
            font-size: 1rem;
            opacity: 0.8;
        }

        /* Footer */
        footer {
            background: linear-gradient(rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.9)), 
                       url('https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            color: var(--platinum);
            padding: 50px 0 30px;
            border-top: 1px solid var(--glass-border);
            margin-top: 80px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h4 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            color: var(--gold);
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: var(--platinum);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--gold);
            padding-left: 5px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--platinum);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--gold);
            color: var(--onyx);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid var(--glass-border);
            color: rgba(229, 228, 226, 0.6);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero-title {
                font-size: 3.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 992px) {
            .vehicle-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
            
            .filter-controls {
                grid-template-columns: 1fr;
            }
            
            .hero-title {
                font-size: 3rem;
            }
        }

        @media (max-width: 768px) {
            .full-page-hero {
                height: 100vh;
                background-attachment: scroll;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .view-fleet-btn {
                padding: 12px 30px;
                font-size: 1rem;
            }
            
            .vehicle-card {
                margin: 0 auto;
                max-width: 100%;
            }
            
            .vehicle-actions {
                flex-direction: column;
            }
            
            .category-nav {
                gap: 5px;
            }
            
            .category-btn {
                padding: 8px 15px;
                font-size: 0.9rem;
            }
            
            .stats-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .vehicle-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-section {
                padding: 20px;
            }
            
            .filter-buttons {
                flex-direction: column;
            }
            
            .filter-btn,
            .reset-btn {
                width: 100%;
            }
            
            .full-page-hero {
                padding: 0 15px;
            }
        }

        /* Parallax Effect for Hero */
        @media (min-width: 768px) {
            .full-page-hero {
                background-attachment: fixed;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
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
                        <a class="nav-link active" aria-current="page" href="main.php">Home</a>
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
                        <a class="nav-link" href="vehicles.php">Vehicle</a>
                    </li>
                </ul>

                
               
            </div>
        </div>
    </nav>

    <!-- Full Page Hero -->
    <section class="full-page-hero" id="hero">
        <div class="hero-content">
            <h1 class="hero-title">Premium Vehicle Fleet</h1>
            <p class="hero-subtitle">Experience luxury and comfort with our extensive collection of premium vehicles tailored for your every journey</p>
            <a href="#vehicle-fleet" class="view-fleet-btn">
                <i class="fas fa-arrow-down me-2"></i> VIEW FLEET
            </a>
        </div>
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down fa-2x"></i>
        </div>
    </section>

    <!-- Main Content -->
    <div class="main-container" id="vehicle-fleet">
        <!-- Category Navigation -->
        <div class="category-nav">
            <button class="category-btn active" data-category="all">All Vehicles</button>
            <button class="category-btn" data-category="sedan">Sedan</button>
            <button class="category-btn" data-category="mpv">MPV</button>
            <button class="category-btn" data-category="suv">SUV</button>
            <button class="category-btn" data-category="van">Van</button>
            <button class="category-btn" data-category="bus">Bus</button>
            <button class="category-btn" data-category="luxury">Luxury</button>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <h2 class="filter-title">Find Your Perfect Vehicle</h2>
            <div class="filter-controls">
                <div class="filter-group">
                    <label for="vehicle-type">Vehicle Type</label>
                    <select id="vehicle-type" class="filter-select">
                        <option value="all">All Types</option>
                        <option value="sedan">Sedan</option>
                        <option value="mpv">MPV</option>
                        <option value="suv">SUV</option>
                        <option value="van">Van</option>
                        <option value="bus">Bus</option>
                        <option value="luxury">Luxury</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="passenger-capacity">Passenger Capacity</label>
                    <select id="passenger-capacity" class="filter-select">
                        <option value="all">Any Capacity</option>
                        <option value="1-4">1-4 Passengers</option>
                        <option value="5-7">5-7 Passengers</option>
                        <option value="8-12">8-12 Passengers</option>
                        <option value="13+">13+ Passengers</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="price-range">Price Range</label>
                    <select id="price-range" class="filter-select">
                        <option value="all">Any Price</option>
                        <option value="0-150">Under RM 150/day</option>
                        <option value="151-300">RM 151 - 300/day</option>
                        <option value="301-500">RM 301 - 500/day</option>
                        <option value="501+">Above RM 500/day</option>
                    </select>
                </div>
            </div>
            
            <div class="filter-buttons">
                <button class="filter-btn" id="apply-filters">
                    <i class="fas fa-search me-2"></i> Search Vehicles
                </button>
                <button class="reset-btn" id="reset-filters">
                    <i class="fas fa-redo me-2"></i> Reset Filters
                </button>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-section">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-car"></i>
                </div>
                <div class="stat-number" id="total-vehicles">25</div>
                <div class="stat-label">Total Vehicles</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">150+</div>
                <div class="stat-label">Passenger Capacity</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-number">4.9</div>
                <div class="stat-label">Customer Rating</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number">24/7</div>
                <div class="stat-label">Service Available</div>
            </div>
        </div>

        <!-- Vehicle Grid -->
        <div class="vehicle-grid" id="vehicle-grid">
            <!-- Vehicles will be dynamically loaded here -->
        </div>

        <!-- No Results Message (Hidden by default) -->
        <div class="no-results" id="no-results" style="display: none;">
            <i class="fas fa-car"></i>
            <h3>No Vehicles Found</h3>
            <p>Try adjusting your filters to find more vehicles.</p>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <i class="fas fa-crown"></i>MyTravels
                    </div>
                    <p>Premium transportation services with luxury vehicles and professional chauffeurs.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="https://wa.me/+60193177485"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="main.php">Home</a></li>
                        <li><a href="#hero">Back to Top</a></li>
                        <li><a href="booking.php">Book Now</a></li>
                        <li><a href="aboutus.php">About Us</a></li>
                        <li><a href="contactus.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Vehicle Categories</h4>
                    <ul class="footer-links">
                        <li><a href="#" data-category="sedan">Sedan Vehicles</a></li>
                        <li><a href="#" data-category="mpv">MPV Vehicles</a></li>
                        <li><a href="#" data-category="suv">SUV Vehicles</a></li>
                        <li><a href="#" data-category="van">Van Vehicles</a></li>
                        <li><a href="#" data-category="bus">Bus Vehicles</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i> Kuala Lumpur, Malaysia</li>
                        <li><i class="fas fa-phone me-2"></i> +60 12-345 6789</li>
                        <li><i class="fas fa-envelope me-2"></i> info@mytravels.com</li>
                        <li><i class="fas fa-clock me-2"></i> 24/7 Service Available</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                &copy; 2025 MyTravels. All rights reserved. | Premium Transportation Services
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Vehicle Data with working Unsplash images
        const vehicles = [
            {
                id: 1,
                name: "Toyota Vios",
                category: "sedan",
                type: "sedan",
                passengers: 4,
                price: 100,
                image: "https://images.unsplash.com/photo-1494976388531-d1058494cdd8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                features: ["Air Conditioning", "Bluetooth Audio", "Fuel Efficient", "Professional Driver"],
                specs: {
                    seats: 4,
                    luggage: 2,
                    transmission: "Automatic",
                    fuel: "Petrol"
                },
                featured: false
            },
            {
                id: 2,
                name: "Honda City",
                category: "sedan",
                type: "sedan",
                passengers: 4,
                price: 120,
                image: "https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                features: ["Premium Audio", "Climate Control", "Leather Seats", "GPS Navigation"],
                specs: {
                    seats: 4,
                    luggage: 3,
                    transmission: "Automatic",
                    fuel: "Petrol"
                },
                featured: true
            },
            {
                id: 3,
                name: "Toyota Alphard",
                category: "mpv",
                type: "mpv",
                passengers: 7,
                price: 350,
                image: "https://images.unsplash.com/photo-1553440569-bcc63803a83d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                features: ["Executive Seating", "Entertainment System", "Privacy Glass", "Refreshments"],
                specs: {
                    seats: 7,
                    luggage: 5,
                    transmission: "Automatic",
                    fuel: "Petrol"
                },
                featured: true
            },
            {
                id: 4,
                name: "Proton X70",
                category: "suv",
                type: "suv",
                passengers: 5,
                price: 180,
                image: "https://images.unsplash.com/photo-1563720223485-8d6d5c57d1a9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                features: ["4WD Capability", "Panoramic Sunroof", "Premium Sound", "Heated Seats"],
                specs: {
                    seats: 5,
                    luggage: 4,
                    transmission: "Automatic",
                    fuel: "Petrol"
                },
                featured: false
            },
            {
                id: 5,
                name: "Mercedes S-Class",
                category: "luxury",
                type: "sedan",
                passengers: 4,
                price: 600,
                image: "https://images.unsplash.com/photo-1555212697-194d092e3b8f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                features: ["Massage Seats", "Night Vision", "Burmester Audio", "Executive Chauffeur"],
                specs: {
                    seats: 4,
                    luggage: 3,
                    transmission: "Automatic",
                    fuel: "Petrol"
                },
                featured: true
            },
            {
                id: 6,
                name: "Toyota Hiace",
                category: "van",
                type: "van",
                passengers: 12,
                price: 280,
                image: "https://images.unsplash.com/photo-1583121274602-3e2820c69888?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                features: ["Spacious Interior", "Dual Air Conditioning", "Ample Storage", "Professional Driver"],
                specs: {
                    seats: 12,
                    luggage: 8,
                    transmission: "Manual",
                    fuel: "Diesel"
                },
                featured: false
            },
            {
                id: 7,
                name: "BMW 7 Series",
                category: "luxury",
                type: "sedan",
                passengers: 4,
                price: 550,
                image: "https://images.unsplash.com/photo-1555212697-194d092e3b8f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                features: ["Gesture Control", "Executive Lounge", "Ambient Lighting", "Personal Butler"],
                specs: {
                    seats: 4,
                    luggage: 3,
                    transmission: "Automatic",
                    fuel: "Petrol"
                },
                featured: true
            },
            {
                id: 8,
                name: "Proton Saga",
                category: "sedan",
                type: "sedan",
                passengers: 4,
                price: 90,
                image: "https://images.unsplash.com/photo-1494976388531-d1058494cdd8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                features: ["Economical", "Air Conditioning", "Basic Audio", "Reliable Service"],
                specs: {
                    seats: 4,
                    luggage: 2,
                    transmission: "Manual",
                    fuel: "Petrol"
                },
                featured: false
            },
            {
                id: 9,
                name: "Hyundai Staria",
                category: "mpv",
                type: "mpv",
                passengers: 7,
                price: 250,
                image: "https://images.unsplash.com/photo-1553440569-bcc63803a83d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                features: ["Modern Design", "Premium Seats", "Large Windows", "Family Friendly"],
                specs: {
                    seats: 7,
                    luggage: 4,
                    transmission: "Automatic",
                    fuel: "Diesel"
                },
                featured: false
            },
            {
                id: 10,
                name: "45-Seater Coach",
                category: "bus",
                type: "bus",
                passengers: 45,
                price: 800,
                image: "https://images.unsplash.com/photo-1506929562872-bb421503ef21?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                features: ["Onboard Restroom", "Reclining Seats", "Entertainment System", "Professional Crew"],
                specs: {
                    seats: 45,
                    luggage: 30,
                    transmission: "Manual",
                    fuel: "Diesel"
                },
                featured: false
            }
        ];

        // DOM Elements
        const vehicleGrid = document.getElementById('vehicle-grid');
        const noResults = document.getElementById('no-results');
        const totalVehicles = document.getElementById('total-vehicles');
        const categoryBtns = document.querySelectorAll('.category-btn');
        const applyFiltersBtn = document.getElementById('apply-filters');
        const resetFiltersBtn = document.getElementById('reset-filters');
        const vehicleTypeFilter = document.getElementById('vehicle-type');
        const passengerFilter = document.getElementById('passenger-capacity');
        const priceFilter = document.getElementById('price-range');

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            displayVehicles(vehicles);
            totalVehicles.textContent = vehicles.length;
            
            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.luxury-navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        });

        // Display Vehicles
        function displayVehicles(vehiclesToShow) {
            vehicleGrid.innerHTML = '';
            
            if (vehiclesToShow.length === 0) {
                noResults.style.display = 'block';
                return;
            }
            
            noResults.style.display = 'none';
            
            vehiclesToShow.forEach(vehicle => {
                const vehicleCard = createVehicleCard(vehicle);
                vehicleGrid.appendChild(vehicleCard);
            });
        }

        // Create Vehicle Card
        function createVehicleCard(vehicle) {
            const card = document.createElement('div');
            card.className = `vehicle-card ${vehicle.featured ? 'featured' : ''}`;
            
            let featuredBadge = '';
            if (vehicle.featured) {
                featuredBadge = '<div class="featured-badge">Featured</div>';
            }
            
            card.innerHTML = `
                ${featuredBadge}
                <img src="${vehicle.image}" alt="${vehicle.name}" class="vehicle-image" 
                     onerror="this.src='https://images.unsplash.com/photo-1494976388531-d1058494cdd8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'">
                <div class="vehicle-content">
                    <div class="vehicle-header">
                        <h3 class="vehicle-name">${vehicle.name}</h3>
                        <span class="vehicle-category">${vehicle.category.toUpperCase()}</span>
                    </div>
                    
                    <div class="vehicle-price">
                        From <span>RM ${vehicle.price}/day</span>
                    </div>
                    
                    <div class="vehicle-specs">
                        <div class="spec-item">
                            <i class="fas fa-users"></i>
                            <span>${vehicle.specs.seats} Seats</span>
                        </div>
                        <div class="spec-item">
                            <i class="fas fa-suitcase"></i>
                            <span>${vehicle.specs.luggage} Luggage</span>
                        </div>
                        <div class="spec-item">
                            <i class="fas fa-cog"></i>
                            <span>${vehicle.specs.transmission}</span>
                        </div>
                    </div>
                    
                    <div class="vehicle-features">
                        <ul class="feature-list">
                            ${vehicle.features.map(feature => `<li>${feature}</li>`).join('')}
                        </ul>
                    </div>
                    
                    <div class="vehicle-actions">
                        <a href="booking.php?vehicle=${vehicle.id}" class="book-btn">
                            <i class="fas fa-calendar-check"></i> Book Now
                        </a>
                        <a href="#" class="details-btn" onclick="showVehicleDetails(${vehicle.id})">
                            <i class="fas fa-info-circle"></i> Details
                        </a>
                    </div>
                </div>
            `;
            
            return card;
        }

        // Filter Functions
        function filterVehicles() {
            const typeValue = vehicleTypeFilter.value;
            const passengerValue = passengerFilter.value;
            const priceValue = priceFilter.value;
            const activeCategory = document.querySelector('.category-btn.active').dataset.category;
            
            let filtered = vehicles.filter(vehicle => {
                // Category filter
                if (activeCategory !== 'all' && vehicle.category !== activeCategory) {
                    return false;
                }
                
                // Type filter
                if (typeValue !== 'all' && vehicle.type !== typeValue) {
                    return false;
                }
                
                // Passenger filter
                if (passengerValue !== 'all') {
                    const [min, max] = passengerValue.split('-').map(str => {
                        if (str.includes('+')) return parseInt(str) || Infinity;
                        return parseInt(str);
                    });
                    
                    if (vehicle.passengers < min || vehicle.passengers > max) {
                        return false;
                    }
                }
                
                // Price filter
                if (priceValue !== 'all') {
                    const [min, max] = priceValue.split('-').map(str => {
                        if (str.includes('+')) return parseInt(str) || Infinity;
                        return parseInt(str);
                    });
                    
                    if (vehicle.price < min || vehicle.price > max) {
                        return false;
                    }
                }
                
                return true;
            });
            
            displayVehicles(filtered);
        }

        // Category Navigation
        categoryBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                categoryBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                filterVehicles();
            });
        });

        // Apply Filters
        applyFiltersBtn.addEventListener('click', filterVehicles);

        // Reset Filters
        resetFiltersBtn.addEventListener('click', function() {
            vehicleTypeFilter.value = 'all';
            passengerFilter.value = 'all';
            priceFilter.value = 'all';
            
            categoryBtns.forEach(btn => btn.classList.remove('active'));
            categoryBtns[0].classList.add('active');
            
            displayVehicles(vehicles);
        });

        // Footer category links
        document.querySelectorAll('.footer-links a[data-category]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const category = this.dataset.category;
                
                categoryBtns.forEach(btn => btn.classList.remove('active'));
                document.querySelector(`.category-btn[data-category="${category}"]`).classList.add('active');
                
                filterVehicles();
                window.scrollTo({ top: document.getElementById('vehicle-fleet').offsetTop - 100, behavior: 'smooth' });
            });
        });

        // Show Vehicle Details
        function showVehicleDetails(vehicleId) {
            const vehicle = vehicles.find(v => v.id === vehicleId);
            if (!vehicle) return;
            
            alert(`Vehicle Details:\n\n` +
                  `Name: ${vehicle.name}\n` +
                  `Category: ${vehicle.category.toUpperCase()}\n` +
                  `Passengers: ${vehicle.passengers}\n` +
                  `Luggage Capacity: ${vehicle.specs.luggage}\n` +
                  `Transmission: ${vehicle.specs.transmission}\n` +
                  `Fuel: ${vehicle.specs.fuel}\n` +
                  `Price: RM ${vehicle.price}/day\n\n` +
                  `Features:\n${vehicle.features.join('\n')}`);
        }

        // Smooth scrolling for "View Fleet" button
        document.querySelector('.view-fleet-btn').addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });

        // Smooth scrolling for all anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    e.preventDefault();
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>