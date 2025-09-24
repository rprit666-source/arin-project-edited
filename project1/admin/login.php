<?php
// admin/login.php (Admin Specific Login)

// Database connection file ko include karna (path ka dhyan rakhein)
include_once '../includes/db.php'; 

$error = '';

// Jab form submit hoga
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $password = $_POST['Pass'];

    // Query mein role='admin' check karna zaroori hai
    $sql = "SELECT * FROM users WHERE email = '$email' AND role = 'admin'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $admin = mysqli_fetch_assoc($result);
        
        // Password verify karna
        if (password_verify($password, $admin['password'])) {
            // Session variables set karna
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_name'] = $admin['full_name'];
            $_SESSION['user_role'] = $admin['role'];
            
            // Seedha admin dashboard par redirect karna
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No admin account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Admin Login | StayKart</title>
    <link rel="stylesheet" href="../assets/css/style_login.css" />
  </head>
  <body>
    <div class="main_div">
      <div class="img_side">
        <div class="promo-overlay">
          <a href="../index.php" class="logo">StayKart.</a>
        </div>
      </div>
      <div class="form_side">
        <div class="form-box">
          <div class="form-header">
            <h2>Admin Panel</h2>
            <p>Please sign in to continue.</p>
          </div>

          <?php if (!empty($error)): ?>
            <p style="color: #e74c3c; text-align: center; background-color: #fdd; padding: 10px; border-radius: 5px;"><?php echo $error; ?></p>
          <?php endif; ?>

          <form action="login.php" method="POST">
              <div class="input-group">
                <label for="email">Admin Email</label>
                <input type="email" name="Email" id="email" required />
              </div>
              <div class="input-group">
                <label for="password">Password</label>
                <input type="password" name="Pass" id="password" required />
              </div>
              <button type="submit" class="action-btn">Sign In as Admin</button>
          </form>
          <div class="form-switch">
            <p><a href="../index.php">← Back to Main Site</a></p>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>