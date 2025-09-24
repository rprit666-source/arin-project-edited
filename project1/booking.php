<?php
// booking.php (Corrected Logic)

include_once 'includes/header.php';

// User logged in hai ya nahi, check karna
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$property_id = $_GET['property_id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Pichle page se dates aur guest count lena
$check_in_date = $_POST['check_in'] ?? '';
$check_out_date = $_POST['check_out'] ?? '';
$guest_count = $_POST['guest_count'] ?? 1;

$error = '';

// Agar dates select nahi ki hain to wapas bhej dena
if (empty($check_in_date) || empty($check_out_date) || empty($property_id)) {
    header("Location: property_details.php?id=" . $property_id);
    exit();
}

// Jab guest details ka form submit hoga
if (isset($_POST['submit_guests'])) {
    
    // Property ka price nikalna
    $price_sql = "SELECT price FROM properties WHERE id = '$property_id'";
    $price_result = mysqli_query($conn, $price_sql);
    $property_price = mysqli_fetch_assoc($price_result)['price'];

    // Din aur kul price calculate karna
    $date1 = new DateTime($check_in_date);
    $date2 = new DateTime($check_out_date);
    $num_nights = $date1->diff($date2)->days;
    
    // Agar 0 raatein select ki hain to error
    if ($num_nights <= 0) {
        // Is case me user ko wapas property page par bhej sakte hain ek error message ke saath
        // Abhi ke liye hum redirect kar rahe hain
        header("Location: property_details.php?id=" . $property_id . "&error=invalid_dates");
        exit();
    }
    
    $total_price = $num_nights * $property_price;

    // 1. Pehle `bookings` table mein ek main entry banana
    // YAHAN STATUS 'PENDING' HONA CHAHIYE
    $sql_booking = "INSERT INTO bookings (user_id, property_id, check_in_date, check_out_date, total_price, status) 
                    VALUES ('$user_id', '$property_id', '$check_in_date', '$check_out_date', '$total_price', 'pending')";

    if (mysqli_query($conn, $sql_booking)) {
        $booking_id = mysqli_insert_id($conn);

        // 2. Ab har ek guest ki details `booking_guests` table mein daalna
        $all_guests_inserted = true;
        for ($i = 0; $i < $guest_count; $i++) {
            // Data ko aache se clean (sanitize) karna
            $guest_name = mysqli_real_escape_string($conn, $_POST['guest_name'][$i]);
            $guest_age = (int) $_POST['guest_age'][$i]; // Age ko integer me convert karna
            $guest_aadhar = mysqli_real_escape_string($conn, $_POST['guest_aadhar'][$i]);

            $sql_guest = "INSERT INTO booking_guests (booking_id, guest_name, guest_age, guest_aadhar)
                          VALUES ('$booking_id', '$guest_name', '$guest_age', '$guest_aadhar')";
            
            if (!mysqli_query($conn, $sql_guest)) {
                $all_guests_inserted = false;
                break; // Agar ek bhi guest insert nahi hua to loop rok do
            }
        }

        if ($all_guests_inserted) {
            // Agar sab theek hai, to summary page par bhejna
            header("Location: booking_summary.php?booking_id=" . $booking_id);
            exit();
        } else {
             $error = "Could not save guest details. Please try again.";
             // Yahan par aap booking ko delete karne ka logic bhi daal sakte hain agar guest details save na ho to.
        }

    } else {
        $error = "Booking could not be processed. Please try again.";
    }
}

// Property ka title nikalna
$sql_property = "SELECT title FROM properties WHERE id = '$property_id'";
$result_property = mysqli_query($conn, $sql_property);
$property = mysqli_fetch_assoc($result_property);
?>

<main class="page-main-content">
  <div class="container">
    <div class="page-title">
      <h1>Guest Details</h1>
      <p>Please provide details for all <?php echo $guest_count; ?> guest(s) for your booking at <strong><?php echo htmlspecialchars($property['title']); ?></strong>.</p>
    </div>

    <?php if ($error): ?><div class="error-msg"><?php echo $error; ?></div><?php endif; ?>

    <div class="booking-form-wrapper" style="max-width: 600px; margin: 0 auto;">
        <form class="booking-form glass-form-card" action="booking.php?property_id=<?php echo $property_id; ?>" method="POST">
            
            <input type="hidden" name="check_in" value="<?php echo $check_in_date; ?>">
            <input type="hidden" name="check_out" value="<?php echo $check_out_date; ?>">
            <input type="hidden" name="guest_count" value="<?php echo $guest_count; ?>">

            <?php for ($i = 0; $i < $guest_count; $i++): ?>
                <div class="form-section" style="padding-bottom: 1rem; margin-bottom: 1rem;">
                    <h3>Guest <?php echo $i + 1; ?> Information</h3>
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="guest_name[]" class="form-control" required />
                    </div>
                    <div class="form-group">
                        <label>Age</label>
                        <input type="number" name="guest_age[]" class="form-control" required />
                    </div>
                    <div class="form-group">
                        <label>Aadhar Card Number (Optional)</label>
                        <input type="text" name="guest_aadhar[]" class="form-control" />
                    </div>
                </div>
            <?php endfor; ?>

            <div class="form-actions" style="text-align: center;">
                <button type="submit" name="submit_guests" class="btn btn-accent" style="width: 100%;">Proceed to Summary</button>
            </div>
        </form>
    </div>
  </div>
</main>

<?php
include_once 'includes/footer.php';
?>