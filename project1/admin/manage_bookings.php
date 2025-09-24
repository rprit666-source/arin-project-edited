<?php
// admin/manage_bookings.php (New Page)

include 'header.php';

// Booking delete karne ka logic
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['booking_id'])) {
    $booking_id_to_delete = $_GET['booking_id'];
    
    // Pehle guest details delete karna, fir main booking
    mysqli_query($conn, "DELETE FROM booking_guests WHERE booking_id = '$booking_id_to_delete'");
    mysqli_query($conn, "DELETE FROM bookings WHERE id = '$booking_id_to_delete'");
    
    echo "<script>alert('Booking has been deleted successfully.'); window.location.href='manage_bookings.php';</script>";
    exit();
}
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage All Bookings</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>Property Name</th>
                            <th>Booked By</th>
                            <th>Dates</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Sabhi bookings ka data fetch karna
                        $sql = "SELECT b.*, p.title as property_name, u.full_name as user_name
                                FROM bookings b
                                JOIN properties p ON b.property_id = p.id
                                JOIN users u ON b.user_id = u.id
                                ORDER BY b.created_at DESC";
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['property_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['check_in_date'])) . ' - ' . date('d M Y', strtotime($row['check_out_date'])); ?></td>
                                <td>₹<?php echo number_format($row['total_price']); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        if($row['status'] == 'approved') echo 'success';
                                        elseif($row['status'] == 'pending') echo 'warning';
                                        else echo 'danger';
                                    ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="manage_bookings.php?action=delete&booking_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this booking record?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center'>No bookings found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php 
echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>';
include 'footer.php'; 
?>