<?php
// my_bookings.php (FINAL with View Status Button)

include_once 'includes/header.php';

// User logged in hai ya nahi, check karna
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// Booking cancel karne ka logic
if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['booking_id'])) {
    $booking_id_to_cancel = $_GET['booking_id'];

    // Security check: User sirf apni booking hi cancel kar sakta hai
    $sql_cancel = "UPDATE bookings SET status = 'cancelled' WHERE id = '$booking_id_to_cancel' AND user_id = '$user_id'";
    
    if (mysqli_query($conn, $sql_cancel)) {
        echo "<script>alert('Your booking has been cancelled.'); window.location.href='my_bookings.php';</script>";
    } else {
        echo "<script>alert('Could not cancel booking. Please try again.'); window.location.href='my_bookings.php';</script>";
    }
    exit();
}
?>

<main class="page-main-content">
<div class="container">
    <div class="page-title">
      <h1>My Bookings</h1>
      <p>Here is a list of all your past and upcoming stays.</p>
    </div>
    
    <div class="bookings-list">
        <?php
        // Current user ki saari bookings fetch karna
        $sql = "SELECT b.*, p.title, p.location, 
                (SELECT image_path FROM property_images WHERE property_id = p.id LIMIT 1) as image,
                (SELECT COUNT(*) FROM booking_guests WHERE booking_id = b.id) as guest_count
                FROM bookings b 
                JOIN properties p ON b.property_id = p.id 
                WHERE b.user_id = '$user_id' 
                ORDER BY b.created_at DESC";
        
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($booking = mysqli_fetch_assoc($result)) {
                // Status ke hisab se color set karna
                $status_class = 'status-' . strtolower($booking['status']);
                $status_color = '#28a745'; // Green for Approved
                if ($booking['status'] == 'pending') $status_color = '#ff9800'; // Orange
                if ($booking['status'] == 'rejected' || $booking['status'] == 'cancelled') $status_color = '#f44336'; // Red
        ?>
            <div class="booking-card" style="display: flex; flex-wrap: wrap; background: #fff; margin-bottom: 1.5rem; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.08); overflow: hidden;">
                <img src="assets/images/<?php echo htmlspecialchars($booking['image'] ?? 'default.jpg'); ?>" style="width: 250px; height: auto; object-fit: cover;">
                
                <div class="booking-details" style="padding: 1.5rem; flex-grow: 1;">
                    <h4 style="font-family: var(--font-heading); font-size: 1.5rem; margin-top: 0; margin-bottom: 1rem;"><?php echo htmlspecialchars($booking['title']); ?></h4>
                    <p><strong><i class="fas fa-calendar-check" style="color:var(--primary-color); width: 20px;"></i> Check-in:</strong> <?php echo date('d M, Y', strtotime($booking['check_in_date'])); ?></p>
                    <p><strong><i class="fas fa-calendar-times" style="color:var(--primary-color); width: 20px;"></i> Check-out:</strong> <?php echo date('d M, Y', strtotime($booking['check_out_date'])); ?></p>
                    <p><strong><i class="fas fa-users" style="color:var(--primary-color); width: 20px;"></i> Guests:</strong> <?php echo $booking['guest_count']; ?></p>
                    <p><strong><i class="fas fa-info-circle" style="color:var(--primary-color); width: 20px;"></i> Status:</strong> <span style="font-weight: bold; color: <?php echo $status_color; ?>; background-color: <?php echo $status_color; ?>20; padding: 3px 8px; border-radius: 5px;"><?php echo ucfirst($booking['status']); ?></span></p>
                    
                    <div class="booking-actions" style="margin-top: 1.5rem; display: flex; gap: 10px; flex-wrap: wrap;">
                        
                        <a href="property_details.php?id=<?php echo $booking['property_id']; ?>" 
                           class="btn btn-primary" 
                           style="text-decoration: none; padding: 8px 15px; font-size: 0.9rem;">
                           <i class="fas fa-eye"></i> View Property & Status
                        </a>

                        <?php if ($booking['status'] == 'pending' || $booking['status'] == 'approved'): ?>
                            <a href="my_bookings.php?action=cancel&booking_id=<?php echo $booking['id']; ?>" 
                               class="btn btn-accent" 
                               style="text-decoration: none; padding: 8px 15px; font-size: 0.9rem;"
                               onclick="return confirm('Are you sure you want to cancel this booking?')">
                               <i class="fas fa-times"></i> Cancel Booking
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php
            }
        } else {
            echo "<div style='text-align:center; padding: 3rem; background: #f7f9f9; border-radius: 15px;'><p style='font-size: 1.2rem; margin:0;'>You haven't made any bookings yet.</p></div>";
        }
        ?>
    </div>
</div>
</main>

<?php
include_once 'includes/footer.php';
?>