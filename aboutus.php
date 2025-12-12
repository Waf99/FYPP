<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | MyTravels</title>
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

        /* Navbar styles */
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

        /* ============ ABOUT HERO SECTION ============ */
        .about-hero {
            height: 70vh;
            background: linear-gradient(rgba(10, 10, 10, 0.7), rgba(10, 10, 10, 0.7)), 
                        url('https://images.unsplash.com/photo-1462396881884-de2c07cb95ed?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2080&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .about-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, transparent 0%, rgba(212, 175, 55, 0.1) 100%);
        }

        .about-hero-content {
            max-width: 800px;
            padding: 0 20px;
            z-index: 1;
        }

        .about-hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4rem;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 20px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .about-hero p {
            font-size: 1.2rem;
            line-height: 1.6;
            margin-bottom: 30px;
            max-width: 700px;
        }

        .gold-divider {
            width: 100px;
            height: 2px;
            background: var(--gold);
            margin: 20px auto;
        }

        /* ============ OUR STORY SECTION ============ */
        .our-story {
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

        .timeline {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 0;
        }

        .timeline::after {
            content: '';
            position: absolute;
            width: 2px;
            background: var(--gold);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -1px;
        }

        .timeline-item {
            padding: 10px 40px;
            position: relative;
            width: 50%;
            box-sizing: border-box;
        }

        .timeline-item::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: var(--gold);
            border-radius: 50%;
            top: 30px;
            z-index: 1;
        }

        .left {
            left: 0;
            text-align: right;
        }

        .right {
            left: 50%;
            text-align: left;
        }

        .left::after {
            right: -10px;
        }

        .right::after {
            left: -10px;
        }

        .timeline-content {
            padding: 20px;
            background: rgba(26, 26, 26, 0.7);
            border: 1px solid var(--glass-border);
            border-radius: 5px;
            backdrop-filter: blur(5px);
        }

        .timeline-year {
            font-family: 'Cormorant Garamond', serif;
            color: var(--gold);
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .timeline-title {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--platinum);
        }

        /* ============ OUR TEAM SECTION ============ */
        .our-team {
            padding: 100px 0;
            background: linear-gradient(rgba(10, 10, 10, 0.9), rgba(10, 10, 10, 0.9)), 
                        url('https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80');
            background-size: cover;
            background-attachment: fixed;
            position: relative;
        }

        .team-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .team-card {
            background: rgba(26, 26, 26, 0.7);
            border: 1px solid var(--glass-border);
            border-radius: 5px;
            overflow: hidden;
            transition: all 0.4s ease;
            backdrop-filter: blur(5px);
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            border-color: var(--gold);
        }

        .team-img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .team-info {
            padding: 25px;
            text-align: center;
        }

        .team-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: var(--gold);
            margin-bottom: 5px;
        }

        .team-position {
            color: var(--platinum);
            opacity: 0.7;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .team-social {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .team-social a {
            color: var(--platinum);
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .team-social a:hover {
            background: var(--gold);
            color: var(--onyx);
            transform: translateY(-3px);
        }

        /* ============ OUR VALUES SECTION ============ */
        .our-values {
            padding: 100px 0;
            background: var(--onyx);
        }

        .values-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-top: 50px;
        }

        .value-card {
            text-align: center;
            padding: 30px;
            background: rgba(26, 26, 26, 0.7);
            border: 1px solid var(--glass-border);
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .value-card:hover {
            border-color: var(--gold);
            transform: translateY(-5px);
        }

        .value-icon {
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 20px;
        }

        .value-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--platinum);
        }

        /* ============ TESTIMONIALS SECTION ============ */
        .testimonials {
            padding: 100px 0;
            background: linear-gradient(rgba(10, 10, 10, 0.9), rgba(10, 10, 10, 0.9)), 
                        url('https://images.unsplash.com/photo-1499678329028-101435549a4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-attachment: fixed;
        }

        .testimonial-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .testimonial-slider {
            position: relative;
            overflow: hidden;
            margin-top: 50px;
        }

        .testimonial-track {
            display: flex;
            transition: transform 0.5s ease;
        }

        .testimonial-slide {
            min-width: 100%;
            padding: 0 20px;
            box-sizing: border-box;
        }

        .testimonial-card {
            background: rgba(26, 26, 26, 0.7);
            border: 1px solid var(--glass-border);
            border-radius: 5px;
            padding: 40px;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
            backdrop-filter: blur(5px);
        }

        .testimonial-text {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 30px;
            font-style: italic;
            position: relative;
        }

        .testimonial-text::before,
        .testimonial-text::after {
            content: '"';
            font-size: 3rem;
            color: var(--gold);
            opacity: 0.3;
            position: absolute;
        }

        .testimonial-text::before {
            top: -20px;
            left: -15px;
        }

        .testimonial-text::after {
            bottom: -40px;
            right: -15px;
        }

        .testimonial-author {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            color: var(--gold);
            margin-bottom: 5px;
        }

        .testimonial-role {
            color: var(--platinum);
            opacity: 0.7;
            font-size: 0.9rem;
        }

        .testimonial-nav {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 10px;
        }

        .testimonial-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--platinum);
            opacity: 0.5;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .testimonial-dot.active {
            background: var(--gold);
            opacity: 1;
            transform: scale(1.2);
        }

        /* ============ RESPONSIVE ADJUSTMENTS ============ */
        @media (max-width: 768px) {
            .about-hero h1 {
                font-size: 2.5rem;
            }

            .timeline::after {
                left: 31px;
            }

            .timeline-item {
                width: 100%;
                padding-left: 70px;
                padding-right: 25px;
            }

            .timeline-item::after {
                left: 21px;
            }

            .left, .right {
                left: 0;
                text-align: left;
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
    <!-- Luxury Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark luxury-navbar fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <i class="fas fa-crown me-2"></i>MYTRAVELS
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
                        <a class="nav-link" href="main.php">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="aboutus.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contactus.php">Contact</a>
                    </li>
                </ul>
                
               
            </div>
        </div>
    </nav>

  
   

    <!-- Our Team Section -->
    <section class="our-team">
        <div class="team-container">
            <h2 class="section-title">Meet Our Big Bosses</h2>
            <p class="text-center mb-5">The passionate professionals who make every journey exceptional</p>
            
            <div class="team-grid">
                <div class="team-card">
                    
                    <div class="team-info">
                        <h3 class="team-name">Mr. Syed Hazmi</h3>
                        <br>
                        <p class="team-position">Founder & CEO</p>
                    </div>
                </div>
                
                <div class="team-card">   
                    <div class="team-info">
                        <h3 class="team-name">Mr. Wafri Syahiran</h3>
                        <br>
                        <p class="team-position">Chief Financial Officer</p>
                    </div>
                    <br>
                    <br>
                </div>
                 <div class="team-card">
                    <div class="team-info">
                        <h3 class="team-name">Mr. Syed Farihin</h3>
                        <br>
                        <p class="team-position">Chief Operations Officer</p>
                    </div>
                </div>
                
                <div class="team-card">
                    <div class="team-info">
                        <h3 class="team-name">Mr. Ridhwan Arman</h3>
                        <br>
                        <p class="team-position">Head Chauffeur</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values Section -->
    <section class="our-values">
        <div class="values-container">
            <h2 class="section-title">Our Core Values</h2>
            <p class="text-center mb-5">The principles that guide every decision we make</p>
            
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 class="value-title">Excellence</h3>
                    <p>We pursue perfection in every detail, from vehicle maintenance to client interactions, setting industry standards.</p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="value-title">Integrity</h3>
                    <p>Honest communication and ethical business practices form the foundation of all our relationships.</p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="value-title">Passion</h3>
                    <p>Our team's genuine enthusiasm for service transforms ordinary trips into memorable experiences.</p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3 class="value-title">Innovation</h3>
                    <p>We continuously evolve our services to anticipate and exceed our clients' changing needs.</p>
                </div>
            </div>
        </div>
    </section>
     
    <script>
        
    </script>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="testimonial-container">
            <h2 class="section-title">Client Testimonials</h2>
            <p class="text-center mb-5">Hear what our valued clients say about their experiences</p>
            
            <div class="testimonial-slider">
                <div class="testimonial-track">
                    <div class="testimonial-slide">
                        <div class="testimonial-card">
                            <p class="testimonial-text">MyTravels transformed our corporate transportation needs. Their attention to detail and reliability have made them an indispensable partner for our executive team.</p>
                            <h4 class="testimonial-author">Dato' Sri Amir</h4>
                            <p class="testimonial-role">CEO, Maju Holdings</p>
                        </div>
                    </div>
                    
                    <div class="testimonial-slide">
                        <div class="testimonial-card">
                            <p class="testimonial-text">For our wedding, we wanted perfection - and MyTravel delivered. Their luxury vans and professional chauffeurs made our special day even more memorable.</p>
                            <h4 class="testimonial-author">Nurul &amp; Hafiz</h4>
                            <p class="testimonial-role">Wedding Clients</p>
                        </div>
                    </div>
                    
                    <div class="testimonial-slide">
                        <div class="testimonial-card">
                            <p class="testimonial-text">As frequent business travelers, we appreciate MyTravel's consistency across all their services. Their airport transfers are always punctual and their vehicles immaculate.</p>
                            <h4 class="testimonial-author">Emily Wong</h4>
                            <p class="testimonial-role">Director, Global Ventures</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-nav">
                    <div class="testimonial-dot active"></div>
                    <div class="testimonial-dot"></div>
                    <div class="testimonial-dot"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- kaki zul pahit, zakir ckp -->
     <footer>
        <div class="footer-container">
            <div class="footer-logo">
                <i class="fas fa-crown me-2"></i>MYTRAVELS
            </div>
            <div class="footer-links">
                <a href="main.php">Home</a>
                <a href="main.php">Services</a>
                <a href="aboutus.php">About</a>
                <a href="contactus.php">Contact</a>
            </div>
            <div class="copyright">
                &copy; 2025 MyTravels. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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

        // Testimonial Slider
        document.addEventListener('DOMContentLoaded', function() {
            const track = document.querySelector('.testimonial-track');
            const slides = document.querySelectorAll('.testimonial-slide');
            const dots = document.querySelectorAll('.testimonial-dot');
            
            let currentIndex = 0;
            const slideCount = slides.length;
            
            function updateSlider() {
                track.style.transform = `translateX(-${currentIndex * 100}%)`;
                
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentIndex);
                });
            }
            
            function nextSlide() {
                currentIndex = (currentIndex + 1) % slideCount;
                updateSlider();
            }
            
            // Auto slide
            setInterval(nextSlide, 5000);
            
            // Dot navigation
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    currentIndex = index;
                    updateSlider();
                });
            });
        });
    </script>
    </body>
</html>