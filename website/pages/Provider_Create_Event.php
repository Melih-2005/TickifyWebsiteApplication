<!DOCTYPE html>
<html lang="en-UK">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Provider - Create Event</title>
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/common.css">
    <link rel="stylesheet" href="../styles/Provider.css">
    <link rel="stylesheet" href="../styles/Provider_Create_Event.css">
</head>

<body>
    <?php 
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    require_once '../includes/config.php';
    $db = connect_db();

    $error = '';
    $success = '';

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['event_image'])) {
        
        // Validate session
        if (!isset($_SESSION['user_id']) || $_SESSION['permission_id'] !== 'provider') {
            $error = 'Unauthorized access';
        } else {
            // Server-side validation for tickets and totals
            $totalTickets = isset($_POST['total_tickets']) ? (int)$_POST['total_tickets'] : 0;
            $numCategories = isset($_POST['num_categories']) ? (int)$_POST['num_categories'] : 0;
            if ($totalTickets < 1) {
                $error = 'Total tickets must be at least 1';
            } elseif ($numCategories < 1 || $numCategories > 4) {
                $error = 'Number of ticket categories must be between 1 and 4';
            } else {
                $allocated = 0;
                for ($i = 1; $i <= $numCategories; $i++) {
                    $type = isset($_POST['ticket_type_' . $i]) ? trim($_POST['ticket_type_' . $i]) : '';
                    $amount = isset($_POST['ticket_amount_' . $i]) ? (int)$_POST['ticket_amount_' . $i] : 0;
                    $price = isset($_POST['ticket_price_' . $i]) ? (float)$_POST['ticket_price_' . $i] : 0.0;
                    if ($type === '' || $amount < 1 || $price <= 0) {
                        $error = 'Each ticket category must have type, amount >= 1, and price > 0';
                        break;
                    }
                    $allocated += $amount;
                }
                if (!$error && $allocated !== $totalTickets) {
                    $error = 'Allocated tickets must exactly match total tickets';
                }
            }

            // Proceed with file handling and DB insert only if no errors
            if (!$error) {
                $upload_dir = dirname(__DIR__) . '/Images/events/';
                $max_file_size = 20 * 1024 * 1024; // 20MB
                $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $file = $_FILES['event_image'];

                if ($file['error'] !== UPLOAD_ERR_OK) {
                    $error = 'File upload failed';
                } elseif ($file['size'] > $max_file_size) {
                    $error = 'File too large (max 20MB)';
                } else {
                    $file_type = mime_content_type($file['tmp_name']);
                    if (!in_array($file_type, $allowed_types)) {
                        $error = 'Invalid file type. Only JPG, PNG, WebP allowed';
                    } else {
                        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                        $unique_name = 'event_' . uniqid() . '_' . time() . '.' . $extension;
                        $upload_path = $upload_dir . $unique_name;

                        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                            $image_path = 'Images/events/' . $unique_name;

                            try {
                                $db->beginTransaction();

                                $stmt = $db->prepare("
                                    INSERT INTO event (
                                        event_name, category_id, event_start_time, event_date,
                                        event_location_name, event_country, event_city, event_postalcode,
                                        event_street_name, event_street_number, event_description,
                                        total_tickets, host_id, event_image, event_status
                                    ) VALUES (
                                        :name, :category, :time, :date,
                                        :location, :country, :city, :postal,
                                        :street, :number, :description,
                                        :tickets, :host, :image, 'active'
                                    ) RETURNING event_id
                                ");

                                $stmt->execute([
                                    ':name' => $_POST['event_name'],
                                    ':category' => $_POST['category_id'],
                                    ':time' => $_POST['event_start_time'],
                                    ':date' => $_POST['event_date'],
                                    ':location' => $_POST['location_name'],
                                    ':country' => $_POST['country'],
                                    ':city' => $_POST['city'],
                                    ':postal' => $_POST['postal_code'],
                                    ':street' => $_POST['street'],
                                    ':number' => $_POST['street_number'],
                                    ':description' => $_POST['event_description'],
                                    ':tickets' => $totalTickets,
                                    ':host' => $_SESSION['user_id'],
                                    ':image' => $image_path
                                ]);

                                $event_id = $stmt->fetchColumn();

                                $ticketTypeStmt = $db->prepare("
                                    INSERT INTO ticket_type (event_id, ticket_type_name, amount_of_tickets, price)
                                    VALUES (:event_id, :type_name, :amount, :price)
                                ");

                                for ($i = 1; $i <= $numCategories; $i++) {
                                    $ticketTypeStmt->execute([
                                        ':event_id' => $event_id,
                                        ':type_name' => $_POST['ticket_type_' . $i],
                                        ':amount' => (int)$_POST['ticket_amount_' . $i],
                                        ':price' => (float)$_POST['ticket_price_' . $i]
                                    ]);
                                }

                                $db->commit();

                                $success = 'Event created successfully! Redirecting...';
                                header("Refresh: 2; URL=Provider_Upcoming_Events.php");
                            } catch (Exception $e) {
                                $db->rollBack();
                                $error = 'Database error: ' . $e->getMessage();
                                unlink($upload_path);
                            }
                        } else {
                            $error = 'Failed to save file';
                        }
                    }
                }
            }
        }
    }
    ?>
    <?php include_once '../includes/Provider_header.php'; ?>
    <!-- Main grid container - uses CSS Grid for layout -->
    <div class="main-grid">

        <!-- ============= SIDEBAR NAVIGATION ============= -->
        <?php include_once '../includes/Provider_sidebar.php'; ?>

        <!-- ============= MAIN CONTENT AREA ============= -->
        <main class="content-area">
            <h2 class="section-title">Create Event</h2>

            <!-- Display success message -->
            <?php if ($success): ?>
                <div class="success-message">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <!-- Display error message -->
            <?php if ($error): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="event_name">Event Name *</label>
                    <input type="text" id="event_name" name="event_name" required>
                </div>

                <div class="form-group">
                    <label for="event_date">Date *</label>
                    <input type="date" id="event_date" name="event_date" required>
                </div>

                <div class="form-group">
                    <label for="event_start_time">Start Time *</label>
                    <input type="time" id="event_start_time" name="event_start_time" required>
                </div>

                <div class="form-group">
                    <label for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        <option value="1">Concert</option>
                        <option value="2">Sports</option>
                        <option value="3">Theater</option>
                        <option value="4">Festival</option>
                        <option value="5">Comedy</option>
                        <option value="6">Conference</option>
                        <option value="7">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="location_name">Location Name *</label>
                    <input type="text" id="location_name" name="location_name" required>
                </div>

                <div class="form-group">
                    <label for="street">Street *</label>
                    <input type="text" id="street" name="street" required>
                </div>

                <div class="form-group">
                    <label for="street_number">Street Number *</label>
                    <input type="text" id="street_number" name="street_number" required>
                </div>

                <div class="form-group">
                    <label for="city">City *</label>
                    <input type="text" id="city" name="city" required>
                </div>

                <div class="form-group">
                    <label for="postal_code">Postal Code *</label>
                    <input type="text" id="postal_code" name="postal_code" required>
                </div>

                <div class="form-group">
                    <label for="country">Country *</label>
                    <input type="text" id="country" name="country" required>
                </div>

                <div class="form-group">
                    <label for="event_description">Event Description *</label>
                    <textarea id="event_description" name="event_description" required></textarea>
                </div>

                <div class="form-group">
                    <label for="total_tickets">Total Number of Tickets *</label>
                    <input type="number" id="total_tickets" name="total_tickets" min="1" required onchange="updateTicketValidation()">
                </div>

                <!-- Ticket Categories Section -->
                <div class="form-group">
                    <label for="num_categories">Number of Ticket Categories (1-4) *</label>
                    <select id="num_categories" name="num_categories" required onchange="showTicketCategories()">
                        <option value="">Select number of categories</option>
                        <option value="1">1 Category</option>
                        <option value="2">2 Categories</option>
                        <option value="3">3 Categories</option>
                        <option value="4">4 Categories</option>
                    </select>
                </div>

                <div id="ticket_categories_container" class="ticket-categories-container">
                    <!-- Category 1 -->
                    <details id="category_1" class="ticket-category" style="display: none;">
                        <summary>Ticket Category 1</summary>
                        <div class="category-row">
                            <div class="category-field">
                                <label for="ticket_type_1">Type *</label>
                                <select id="ticket_type_1" name="ticket_type_1">
                                    <option value="">Select type</option>
                                    <option value="vip">VIP</option>
                                    <option value="premium">Premium</option>
                                    <option value="regular">Regular</option>
                                    <option value="standard">Standard</option>
                                </select>
                            </div>
                            <div class="category-field">
                                <label for="ticket_amount_1">Amount *</label>
                                <input type="number" id="ticket_amount_1" name="ticket_amount_1" min="1" onchange="updateTicketCounter()">
                            </div>
                            <div class="category-field">
                                <label for="ticket_price_1">Price (€) *</label>
                                <input type="number" id="ticket_price_1" name="ticket_price_1" min="0.01" step="0.01">
                            </div>
                        </div>
                    </details>

                    <!-- Category 2 -->
                    <details id="category_2" class="ticket-category" style="display: none;">
                        <summary>Ticket Category 2</summary>
                        <div class="category-row">
                            <div class="category-field">
                                <label for="ticket_type_2">Type *</label>
                                <select id="ticket_type_2" name="ticket_type_2">
                                    <option value="">Select type</option>
                                    <option value="vip">VIP</option>
                                    <option value="premium">Premium</option>
                                    <option value="regular">Regular</option>
                                    <option value="standard">Standard</option>
                                </select>
                            </div>
                            <div class="category-field">
                                <label for="ticket_amount_2">Amount *</label>
                                <input type="number" id="ticket_amount_2" name="ticket_amount_2" min="1" onchange="updateTicketCounter()">
                            </div>
                            <div class="category-field">
                                <label for="ticket_price_2">Price (€) *</label>
                                <input type="number" id="ticket_price_2" name="ticket_price_2" min="0.01" step="0.01">
                            </div>
                        </div>
                    </details>

                    <!-- Category 3 -->
                    <details id="category_3" class="ticket-category" style="display: none;">
                        <summary>Ticket Category 3</summary>
                        <div class="category-row">
                            <div class="category-field">
                                <label for="ticket_type_3">Type *</label>
                                <select id="ticket_type_3" name="ticket_type_3">
                                    <option value="">Select type</option>
                                    <option value="vip">VIP</option>
                                    <option value="premium">Premium</option>
                                    <option value="regular">Regular</option>
                                    <option value="standard">Standard</option>
                                </select>
                            </div>
                            <div class="category-field">
                                <label for="ticket_amount_3">Amount *</label>
                                <input type="number" id="ticket_amount_3" name="ticket_amount_3" min="1" onchange="updateTicketCounter()">
                            </div>
                            <div class="category-field">
                                <label for="ticket_price_3">Price (€) *</label>
                                <input type="number" id="ticket_price_3" name="ticket_price_3" min="0.01" step="0.01">
                            </div>
                        </div>
                    </details>

                    <!-- Category 4 -->
                    <details id="category_4" class="ticket-category" style="display: none;">
                        <summary>Ticket Category 4</summary>
                        <div class="category-row">
                            <div class="category-field">
                                <label for="ticket_type_4">Type *</label>
                                <select id="ticket_type_4" name="ticket_type_4">
                                    <option value="">Select type</option>
                                    <option value="vip">VIP</option>
                                    <option value="premium">Premium</option>
                                    <option value="regular">Regular</option>
                                    <option value="standard">Standard</option>
                                </select>
                            </div>
                            <div class="category-field">
                                <label for="ticket_amount_4">Amount *</label>
                                <input type="number" id="ticket_amount_4" name="ticket_amount_4" min="1" onchange="updateTicketCounter()">
                            </div>
                            <div class="category-field">
                                <label for="ticket_price_4">Price (€) *</label>
                                <input type="number" id="ticket_price_4" name="ticket_price_4" min="0.01" step="0.01">
                            </div>
                        </div>
                    </details>

                    <!-- Ticket summary -->
                    <div id="ticket_summary" class="ticket-summary" style="display: none;">
                        <p><strong>Total tickets:</strong> <span id="total_display">0</span></p>
                        <p><strong>Allocated:</strong> <span id="allocated_display">0</span></p>
                        <p><strong>Remaining:</strong> <span id="remaining_display">0</span></p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Event Image *</label>
                    <div class="file-input-wrapper">
                        <label for="event_image" class="file-input-label">
                            Choose Image
                            <input type="file" id="event_image" name="event_image" accept="image/jpeg,image/png,image/webp" required onchange="previewImage(this)">
                        </label>
                    </div>
                    <p class="small-text">Max 20MB. Allowed: JPG, PNG, WebP</p>
                    <div id="file_name" class="file-name"></div>
                    <div id="image_preview" class="image-preview"></div>
                </div>

                <button type="submit">Create Event</button>
            </form>
        </main>
        <?php include_once '../includes/footer.php'; ?>
    </div>

    <script src="../javascript/Provider_Create_Event.js"></script>

</body>