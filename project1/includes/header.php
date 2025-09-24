<?php
// includes/header.php (with Custom Logout Popup)
include_once 'db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>StayKart - Curated Rentals</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/style_extended.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <style>
    .logout-popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(44, 62, 80, 0.7); /* primary-color with transparency */
        display: none; /* By default hidden */
        justify-content: center;
        align-items: center;
        z-index: 1000;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .logout-popup-box {
        background: #fff;
        padding: 2.5rem;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        transform: scale(0.9);
        transition: transform 0.3s ease;
        max-width: 400px;
    }
    /* Popup ko dikhane ke liye classes */
    .logout-popup-overlay.show {
        display: flex;
        opacity: 1;
    }
    .logout-popup-overlay.show .logout-popup-box {
        transform: scale(1);
    }
    .logout-popup-box i {
        font-size: 3rem;
        color: var(--secondary-color);
        margin-bottom: 1rem;
    }
    .logout-popup-box h4 {
        font-family: var(--font-heading);
        font-size: 1.8rem;
        color: var(--primary-color);
        margin-top: 0;
    }
    .popup-buttons {
        margin-top: 2rem;
        display: flex;
        justify-content: center;
        gap: 1rem;
    }
    </style>
</head>
<body> 
    <header class="main-header">
      <div class="container">
        <a href="index.php" class="logo">StayKart</a>
        <nav class="main-nav">
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="index.php#categories">Categories</a></li>
            <li><a href="index.php#featured">Residences</a></li>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="my_bookings.php">My Bookings</a></li>
            <?php endif; ?>
            
          </ul>
        </nav>
        
        <div class="header-actions" style="display: flex; align-items: center; gap: 1rem;">
            <?php if (isset($_SESSION['user_id'])): // Agar user logged in hai ?>
                
                <a href="dashboard.php" class="btn btn-primary">Dashboard</a>

                <a href="#" id="logout-link" class="btn btn-accent">Logout</a>

            <?php else: // Agar user guest hai ?>

                <a href="login.php" class="btn btn-primary">Login</a>
                <a href="register.php" class="btn btn-accent">Sign Up</a>

            <?php endif; ?>
        </div>
      </div>
    </header>

    <div id="logout-popup" class="logout-popup-overlay">
        <div class="logout-popup-box">
            <i class="fas fa-sign-out-alt"></i>
            <h4>Confirm Logout</h4>
            <p>Are you sure you want to end your session?</p>
            <div class="popup-buttons">
                <button id="cancel-logout" class="btn btn-primary">Stay Logged In</button>
                <a href="logout.php" class="btn btn-accent">Logout</a>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Zaroori elements ko select karna
        const logoutLink = document.getElementById('logout-link');
        const logoutPopup = document.getElementById('logout-popup');
        const cancelLogoutBtn = document.getElementById('cancel-logout');

        // Agar logout link page par hai to
        if (logoutLink) {
            // Logout link par click karne par
            logoutLink.addEventListener('click', function(e) {
                e.preventDefault(); // Link ko page badalne se rokna
                logoutPopup.classList.add('show'); // Popup dikhana
            });
        }
        
        // Agar "Stay Logged In" button par click ho to
        if (cancelLogoutBtn) {
            cancelLogoutBtn.addEventListener('click', function() {
                logoutPopup.classList.remove('show'); // Popup chupana
            });
        }

        // Agar user popup ke bahar (overlay par) click kare to bhi popup band ho jayega
        if(logoutPopup){
            logoutPopup.addEventListener('click', function(e) {
                if (e.target === logoutPopup) {
                    logoutPopup.classList.remove('show');
                }
            });
        }
    });
    </script>