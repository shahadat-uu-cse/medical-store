<?php
// ========================================================
// SECTION 0: ADMIN SESSION PROTECTION
// Redirects to login.php if not logged in as admin
// ========================================================
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// ========================================================
// SECTION 1: INCLUDE DATABASE CONNECTION
// ========================================================
include 'db.php';

// ========================================================
// SECTION 2: ADD NEW MEDICINE TO INVENTORY
// [EDIT HERE] Add or remove $_POST fields if instructor asks for new columns
// ========================================================
if (isset($_POST['add_medicine'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $buy_price = $_POST['buy_price'];
    $sell_price = $_POST['sell_price'];
    $quantity = $_POST['quantity'];

    $insert_sql = "INSERT INTO medicines (name, category, buy_price, sell_price, quantity) 
                   VALUES ('$name', '$category', '$buy_price', '$sell_price', '$quantity')";
    mysqli_query($conn, $insert_sql);
    header("Location: index.php");
    exit();
}

// ========================================================
// SECTION 3: CALCULATE TOTAL INVESTMENT & STOCK
// [EDIT HERE] Change 'buy_price' to 'sell_price' for Expected Revenue
// ========================================================
$stats_sql = "SELECT SUM(buy_price * quantity) AS total_investment, SUM(quantity) AS total_items FROM medicines";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);

$total_investment = $stats['total_investment'] ? $stats['total_investment'] : 0;
$total_items = $stats['total_items'] ? $stats['total_items'] : 0;

// ========================================================
// SECTION 4: SEARCH & FETCH MEDICINES
// [EDIT HERE] Change 'ORDER BY id DESC' to 'ORDER BY name ASC' for A-Z sort
// ========================================================
$search = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT * FROM medicines WHERE name LIKE '%$search%' OR category LIKE '%$search%'";
} else {
    $query = "SELECT * FROM medicines ORDER BY id DESC";
}
$result = mysqli_query($conn, $query);

// ========================================================
// [EDIT HERE] GLOBAL SETTINGS (Store Name, Logo, Currency, Low Stock Limit)
// ========================================================
$store_name = "SH Medical Store";
$store_logo = "logo.png";
$currency = "BDT";
$low_stock_limit = 10;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $store_name; ?> - Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- ======================================================== -->
    <!-- SECTION 5: NAVIGATION BAR (WITH LEFT LOGO & LOGOUT)      -->
    <!-- ======================================================== -->
    <div class="navbar">
        <div class="brand">
            <img src="<?php echo $store_logo; ?>" alt="Store Logo" class="store-logo">
            <h2><?php echo $store_name; ?></h2>
        </div>
        <div>
            <a href="index.php" class="active">Inventory & Dashboard</a>
            <a href="billing.php">Billing System</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="container">

        <!-- ======================================================== -->
        <!-- SECTION 6: OWNER INVESTMENT SUMMARY CARDS                -->
        <!-- ======================================================== -->
        <div class="summary-boxes">
            <div class="card">
                <h3>Total Investment (Stock Value)</h3>
                <p><?php echo number_format($total_investment, 2) . " " . $currency; ?></p>
            </div>
            <div class="card">
                <h3>Total Products in Stock</h3>
                <p><?php echo $total_items; ?> Units</p>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- SECTION 7: ADD NEW MEDICINE FORM                         -->
        <!-- ======================================================== -->
        <div class="box">
            <h3>Add New Medicine</h3>
            <form method="POST" action="index.php" class="inline-form">
                <input type="text" name="name" placeholder="Medicine Name" required>
                <input type="text" name="category" placeholder="Category (Tablet/Syrup)" required>
                <input type="number" step="0.01" name="buy_price" placeholder="Buy Price" required>
                <input type="number" step="0.01" name="sell_price" placeholder="Sell Price" required>
                <input type="number" name="quantity" placeholder="Quantity" required>
                <button type="submit" name="add_medicine">Add Stock</button>
            </form>
        </div>

        <!-- ======================================================== -->
        <!-- SECTION 8: SEARCH MEDICINE AVAILABILITY                  -->
        <!-- ======================================================== -->
        <div class="box">
            <h3>Check Medicine Availability</h3>
            <form method="GET" action="index.php" class="inline-form">
                <input type="text" name="search" placeholder="Search medicine by name..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
                <?php if ($search != ""): ?>
                    <a href="index.php" class="btn-reset">Reset</a>
                <?php endif; ?>
            </form>

            <!-- ======================================================== -->
            <!-- SECTION 9: INVENTORY TABLE                               -->
            <!-- ======================================================== -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Medicine Name</th>
                        <th>Category</th>
                        <th>Buy Price</th>
                        <th>Sell Price</th>
                        <th>Available Qty</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['category']; ?></td>
                                <td><?php echo $row['buy_price'] . " " . $currency; ?></td>
                                <td><?php echo $row['sell_price'] . " " . $currency; ?></td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td>
                                    <?php if ($row['quantity'] <= 0): ?>
                                        <span class="out-stock">Out of Stock</span>
                                    <?php elseif ($row['quantity'] < $low_stock_limit): ?>
                                        <span class="low-stock">Low Stock</span>
                                    <?php else: ?>
                                        <span class="in-stock">Available</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">No medicine found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>