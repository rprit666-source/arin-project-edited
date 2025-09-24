<?php
// booking_summary.php (FINAL PROFESSIONAL DESIGN)

include_once 'includes/header.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['booking_id'])) {
    header("Location: index.php");
    exit();
}

$booking_id = $_GET['booking_id'];
$user_id = $_SESSION['user_id'];

// Sabhi zaroori details (guest count, user name, property type) ke saath data fetch karna
$sql = "SELECT b.*, p.title, p.location, p.price, p.property_type, u.full_name as user_name,
        (SELECT image_path FROM property_images WHERE property_id = p.id ORDER BY id ASC LIMIT 1) as image,
        (SELECT COUNT(*) FROM booking_guests WHERE booking_id = b.id) as guest_count
        FROM bookings b 
        JOIN properties p ON b.property_id = p.id 
        JOIN users u ON b.user_id = u.id
        WHERE b.id = '$booking_id' AND b.user_id = '$user_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $booking = mysqli_fetch_assoc($result);
} else {
    echo "<div class='container' style='padding:2rem 0;'><p>Sorry, booking details could not be found.</p></div>";
    include_once 'includes/footer.php';
    exit();
}

$num_nights = (new DateTime($booking['check_in_date']))->diff(new DateTime($booking['check_out_date']))->days;
?>

<style>
.summary-container {
    max-width: 800px; /* Centered container */
    margin: 2rem auto;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 15px 50px rgba(0,0,0,0.1);
    overflow: hidden;
}

.summary-header {
    background-color: var(--primary-color);
    color: white;
    padding: 2rem;
    text-align: center;
}
.summary-header h2 {
    font-family: var(--font-heading);
    margin: 0;
    font-size: 2rem;
}
.summary-header p {
    margin: 0;
    opacity: 0.8;
}

.summary-body {
    padding: 2.5rem;
}

.summary-section {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid var(--light-gray);
}
.summary-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}
.section-title {
    font-family: var(--font-heading);
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
}
.section-title i {
    margin-right: 12px;
    color: var(--secondary-color);
}

.property-summary-grid {
    display: grid;
    grid-template-columns: 150px 1fr;
    gap: 1.5rem;
    align-items: center;
}
.property-summary-grid img {
    width: 150px;
    height: 120px;
    object-fit: cover;
    border-radius: 10px;
}
.property-summary-details h4 {
    font-size: 1.3rem;
    margin: 0 0 5px 0;
}
.property-summary-details p {
    margin: 0;
    color: #7f8c8d;
}

.detail-list .detail-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.price-details .detail-item span:first-child {
    color: #555;
}

.total-row {
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--light-gray);
    display: flex;
    justify-content: space-between;
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary-color);
}
.total-row span:last-child {
    color: var(--secondary-color);
}

.summary-footer {
    padding: 2.5rem;
    background: #f7f9f9;
    text-align: center;
}
.proceed-btn {
    width: 100%;
    max-width: 400px;
    padding: 1rem;
    font-size: 1.2rem;
    font-weight: bold;
    transition: all 0.3s ease;
}
.proceed-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(231, 76, 60, 0.3);
}

</style>


<main class="page-main-content">
  <div class="container">
    <div class="page-title">
      <h1>Booking Summary</h1>
      <p>Confirm your trip details. This is the final step before payment.</p>
    </div>

    <div class="summary-container">
        <div class="summary-header">
            <h2>Your Trip Invoice</h2>
            <p>Booking ID: #STAYKART-<?php echo 1000 + $booking['id']; ?></p>
        </div>

        <div class="summary-body">
            <div class="summary-section">
                <h3 class="section-title"><i class="fas fa-home"></i>Your Stay</h3>
                <div class="property-summary-grid">
                    <img src="assets/images/<?php echo htmlspecialchars($booking['image'] ?? 'default.jpg'); ?>" alt="Property Image">
                    <div class="property-summary-details">
                        <h4><?php echo htmlspecialchars($booking['title']); ?></h4>
                        <p><?php echo htmlspecialchars($booking['property_type']); ?></p>
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($booking['location']); ?></p>
                    </div>
                </div>
            </div>

            <div class="summary-section">
                <h3 class="section-title"><i class="fas fa-calendar-check"></i>Booking Details</h3>
                <div class="detail-list">
                    <div class="detail-item">
                        <span>Booked by</span>
                        <strong><?php echo htmlspecialchars($booking['user_name']); ?></strong>
                    </div>
                    <div class="detail-item">
                        <span>Check-in Date</span>
                        <strong><?php echo date('D, d M Y', strtotime($booking['check_in_date'])); ?></strong>
                    </div>
                    <div class="detail-item">
                        <span>Check-out Date</span>
                        <strong><?php echo date('D, d M Y', strtotime($booking['check_out_date'])); ?></strong>
                    </div>
                    <div class="detail-item">
                        <span>Total Guests</span>
                        <strong><?php echo htmlspecialchars($booking['guest_count']); ?> Guest<?php echo ($booking['guest_count'] > 1) ? 's' : ''; ?></strong>
                    </div>
                </div>
            </div>

            <div class="summary-section">
                 <h3 class="section-title"><i class="fas fa-file-invoice-dollar"></i>Price Breakdown</h3>
                 <div class="detail-list price-details">
                     <div class="detail-item">
                        <span>₹<?php echo number_format($booking['price']); ?> × <?php echo $num_nights; ?> nights</span>
                        <strong>₹<?php echo number_format($booking['total_price']); ?></strong>
                    </div>
                    <div class="detail-item">
                        <span>Platform & Service Fee</span>
                        <strong>FREE</strong>
                    </div>

                    <div class="total-row">
                        <span>You Pay</span>
                        <span>₹<?php echo number_format($booking['total_price']); ?></span>
                    </div>
                 </div>
            </div>
        </div>
        
        <div class="summary-footer">
             <a href="payment.php?booking_id=<?php echo $booking_id; ?>" class="btn btn-accent proceed-btn">
                Confirm & Proceed to Payment
            </a>
        </div>
    </div>

  </div>
</main>

<?php
include_once 'includes/footer.php';
?>