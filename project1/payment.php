<?php
// payment.php (CORRECTED LOGIC - Stays Pending)

// Step 1: Sirf database connection aur session ko include karna
include_once 'includes/db.php';

// Step 2: AJAX POST request ko sabse pehle handle karna
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');

    $booking_id = $_GET['booking_id'] ?? 0;
    $user_id = $_SESSION['user_id'] ?? 0;
    
    if (empty($booking_id) || empty($user_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid session or booking.']);
        exit();
    }

    // Form data validation
    $card_number = $_POST['card_number'] ?? '';
    $expiry_date = $_POST['expiry_date'] ?? '';
    $cvv = $_POST['cvv'] ?? '';

    if (empty($card_number) || empty($expiry_date) || empty($cvv)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill all card details.']);
        exit();
    }
    if (strlen(str_replace(' ', '', $card_number)) != 16) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid card number. Please enter 16 digits.']);
        exit();
    }

    // === SABSE ZAROORI BADLAV ===
    // Hum yahan ab database mein status ko 'approved' nahi karenge.
    // Booking 'pending' hi rahegi. Hum bas success ka message bhej denge.
    
    echo json_encode(['status' => 'success', 'message' => 'Payment successful! Your booking is pending for approval.']);
    
    mysqli_close($conn);
    exit(); 
}

// Step 3: Agar POST request nahi hai, tabhi poora page (HTML header ke saath) load karna
include_once 'includes/header.php';

$booking_id = $_GET['booking_id'];
$user_id = $_SESSION['user_id'];

// Booking details fetch karna
$sql = "SELECT b.*, p.title 
        FROM bookings b 
        JOIN properties p ON b.property_id = p.id 
        WHERE b.id = '$booking_id' AND b.user_id = '$user_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $booking = mysqli_fetch_assoc($result);
} else {
    echo "<div class='container'><p>Booking not found or you don't have access.</p></div>";
    include_once 'includes/footer.php';
    exit();
}
?>

<style>
.success-animation-container {
  position: fixed; top: 0; left: 0; width: 100%; height: 100%;
  background-color: rgba(0, 0, 0, 0.6); display: none;
  justify-content: center; align-items: center; z-index: 9999;
  opacity: 0; transition: opacity 0.3s ease;
}
.success-animation-container.show { opacity: 1; }
.success-card {
  background: white; padding: 30px 50px; border-radius: 20px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.1); text-align: center;
  transform: scale(0.8); opacity: 0;
  animation: card-popup 0.5s 0.2s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
}
@keyframes card-popup {
    to { transform: scale(1); opacity: 1; }
}
.checkmark-svg { width: 120px; height: 120px; display: block; margin: 0 auto 20px; }
.checkmark-circle {
    stroke-dasharray: 166; stroke-dashoffset: 166; stroke-width: 3;
    stroke: #4CAF50; fill: none;
    animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
}
.checkmark-check {
    transform-origin: 50% 50%; stroke-dasharray: 48; stroke-dashoffset: 48;
    stroke-width: 4; stroke: #4CAF50;
    animation: stroke 0.4s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
}
@keyframes stroke { 100% { stroke-dashoffset: 0; } }
.success-message {
    font-family: var(--font-heading); color: var(--primary-color);
    font-size: 2.2rem; margin-bottom: 8px; opacity: 0;
    transform: translateY(10px);
    animation: text-fade-in 0.5s 1.2s ease-out forwards;
}
.redirect-message {
    font-size: 1.1rem; color: #7f8c8d; opacity: 0;
    transform: translateY(10px);
    animation: text-fade-in 0.5s 1.4s ease-out forwards;
}
@keyframes text-fade-in { to { opacity: 1; transform: translateY(0); } }
</style>

<div class="success-animation-container" id="success-animation">
    <div class="success-card">
        <svg class="checkmark-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
            <circle class="checkmark-circle" cx="26" cy="26" r="25"/>
            <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
        </svg>
        <p class="success-message">Request Sent!</p>
        <p class="redirect-message">Your booking is pending for owner's approval.</p>
    </div>
</div>


<main class="page-main-content">
  <div class="container">
    <div class="page-title">
      <h1>Complete Your Payment</h1>
      <p>Final step to confirm your booking for <strong><?php echo htmlspecialchars($booking['title']); ?></strong>.</p>
    </div>

    <div class="payment-wrapper" style="max-width: 500px; margin: 2rem auto;">
        <div class="glass-form-card" style="padding: 2rem;">
            
            <div class="total-amount" style="text-align: center; margin-bottom: 2rem;">
                <h3 style="font-family: var(--font-heading); font-size: 1.5rem;">Total Amount to Pay</h3>
                <p style="font-size: 2.5rem; font-weight: bold; color: var(--primary-color);">₹<?php echo number_format($booking['total_price']); ?></p>
            </div>

            <div id="error-message" style="display:none; background-color: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; text-align:center;"></div>

            <form id="payment-form" action="payment.php?booking_id=<?php echo $booking_id; ?>" method="POST">
                <div class="form-group">
                    <label for="card_number">Card Number</label>
                    <input type="text" id="card_number" name="card_number" placeholder="XXXX XXXX XXXX XXXX" maxlength="19" required />
                </div>
                <div class="form-grid" style="grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date</label>
                        <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY" maxlength="5" required />
                    </div>
                    <div class="form-group">
                        <label for="cvv">CVV</label>
                        <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="3" required />
                    </div>
                </div>
                 <div class="form-group">
                    <label for="card_holder">Card Holder Name</label>
                    <input type="text" id="card_holder" name="card_holder" placeholder="e.g. Arin Radadiya" required />
                </div>
                
                <div class="form-actions" style="margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-accent" style="width: 100%; padding: 1rem; font-size: 1.2rem;">Send Booking Request <i class="fas fa-paper-plane"></i></button>
                </div>
                 <p style="text-align: center; margin-top: 1rem; color: #7f8c8d; font-size: 0.9rem;">Your booking will be confirmed after owner's approval.</p>
            </form>
        </div>
    </div>
  </div>
</main>

<script>
// JavaScript code (same as before)
document.addEventListener('DOMContentLoaded', function() {
    
    const paymentForm = document.getElementById('payment-form');
    const successAnimation = document.getElementById('success-animation');
    const errorMessageDiv = document.getElementById('error-message');

    paymentForm.addEventListener('submit', function(e) {
        e.preventDefault(); 
        errorMessageDiv.style.display = 'none'; 

        const formData = new FormData(paymentForm);

        fetch(paymentForm.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                successAnimation.style.display = 'flex';
                setTimeout(() => {
                    successAnimation.classList.add('show');
                }, 10);
                
                setTimeout(function() {
                    window.location.href = 'my_bookings.php';
                }, 3500); 
            } else {
                errorMessageDiv.innerText = data.message;
                errorMessageDiv.style.display = 'block';
            }
        })
        .catch(error => {
            errorMessageDiv.innerText = 'An unexpected error occurred. Please try again.';
            errorMessageDiv.style.display = 'block';
            console.error('Fetch Error:', error); 
        });
    });

    // Input formatting scripts (same as before)
    const cardNumberInput = document.getElementById('card_number');
    cardNumberInput.addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        value = value.replace(/(\d{4})/g, '$1 ').trim();
        e.target.value = value;
    });

    const expiryDateInput = document.getElementById('expiry_date');
    expiryDateInput.addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        e.target.value = value;
    });

    const cvvInput = document.getElementById('cvv');
    cvvInput.addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/\D/g, '');
    });
});
</script>

<?php
include_once 'includes/footer.php';
?>