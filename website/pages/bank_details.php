<?php
session_start();

include_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /pages/sign_in.php");
    exit();
}

$permission = $_SESSION['permission_id'];
$table = $permission === 'provider' ? 'provider_bank_details' : 'customer_bank_details';
$id_column = $permission === 'provider' ? 'provider_id' : 'customer_id';

// Initialize variables
$payment_method = '';
$bank_account = '';
$error = '';
$success = '';
$has_payment_info = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = trim($_POST['payment_method'] ?? '');
    $bank_account = trim($_POST['bank_account'] ?? '');
    
    if (empty($payment_method)) {
        $error = 'Payment method is required';
    } elseif (empty($bank_account)) {
        $error = 'Bank account is required';
    } else {
        try {
            $pdo = connect_db();
            
            // Check if bank details already exist
            $checkStmt = $pdo->prepare("SELECT bank_detail_id FROM $table WHERE $id_column = :user_id LIMIT 1");
            $checkStmt->execute(['user_id' => $_SESSION['user_id']]);
            
            if ($checkStmt->fetch()) {
                // Update existing record
                $stmt = $pdo->prepare("
                    UPDATE $table 
                    SET payment_method = :payment_method, 
                        bank_account_number = :bank_account,
                        updated_at = NOW()
                    WHERE $id_column = :user_id
                ");
                $stmt->execute([
                    'payment_method' => $payment_method,
                    'bank_account' => $bank_account,
                    'user_id' => $_SESSION['user_id']
                ]);
                $success = 'Bank details updated successfully';
            } else {
                // Insert new record
                $stmt = $pdo->prepare("
                    INSERT INTO $table ($id_column, payment_method, bank_account_number)
                    VALUES (:user_id, :payment_method, :bank_account)
                ");
                $stmt->execute([
                    'user_id' => $_SESSION['user_id'],
                    'payment_method' => $payment_method,
                    'bank_account' => $bank_account
                ]);
                $success = 'Bank details added successfully';
            }
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            $error = 'Unable to save bank details';
        }
    }
}

// Load existing bank details
try {
    $pdo = connect_db();
    $stmt = $pdo->prepare("SELECT payment_method, bank_account_number FROM $table WHERE $id_column = :user_id LIMIT 1");
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    
    if ($row = $stmt->fetch()) {
        $payment_method = $row['payment_method'];
        $bank_account = $row['bank_account_number'];
        $has_payment_info = true;
    }
} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en-UK">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bank Details</title>
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/common.css">
    <link rel="stylesheet" href="../styles/Bank_Details.css">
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
            <h2 class="section-title">Bank Details</h2>

            <!-- Display error message -->
            <?php if ($error): ?>
                <p style="color: #ff6b6b; text-align: center; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <!-- Display success message -->
            <?php if ($success): ?>
                <p style="color: #4CAF50; text-align: center; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($success); ?>
                </p>
            <?php endif; ?>

            <!-- Bank details form -->
            <form method="POST" action="">
                <table class="details-table">
                    <tr>
                        <td>Payment Method</td>
                        <td>
                            <select name="payment_method" required>
                                <option value="">Select Payment Method</option>
                                <option value="bank_transfer" <?php echo $payment_method === 'bank_transfer' ? 'selected' : ''; ?>>Bank Transfer</option>
                                <option value="sepa" <?php echo $payment_method === 'sepa' ? 'selected' : ''; ?>>SEPA</option>
                                <option value="wire" <?php echo $payment_method === 'wire' ? 'selected' : ''; ?>>Wire Transfer</option>
                                <option value="paypal" <?php echo $payment_method === 'paypal' ? 'selected' : ''; ?>>PayPal</option>
                                <option value="stripe" <?php echo $payment_method === 'stripe' ? 'selected' : ''; ?>>Stripe</option>
                                <?php if ($permission === 'customer'): ?>
                                <option value="credit_card" <?php echo $payment_method === 'credit_card' ? 'selected' : ''; ?>>Credit Card</option>
                                <?php endif; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Bank Account Number</td>
                        <td>
                            <input type="text" name="bank_account" value="<?php echo htmlspecialchars($bank_account); ?>" required>
                        </td>
                    </tr>
                </table>
                <div style="text-align: center; margin-top: 3vh;">
                    <button type="submit" class="submit-btn"><?php echo $has_payment_info ? 'Update' : 'Add'; ?> Bank Details</button>
                </div>
            </form>
        </main>

        <!-- ============= FOOTER SECTION ============= -->
        <?php include_once '../includes/footer.php'; ?>
    </div>
</body>

</html>