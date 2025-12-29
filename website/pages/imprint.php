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
    <title>Imprint - Tickify</title>
    <link rel="stylesheet" href="/styles/imprint.css">
    <link rel="stylesheet" href="/styles/footer.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/General_header.php'; ?>
    <div class="container">
        <div class="container2">
            <h1>Imprint</h1>
            <p>
                <br>
                Tickify GmbH<br>
                Example Street 12<br>
                12345 Berlin<br>
                Germany<br><br>

                Managing Director:<br>
                Max Mustermann<br><br>

                Contact:<br>
                Email: support@tickify.com<br>
                Phone: +49 123 456789<br><br>

                Commercial Register:<br>
                Registered at the Local Court of Berlin<br>
                Registration Number: HRB 123456<br><br>

                VAT ID:<br>
                DE123456789<br><br>

                Disclaimer:<br>
                Despite careful content control, we assume no liability for the content of external links. 
                The operators of the linked pages are solely responsible for their content.
            </p>

        </div>    
    </div>
    

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>