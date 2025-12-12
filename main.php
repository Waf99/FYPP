<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyTravel | Luxury Transportation</title>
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

       
        .hero-header {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
            position: relative;
        }
        
        .header-content {
            max-width: 800px;
            margin-top: 60px;
        }
        
        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4rem;
            margin-bottom: 20px;
            letter-spacing: 2px;
            font-weight: 700;
            text-transform: uppercase;
        }
        
        h1 span {
            color: var(--gold);
        }
        
        .hero-header p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            line-height: 1.6;
            max-width: 700px;
        }
        
        .cta-button {
            display: inline-block;
            background: var(--gold);
            color: var(--onyx);
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid var(--gold);
            letter-spacing: 1px;
        }
        
        .cta-button:hover {
            background: transparent;
            color: var(--gold);
        }

        .scroll-down {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 2px;
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            text-decoration: none;
        }
        
        .scroll-down i {
            margin-top: 10px;
            font-size: 1.5rem;
            color: var(--gold);
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-10px);}
            60% {transform: translateY(-5px);}
        }

       
        .services-section {
            padding: 100px 0;
            background: var(--onyx);
            position: relative;
        }
        
        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 60px;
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
            margin: 15px auto 0;
        }

        .slider-container {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .slider {
            display: flex;
            transition: transform 0.5s ease-in-out;
            height: 500px;
        }
        
        .slide {
            min-width: 100%;
            position: relative;
        }
        
        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .slide-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(10, 10, 10, 0.85);
            color: white;
            padding: 30px;
            backdrop-filter: blur(5px);
            border-top: 1px solid var(--glass-border);
        }
        
        .slide-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--gold);
            font-weight: 600;
        }
        
        .slide-description {
            margin-bottom: 20px;
            line-height: 1.6;
            font-weight: 300;
        }
        
        .price-tag {
            display: inline-block;
            background: var(--gold);
            color: var(--onyx);
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 1.2rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid var(--gold);
        }
        
        .price-tag:hover {
            background: transparent;
            color: var(--gold);
        }
        
        .slider-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
            z-index: 10;
            padding: 0 20px;
        }
        
        .arrow {
            background: rgba(255, 255, 255, 0.2);
            color: var(--platinum);
            border: none;
            font-size: 1.5rem;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
            border: 1px solid var(--glass-border);
        }
        
        .arrow:hover {
            background: var(--gold);
            color: var(--onyx);
        }
        
        .slider-dots {
            text-align: center;
            margin-top: 20px;
        }
        
        .dot {
            display: inline-block;
            width: 12px;
            height: 12px;
            background: var(--platinum);
            opacity: 0.5;
            border-radius: 50%;
            margin: 0 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .dot.active {
            background: var(--gold);
            opacity: 1;
            transform: scale(1.2);
        }
        
        @media (max-width: 768px) {
            .slider {
                height: 400px;
            }
            
            .slide-title {
                font-size: 1.5rem;
            }
            
            .slide-content {
                padding: 20px;
            }
        }
        
        @media (max-width: 576px) {
            .slider {
                height: 350px;
            }
            
            .slide-title {
                font-size: 1.3rem;
            }
            
            .slide-description {
                font-size: 0.9rem;
            }
            
            .arrow {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
        }

        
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
            .contact-card {
                padding: 30px;
            }
            
            .contact-header h2 {
                font-size: 1.8rem;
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
                     <li class="nav-item">
                        <a class="nav-link" href="review.html">Review Us</a>
                    </li>
                </ul>

                
               
            </div>
        </div>
    </nav>

    
    <header class="hero-header">
        <div class="header-content">
            <h1>Experience <span>My</span> Travel</h1>
            <p>Discover Malaysia in unparalleled comfort with our premium transportation services. From corporate travel to special occasions, we deliver excellence at every turn.</p>
            <a href="#services" class="cta-button">OUR SERVICES</a>
        </div>
        
        <a href="#services" class="scroll-down">
            EXPLORE MORE
            <i class="fas fa-chevron-down"></i>
        </a>
    </header>

    
    <section class="services-section" id="services">
        <h2 class="section-title">Our Premium Services</h2>
        
        <div class="slider-container">
            <div class="slider">
                
                <div class="slide">
                    <img src="https://www.caridestinasi.com/wp-content/uploads/2023/02/1-2.png" alt="Premium Van Service">
                    <div class="slide-content">
                        <h3 class="slide-title">Premium Van Service</h3>
                        <p class="slide-description">Luxury transportation with premium amenities for your comfort. Perfect for corporate travel and special occasions. Experience the pinnacle of travel with our Mercedes-Benz VIP vans featuring ambient lighting and premium leather seating.</p>
                        <a href="booking.php" class="price-tag">RM 280/day</a>
                    </div>
                </div>
      
                <div class="slide">
                    <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Family Van">
                    <div class="slide-content">
                        <h3 class="slide-title">Family Vacation Van</h3>
                        <p class="slide-description">Spacious van for family trips with child seats available. Comfort for up to 35 passengers. Enjoy stress-free family travel with our specially equipped vehicles featuring entertainment systems and climate control.</p>
                        <a href="booking.php" class="price-tag">RM 350/day</a>
                    </div>
                </div>
                
                
                
                <div class="slide">
                    <img src="https://wallpapersok.com/images/high/aesthetic-photograph-at-the-airport-u0t5693l2ut5fl9w.jpg" alt="Airport Transfer">
                    <div class="slide-content">
                        <h3 class="slide-title">Airport Concierge</h3>
                        <p class="slide-description">Reliable airport transfers with flight tracking. Our professional drivers monitor your flight status to ensure timely pickups, with meet-and-greet service available upon request.</p>
                        <a href="booking.php" class="price-tag">RM 170/day</a>
                    </div>
                </div>
                
               
                <div class="slide">
                    <img src="https://wallpapers.com/images/hd/bts-group-photo-sunset-hc8tr143ewld7mad.jpg" alt="Group Transportation">
                    <div class="slide-content">
                        <h3 class="slide-title">Group Transportation</h3>
                        <p class="slide-description">Ideal for tours, company outings, and group events. Capacity for 12 passengers. Our luxury coaches come equipped with WiFi, refreshments, and premium sound systems.</p>
                        <a href="booking.php" class="price-tag">RM 180/day</a>
                    </div>
                </div>

                 <div class="slide">
                    <img src="https://wallpapers.com/images/hd/bts-group-photo-sunset-hc8tr143ewld7mad.jpg" alt="Group Transportation">
                    <div class="slide-content">
                        <h3 class="slide-title">Vehicles Rental</h3>
                        <p class="slide-description">We Provide 3 Types of car. Click the button below to see our car category.</p>
                        <a href="vehicles.php" class="price-tag">Based on type of vehicles</a>
                    </div>
                </div>
            </div>
             
            
            
            <div class="slider-nav">
                <button class="arrow prev"><i class="fas fa-chevron-left"></i></button>
                <button class="arrow next"><i class="fas fa-chevron-right"></i></button>
            </div>
            
           
            <div class="slider-dots">
                <span class="dot active"></span>
                <span class="dot"></span>
                <span class="dot"></span>
                <span class="dot"></span>
                <span class="dot"></span>
            </div>
        </div>
    </section>

    <!-- kaki wafri -->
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

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navbar scroll effect hehe
        // kecikkan atau mengubah gaya navbar ketika user scroll ke bawah.
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.luxury-navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Smooth dropdown meow  animations rawr
        //tambah animasi lancar pada dropdown untuk tampak lebih cantik.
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

        // Slider functionality ermmm
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.querySelector('.slider');
            const slides = document.querySelectorAll('.slide');
            const prevBtn = document.querySelector('.prev');
            const nextBtn = document.querySelector('.next');
            const dots = document.querySelectorAll('.dot');
            
            let currentIndex = 0;
            const slideCount = slides.length;
            
            //gerakkan slider secara  kiri menggunakan CSS punya style
            function updateSlider() {
                slider.style.transform = `translateX(-${currentIndex * 100}%)`;
                
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentIndex);
                });
            }
            
            function nextSlide() {
                currentIndex = (currentIndex + 1) % slideCount;
                updateSlider();
            }
            
            function prevSlide() {
                currentIndex = (currentIndex - 1 + slideCount) % slideCount;
                updateSlider();
            }
            
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    currentIndex = index;
                    updateSlider();
                });
            });
            
            nextBtn.addEventListener('click', nextSlide);
            prevBtn.addEventListener('click', prevSlide);
            
            // Auto slide (optional)
            //Slide automatik setiap 5 saat
            setInterval(nextSlide, 5000);
        });
    </script>
</body>
</html>