<?php
include_once 'includes/header.php';

// ID check karna
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$property_id = $_GET['id'];

// Property ki details fetch karna
$sql = "SELECT p.*, u.full_name as owner_name 
        FROM properties p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.id = '$property_id' AND p.status = 'approved'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $property = mysqli_fetch_assoc($result);
} else {
    echo "<div class='container' style='padding: 3rem 0;'><p>Sorry, this property is not available or could not be found.</p></div>";
    include_once 'includes/footer.php';
    exit();
}

// Property ki images fetch karna
$img_sql = "SELECT image_path FROM property_images WHERE property_id = '$property_id'";
$img_result = mysqli_query($conn, $img_sql);
$images = [];
while ($row = mysqli_fetch_assoc($img_result)) {
    $images[] = $row['image_path'];
}


// === BOOKING STATUS CHECK KARNE KA FINAL LOGIC ===

$user_booking = null;
$is_currently_booked_by_anyone = false;

// 1. Pehle check karein ki kya ye property abhi kisi aur ke dwara booked hai
$today = date("Y-m-d");
$already_booked_sql = "SELECT id FROM bookings 
                       WHERE property_id = '$property_id' 
                       AND status = 'approved' 
                       AND '$today' BETWEEN check_in_date AND check_out_date 
                       LIMIT 1";
$already_booked_result = mysqli_query($conn, $already_booked_sql);
if (mysqli_num_rows($already_booked_result) > 0) {
    $is_currently_booked_by_anyone = true;
}


// 2. Agar user logged in hai, to uski apni booking check karein
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $booking_check_sql = "SELECT * FROM bookings 
                          WHERE property_id = '$property_id' 
                          AND user_id = '$user_id' 
                          AND status IN ('pending', 'approved') 
                          ORDER BY created_at DESC LIMIT 1";
                          
    $booking_result = mysqli_query($conn, $booking_check_sql);
    if (mysqli_num_rows($booking_result) > 0) {
        $user_booking = mysqli_fetch_assoc($booking_result);
    }
}
// === LOGIC KHATAM ===
?>

