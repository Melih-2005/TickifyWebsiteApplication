<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include_once '../includes/config.php';

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['permission_id'] !== 'customer') {
    header("Location: /pages/sign_in.php");
    exit();
}

// Initialize variables
$full_name = 'N/A';
$error = '';

// Connect to database and fetch customer data
try {
    $pdo = connect_db();

    // Use prepared statement to fetch the logged-in customer's data
    $stmt = $pdo->prepare("
        SELECT
            first_name,
            last_name
        FROM user_account
        WHERE user_id = :user_id AND permission_id = :permission
        LIMIT 1
    ");

    $stmt->execute([
        'user_id' => $_SESSION['user_id'],
        'permission' => 'customer'
    ]);

    if ($row = $stmt->fetch()) {
        $full_name = $row['first_name'] . ' ' . $row['last_name'];
    } else {
        $error = 'Customer account not found';
    }
} catch (PDOException $e) {
    // Don't expose database errors to users in production
    error_log('Database error: ' . $e->getMessage());
    $error = 'Unable to load customer information';
}
?>
<!DOCTYPE html>
<html lang="en-UK">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Home</title>
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/common.css">
    <link rel="stylesheet" href="../styles/Customer.css">
</head>

<body>
    <?php include_once '../includes/Customer_header.php'; ?>
    <!-- Main grid container - uses CSS Grid for layout -->
    <div class="main-grid">

        <!-- ============= SIDEBAR NAVIGATION ============= -->
        <?php include_once '../includes/Customer_sidebar.php'; ?>

        <!-- ============= MAIN CONTENT AREA ============= -->
        <main class="content-area">
            <h2 class="section-title">Welcome, <?php echo htmlspecialchars($full_name); ?>!</h2>

            <!-- Display error message if database connection failed -->
            <?php if ($error): ?>
                <p style="color: #ff6b6b; text-align: center; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <div class="dashboard">
                <p>This is your customer dashboard. Here you can manage your personal information, view your tickets, and more.</p>
                <!-- Add more dashboard content as needed -->
            </div>
        </main>

        <!-- ============= FOOTER SECTION ============= -->
        <?php include_once '../includes/footer.php'; ?>
    </div>
</body>

</html>