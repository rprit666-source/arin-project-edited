<?php
// manage_properties.php (Proper Alignment)

include_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// --- PROPERTY ACTIONS KA LOGIC (Pehle jaisa) ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $property_id = $_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'toggle_availability') {
        $sql_check = "SELECT availability FROM properties WHERE id = '$property_id' AND user_id = '$user_id' AND restricted_by_admin = 0";
        $result_check = mysqli_query($conn, $sql_check);

        if(mysqli_num_rows($result_check) > 0){
            $property = mysqli_fetch_assoc($result_check);
            $new_availability = ($property['availability'] == 'available') ? 'unavailable' : 'available';
            $sql_update = "UPDATE properties SET availability = '$new_availability' WHERE id = '$property_id'";
            mysqli_query($conn, $sql_update);
            echo "<script>alert('Availability updated!'); window.location.href='manage_properties.php';</script>";
        } else {
            echo "<script>alert('This property is restricted by admin and cannot be changed.'); window.location.href='manage_properties.php';</script>";
        }
        exit();
    }
    
    if ($action == 'delete') {
        $check_sql = "SELECT * FROM properties WHERE id = '$property_id' AND user_id = '$user_id'";
        if(mysqli_num_rows(mysqli_query($conn, $check_sql)) > 0) {
            mysqli_query($conn, "DELETE FROM properties WHERE id = '$property_id'");
            echo "<script>alert('Property deleted successfully!'); window.location.href='manage_properties.php';</script>";
            exit();
        }
    }
}
?>

<style>
.page-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 3rem 1.5rem;
}

.table-custom {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 1rem;
    table-layout: fixed; /* === ALIGNMENT KE LIYE SABSE ZAROORI === */
}
.table-custom thead th {
    border: none;
    color: #7f8c8d;
    font-weight: 600;
    font-size: 0.8rem; /* Thoda chhota font */
    text-transform: uppercase;
    padding: 1rem 1.5rem;
    text-align: left; /* Default text-align left rakha */
}
.table-custom tbody tr {
    background: #fff;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    border-radius: 12px;
    transition: all 0.2s ease;
}
.table-custom tbody tr:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
}
.table-custom td {
    vertical-align: middle;
    padding: 1.25rem 1.5rem;
    text-align: left; /* Default text-align left rakha */
}
.property-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--primary-color);
}
.action-btns .btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-size: 1rem;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    margin: 0 4px;
    text-decoration: none;
}
.badge-status {
    padding: 0.5em 1em;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-block; /* Taaki center align ho sake */
}
.badge-approved { background-color: #e8f5e9; color: #2e7d32; }
.badge-pending { background-color: #fff8e1; color: #f57c00; }
.badge-available { background-color: #e7f3ff; color: #007bff; }
.badge-unavailable { background-color: #f8f9fa; color: #6c757d; }
.badge-restricted { background-color: #fce4ec; color: #ad1457; }
</style>

<div class="page-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
        <h1 style="font-family: var(--font-heading);">Manage My Properties</h1>
        <a href="add_property.php" class="btn btn-accent"><i class="fas fa-plus"></i> Add New Property</a>
    </div>

    <table class="table-custom">
        <thead>
            <tr>
                <th style="width: 12%;">Image</th>
                <th style="width: 30%;">Property Title</th>
                <th style="width: 17%; text-align: center;">Admin Status</th>
                <th style="width: 21%; text-align: center;">Your Status</th>
                <th style="width: 20%; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql_properties = "SELECT p.id, p.title, p.location, p.status, p.availability, p.restricted_by_admin,
                              (SELECT image_path FROM property_images WHERE property_id = p.id ORDER BY id ASC LIMIT 1) as image
                              FROM properties p
                              WHERE p.user_id = '$user_id' ORDER BY p.created_at DESC";
            
            $result_properties = mysqli_query($conn, $sql_properties);

            if (mysqli_num_rows($result_properties) > 0) {
                while ($row = mysqli_fetch_assoc($result_properties)) {
            ?>
                    <tr>
                        <td>
                             <img src="assets/images/<?php echo htmlspecialchars($row['image'] ?? 'default.jpg'); ?>" width="100" height="75" style="object-fit: cover; border-radius: 8px;">
                        </td>
                        <td>
                            <div class="property-title"><?php echo htmlspecialchars($row['title']); ?></div>
                            <small class="text-muted"><?php echo htmlspecialchars($row['location']); ?></small>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge-status badge-<?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <?php if($row['restricted_by_admin'] == 1): ?>
                                <span class="badge-status badge-restricted">Restricted by Admin</span>
                            <?php else: ?>
                                <span class="badge-status badge-<?php echo strtolower($row['availability']); ?>">
                                    <?php echo ucfirst($row['availability']); ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center action-btns">
                            <a href="edit_property.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <?php if($row['restricted_by_admin'] == 0): ?>
                                <a href="manage_properties.php?action=toggle_availability&id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm" title="Change Availability">
                                    <i class="fas fa-sync-alt"></i>
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" title="Restricted by Admin" disabled>
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            <?php endif; ?>

                            <a href="manage_properties.php?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
            <?php } } else { echo "<tr><td colspan='5' style='text-align: center; padding: 2rem;'>You haven't listed any properties yet.</td></tr>"; } ?>
        </tbody>
    </table>
</div>

<?php
include_once 'includes/footer.php';
?>