<?php
// admin/index.php (Properly Centered Dashboard)

include 'header.php';

// --- Dashboard Statistics Fetch Karne ka Logic ---

// 1. Total Users
$total_users_sql = "SELECT COUNT(id) as count FROM users WHERE role = 'user'";
$total_users_result = mysqli_query($conn, $total_users_sql);
$total_users = mysqli_fetch_assoc($total_users_result)['count'];

// 2. Total Properties
$total_properties_sql = "SELECT COUNT(id) as count FROM properties";
$total_properties_result = mysqli_query($conn, $total_properties_sql);
$total_properties = mysqli_fetch_assoc($total_properties_result)['count'];

// 3. Pending Properties for Approval
$pending_properties_sql = "SELECT COUNT(id) as count FROM properties WHERE status = 'pending'";
$pending_properties_result = mysqli_query($conn, $pending_properties_sql);
$pending_properties = mysqli_fetch_assoc($pending_properties_result)['count'];

// 4. Total Approved Bookings
$approved_bookings_sql = "SELECT COUNT(id) as count FROM bookings WHERE status = 'approved'";
$approved_bookings_result = mysqli_query($conn, $approved_bookings_sql);
$approved_bookings = mysqli_fetch_assoc($approved_bookings_result)['count'];

?>

<style>
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}
.card {
    background-color: #fff;
    border-radius: 10px;
    padding: 2rem 1.5rem; /* Thodi upar-neeche padding badhayi */
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;   /* === VERTICAL ALIGNMENT KE LIYE === */
    align-items: center;      /* === HORIZONTAL CENTER KE LIYE === */
    justify-content: center;  /* === VERTICAL CENTER KE LIYE === */
    text-align: center;       /* === TEXT CENTER KE LIYE === */
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
}
.card .icon {
    font-size: 2.5rem;
    width: 80px; /* Icon ka size fix kiya */
    height: 80px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    margin-right: 0;       /* Side margin hataya */
    margin-bottom: 1rem;   /* Neeche margin diya */
}
.card-info h3 {
    margin: 0;
    font-size: 2.5rem;
    font-weight: 700;
}
.card-info p {
    margin: 0;
    color: #6c757d;
}
/* Alag alag cards ke liye colors */
.card-users .icon { background-color: #e7f3ff; color: #007bff; }
.card-properties .icon { background-color: #eaf6f6; color: #17a2b8; }
.card-pending .icon { background-color: #fff8e1; color: #ffc107; }
.card-bookings .icon { background-color: #e8f5e9; color: #28a745; }
</style>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items: center mb-4">
        <h1>Admin Dashboard</h1>
    </div>

    <div class="dashboard-cards">
        <div class="card card-users">
            <div class="icon"><i class="fas fa-users"></i></div>
            <div class="card-info">
                <h3><?php echo $total_users; ?></h3>
                <p>Total Users</p>
            </div>
        </div>

        <div class="card card-properties">
            <div class="icon"><i class="fas fa-home"></i></div>
            <div class="card-info">
                <h3><?php echo $total_properties; ?></h3>
                <p>Total Properties</p>
            </div>
        </div>

        <div class="card card-pending">
            <div class="icon"><i class="fas fa-hourglass-half"></i></div>
            <div class="card-info">
                <h3><?php echo $pending_properties; ?></h3>
                <p>Pending Approvals</p>
            </div>
        </div>

        <div class="card card-bookings">
            <div class="icon"><i class="fas fa-calendar-check"></i></div>
            <div class="card-info">
                <h3><?php echo $approved_bookings; ?></h3>
                <p>Approved Bookings</p>
            </div>
        </div>
    </div>
    
</div>

<?php 
echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>';
include 'footer.php'; 
?>