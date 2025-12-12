<?php
session_start();
require 'database.php'; // Include your database connection

// Process registration form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if terms were accepted
    if (!isset($_POST['accept_terms']) || $_POST['accept_terms'] !== 'accepted') {
        $error = "You must accept the Terms & Conditions to register!";
    } else {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $confirm_password = trim($_POST['confirm-password']);

        // Basic validation
        if ($password !== $confirm_password) {
            $error = "Passwords do not match!";
        } else if (strlen($password) < 6) {
            $error = "Password must be at least 6 characters long!";
        } else {
            try {
                // Check if email already exists
                $check_sql = "SELECT id FROM users WHERE email = ?";
                $check_stmt = $pdo->prepare($check_sql);
                $check_stmt->execute([$email]);
                
                if ($check_stmt->fetch()) {
                    $error = "Email already registered!";
                } else {
                    // Hash the password for security
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Insert user into database
                    $sql = "INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$name, $email, $hashed_password]);
                    
                    // Set success flag
                    $success = true;
                    
                    // Optional: Auto-login after registration
                    $_SESSION['user_id'] = $pdo->lastInsertId();
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;
                }
                
            } catch(PDOException $e) {
                $error = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyTravels - Register</title>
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
            display: flex;
            flex-direction: column;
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

        /* Registration Container */
        .registration-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
            flex: 1;
        }

        .registration-card {
            background: rgba(26, 26, 26, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        .registration-card:hover {
            transform: translateY(-5px);
        }

        .registration-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .registration-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 10px;
            letter-spacing: 2px;
        }

        .registration-header h2 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 400;
            font-size: 1.2rem;
            color: var(--platinum);
            margin-bottom: 15px;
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
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: var(--platinum);
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--glass-border);
            border-radius: 5px;
            color: var(--platinum);
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.2);
        }

        .form-group input::placeholder {
            color: rgba(229, 228, 226, 0.5);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 42px;
            color: var(--platinum);
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.3s ease;
        }

        .password-toggle:hover {
            opacity: 1;
        }

        /* Error Message */
        .error-message {
            background: rgba(155, 17, 30, 0.2);
            border: 1px solid var(--ruby);
            color: #ff6b6b;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        /* Not Robot Verification */
        .robot-verification {
            margin: 25px 0;
            padding: 20px;
            background: rgba(30, 30, 30, 0.7);
            border-radius: 8px;
            border: 1px solid var(--glass-border);
        }

        .robot-verification h4 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--gold);
            margin-bottom: 15px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            padding: 12px 15px;
            border: 1px solid var(--glass-border);
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .checkbox-container:hover {
            border-color: var(--gold);
            background: rgba(212, 175, 55, 0.05);
        }

        .checkbox-container.verified {
            border-color: var(--emerald);
            background: rgba(27, 94, 32, 0.1);
        }

        .checkbox-custom {
            width: 20px;
            height: 20px;
            border: 2px solid var(--platinum);
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .checkbox-custom.checked {
            background: var(--emerald);
            border-color: var(--emerald);
        }

        .checkbox-custom.checked::after {
            content: '✓';
            color: white;
            font-weight: bold;
        }

        .checkbox-text {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .robot-icon {
            font-size: 1.2rem;
            color: var(--platinum);
        }

        /* Buttons */
        .register-button {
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
            margin-top: 10px;
            letter-spacing: 1px;
        }

        .register-button:hover:not(:disabled) {
            background: var(--dark-emerald);
            transform: translateY(-2px);
        }

        .register-button:disabled {
            background: rgba(27, 94, 32, 0.5);
            cursor: not-allowed;
            transform: none;
        }

        /* Success Message */
        .success-message {
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            background: rgba(27, 94, 32, 0.2);
            border: 1px solid var(--emerald);
            border-radius: 5px;
            color: var(--platinum);
            display: none;
        }

        .success-message.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Privacy Notice */
        .privacy-notice {
            text-align: center;
            margin-top: 25px;
            padding: 15px;
            background: rgba(30, 30, 30, 0.7);
            border-radius: 8px;
            border: 1px solid var(--glass-border);
            font-size: 0.9rem;
            color: rgba(229, 228, 226, 0.8);
        }

        .privacy-notice i {
            color: var(--gold);
            margin-right: 8px;
        }

        /* Login Link */
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: rgba(229, 228, 226, 0.8);
        }

        .login-link a {
            color: var(--gold);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Terms & Conditions Popup */
        .terms-popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            display: none;
        }

        .terms-popup-overlay.active {
            display: flex;
        }

        .terms-popup-content {
            background: rgba(26, 26, 26, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--gold);
            border-radius: 15px;
            padding: 30px;
            width: 90%;
            max-width: 700px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            animation: popupAppear 0.3s ease-out;
        }

        @keyframes popupAppear {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .terms-popup-header {
            border-bottom: 2px solid var(--gold);
            padding-bottom: 15px;
            margin-bottom: 20px;
            text-align: center;
        }

        .terms-popup-header h2 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--gold);
            font-size: 2rem;
            margin: 0;
        }

        .terms-content {
            max-height: 400px;
            overflow-y: auto;
            padding: 20px;
            border: 1px solid var(--glass-border);
            border-radius: 8px;
            margin-bottom: 25px;
            background: rgba(30, 30, 30, 0.7);
            line-height: 1.6;
        }

        .terms-content h3 {
            color: var(--gold);
            margin: 20px 0 10px 0;
            font-size: 1.3rem;
            font-family: 'Cormorant Garamond', serif;
        }

        .terms-content p {
            margin-bottom: 15px;
            color: var(--platinum);
        }

        .terms-content ul {
            margin: 10px 0 15px 20px;
            color: var(--platinum);
        }

        .terms-content li {
            margin-bottom: 8px;
        }

        .terms-checkbox {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            padding: 15px;
            background: rgba(30, 30, 30, 0.7);
            border-radius: 8px;
            border: 1px solid var(--glass-border);
        }

        .terms-checkbox input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: var(--gold);
        }

        .terms-checkbox label {
            color: var(--platinum);
            font-weight: 500;
            cursor: pointer;
        }

        .terms-buttons {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }

        .terms-button {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 120px;
        }

        .terms-decline {
            background: rgba(155, 17, 30, 0.3);
            color: var(--platinum);
            border: 1px solid var(--ruby);
        }

        .terms-decline:hover {
            background: var(--ruby);
        }

        .terms-accept {
            background: var(--emerald);
            color: var(--platinum);
            border: 1px solid var(--emerald);
        }

        .terms-accept:hover:not(:disabled) {
            background: var(--dark-emerald);
        }

        .terms-accept:disabled {
            background: rgba(27, 94, 32, 0.5);
            cursor: not-allowed;
        }

        /* Scrollbar styling */
        .terms-content::-webkit-scrollbar {
            width: 8px;
        }

        .terms-content::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        .terms-content::-webkit-scrollbar-thumb {
            background: var(--gold);
            border-radius: 4px;
        }

        .terms-content::-webkit-scrollbar-thumb:hover {
            background: #b8941f;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .registration-card {
                padding: 30px;
            }
            
            .registration-header h1 {
                font-size: 2rem;
            }

            .terms-popup-content {
                margin: 20px;
                padding: 20px;
            }

            .terms-buttons {
                flex-direction: column;
            }

            .terms-button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark luxury-navbar">
        <div class="container">
            <a class="navbar-brand" href="main.php">
                <i class="fas fa-crown me-2"></i>MYTRAVELS
            </a>
        </div>
    </nav>

    <!-- Registration Form -->
    <div class="registration-container">
        <div class="registration-card">
            <div class="registration-header">
                <h1>Register Now!!</h1>
                <h2>Be a Member</h2>
                <div class="gold-divider"></div>
                
                <!-- Error Message -->
                <?php if (isset($error)): ?>
                    <div class="error-message show">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Success Message -->
                <?php if (isset($success) && $success): ?>
                    <div class="success-message show" id="success-message">
                        <i class="fas fa-check-circle me-2"></i>
                        Registration successful! Redirecting to login page...
                    </div>
                <?php endif; ?>
            </div>

            <form method="POST" action="" id="registration-form">
                <input type="hidden" name="accept_terms" id="accept_terms" value="">
                
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                    <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                </div>
                
                <div class="form-group">
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password" required>
                </div>

                <!-- Not Robot Verification -->
                <div class="robot-verification">
                    <h4><i class="fas fa-robot"></i> Verification</h4>
                    <div class="checkbox-container" id="robot-checkbox">
                        <div class="checkbox-custom" id="checkbox-custom"></div>
                        <div class="checkbox-text">
                            <i class="fas fa-robot robot-icon"></i>
                            <span>I'm not a robot</span>
                        </div>
                        <i class="fas fa-shield-alt" style="color: var(--gold);"></i>
                    </div>
                </div>

                <button type="button" class="register-button" id="register-button">
                    <i class="fas fa-user-plus me-2"></i>REGISTER
                </button>
                
                <div class="privacy-notice">
                    <i class="fas fa-shield-alt"></i>We will NOT share your personal information.
                </div>
                
                <div class="login-link">
                    Already have an account? <a href="login.php">Login here</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Terms & Conditions Popup -->
    <div class="terms-popup-overlay" id="termsPopup">
        <div class="terms-popup-content">
            <div class="terms-popup-header">
                <h2><i class="fas fa-file-contract me-2"></i>Terms & Conditions</h2>
            </div>
            
            <div class="terms-content">
                <h3>1. Acceptance of Terms</h3>
                <p>By accessing and using MyTravels services, you accept and agree to be bound by the terms and provisions of this agreement. Your use of our platform indicates your acceptance of these terms.</p>
                
                <h3>2. Membership Eligibility</h3>
                <p>You must be at least 18 years old to create an account and use our services. By registering, you represent and warrant that you meet this age requirement.</p>
                
                <h3>3. User Account</h3>
                <p>You must provide accurate information when creating an account.You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. You agree to:</p>
                <ul>
                    <li>Provide accurate and complete registration information</li>
                    <li>Keep your password secure and confidential</li>
                    <li>Notify us immediately of any unauthorized use of your account</li>
                    <li>Accept responsibility for all activities that occur under your account</li>
                </ul>
                
                <h3>4. Privacy and Data Protection</h3>
                <p>We are committed to protecting your privacy. Our Privacy Policy explains how we collect, use, and protect your personal information. By using our services, you consent to such processing.</p>
                
                <h3>5. User Conduct</h3>
                <p>You agree not to use the service to:</p>
                <ul>
                    <li>Violate any laws or regulations</li>
                    <li>Infringe upon any intellectual property rights</li>
                    <li>Transmit any harmful or malicious code</li>
                    <li>Harass, abuse, or harm another person</li>
                    <li>Engage in any fraudulent activity</li>
                </ul>
                
                <h3>6. Service Modifications</h3>
                <p>We reserve the right to modify or discontinue any service at any time without notice. We shall not be liable to you or any third party for any modification, suspension, or discontinuance of the service.</p>
                
                <h3>7. Limitation of Liability</h3>
                <p>To the fullest extent permitted by law, MyTravels shall not be liable for any indirect, incidental, special, consequential, or punitive damages resulting from your use of or inability to use the service.</p>
                
                <h3>8. Governing Law</h3>
                <p>These terms shall be governed by and construed in accordance with the laws of your jurisdiction, without regard to its conflict of law provisions.</p>
            </div>
            
            <div class="terms-checkbox">
                <input type="checkbox" id="terms-agree" name="terms_agree">
                <label for="terms-agree">I have read, understood, and agree to be bound by these Terms & Conditions</label>
            </div>
            
            <div class="terms-buttons">
                <button type="button" class="terms-button terms-decline" id="declineTerms">
                    <i class="fas fa-times me-2"></i>Decline
                </button>
                <button type="button" class="terms-button terms-accept" id="acceptTerms" disabled>
                    <i class="fas fa-check me-2"></i>Accept & Register
                </button>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password toggle functionality
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Not Robot verification
        const robotCheckbox = document.getElementById('robot-checkbox');
        const checkboxCustom = document.getElementById('checkbox-custom');
        const registerButton = document.getElementById('register-button');
        let isVerified = false;

        robotCheckbox.addEventListener('click', function() {
            isVerified = !isVerified;
            
            if (isVerified) {
                checkboxCustom.classList.add('checked');
                robotCheckbox.classList.add('verified');
                
                setTimeout(() => {
                    robotCheckbox.style.transform = 'scale(1.02)';
                    setTimeout(() => {
                        robotCheckbox.style.transform = 'scale(1)';
                    }, 150);
                }, 100);
            } else {
                checkboxCustom.classList.remove('checked');
                robotCheckbox.classList.remove('verified');
            }
        });

        // Terms & Conditions functionality
        const termsPopup = document.getElementById('termsPopup');
        const termsAgree = document.getElementById('terms-agree');
        const acceptTermsBtn = document.getElementById('acceptTerms');
        const declineTermsBtn = document.getElementById('declineTerms');
        const acceptTermsInput = document.getElementById('accept_terms');

        // Show terms popup when register button is clicked
        registerButton.addEventListener('click', function() {
            // Check if robot verification is completed
            if (!isVerified) {
                alert('Please verify that you are not a robot before registering.');
                return;
            }

            // Check if form is valid
            const form = document.getElementById('registration-form');
            if (!form.checkValidity()) {
                alert('Please fill in all required fields correctly.');
                return;
            }

            // Show terms popup
            termsPopup.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        // Enable/disable accept terms button based on checkbox
        termsAgree.addEventListener('change', function() {
            acceptTermsBtn.disabled = !this.checked;
        });

        // Accept terms and submit form
        acceptTermsBtn.addEventListener('click', function() {
            if (termsAgree.checked) {
                // Set the hidden input value
                acceptTermsInput.value = 'accepted';
                
                // Hide popup
                termsPopup.classList.remove('active');
                document.body.style.overflow = 'auto';
                
                // Submit the form
                document.getElementById('registration-form').submit();
            }
        });

        // Decline terms
        declineTermsBtn.addEventListener('click', function() {
            termsPopup.classList.remove('active');
            document.body.style.overflow = 'auto';
            alert('You must accept the Terms & Conditions to register.');
        });

        // Close popup when clicking outside
        termsPopup.addEventListener('click', function(e) {
            if (e.target === this) {
                termsPopup.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });

        // Auto-redirect if registration was successful
        <?php if (isset($success) && $success): ?>
            setTimeout(function() {
                window.location.href = 'login.php';
            }, 2000);
        <?php endif; ?>

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.luxury-navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>