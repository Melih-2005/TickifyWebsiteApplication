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
    <title>Privacy Policies - Tickify</title>
    <link rel="stylesheet" href="/styles/privacyPolicies.css">
    <link rel="stylesheet" href="/styles/footer.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/General_header.php'; ?>

    <div class="container">
        <div class="container2">
            <h1>Privacy Policies</h1>
            <p>
                <br>
                At Tickify, protecting your personal data is important to us. This Privacy Policy explains how we collect, use, and protect your information when you use our website and services.<br><br>
                Information We Collect:<br>
                We may collect personal information such as your name, email address, payment details, and usage data when you register, purchase tickets, or interact with our platform.<br><br>
                How We Use Your Information<br>
                Your data is used to:<br>
                Process ticket purchases and payments<br>
                Provide customer support<br>
                Improve our services and user experience<br>
                Communicate important updates and event information<br><br>
                Data Protection:<br>
                We implement appropriate technical and organizational measures to protect your personal data against unauthorized access, loss, or misuse.<br><br>
                Third Parties:<br>
                We may share data with trusted third-party service providers (e.g. payment processors) only when necessary to deliver our services.
                By using Tickify, you agree to this Privacy Policy.
            </p>

        </div>    
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>