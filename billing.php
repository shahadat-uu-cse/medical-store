<?php
// ========================================================
// SECTION 0: ADMIN SESSION PROTECTION
// ========================================================
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// ========================================================
// SECTION 1: INCLUDE DATABASE & SETTINGS
// ========================================================
include 'db.php';

// [EDIT HERE] Store Settings
$store_name = "Amin Pharmecy";
$store_logo = "logo.png";
$currency   = "BDT";


$smtp_host = "ssl://smtp.gmail.com";     // Gmail SSL SMTP Server
$smtp_port = 465;                        // Gmail 
$smtp_user = "your_email@gmail.com";     // your Gmail address 
$smtp_pass = "xxxx xxxx xxxx xxxx";      // 16-digit Gmail App Password 

// ========================================================
// SECTION 2: BUILT-IN PHP SMTP EMAIL FUNCTION (NO DOWNLOADS)
// ========================================================
function send_smtp_invoice($to, $subject, $html_body, $from_name, $user, $pass, $host, $port) {
    if ($user === "your_email@gmail.com" || empty($pass)) {
        return "SMTP skipped (add your Gmail & App Password in billing.php Section 1 to send real emails).";
    }

    $socket = @fsockopen($host, $port, $errno, $errstr, 10);
    if (!$socket) {
        return "SMTP Connection Failed: $errstr ($errno)";
    }

    $read = function() use ($socket) {
        $data = "";
        while ($str = fgets($socket, 515)) {
            $data .= $str;
            if (substr($str, 3, 1) == " ") break;
        }
        return $data;
    };

    $read();
    fwrite($socket, "EHLO localhost\r\n"); $read();
    fwrite($socket, "AUTH LOGIN\r\n"); $read();
    fwrite($socket, base64_encode($user) . "\r\n"); $read();
    fwrite($socket, base64_encode(str_replace(" ", "", $pass)) . "\r\n");
    $auth_res = $read();

    if (strpos($auth_res, "235") === false) {
        fclose($socket);
        return "SMTP Authentication Failed: Check Gmail & App Password.";
    }

    fwrite($socket, "MAIL FROM: <$user>\r\n"); $read();
    fwrite($socket, "RCPT TO: <$to>\r\n"); $read();
    fwrite($socket, "DATA\r\n"); $read();

    $headers  = "From: $from_name <$user>\r\n";
    $headers .= "To: <$to>\r\n";
    $headers .= "Subject: $subject\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";

    fwrite($socket, $headers . $html_body . "\r\n.\r\n");
    $send_res = $read();
    fwrite($socket, "QUIT\r\n");
    fclose($socket);

    if (strpos($send_res, "250") !== false) {
        return "SUCCESS";
    }
    return "Failed to send email.";
}

$bill_generated = false;
$error_msg = "";
$email_status = "";
$customer_name = "";
$customer_email = "";
$med_name = "";
$sell_price = 0;
$buy_qty = 0;
$discount_percent = 0;
$subtotal = 0;
$discount_amount = 0;
$final_bill = 0;

// ========================================================
// SECTION 3: PROCESS BILLING, DISCOUNT & SEND EMAIL
// ========================================================
if (isset($_POST['generate_bill'])) {
    $customer_name = htmlspecialchars($_POST['customer_name']);
    $customer_email = filter_var($_POST['customer_email'], FILTER_SANITIZE_EMAIL);
    $medicine_id = $_POST['medicine_id'];
    $buy_qty = (int)$_POST['quantity'];
    $discount_percent = (int)$_POST['discount'];

    // Fetch selected medicine details
    $med_query = "SELECT * FROM medicines WHERE id = $medicine_id";
    $med_result = mysqli_query($conn, $med_query);
    $medicine = mysqli_fetch_assoc($med_result);

    if ($medicine) {
        if ($medicine['quantity'] >= $buy_qty && $buy_qty > 0) {
            $med_name = $medicine['name'];
            $sell_price = $medicine['sell_price'];

            //DISCOUNT CALCULATION ---
            $subtotal = $sell_price * $buy_qty;
            $discount_amount = ($subtotal * $discount_percent) / 100;
            $final_bill = $subtotal - $discount_amount;

            //SOLD QUANTITY FROM DATABASE 
            $new_qty = $medicine['quantity'] - $buy_qty;
            $update_sql = "UPDATE medicines SET quantity = $new_qty WHERE id = $medicine_id";
            mysqli_query($conn, $update_sql);

            $bill_generated = true;

            // --- PREPARE & SEND INVOICE EMAIL ---
            // [EDIT HERE] Customize email subject or HTML invoice content
            $subject = "Invoice from $store_name - " . date("Y-m-d");
            $html_body = "
                <h2>$store_name - Customer Invoice</h2>
                <p><strong>Customer Name:</strong> $customer_name</p>
                <p><strong>Date:</strong> " . date("Y-m-d") . "</p>
                <table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse;'>
                    <tr>
                        <th>Medicine</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                    <tr>
                        <td>$med_name</td>
                        <td>" . number_format($sell_price, 2) . " $currency</td>
                        <td>$buy_qty</td>
                        <td>" . number_format($subtotal, 2) . " $currency</td>
                    </tr>
                </table>
                <p><strong>Discount ($discount_percent%):</strong> -" . number_format($discount_amount, 2) . " $currency</p>
                <h3>Final Payable Bill: " . number_format($final_bill, 2) . " $currency</h3>
                <p>Thank you for your purchase!</p>
            ";

            $mail_result = send_smtp_invoice($customer_email, $subject, $html_body, $store_name, $smtp_user, $smtp_pass, $smtp_host, $smtp_port);

            if ($mail_result === "SUCCESS") {
                $email_status = "<span class='in-stock'>Invoice sent successfully to $customer_email!</span>";
            } else {
                $email_status = "<span class='low-stock'>$mail_result</span>";
            }
        } else {
            $error_msg = "Not enough stock! Available quantity: " . $medicine['quantity'];
        }
    }
}

