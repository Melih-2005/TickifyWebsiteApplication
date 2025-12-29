<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Validate name
    if ($name === '' || strlen($name) > 100) {
        $errors[] = "Name is required and must be less than 100 characters.";
    }
    if (!$stmt->execute([$name, $email, $message])) {
        // Handle error: show user-friendly message and optionally log error
        $errorMsg = "Sorry, there was a problem submitting your message. Please try again later.";
        echo "<script>alert('" . htmlspecialchars($errorMsg) . "');</script>";
        // Optionally, log the error for debugging (uncomment if needed)
        // error_log('Contact form DB error: ' . $stmt->error);
    } else {
        echo "<script>alert('Thank you, " . htmlspecialchars($name) . "! Your message has been received. We will contact you at " . htmlspecialchars($email) . " shortly.'); window.location.href = '/index.php';</script>";
        header("Location: /index.php");
        exit();
    }

    if (empty($errors)) {
        include_once __DIR__ . '/../includes/config.php';
        $db_conn = connect_db();

        $stmt = $db_conn->prepare("INSERT INTO contact_form (name, email, message) VALUES (?, ?, ?)");

        $stmt->execute([$name, $email, $message]);

        echo "<script>alert('Thank you, " . htmlspecialchars($name) . "! Your message has been received. We will contact you at " . htmlspecialchars($email) . " shortly.'); window.location.href = '/index.php';</script>";
        header("Location: /index.php");
        exit();
    } else {
        echo '<div class="contact-errors" style="color:red; margin:10px 0;">';
        foreach ($errors as $error) {
            echo htmlspecialchars($error) . "<br>";
        }
        echo '</div>';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Tickify</title>
    <link rel="icon" type="image/x-icon" href="/Images/tickify logo squared.png">
    <link rel="stylesheet" href="/styles/contactUs.css">
    <link rel="stylesheet" href="/styles/footer.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
</head>

<body>
    <?php
    //Dir is for including header from correct path
    include __DIR__ . '/../includes/General_header.php';
    ?>
    <main class="container">
        <h1>Contact Us</h1>
        <form id="contact-form" action="/pages/contact-us.php" method="post">
            <div class="container2">
                <div class="container3">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" class="contact-input" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                    <p></p>
                </div>

                <div class="container3">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" class="contact-input" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    <p></p>
                </div>

                <div class="container3">
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" class="contact-textarea" rows="8" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>

                    <input type="submit" value="Submit" class="contact-submit-button">
                </div>
            </div>
        </form>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>