<style>
.booking-status-box {
    text-align: center;
    padding: 2rem;
    border-radius: 12px;
    margin-bottom: 1rem;
}
.booking-status-box i {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}
.booking-status-box h4 {
    font-family: var(--font-heading);
    font-size: 1.4rem;
    margin-bottom: 0.5rem;
}
.booking-status-box p {
    margin: 0;
    line-height: 1.6;
}
.status-pending { background-color: #fff8e1; color: #f57c00; border: 1px solid #f57c00; }
.status-approved { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #2e7d32; }
.unavailable-message { background: #fce4ec; color: #ad1457; border: 1px solid #ad1457; }
</style>

<script>
// Past dates disable karne ka script (Aapke diye gaye code se)
document.addEventListener('DOMContentLoaded', function() {
    const checkInInput = document.getElementById('check-in-date');
    const checkOutInput = document.getElementById('check-out-date');

    if(checkInInput){ // Ye check karega ki form page par hai ya nahi
        const today = new Date().toISOString().split('T')[0];
        checkInInput.setAttribute('min', today);
        checkInInput.addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            const nextDay = new Date(checkInDate);
            nextDay.setDate(checkInDate.getDate() + 1);
            const minCheckOutDate = nextDay.toISOString().split('T')[0];
            checkOutInput.setAttribute('min', minCheckOutDate);
            if (checkOutInput.value < minCheckOutDate) {
                checkOutInput.value = '';
            }
        });
    }
});
</script>

<main class="page-main-content">
    <div class="container">
        <div class="property-header">
            <h1><?php echo htmlspecialchars($property['title']); ?></h1>
            <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?></p>
        </div>
        <div class="gallery-grid">
             <div class="main-image">
                <img src="assets/images/<?php echo htmlspecialchars($images[0] ?? 'default.jpg'); ?>" alt="Main property view" />
            </div>
            <div class="thumbnail-images">
                <img src="assets/images/<?php echo htmlspecialchars($images[1] ?? 'default.jpg'); ?>" alt="Thumbnail 1" />
                <img src="assets/images/<?php echo htmlspecialchars($images[2] ?? 'default.jpg'); ?>" alt="Thumbnail 2" />
                <img src="assets/images/<?php echo htmlspecialchars($images[3] ?? 'default.jpg'); ?>" alt="Thumbnail 3" />
                <div class="show-all-photos">
                    <i class="fas fa-th"></i>
                    <span><?php echo count($images); ?> Photos</span>
                </div>
            </div>
        </div>

        <div class="property-body-grid">
            <div class="property-description">
                <h2>Entire <?php echo strtolower($property['property_type']); ?> hosted by <?php echo htmlspecialchars($property['owner_name']); ?></h2>
                <p><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
            </div>

            <div class="booking-card glass-form-card">
                <h3><strong>₹<?php echo number_format($property['price']); ?></strong> / night</h3>

                <?php 
                // Step 1: Owner ne available rakha hai ya nahi
                if ($property['availability'] == 'available'):

                    // Step 2: Kya property abhi kisi aur ne book kar rakhi hai?
                    if ($is_currently_booked_by_anyone && !$user_booking): ?>
                        <div class="booking-status-box unavailable-message">
                            <i class="fas fa-calendar-times"></i>
                            <h4>Already Booked</h4>
                            <p>This property is currently occupied. Please check back later for availability.</p>
                        </div>
                    <?php
                    // Step 3: Current user ki koi booking hai ya nahi
                    elseif ($user_booking):
                        if ($user_booking['status'] == 'pending'): ?>
                            <div class="booking-status-box status-pending">
                                <i class="fas fa-hourglass-half"></i>
                                <h4>Your Request is Pending</h4>
                                <p>You have a booking request for these dates: <br><strong><?php echo date('d M, Y', strtotime($user_booking['check_in_date'])); ?> to <?php echo date('d M, Y', strtotime($user_booking['check_out_date'])); ?></strong>.</p>
                            </div>
                        <?php elseif ($user_booking['status'] == 'approved'): ?>
                             <div class="booking-status-box status-approved">
                                <i class="fas fa-check-circle"></i>
                                <h4>Your Booking is Confirmed!</h4>
                                <p>This property is booked by you from <br><strong><?php echo date('d M, Y', strtotime($user_booking['check_in_date'])); ?> to <?php echo date('d M, Y', strtotime($user_booking['check_out_date'])); ?></strong>.</p>
                            </div>
                        <?php endif;
                    else:
                        // Step 4: Agar sab theek hai, to booking form dikhayein
                    ?>
                        <form action="booking.php?property_id=<?php echo $property_id; ?>" method="POST">
                            <div class="form-group">
                                <label>CHECK-IN</label>
                                <input type="date" name="check_in" id="check-in-date" required />
                            </div>
                            <div class="form-group">
                                <label>CHECK-OUT</label>
                                <input type="date" name="check_out" id="check-out-date" required />
                            </div>
                            <div class="form-group">
                                <label>GUESTS</label>
                                <select name="guest_count" required>
                                    <option value="1">1 Guest</option>
                                    <option value="2">2 Guests</option>
                                    <option value="3">3 Guests</option>
                                    <option value="4">4 Guests</option>
                                    <option value="5">5 Guests</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-accent book-btn">Book Now</button>
                        </form>
                    <?php 
                    endif;
                else: 
                    // Agar owner ne hi unavailable kiya hai
                ?>
                    <div class="booking-status-box unavailable-message">
                         <i class="fas fa-exclamation-circle"></i>
                         <h4>Currently Unavailable</h4>
                         <p>The owner has marked this property as unavailable for new bookings.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="display-section">
            <h2>What this place offers</h2>
            <div class="display-list">
                <?php 
                $amenities_array = explode(', ', $property['amenities']);
                foreach ($amenities_array as $amenity): 
                ?>
                    <div class="display-item">
                        <i class="fas fa-check-circle" style="color: var(--primary-color);"></i> <?php echo htmlspecialchars($amenity); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>

<?php
include_once 'includes/footer.php';
?>