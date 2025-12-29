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
$table = $permission === 'provider' ? 'provider_bank_details' : 'customer_bank_details';
$id_column = $permission === 'provider' ? 'provider_id' : 'customer_id';

// Initialize variables
$payment_method = '';
$bank_account = '';
$iban = '';
$bank_name = '';
$account_holder_name = '';
$swift_bic = '';
$error = '';
$success = '';
$has_payment_info = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = strtolower(trim($_POST['payment_method'] ?? ''));
    $bank_account = trim($_POST['bank_account'] ?? '');
    $iban = trim($_POST['iban'] ?? '');
    $bank_name = trim($_POST['bank_name'] ?? '');
    $account_holder_name = trim($_POST['account_holder_name'] ?? '');
    $swift_bic = trim($_POST['swift_bic'] ?? '');
    
    if (empty($payment_method)) {
        $error = 'Payment method is required';
    } else {
        // Validate required fields per payment method
        switch ($payment_method) {
            case 'sepa':
                if (empty($iban)) {
                    $error = 'IBAN is required for SEPA payments';
                } elseif (empty($account_holder_name)) {
                    $error = 'Account holder name is required for SEPA payments';
                }
                break;
            case 'wire':
                if (empty($bank_name)) {
                    $error = 'Bank name is required for wire transfers';
                } elseif (empty($swift_bic)) {
                    $error = 'SWIFT/BIC is required for wire transfers';
                } elseif (empty($bank_account)) {
                    $error = 'Bank account number is required for wire transfers';
                }
                break;
            case 'bank_transfer':
                if (empty($bank_name)) {
                    $error = 'Bank name is required for bank transfers';
                } elseif (empty($account_holder_name)) {
                    $error = 'Account holder name is required for bank transfers';
                } elseif (empty($bank_account)) {
                    $error = 'Bank account number is required for bank transfers';
                }
                break;
            case 'credit_card':
                if (empty($bank_account)) {
                    $error = 'Card number is required';
                }
                break;
            case 'paypal':
                if (empty($bank_account)) {
                    $error = 'PayPal email is required';
                } elseif (!filter_var($bank_account, FILTER_VALIDATE_EMAIL)) {
                    $error = 'Please provide a valid PayPal email address';
                }
                break;
            default:
                $error = 'Unsupported payment method';
        }
    }

    if (empty($error)) {
        try {
            // Ensure NOT NULL column is satisfied for SEPA by using IBAN as account number
            if ($payment_method === 'sepa' && (empty($bank_account))) {
                $bank_account = $iban;
            }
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
                            bank_name = :bank_name,
                            account_holder_name = :account_holder_name,
                            swift_bic = :swift_bic,
                            iban = :iban,
                            updated_at = NOW()
                        WHERE $id_column = :user_id
                    ");
                    $stmt->execute([
                        'payment_method' => $payment_method,
                        'bank_account' => $bank_account,
                        'bank_name' => $bank_name ?: null,
                        'account_holder_name' => $account_holder_name ?: null,
                        'swift_bic' => $swift_bic ?: null,
                        'iban' => $iban ?: null,
                        'user_id' => $_SESSION['user_id']
                    ]);
                $success = 'Bank details updated successfully';
            } else {
                // Insert new record
                    $stmt = $pdo->prepare("
                        INSERT INTO $table ($id_column, payment_method, bank_account_number, bank_name, account_holder_name, swift_bic, iban)
                        VALUES (:user_id, :payment_method, :bank_account, :bank_name, :account_holder_name, :swift_bic, :iban)
                    ");
                    $stmt->execute([
                        'user_id' => $_SESSION['user_id'],
                        'payment_method' => $payment_method,
                        'bank_account' => $bank_account,
                        'bank_name' => $bank_name ?: null,
                        'account_holder_name' => $account_holder_name ?: null,
                        'swift_bic' => $swift_bic ?: null,
                        'iban' => $iban ?: null,
                    ]);
                $success = 'Bank details added successfully';
            }
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            $error = 'Unable to save bank details: ' . $e->getMessage();
        }
    }
}

