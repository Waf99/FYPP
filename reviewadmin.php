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

// Delete review functionality
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM reviews WHERE review_id=$id";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Review deleted successfully";
        header("Location: reviewadmin.php");
        exit();
    } else {
        $_SESSION['error'] = "Error deleting review: " . $conn->error;
    }
}

// Fetch all reviews from the database
// Assuming you have a 'reviews' table with the following structure:
// review_id, customer_name, customer_email, rating, review_text, review_date
$sql = "SELECT * FROM reviews ORDER BY review_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reviews | MyTravels</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Boxicons for star icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;500&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F4E4A6;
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

        /* Review Cards Container */
        .reviews-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            padding: 20px 0;
        }

        .review-card {
            background: rgba(26, 26, 26, 0.7);
            backdrop-filter: blur(5px);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 25px;
            transition: all 0.3s ease;
            position: relative;
        }

        .review-card:hover {
            transform: translateY(-5px);
            border-color: var(--gold);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .reviewer-info h5 {
            color: var(--gold);
            font-weight: 600;
            margin-bottom: 5px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
        }

        .reviewer-info .email {
            color: var(--platinum);
            opacity: 0.8;
            font-size: 0.9rem;
        }

        .review-date {
            color: var(--platinum);
            opacity: 0.6;
            font-size: 0.85rem;
        }

        /* Star Rating Styles */
        .star-rating {
            display: flex;
            margin: 15px 0;
            gap: 5px;
        }

        .star-rating i {
            font-size: 1.3rem;
            color: var(--gold);
        }

        .star-rating i.bxs-star {
            color: var(--gold);
        }

        .star-rating i.bx-star {
            color: rgba(212, 175, 55, 0.3);
        }

        .rating-badge {
            background: rgba(212, 175, 55, 0.2);
            color: var(--gold);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .review-text {
            color: var(--platinum);
            line-height: 1.6;
            margin: 15px 0;
            padding: 15px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            border-left: 3px solid var(--gold);
        }

        .review-text:empty::before {
            content: "No review text provided.";
            color: rgba(229, 228, 226, 0.5);
            font-style: italic;
        }

        .review-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--glass-border);
        }

        .action-btn {
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .delete-btn {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .delete-btn:hover {
            background: rgba(239, 68, 68, 0.3);
            color: #ef4444;
            text-decoration: none;
        }

        .no-reviews {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: rgba(229, 228, 226, 0.6);
        }

        .no-reviews i {
            font-size: 4rem;
            color: var(--gold);
            opacity: 0.3;
            margin-bottom: 20px;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(26, 26, 26, 0.7);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: var(--gold);
            transform: translateY(-3px);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 10px;
            font-family: 'Cormorant Garamond', serif;
        }

        .stat-label {
            color: var(--platinum);
            opacity: 0.8;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        .average-rating {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .alert {
            border-left: 4px solid;
            margin-bottom: 20px;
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
            background: linear-gradient(rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.9));
            background-size: cover;
            color: var(--platinum);
            padding: 30px 0;
            border-top: 1px solid var(--glass-border);
            margin-top: 50px;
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
    <!-- Navigation Bar -->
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
                        <a class="nav-link" href="client.php">Clients</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="reviewadmin.php">Reviews</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="vehicles.php">Vehicles</a>
                    </li>
                </ul>

                <!-- Admin Logout Button -->
                <div class="d-flex">
                    <a href="adminlogout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="table-container">
        <h2 class="section-title">Customer Reviews</h2>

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

        <?php
        // Calculate statistics if there are reviews
        $totalReviews = $result->num_rows;
        $totalRating = 0;
        $ratingCounts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        
        // Store reviews in array to calculate stats
        $reviews = [];
        if ($totalReviews > 0) {
            $result->data_seek(0); // Reset pointer
            while ($row = $result->fetch_assoc()) {
                $reviews[] = $row;
                $rating = intval($row['rating']);
                $totalRating += $rating;
                if (isset($ratingCounts[$rating])) {
                    $ratingCounts[$rating]++;
                }
            }
            $averageRating = $totalReviews > 0 ? $totalRating / $totalReviews : 0;
        }
        ?>

        <!-- Statistics Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-value"><?= $totalReviews ?></div>
                <div class="stat-label">Total Reviews</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= number_format($averageRating ?? 0, 1) ?></div>
                <div class="stat-label">Average Rating</div>
                <div class="average-rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class='bx <?= $i <= round($averageRating ?? 0) ? 'bxs-star' : 'bx-star' ?>'></i>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $ratingCounts[5] ?? 0 ?></div>
                <div class="stat-label">5 Star Reviews</div>
            </div>
        </div>

        <!-- Reviews Grid -->
        <div class="reviews-container">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <h5><?= htmlspecialchars($review['customer_name'] ?? 'Anonymous') ?></h5>
                                <div class="email"><?= htmlspecialchars($review['customer_email'] ?? '') ?></div>
                            </div>
                            <div class="review-date">
                                <?= date('M j, Y', strtotime($review['review_date'])) ?>
                            </div>
                        </div>

                        <div class="rating-badge">
                            <i class='bx bxs-star'></i>
                            <?= $review['rating'] ?> / 5
                        </div>

                        <div class="star-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class='bx <?= $i <= $review['rating'] ? 'bxs-star' : 'bx-star' ?>'></i>
                            <?php endfor; ?>
                        </div>

                        <div class="review-text">
                            <?= nl2br(htmlspecialchars($review['review_text'] ?? '')) ?>
                        </div>

                        <div class="review-actions">
                            <a href="reviewadmin.php?delete=<?= $review['review_id'] ?>" 
                               class="action-btn delete-btn"
                               onclick="return confirm('Are you sure you want to delete this review?');">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-reviews">
                    <i class="fas fa-comments"></i>
                    <h4>No reviews yet</h4>
                    <p>Customer reviews will appear here once they submit feedback.</p>
                </div>
            <?php endif; ?>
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
                <a href="client.php">Clients</a>
                <a href="reviewadmin.php">Reviews</a>
                <a href="vehicles.php">Vehicles</a>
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