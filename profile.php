<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <!-- Cropper.js CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
</head>
<style>
     :root {
            --gold: #D4AF37;
            --platinum: #E5E4E2;
            --onyx: #0A0A0A;
            --carbon: #1A1A1A;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.15);
            --accent: #e74c3c;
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

        /* Profile Content Section */
        .profile-section {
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

        .profile-card {
            background: var(--carbon);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 40px;
            max-width: 900px;
            margin: 0 auto;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        }

        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--glass-border);
            padding-bottom: 20px;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 30px;
            font-size: 3rem;
            color: var(--onyx);
            overflow: hidden;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-avatar .edit-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 50%;
        }

        .profile-avatar:hover .edit-overlay {
            opacity: 1;
        }

        .profile-info h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            color: var(--gold);
            margin-bottom: 5px;
        }

        .profile-info p {
            color: var(--platinum);
            opacity: 0.8;
        }

        .discount-badge {
            display: inline-block;
            background: var(--emerald);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-top: 10px;
            font-weight: 600;
        }

        .profile-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail-item {
            margin-bottom: 20px;
        }

        .detail-item label {
            display: block;
            color: var(--gold);
            font-weight: 500;
            margin-bottom: 5px;
        }

        .detail-item p {
            color: var(--platinum);
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 5px;
            border: 1px solid var(--glass-border);
        }

        /* Enhanced Image Cropper Modal */
        .cropper-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }

        .cropper-modal.show {
            display: flex;
        }

        .cropper-container {
            background: var(--carbon);
            border: 2px solid var(--gold);
            border-radius: 15px;
            padding: 25px;
            width: 95%;
            max-width: 900px;
            max-height: 95vh;
            overflow-y: auto;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8);
            position: relative;
        }

        .cropper-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gold);
        }

        .cropper-header h3 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--gold);
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .cropper-preview-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 25px;
        }

        .cropper-main {
            width: 100%;
            height: 400px;
            background: var(--onyx);
            border: 2px solid var(--glass-border);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        .cropper-preview-label {
            font-weight: 600;
            color: var(--gold);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cropper-preview-label i {
            font-size: 1.1rem;
        }

        .cropper-actions {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 20px;
        }

        .cropper-btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1rem;
        }

        .cropper-btn.cancel {
            background: rgba(255, 255, 255, 0.1);
            color: var(--platinum);
            border: 1px solid var(--glass-border);
        }

        .cropper-btn.cancel:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .cropper-btn.upload {
            background: var(--emerald);
            color: white;
        }

        .cropper-btn.upload:hover {
            background: #2e7d32;
            transform: translateY(-2px);
        }

        .cropper-btn.save {
            background: var(--gold);
            color: var(--onyx);
        }

        .cropper-btn.save:hover {
            background: #e6c158;
            transform: translateY(-2px);
        }

        .cropper-instructions {
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .cropper-instructions h4 {
            color: var(--gold);
            font-size: 1.1rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cropper-instructions ul {
            margin: 0;
            padding-left: 20px;
            color: var(--platinum);
        }

        .cropper-instructions li {
            margin-bottom: 8px;
        }

        .cropper-controls {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .control-btn {
            padding: 8px 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--glass-border);
            border-radius: 5px;
            color: var(--platinum);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .control-btn:hover {
            background: rgba(212, 175, 55, 0.2);
            border-color: var(--gold);
        }

        @media (max-width: 768px) {
            .profile-details {
                grid-template-columns: 1fr;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .profile-avatar {
                margin-right: 0;
                margin-bottom: 20px;
            }

            .cropper-actions {
                flex-direction: column;
            }
            
            .cropper-main {
                height: 300px;
            }
            
            .cropper-controls {
                justify-content: center;
            }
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
                        <a class="nav-link active" href="profile.html">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="adminlogin.php">Admin</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="vehicles.php">Vehicle</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Profile Content -->
    <section class="profile-section">
        <h2 class="section-title">User Profile</h2>
        
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar" id="profile-avatar">
                    <div class="edit-overlay">
                        <i class="fas fa-camera"></i> Change Photo
                    </div>
                </div>
                <div class="profile-info">
                    <h2 id="user-name">John Doe</h2>
                    <p>Registered User</p>
                    <div class="discount-badge" id="discount-badge" style="display: none;">
                        <i class="fas fa-tag me-2"></i>Eligible for 15% Discount
                    </div>
                </div>
            </div>
            
            <div class="profile-details">
                <div class="detail-item">
                    <label>Full Name</label>
                    <p id="display-name">John Doe</p>
                </div>
                
                <div class="detail-item">
                    <label>Email Address</label>
                    <p id="user-email">john.doe@example.com</p>
                </div>
                
                <div class="detail-item">
                    <label>Total Bookings</label>
                    <p id="total-bookings">12</p>
                </div>
                
                <div class="detail-item">
                    <label>Account Status</label>
                    <p>Active</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Image Cropper Modal -->
    <div class="cropper-modal" id="cropper-modal">
        <div class="cropper-container">
            <div class="cropper-header">
                <h3><i class="fas fa-crop-alt me-2"></i>Crop Your Profile Picture</h3>
                <button type="button" class="btn-close btn-close-white" id="close-cropper"></button>
            </div>
            
            <div class="cropper-instructions">
                <h4><i class="fas fa-info-circle"></i>How to crop your image:</h4>
                <ul>
                    <li>Drag the corners to adjust the crop area</li>
                    <li>Move the image by dragging inside the crop box</li>
                    <li>Zoom in/out using the mouse wheel or pinch gesture</li>
                    <li>Make sure your face is centered for best results</li>
                </ul>
            </div>
            
            <div class="cropper-preview-container">
                <div class="cropper-preview-label">
                    <i class="fas fa-expand-arrows-alt"></i>Adjust your profile picture
                </div>
                <div class="cropper-main">
                    <img id="image-to-crop" src="" alt="Image to crop">
                </div>
            </div>
            
            <div class="cropper-controls">
                <button class="control-btn" id="zoom-in">
                    <i class="fas fa-search-plus"></i> Zoom In
                </button>
                <button class="control-btn" id="zoom-out">
                    <i class="fas fa-search-minus"></i> Zoom Out
                </button>
                <button class="control-btn" id="rotate-left">
                    <i class="fas fa-undo"></i> Rotate Left
                </button>
                <button class="control-btn" id="rotate-right">
                    <i class="fas fa-redo"></i> Rotate Right
                </button>
                <button class="control-btn" id="reset-crop">
                    <i class="fas fa-sync"></i> Reset
                </button>
            </div>
            
            <div class="cropper-actions">
                <input type="file" id="image-input" accept="image/*" style="display: none;">
                <button class="cropper-btn cancel" id="cancel-crop">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button class="cropper-btn upload" id="upload-new">
                    <i class="fas fa-upload"></i> Upload New Image
                </button>
                <button class="cropper-btn save" id="save-crop">
                    <i class="fas fa-check"></i> Save Profile Picture
                </button>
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
                &copy; 2025 MyTravel. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Cropper.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    
    <script>
        // Initialize variables
        let cropper;
        let currentUser = {
            name: "John Doe", // This would normally come from your backend/database
            email: "john.doe@example.com",
            totalBookings: 12 // This would normally come from your backend/database
        };

        // DOM Elements
        const profileAvatar = document.getElementById('profile-avatar');
        const userName = document.getElementById('user-name');
        const displayName = document.getElementById('display-name');
        const userEmail = document.getElementById('user-email');
        const totalBookings = document.getElementById('total-bookings');
        const discountBadge = document.getElementById('discount-badge');
        const cropperModal = document.getElementById('cropper-modal');
        const imageToCrop = document.getElementById('image-to-crop');
        const imageInput = document.getElementById('image-input');
        const closeCropper = document.getElementById('close-cropper');
        const cancelCrop = document.getElementById('cancel-crop');
        const uploadNew = document.getElementById('upload-new');
        const saveCrop = document.getElementById('save-crop');
        const zoomIn = document.getElementById('zoom-in');
        const zoomOut = document.getElementById('zoom-out');
        const rotateLeft = document.getElementById('rotate-left');
        const rotateRight = document.getElementById('rotate-right');
        const resetCrop = document.getElementById('reset-crop');

        // Initialize user data
        function initializeUserData() {
            // In a real application, you would fetch this data from your backend
            // For now, we're using the hardcoded currentUser object
            
            userName.textContent = currentUser.name;
            displayName.textContent = currentUser.name;
            userEmail.textContent = currentUser.email;
            totalBookings.textContent = currentUser.totalBookings;
            
            // Check if user is eligible for discount
            if (currentUser.totalBookings > 10) {
                discountBadge.style.display = 'inline-block';
            }
            
            // Check if user has a saved profile picture
            const savedImage = localStorage.getItem('profileImage');
            if (savedImage) {
                profileAvatar.innerHTML = `<img src="${savedImage}" alt="Profile Picture">`;
                profileAvatar.innerHTML += `<div class="edit-overlay"><i class="fas fa-camera"></i> Change Photo</div>`;
            }
        }

        // Open image cropper
        profileAvatar.addEventListener('click', function() {
            imageInput.click();
        });

        // Handle image selection
        imageInput.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(event) {
                    imageToCrop.src = event.target.result;
                    cropperModal.classList.add('show');
                    
                    // Initialize cropper
                    if (cropper) {
                        cropper.destroy();
                    }
                    
                    cropper = new Cropper(imageToCrop, {
                        aspectRatio: 1,
                        viewMode: 1,
                        autoCropArea: 0.8,
                        responsive: true,
                        guides: true,
                        center: true,
                        highlight: false,
                        background: false,
                        movable: true,
                        rotatable: true,
                        scalable: true,
                        zoomable: true,
                        zoomOnTouch: true,
                        zoomOnWheel: true,
                        wheelZoomRatio: 0.1,
                        cropBoxMovable: true,
                        cropBoxResizable: true,
                        toggleDragModeOnDblclick: true
                    });
                };
                
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // Close cropper modal
        function closeCropperModal() {
            cropperModal.classList.remove('show');
            if (cropper) {
                cropper.destroy();
            }
            imageInput.value = '';
        }

        closeCropper.addEventListener('click', closeCropperModal);
        cancelCrop.addEventListener('click', closeCropperModal);

        // Upload new image
        uploadNew.addEventListener('click', function() {
            imageInput.click();
        });

        // Save cropped image
        saveCrop.addEventListener('click', function() {
            if (cropper) {
                const croppedCanvas = cropper.getCroppedCanvas({
                    width: 300,
                    height: 300
                });
                
                const croppedImage = croppedCanvas.toDataURL('image/jpeg');
                
                // Save to localStorage (in a real app, you would upload to a server)
                localStorage.setItem('profileImage', croppedImage);
                
                // Update profile avatar
                profileAvatar.innerHTML = `<img src="${croppedImage}" alt="Profile Picture">`;
                profileAvatar.innerHTML += `<div class="edit-overlay"><i class="fas fa-camera"></i> Change Photo</div>`;
                
                closeCropperModal();
                
                // Show success message
                alert('Profile picture updated successfully!');
            }
        });

        // Cropper controls
        zoomIn.addEventListener('click', function() {
            if (cropper) {
                cropper.zoom(0.1);
            }
        });

        zoomOut.addEventListener('click', function() {
            if (cropper) {
                cropper.zoom(-0.1);
            }
        });

        rotateLeft.addEventListener('click', function() {
            if (cropper) {
                cropper.rotate(-45);
            }
        });

        rotateRight.addEventListener('click', function() {
            if (cropper) {
                cropper.rotate(45);
            }
        });

        resetCrop.addEventListener('click', function() {
            if (cropper) {
                cropper.reset();
            }
        });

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

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            initializeUserData();
        });
    </script>
</body>
</html>