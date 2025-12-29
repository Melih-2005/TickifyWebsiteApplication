<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /pages/sign_in.php");
    exit();
}

$permission = $_SESSION['permission_id'];
$user_id = $_SESSION['user_id'];

// Initialize variables
$id_label = $permission === 'provider' ? 'Provider ID' : 'Customer ID';
$id_value = 'N/A';
$full_name = 'N/A';
$address = 'N/A';
$company = '';
$phone = 'N/A';
$email = 'N/A';
$error = '';

// Connect to database and fetch user data
try {
    $pdo = connect_db();

    // Query differs slightly for providers (include company)
    $query = "
        SELECT
            user_id,
            first_name,
            last_name,
            email,
            phone_number" .
        ($permission === 'provider' ? ", company_name" : "") . "
        FROM user_account
        WHERE user_id = :user_id AND permission_id = :permission
        LIMIT 1
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute([
        'user_id' => $user_id,
        'permission' => $permission
    ]);

    if ($row = $stmt->fetch()) {
        $id_value = $row['user_id'];
        $full_name = $row['first_name'] . ' ' . $row['last_name'];
        $email = $row['email'];
        $phone = $row['phone_number'] ?? 'Not provided';
        if ($permission === 'provider') {
            $company = $row['company_name'] ?? 'Not provided';
        }
        $address = 'Not provided';
    } else {
        $error = ucfirst($permission) . ' account not found';
    }
} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
    $error = 'Unable to load ' . $permission . ' information';
}
?>
<!DOCTYPE html>
<html lang="en-UK">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo ucfirst($permission); ?> Personal Information</title>
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/common.css">
    <link rel="stylesheet" href="../styles/Personal_Information.css">
</head>

<body>
    <?php 
    $include_type = $_SESSION['permission_id'] === 'provider' ? 'Provider' : 'Customer';
    include_once "../includes/{$include_type}_header.php"; 
    ?>
    <!-- Main grid container - uses CSS Grid for layout -->
    <div class="main-grid">

        <!-- ============= SIDEBAR NAVIGATION ============= -->
        <?php include_once "../includes/{$include_type}_sidebar.php"; ?>

        <!-- ============= MAIN CONTENT AREA ============= -->
        <main class="content-area">
            <h2 class="section-title">Personal Details</h2>

            <!-- Display error message if database connection failed -->
            <?php if ($error): ?>
                <p style="color: #ff6b6b; text-align: center; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <!-- User information table -->
            <table class="details-table">
                <tr>
                    <td><?php echo htmlspecialchars($id_label); ?></td>
                    <td><?php echo htmlspecialchars($id_value); ?></td>
                </tr>
                <tr>
                    <td>First name, Last name</td>
                    <td><?php echo htmlspecialchars($full_name); ?></td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td><?php echo htmlspecialchars($address); ?></td>
                </tr>
                <?php if ($permission === 'provider'): ?>
                <tr>
                    <td>Company</td>
                    <td><?php echo htmlspecialchars($company); ?></td>
                </tr>
                <?php endif; ?>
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
        <?php include_once '../includes/footer.php'; ?>
    </div>
</body>

</html>