<?php
// ========================================================
// SECTION 1: START SESSION & SET ADMIN CREDENTIALS
// [EDIT HERE] Change Admin Username, Password, Logo, or Store Name
// ========================================================
session_start();

$admin_user = "admin";       // <-- Change Admin Username here
$admin_pass = "12345";       // <-- Change Admin Password here
$store_name = "SH Medical Store";
$store_logo = "logo.png";

// Redirect directly to dashboard if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit();
}

// ========================================================
// SECTION 2: VERIFY LOGIN FORM SUBMISSION
// ========================================================
$error = "";
if (isset($_POST['login_btn'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = $username;
        header("Location: index.php");
        exit();
    } else {
        // [EDIT HERE] Invalid login error message
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - <?php echo $store_name; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- ======================================================== -->
    <!-- SECTION 3: LOGIN BOX INTERFACE                           -->
    <!-- ======================================================== -->
    <div class="login-container">
        <div class="box login-box">
            <div class="login-header">
                <img src="<?php echo $store_logo; ?>" alt="Logo" class="store-logo">
                <h2><?php echo $store_name; ?></h2>
                <p>Admin Login Panel</p>
            </div>

            <?php if ($error != ""): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php" class="bill-form">
                <label>Username:</label>
                <input type="text" name="username" placeholder="Enter admin username" required>

                <label>Password:</label>
                <input type="password" name="password" placeholder="Enter password" required>

                <button type="submit" name="login_btn">Login to Dashboard</button>
            </form>
        </div>
    </div>

</body>
</html>