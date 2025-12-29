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
    <title>Social - Tickify</title>
    <link rel="stylesheet" href="/styles/social.css">
    <link rel="stylesheet" href="/styles/footer.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/General_header.php'; ?>

    <div class="container">
        <div class="container2">
            <h1>Social</h1>
            <p>
                <br>
                Tickify maintains a presence on social media platforms to connect with our community, share updates, promote events, and provide customer support.<br><br>

                We welcome open and respectful discussions and encourage users to engage with our content.<br>
                However, we reserve the right to remove comments or content that is offensive, misleading, unlawful, or violates the rights of others.<br><br>

                Please note that social media platforms operate independently from Tickify, and their own privacy policies and terms of use apply.<br><br>

                For customer support inquiries, we recommend contacting us directly through our official website or support channels.
            </p>


        </div>    
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>