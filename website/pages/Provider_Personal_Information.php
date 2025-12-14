<?php
session_start();

include_once '../includes/config.php';

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['permission_id'] !== 'provider') {
    header("Location: /pages/sign_in.php");
    exit();
}

// Initialize variables
$provider_id = 'N/A';
$full_name = 'N/A';
$address = 'N/A';
$company = 'N/A';
$phone = 'N/A';
$email = 'N/A';
$error = '';

// Connect to database and fetch provider data
try {
    $pdo = connect_db();

    // Use prepared statement to fetch the logged-in provider's data
    $stmt = $pdo->prepare("
        SELECT 
            user_id,
            first_name,
            last_name,
            email,
            phone_number,
            company_name
        FROM user_account 
        WHERE user_id = :user_id AND permission_id = :permission
        LIMIT 1
    ");

    $stmt->execute([
        'user_id' => $_SESSION['user_id'],
        'permission' => 'provider'
    ]);

    if ($row = $stmt->fetch()) {
        $provider_id = $row['user_id'];
        $full_name = $row['first_name'] . ' ' . $row['last_name'];
        $email = $row['email'];
        $phone = $row['phone_number'] ?? 'Not provided';
        $company = $row['company_name'] ?? 'Not provided';
        $address = 'Not provided';
    } else {
        $error = 'Provider account not found';
    }
} catch (PDOException $e) {
    // Don't expose database errors to users in production
    error_log('Database error: ' . $e->getMessage());
    $error = 'Unable to load provider information';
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
    <title>Provider</title>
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
            <h2 class="section-title">Personal Details</h2>

            <!-- Display error message if database connection failed -->
            <?php if ($error): ?>
                <p style="color: #ff6b6b; text-align: center; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <!-- Provider information table -->
            <!-- Data is dynamically inserted using PHP echo statements -->
            <table class="details-table">
                <tr>
                    <td>Provider ID</td>
                    <td><?php echo htmlspecialchars($provider_id); ?></td>
                </tr>
                <tr>
                    <td>First name, Last name</td>
                    <td><?php echo htmlspecialchars($full_name); ?></td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td><?php echo htmlspecialchars($address); ?></td>
                </tr>
                <tr>
                    <td>Company</td>
                    <td><?php echo htmlspecialchars($company); ?></td>
                </tr>
                <tr>
                    <td>Phone number</td>
                    <td><?php echo htmlspecialchars($phone); ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><?php echo htmlspecialchars($email); ?></td>
                </tr>
            </table>
        </main>

        <!-- ============= FOOTER SECTION ============= -->
        <?php include_once '../includes/Provider_Footer.php'; ?>
    </div>
</body>

</html>