// Load existing bank details
try {
    $pdo = connect_db();
    $stmt = $pdo->prepare("SELECT payment_method, bank_account_number, bank_name, account_holder_name, swift_bic, iban FROM $table WHERE $id_column = :user_id LIMIT 1");
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    
    if ($row = $stmt->fetch()) {
        $payment_method = $row['payment_method'];
        $bank_account = $row['bank_account_number'];
        $bank_name = $row['bank_name'] ?? '';
        $account_holder_name = $row['account_holder_name'] ?? '';
        $swift_bic = $row['swift_bic'] ?? '';
        $iban = $row['iban'] ?? '';
        $has_payment_info = true;
    }
} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
}

// Determine view vs edit mode: default to view when data exists, edit when requested or no data yet
$is_editing = (isset($_GET['edit']) && $_GET['edit'] === '1') || !$has_payment_info;

// Helper to display friendly payment method labels
function display_payment_method($value) {
    $map = [
        'bank_transfer' => 'Bank Transfer',
        'sepa' => 'SEPA',
        'wire' => 'Wire Transfer',
        'paypal' => 'PayPal',
        'credit_card' => 'Credit Card',
    ];
    $key = strtolower(trim($value ?? ''));
    return $map[$key] ?? $value;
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
                <?php if ($is_editing): ?>
                    <!-- Bank details form (Edit/Add mode) -->
                    <form method="POST" action="bank_details.php">
                        <table class="details-table">
                            <tr>
                                <td>Payment Method</td>
                                <td>
                                    <select name="payment_method" required>
                                        <option value="">Select Payment Method</option>
                                        <option value="bank_transfer" <?php echo strtolower($payment_method) === 'bank_transfer' ? 'selected' : ''; ?>>Bank Transfer</option>
                                        <option value="sepa" <?php echo strtolower($payment_method) === 'sepa' ? 'selected' : ''; ?>>SEPA</option>
                                        <option value="wire" <?php echo strtolower($payment_method) === 'wire' ? 'selected' : ''; ?>>Wire Transfer</option>
                                        <option value="paypal" <?php echo strtolower($payment_method) === 'paypal' ? 'selected' : ''; ?>>PayPal</option>
                                        <?php if ($permission === 'customer'): ?>
                                        <option value="credit_card" <?php echo strtolower($payment_method) === 'credit_card' ? 'selected' : ''; ?>>Credit Card</option>
                                        <?php endif; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr id="row-bank-name">
                                <td>Bank Name</td>
                                <td>
                                    <input type="text" name="bank_name" value="<?php echo htmlspecialchars($bank_name); ?>">
                                </td>
                            </tr>
                            <tr id="row-account-holder-name">
                                <td>Account Holder Name</td>
                                <td>
                                    <input type="text" name="account_holder_name" value="<?php echo htmlspecialchars($account_holder_name); ?>">
                                </td>
                            </tr>
                            <tr id="row-swift-bic">
                                <td>SWIFT/BIC</td>
                                <td>
                                    <input type="text" name="swift_bic" value="<?php echo htmlspecialchars($swift_bic); ?>">
                                </td>
                            </tr>
                            <tr id="row-iban">
                                <td>IBAN</td>
                                <td>
                                    <input type="text" name="iban" value="<?php echo htmlspecialchars($iban); ?>">
                                </td>
                            </tr>
                            <tr id="row-bank-account">
                                <td id="label-bank-account">Bank Account Number</td>
                                <td>
                                    <input type="text" name="bank_account" value="<?php echo htmlspecialchars($bank_account); ?>" placeholder="e.g. name@example.com">
                                </td>
                            </tr>
                        </table>
                        <div style="text-align: center; margin-top: 3vh;">
                            <button type="submit" class="submit-btn"><?php echo $has_payment_info ? 'Update' : 'Add'; ?> Bank Details</button>
                        </div>
                    </form>
                    <script>
                        (function(){
                            function updateFieldVisibility(method){
                                var show = function(id, visible){
                                    var el = document.getElementById(id);
                                    if (!el) return;
                                    el.style.display = visible ? '' : 'none';
                                };
                                var label = document.getElementById('label-bank-account');
                                // Defaults
                                show('row-bank-name', false);
                                show('row-account-holder-name', false);
                                show('row-swift-bic', false);
                                show('row-iban', false);
                                show('row-bank-account', false);
                                if (label) label.textContent = 'Bank Account Number';

                                switch ((method||'').toLowerCase()){
                                    case 'sepa':
                                        show('row-iban', true);
                                        show('row-account-holder-name', true);
                                        // No bank account number for SEPA
                                        break;
                                    case 'wire':
                                        show('row-bank-name', true);
                                        show('row-swift-bic', true);
                                        show('row-bank-account', true);
                                        if (label) label.textContent = 'Bank Account Number';
                                        break;
                                    case 'bank_transfer':
                                        show('row-bank-name', true);
                                        show('row-account-holder-name', true);
                                        show('row-bank-account', true);
                                        if (label) label.textContent = 'Bank Account Number';
                                        break;
                                    case 'credit_card':
                                        show('row-bank-account', true);
                                        if (label) label.textContent = 'Card Number';
                                        break;
                                    case 'paypal':
                                        show('row-bank-account', true);
                                        if (label) label.textContent = 'Account Identifier';
                                        break;
                                    default:
                                        // Unknown method -> hide all optional
                                        break;
                                }
                            }
                            var select = document.querySelector('select[name="payment_method"]');
                            if (select){
                                updateFieldVisibility(select.value);
                                select.addEventListener('change', function(){
                                    updateFieldVisibility(select.value);
                                });
                            }
                        })();
                    </script>
                <?php else: ?>
                    <!-- Read-only view (matches other details tables) -->
                    <table class="details-table">
                        <tr>
                            <td>Payment Method</td>
                            <td><?php echo htmlspecialchars(display_payment_method($payment_method)); ?></td>
                        </tr>
                        <?php $pm = strtolower($payment_method); ?>
                        <?php if ($pm === 'sepa'): ?>
                        <tr>
                            <td>IBAN</td>
                            <td><?php echo htmlspecialchars($iban); ?></td>
                        </tr>
                        <tr>
                            <td>Account Holder Name</td>
                            <td><?php echo htmlspecialchars($account_holder_name); ?></td>
                        </tr>
                        <?php elseif ($pm === 'wire'): ?>
                        <tr>
                            <td>Bank Name</td>
                            <td><?php echo htmlspecialchars($bank_name); ?></td>
                        </tr>
                        <tr>
                            <td>SWIFT/BIC</td>
                            <td><?php echo htmlspecialchars($swift_bic); ?></td>
                        </tr>
                        <tr>
                            <td>Bank Account Number</td>
                            <td><?php echo htmlspecialchars($bank_account); ?></td>
                        </tr>
                        <?php elseif ($pm === 'bank_transfer'): ?>
                        <tr>
                            <td>Bank Name</td>
                            <td><?php echo htmlspecialchars($bank_name); ?></td>
                        </tr>
                        <tr>
                            <td>Account Holder Name</td>
                            <td><?php echo htmlspecialchars($account_holder_name); ?></td>
                        </tr>
                        <tr>
                            <td>Bank Account Number</td>
                            <td><?php echo htmlspecialchars($bank_account); ?></td>
                        </tr>
                        <?php elseif ($pm === 'credit_card'): ?>
                        <tr>
                            <td>Card Number</td>
                            <td><?php echo htmlspecialchars($bank_account); ?></td>
                        </tr>
                        <?php elseif ($pm === 'paypal'): ?>
                        <tr>
                            <td>Account Identifier</td>
                            <td><?php echo htmlspecialchars($bank_account); ?></td>
                        </tr>
                        <?php else: ?>
                        <tr>
                            <td>Details</td>
                            <td><?php echo htmlspecialchars($bank_account); ?></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                    <div style="text-align: center; margin-top: 2vh;">
                        <a href="/pages/bank_details.php?edit=1" class="submit-btn" style="text-decoration:none; display:inline-block;">Edit Bank Details</a>
                    </div>
                <?php endif; ?>
        </main>

        <!-- ============= FOOTER SECTION ============= -->
        <?php include_once '../includes/footer.php'; ?>
    </div>
</body>

</html>