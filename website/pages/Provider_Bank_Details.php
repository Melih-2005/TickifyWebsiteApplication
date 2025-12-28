<?php
session_start();

include_once '../includes/config.php';

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['permission_id'] !== 'provider') {
    header("Location: /pages/sign_in.php");
    exit();
}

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
            $checkStmt = $pdo->prepare("SELECT bank_detail_id FROM provider_bank_details WHERE provider_id = :provider_id LIMIT 1");
            $checkStmt->execute(['provider_id' => $_SESSION['user_id']]);
            
            if ($checkStmt->fetch()) {
                // Update existing record
                $stmt = $pdo->prepare("
                    UPDATE provider_bank_details 
                    SET payment_method = :payment_method, 
                        bank_account_number = :bank_account,
                        updated_at = NOW()
                    WHERE provider_id = :provider_id
                ");
                $stmt->execute([
                    'payment_method' => $payment_method,
                    'bank_account' => $bank_account,
                    'provider_id' => $_SESSION['user_id']
                ]);
                $success = 'Bank details updated successfully';
            } else {
                // Insert new record
                $stmt = $pdo->prepare("
                    INSERT INTO provider_bank_details (provider_id, payment_method, bank_account_number)
                    VALUES (:provider_id, :payment_method, :bank_account)
                ");
                $stmt->execute([
                    'provider_id' => $_SESSION['user_id'],
                    'payment_method' => $payment_method,
                    'bank_account' => $bank_account
                ]);
                $success = 'Bank details saved successfully';
            }
            $has_payment_info = true;
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            $error = 'Unable to save payment information';
        }
    }
}

// Connect to database and fetch provider data
try {
    $pdo = connect_db();
    
    $stmt = $pdo->prepare("
        SELECT 
            payment_method,
            bank_account_number
        FROM provider_bank_details 
        WHERE provider_id = :provider_id
        LIMIT 1
    ");

    $stmt->execute(['provider_id' => $_SESSION['user_id']]);

    if ($row = $stmt->fetch()) {
        $payment_method = $row['payment_method'];
        $bank_account = $row['bank_account_number'];
        $has_payment_info = true;
    }
} catch (PDOException $e) {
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

            <!-- Display success message -->
            <?php if ($success): ?>
                <p style="color: #4CAF50; background: rgba(76, 175, 80, 0.1); padding: 1.5vh 2vw; border-radius: 0.5vw; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($success); ?>
                </p>
            <?php endif; ?>

            <!-- Display error message -->
            <?php if ($error): ?>
                <p style="color: #ff6b6b; background: rgba(255, 107, 107, 0.1); padding: 1.5vh 2vw; border-radius: 0.5vw; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <div id="view-mode">
            <?php if ($has_payment_info): ?>
                <!-- Display existing bank details -->
                <table class="details-table">
                    <tr>
                        <td>Payment Method</td>
                        <td><?php echo htmlspecialchars($payment_method); ?></td>
                    </tr>
                    <tr>
                        <td>Bank Account Number</td>
                        <td><?php echo htmlspecialchars($bank_account); ?></td>
                    </tr>
                </table>
                
                <button onclick="document.getElementById('view-mode').style.display='none'; document.getElementById('edit-form').style.display='block';" 
                        style="margin-top: 2vh; padding: 1.2vh 2vw; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 0.5vw; cursor: pointer; font-size: 1vw; font-weight: 600;">
                    Edit Bank Details
                </button>

                <!-- Edit form (hidden by default) -->
                <div id="edit-form" style="display: none; margin-top: 2vh;">
                    <form method="POST">
                        <table class="details-table">
                            <tr>
                                <td>Payment Method *</td>
                                <td>
                                    <select id="payment_method" name="payment_method" required style="width: 100%; padding: 1vh; border: 0.2vh solid rgba(102, 145, 255, 0.3); border-radius: 0.5vw; font-size: 1vw; background: white;">
                                        <option value="">Select payment method</option>
                                        <option value="bank_transfer" <?= $payment_method === 'bank_transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                                        <option value="sepa" <?= $payment_method === 'sepa' ? 'selected' : '' ?>>SEPA</option>
                                        <option value="wire" <?= $payment_method === 'wire' ? 'selected' : '' ?>>Wire Transfer</option>
                                        <option value="paypal" <?= $payment_method === 'paypal' ? 'selected' : '' ?>>PayPal</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Bank Account Number *</td>
                                <td>
                                    <input type="text" id="bank_account" name="bank_account" 
                                           value="<?= htmlspecialchars($bank_account) ?>" 
                                           placeholder="Enter your bank account or IBAN" required
                                           style="width: 100%; padding: 1vh; border: 0.2vh solid rgba(102, 145, 255, 0.3); border-radius: 0.5vw; font-size: 1vw;">
                                </td>
                            </tr>
                        </table>

                        <div style="margin-top: 2vh;">
                            <button type="submit" style="padding: 1.2vh 3vw; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 0.5vw; cursor: pointer; font-size: 1vw; font-weight: 600;">
                                Save Changes
                            </button>
                            <button type="button" onclick="document.getElementById('edit-form').style.display='none'; document.getElementById('view-mode').style.display='block';" 
                                    style="margin-left: 1vw; padding: 1.2vh 3vw; background: #6c757d; color: white; border: none; border-radius: 0.5vw; cursor: pointer; font-size: 1vw;">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>

            <?php else: ?>
                <!-- Add new bank details form -->
                <p style="margin-bottom: 2vh; color: #666;">You haven't added your bank details yet. Please add them below to receive payments.</p>
                
                <form method="POST">
                    <table class="details-table">
                        <tr>
                            <td>Payment Method *</td>
                            <td>
                                <select id="payment_method" name="payment_method" required style="width: 100%; padding: 1vh; border: 0.2vh solid rgba(102, 145, 255, 0.3); border-radius: 0.5vw; font-size: 1vw; background: white;">
                                    <option value="">Select payment method</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="sepa">SEPA</option>
                                    <option value="wire">Wire Transfer</option>
                                    <option value="paypal">PayPal</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Bank Account Number *</td>
                            <td>
                                <input type="text" id="bank_account" name="bank_account" 
                                       placeholder="Enter your bank account or IBAN" required
                                       style="width: 100%; padding: 1vh; border: 0.2vh solid rgba(102, 145, 255, 0.3); border-radius: 0.5vw; font-size: 1vw;">
                            </td>
                        </tr>
                    </table>

                    <button type="submit" style="margin-top: 2vh; padding: 1.2vh 3vw; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 0.5vw; cursor: pointer; font-size: 1vw; font-weight: 600;">
                        Save Bank Details
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </main>

        <!-- ============= FOOTER SECTION ============= -->
        <?php include_once '../includes/Provider_Footer.php'; ?>
    </div>
</body>

</html>