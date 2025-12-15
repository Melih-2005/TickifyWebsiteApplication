<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Provider</title>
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
            <h2 class="section-title">Create Event</h2>

            <!-- Display error message if database connection failed -->
            <?php if ($error): ?>
                <p style="color: #ff6b6b; text-align: center; margin-bottom: 2vh;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>
        </main>
        <?php include_once '../includes/Provider_Footer.php'; ?>
    </div>

</body>