// ========================================================
// SECTION 4: FETCH AVAILABLE MEDICINES FOR DROPDOWN
// ========================================================
$med_list = mysqli_query($conn, "SELECT * FROM medicines WHERE quantity > 0 ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Billing System - <?php echo $store_name; ?></title>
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
            <a href="index.php">Inventory & Dashboard</a>
            <a href="billing.php" class="active">Billing System</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="container">

        <!-- ======================================================== -->
        <!-- SECTION 6: BILLING INPUT FORM                            -->
        <!-- ======================================================== -->
        <div class="box">
            <h3>Customer Billing</h3>

            <?php if ($error_msg != ""): ?>
                <p class="error"><?php echo $error_msg; ?></p>
            <?php endif; ?>

            <form method="POST" action="billing.php" class="bill-form">
                <label>Customer Name:</label>
                <input type="text" name="customer_name" placeholder="Enter customer name" required>

                <label>Customer Email (For Invoice):</label>
                <input type="email" name="customer_email" placeholder="customer@example.com" required>

                <label>Select Medicine:</label>
                <select name="medicine_id" required>
                    <option value="">-- Choose Medicine --</option>
                    <?php while ($row = mysqli_fetch_assoc($med_list)): ?>
                        <option value="<?php echo $row['id']; ?>">
                            <?php echo $row['name']; ?> (Price: <?php echo $row['sell_price'] . " " . $currency; ?> | Stock: <?php echo $row['quantity']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Quantity:</label>
                <input type="number" name="quantity" min="1" placeholder="Enter quantity" required>

                <label>Apply Discount:</label>
                <select name="discount">
                    <option value="0">No Discount (0%)</option>
                    <option value="5">5% Discount</option>
                    <option value="8">8% Discount</option>
                    <option value="10">10% Discount</option>
                </select>

                <button type="submit" name="generate_bill">Generate Bill & Send Email</button>
            </form>
        </div>

        <!-- ======================================================== -->
        <!-- SECTION 7: PRINTABLE INVOICE / RECEIPT                   -->
        <!-- ======================================================== -->
        <?php if ($bill_generated): ?>
            <div class="box receipt">
                <h3>--- <?php echo strtoupper($store_name); ?> RECEIPT ---</h3>
                <p><?php echo $email_status; ?></p>
                <p><strong>Customer Name:</strong> <?php echo $customer_name; ?></p>
                <p><strong>Customer Email:</strong> <?php echo $customer_email; ?></p>
                <p><strong>Date:</strong> <?php echo date("Y-m-d"); ?></p>
                <hr>
                <table>
                    <tr>
                        <th>Medicine</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                    <tr>
                        <td><?php echo $med_name; ?></td>
                        <td><?php echo number_format($sell_price, 2) . " " . $currency; ?></td>
                        <td><?php echo $buy_qty; ?></td>
                        <td><?php echo number_format($subtotal, 2) . " " . $currency; ?></td>
                    </tr>
                </table>

                <p><strong>Discount (<?php echo $discount_percent; ?>%):</strong> -<?php echo number_format($discount_amount, 2) . " " . $currency; ?></p>
                <p><strong>Final Payable Bill:</strong> <?php echo number_format($final_bill, 2) . " " . $currency; ?></p>

                <br>
                <button onclick="window.print()">Print Receipt</button>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>