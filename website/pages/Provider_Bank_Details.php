<?php
session_start();

include_once '../includes/config.php';

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['permission_id'] !== 'provider') {
    header("Location: /pages/sign_in.php");
    exit();
}

// Initialize variables
$payment_id = 'N/A';
$payment_method = 'N/A';
$bank_account = 'N/A';
$error = '';

// Connect to database and fetch provider data
try {
    $pdo = connect_db();
    
    // Use prepared statement for security (protects against SQL injection)
    $stmt = $pdo->prepare("
        SELECT 
            payment_method,
            bank_account
        FROM payment 
        WHERE user_id = :user_id
        LIMIT 1
    ");

    $stmt->execute(['user_id' => $_SESSION['user_id']]);

    if ($row = $stmt->fetch()) {
        $payment_method = $row['payment_method'];
        $bank_account = $row['bank_account'];
    } else {
        $error = 'No payment information found for this provider';
    }
} catch (PDOException $e) {
    // Don't expose database errors to users in production
    error_log('Database error: ' . $e->getMessage());
    $error = 'Unable to load payment information';
}
?>
<!-- 
===========================================================
HTML STRUCTURE
===========================================================
This section displays the provider information retrieved from the database.
Uses CSS Grid layout for responsive design.
-->
<!DOCTYPE html>
<html lang="en-UK">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Provider - Bank Details</title>
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/Provider_common.css">
    <link rel="stylesheet" href="../styles/Provider_Personal_Information.css">
</head>

<body>
    <?php include_once '../includes/Provider_header.php'; ?>
    <!-- Main grid container - uses CSS Grid for layout -->
    <div class="main-grid">

        <!-- ============= SIDEBAR NAVIGATION ============= -->
        <?php include_once '../includes/Provider_sidebar.php'; ?>

        <!-- ============= MAIN CONTENT AREA ============= -->
        <main class="content-area">
            <h2 class="section-title">Bank Details</h2>

            <!-- Display error message if database connection failed -->
            <?php if ($error): ?>
                <p style="color: #ff6b6b; text-align: center; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <!-- Data is dynamically inserted using PHP echo statements -->
            <table class="details-table">
                <tr>
                    <td>Payment Method</td>
                    <td><?php echo htmlspecialchars($payment_method); ?></td>
                </tr>
                <tr>
                    <td>Bank Account number</td>
                    <td><?php echo htmlspecialchars($bank_account); ?></td>
                </tr>
            </table>
        </main>

        <!-- ============= FOOTER SECTION ============= -->
        <?php include_once '../includes/Provider_Footer.php'; ?>
    </div>
</body>

</html>