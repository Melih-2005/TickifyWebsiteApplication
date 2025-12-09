<?php
// Database connection
$username = getenv("POSTGRES_USER");
$password = getenv("POSTGRES_PASSWORD");
$db_name = getenv("POSTGRES_DB");
$port = 5432;
$dsn = "pgsql:host=db;port=$port;dbname=$db_name";

// Initialize variables
$provider_id = 'N/A';
$full_name = 'N/A';
$address = 'N/A';
$company = 'N/A';
$phone = 'N/A';
$email = 'N/A';
$error = '';

// Connect to database and fetch provider data
try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // Throw exceptions on errors instead of silent failures
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // Return rows as associative arrays
        PDO::ATTR_EMULATE_PREPARES => false  // Use real prepared statements (more secure, prevents SQL injection)
    ]);

    // Use prepared statement for security (protects against SQL injection)
    $stmt = $pdo->prepare("
        SELECT 
            user_id,
            first_name,
            last_name,
            email,
            phone_number,
            company_name
        FROM user_account 
        WHERE permission_id = :permission
        LIMIT 1
    ");

    // Use the following statement to check the user ID (if it works)
    // $stmt->execute(['user_id' => 23]);
    $stmt->execute(['permission' => 'provider']);

    if ($row = $stmt->fetch()) {
        $provider_id = htmlspecialchars($row['user_id'], ENT_QUOTES, 'UTF-8');
        $full_name = htmlspecialchars($row['first_name'] . ' ' . $row['last_name'], ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8');
        $phone = htmlspecialchars($row['phone_number'] ?? 'Not provided', ENT_QUOTES, 'UTF-8');
        $company = htmlspecialchars($row['company_name'] ?? 'Not provided', ENT_QUOTES, 'UTF-8');
        $address = 'Not provided';
    }
} catch (PDOException $e) {
    // Don't expose database errors to users in production
    error_log('Database error: ' . $e->getMessage());
    $error = 'Unable to load provider information';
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
    <title>Provider</title>
    <!-- Link to external CSS file (located in parent directory) -->
    <link rel="stylesheet" href="../styles/Provider_Personal_Information.css">
</head>

<body>
    <?php include_once '../includes/header_provider.php'; ?>
    <!-- Main grid container - uses CSS Grid for layout -->
    <div class="main-grid">

        <!-- ============= SIDEBAR NAVIGATION ============= -->
        <?php include_once '../includes/provider_sidebar.php'; ?>

        <!-- ============= MAIN CONTENT AREA ============= -->
        <main class="content-area">
            <h2 class="section-title">Personal Details</h2>

            <!-- Display error message if database connection failed -->
            <?php if ($error): ?>
                <p style="color: #ff6b6b; text-align: center; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <!-- Provider information table -->
            <!-- Data is dynamically inserted using PHP echo statements -->
            <table class="details-table">
                <tr>
                    <td>Provider ID</td>
                    <td><?php echo $provider_id; ?></td>
                </tr>
                <tr>
                    <td>First name, Last name</td>
                    <td><?php echo $full_name; ?></td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td><?php echo $address; ?></td>
                </tr>
                <tr>
                    <td>Company</td>
                    <td><?php echo $company; ?></td>
                </tr>
                <tr>
                    <td>Phone number</td>
                    <td><?php echo $phone; ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><?php echo $email; ?></td>
                </tr>
            </table>
        </main>

        <!-- ============= FOOTER SECTION ============= -->
        <?php include_once '../includes/provider_footer.php'; ?>
    </div>
</body>

</html>