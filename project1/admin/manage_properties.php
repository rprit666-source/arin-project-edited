<?php
// admin/manage_properties.php (Your Preferred Design + New Feature)

include 'header.php';

// Actions Handle karna (Approve, Reject, Delete, Toggle Availability)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $property_id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'approve') {
        $stmt = $conn->prepare("UPDATE properties SET status = 'approved', availability = 'available', restricted_by_admin = 0 WHERE id = ?");
        $stmt->bind_param("i", $property_id);
        $stmt->execute();
        $stmt->close();
    } 
    // === RESTRICT/UNRESTRICT KA LOGIC ===
    elseif ($action == 'toggle_availability') {
        // Current availability status pata karna
        $res = mysqli_query($conn, "SELECT availability FROM properties WHERE id = '$property_id'");
        $current_availability = mysqli_fetch_assoc($res)['availability'];

        if ($current_availability == 'available') {
            // Agar available hai, to restrict karo
            $new_availability = 'unavailable';
            $restricted_flag = 1; // Admin ne restrict kiya
        } else {
            // Agar unavailable hai, to unrestrict karo
            $new_availability = 'available';
            $restricted_flag = 0; // Admin ne unrestrict kiya
        }

        // Database me availability aur naya flag update karna
        $update_stmt = $conn->prepare("UPDATE properties SET availability = ?, restricted_by_admin = ? WHERE id = ?");
        $update_stmt->bind_param("sii", $new_availability, $restricted_flag, $property_id);
        $update_stmt->execute();
        $update_stmt->close();
    }
    // === LOGIC KHATAM ===
    elseif ($action == 'reject') {
        $stmt = $conn->prepare("UPDATE properties SET status = 'rejected' WHERE id = ?");
        $stmt->bind_param("i", $property_id);
        $stmt->execute();
        $stmt->close();
    }
    elseif ($action == 'delete') {
        mysqli_query($conn, "DELETE FROM property_images WHERE property_id = '$property_id'");
        mysqli_query($conn, "DELETE FROM bookings WHERE property_id = '$property_id'");
        mysqli_query($conn, "DELETE FROM properties WHERE id = '$property_id'");
    }

    echo "<script>window.location.href='manage_properties.php';</script>";
    exit();
}
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-home text-primary"></i> Manage Properties</h2>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-borderless align-middle">
                    <thead class="thead-light">
                        <tr>
                            <th>Image</th>
                            <th>Property Title</th>
                            <th>Owner</th>
                            <th>Price / night</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT p.*, u.full_name,
                                (SELECT image_path FROM property_images WHERE property_id = p.id ORDER BY id ASC LIMIT 1) as image
                                FROM properties p 
                                JOIN users u ON p.user_id = u.id
                                ORDER BY p.created_at DESC";
                        
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td>
                                    <img src="../assets/images/<?php echo htmlspecialchars($row['image'] ?? 'default.jpg'); ?>" width="80" height="60" style="object-fit: cover; border-radius: 8px;">
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['location']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td>₹<?php echo number_format($row['price']); ?></td>
                                <td>
                                    <span class="badge badge-pill badge-<?php 
                                        if($row['status'] == 'approved') echo 'success';
                                        elseif($row['status'] == 'pending') echo 'warning';
                                        else echo 'danger';
                                    ?>" style="font-size: 0.8rem; padding: 0.5em 0.8em;">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                    
                                    <?php if($row['status'] == 'approved'): ?>
                                    <span class="badge badge-pill badge-<?php echo ($row['availability'] == 'available') ? 'info' : 'secondary'; ?>" style="font-size: 0.8rem; padding: 0.5em 0.8em;">
                                        <?php echo ucfirst($row['availability']); ?>
                                    </span>
                                    <?php endif; ?>

                                    <?php if($row['restricted_by_admin'] == 1): ?>
                                        <span class="badge badge-pill badge-danger" style="font-size: 0.8rem; padding: 0.5em 0.8em;">Restricted</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($row['status'] == 'pending'): ?>
                                        <a href="?action=approve&id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm" title="Approve"><i class="fas fa-check"></i></a>
                                        <a href="?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Reject"><i class="fas fa-times"></i></a>
                                    <?php endif; ?>
                                    
                                    <?php if ($row['status'] == 'approved'): ?>
                                        <?php if ($row['availability'] == 'available'): ?>
                                            <a href="?action=toggle_availability&id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm" title="Restrict this property">
                                                <i class="fas fa-lock"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="?action=toggle_availability&id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm" title="Make this property available again">
                                                <i class="fas fa-lock-open"></i>
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    
                                    <a href="?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure? This will delete the property and all its bookings.')" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center py-4'>No properties found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php 
include 'footer.php'; 
?>