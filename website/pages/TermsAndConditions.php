<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - Tickify</title>
    <link rel="stylesheet" href="/styles/termsAnsConditions.css">
    <link rel="stylesheet" href="/styles/footer.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/General_header.php'; ?>

    <div class="container">
        <div class="container2">
            <h1>Terms and Conditions</h1>
            <p>
                <br>
                These Terms and Conditions govern the use of the Tickify website and services.<br><br>

                Use of the Platform<br>
                By accessing or using Tickify, you agree to comply with these terms and all applicable laws.<br>
                You must be at least 18 years old or have parental consent to use our services.<br><br>

                Ticket Purchases<br>
                All ticket purchases are subject to availability and the terms set by the event organizer.<br>
                Tickify acts as a ticketing intermediary and is not the organizer of the events listed.<br><br>

                Refunds and Cancellations<br>
                Refunds, cancellations, and event changes are governed by the policies of the respective event organizer unless stated otherwise.<br><br>

                Liability<br>
                Tickify is not liable for event cancellations, changes, or damages caused by third parties, except where required by law.<br><br>

                We reserve the right to update these Terms and Conditions at any time.
            </p>

        </div>    
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>