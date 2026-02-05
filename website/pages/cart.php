<?php
session_start();

include_once '../includes/config.php';
$db_items = connect_db();

$checkoutMessage = '';
$checkoutError = '';
$cartSubtotal = 0.0;
$cartFeeTotal = 0.0;
$cartGrandTotal = 0.0;
$platformFeeRate = 0.10; // 10% platform fee applied to each ticket

if (!isset($_SESSION['user_id'])) {
    $credentialErr = "User ID not set in session";
    $user_id = null;
} else {
    $user_id = (int)$_SESSION['user_id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
        try {
            $db_items->beginTransaction();

            $sumStmt = $db_items->prepare(
                "
                SELECT SUM(tt.price) AS cart_total
                FROM orders o
                JOIN order_ticket ot ON ot.order_id = o.order_id
                JOIN ticket t ON ot.ticket_id = t.ticket_id
                JOIN ticket_type tt ON tt.ticket_type_id = t.ticket_type_id
                WHERE o.buyer_id = :user_id AND o.status = 'cart'
                "
            );
            // bindValue is simpler here: we bind the current scalar once and execute; bindParam would only help if the variable were reused/mutated before execute
            $sumStmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
            $sumStmt->execute();
            $cartSubtotalCheckout = (float)$sumStmt->fetchColumn();
            $platformFeeCheckout = $cartSubtotalCheckout > 0 ? $cartSubtotalCheckout * $platformFeeRate : 0.0; // compute 10% fee only when items exist
            $cartTotalCheckout = $cartSubtotalCheckout + $platformFeeCheckout; // fee-inclusive total stored on the order

            if ($cartTotalCheckout <= 0) {
                $checkoutError = 'Your cart is empty.';
                $db_items->rollBack();
            } else {
                $updateStmt = $db_items->prepare(
                    "
                    UPDATE orders
                    SET total_price = :total_price,
                        fee_amount = :fee_amount,
                        status = 'pending_payment',
                        order_date = NOW(),
                        expires_at = NOW() + INTERVAL '10 days'
                    WHERE buyer_id = :user_id AND status = 'cart'
                    "
                );
                $updateStmt->bindValue(':total_price', number_format($cartTotalCheckout, 2, '.', ''), PDO::PARAM_STR); // persist total (incl. fee) with 2 decimal places
                $updateStmt->bindValue(':fee_amount', number_format($platformFeeCheckout, 2, '.', ''), PDO::PARAM_STR); // persist platform fee amount
                $updateStmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
                $updateStmt->execute();

                $db_items->commit();
                $checkoutMessage = 'Checkout started. Payment is due within 10 days; unpaid orders will be cancelled.';
            }
        } catch (PDOException $e) {
            if ($db_items->inTransaction()) {
                $db_items->rollBack();
            }
            $checkoutError = 'Checkout failed. Please try again.';
        }
    }

    $stmt = $db_items->prepare(
        "
        SELECT
            e.event_id,
            e.event_name,
            e.category_id,
            c.category_name,
            e.event_image,
            COUNT(ot.ticket_id) AS quantity,
            SUM(tt.price) AS total_price,
            MIN(tt.price) AS unit_price,
            STRING_AGG(DISTINCT tt.ticket_type_name, ', ' ORDER BY tt.ticket_type_name) AS ticket_types
        FROM orders o
        JOIN order_ticket ot ON ot.order_id = o.order_id
        JOIN ticket t ON ot.ticket_id = t.ticket_id
        JOIN event e ON e.event_id = t.event_id
        JOIN event_category c ON c.category_id = e.category_id
        JOIN ticket_type tt ON tt.ticket_type_id = t.ticket_type_id
        WHERE o.buyer_id = :user_id AND o.status = 'cart'
        GROUP BY e.event_id, e.event_name, e.category_id, c.category_name, e.event_image
        ORDER BY e.event_name ASC
        "
    );
    $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/Images/tickify logo squared.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
    <title>Tickify Shopping Cart</title>
    <link rel="stylesheet" href="/styles/cart.css">
    <script src="/javascript/cart.js" defer></script>
</head>

<body>
    <?php include __DIR__ . '/../includes/General_header.php'; ?>

    <main class="shopping-cart">
        <header class="cart-header">
            <h1>Your cart</h1>
            <p>Review your selected events before checkout.</p>
        </header>
        <?php if ($checkoutMessage): ?>
            <div class="cart-alert success"><?= htmlspecialchars($checkoutMessage, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if ($checkoutError): ?>
            <div class="cart-alert error"><?= htmlspecialchars($checkoutError, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if (isset($stmt) && $stmt->rowCount() > 0): ?>
            <?php while ($item = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <?php
                $event_id     = $item['event_id'];
                $event_name   = htmlspecialchars($item['event_name']);
                $initial      = mb_substr($item['event_name'], 0, 1, 'UTF-8');
                $categoryName = $item['category_name'] !== null ? htmlspecialchars($item['category_name']) : 'Uncategorized';
                $event_image  = htmlspecialchars($item['event_image']);
                $quantity     = (int)$item['quantity'];
                $unit_price   = (float)$item['unit_price'];
                $line_subtotal = (float)$item['total_price'];
                $line_fee      = $line_subtotal * $platformFeeRate; // per-item platform fee
                $line_total    = $line_subtotal + $line_fee; // fee-inclusive line total
                $ticket_types_raw = $item['ticket_types'] ?? '';
                $ticket_types = htmlspecialchars($ticket_types_raw);
                $ticket_type_label = (strpos($ticket_types_raw, ',') === false ? 'Ticket type' : 'Ticket types');
                $cartSubtotal   += $line_subtotal; // running subtotal before fees
                $cartFeeTotal   += $line_fee; // running total platform fees
                $cartGrandTotal += $line_total; // running grand total including fees
                ?>
                <div class="shopping-cart-item-list">
                    <div class="item-image">
                        <a href="/event-details.php?event_id=<?= $event_id ?>" class="item-logo" aria-label="View <?= $event_name ?>">
                            <span><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8'); ?></span>
                        </a>
                    </div>
                    <div class="item-details">
                        <h3><?= $event_name ?></h3>
                        <p>Category: <?= $categoryName ?></p>
                    </div>
                    <div>
                        <p>Unit Price: €<?= number_format($unit_price, 2) ?></p>
                        <p>Quantity: <?= $quantity ?></p>
                        <?php if ($ticket_types !== ''): ?>
                            <p><?= $ticket_type_label ?>: <?= $ticket_types ?></p>
                        <?php endif; ?>
                        <p class="platform-fee">Platform fee (10%): €<?= number_format($line_fee, 2) ?></p>
                    </div>
                    <div class="final-price">
                        <p>Total (incl. fee): €<?= number_format($line_total, 2) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
            <?php
            $providerShare = $cartSubtotal * 0.9; // provider gets 90% of subtotal (fees excluded)
            $dueDateLabel = (new DateTime('+10 days'))->format('Y-m-d');
            ?>
            <section class="cart-summary">
                <div class="cart-summary-row"><span>Items subtotal</span><span>€<?= number_format($cartSubtotal, 2) ?></span></div>
                <div class="cart-summary-row"><span>Platform fee (10%)</span><span>€<?= number_format($cartFeeTotal, 2) ?></span></div>
                <div class="cart-summary-row total"><span>Total (incl. fee)</span><span>€<?= number_format($cartGrandTotal, 2) ?></span></div>
                <div class="cart-summary-row"><span>Provider share (90% of subtotal)</span><span>€<?= number_format($providerShare, 2) ?></span></div>
                <p class="cart-summary-note">Payment due within 10 days (by <?= htmlspecialchars($dueDateLabel, ENT_QUOTES, 'UTF-8'); ?>). Unpaid orders will be cancelled.</p>
                <form method="POST" class="cart-summary-actions">
                    <input type="hidden" name="checkout" value="1">
                    <button type="submit" class="cart-checkout-btn">Proceed to checkout</button>
                </form>
            </section>
        <?php else: ?>
            <p class="empty-cart">Your shopping cart is empty.</p>
        <?php endif; ?>
    </main>

</body>
<?php include __DIR__ . '/../includes/footer.php'; ?>

</html>