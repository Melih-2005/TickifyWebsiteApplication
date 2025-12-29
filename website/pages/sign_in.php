<?php
session_start();

$emailErr = $passwordErr = "";
$credentialErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["email"])) {
        $emailErr = "E-mail is required";
    }
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    }
    if (!empty($_POST["email"]) && !empty($_POST["password"])) {
        $email = test_input($_POST["email"]);
        $password = test_input($_POST["password"]);

        include_once '../includes/config.php';
        $db_conn = connect_db();

        $stmt = $db_conn->prepare("SELECT user_id, email, user_password, sex, first_name, last_name, permission_id, account_status FROM user_account WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user === false) {
            // Query failed or user not found
            $credentialErr = "Invalid email or password";
        }

        if ($user && password_verify($password, $user['user_password'])) {
            //to prevent session fixation attacks
            //explanation: https://owasp.org/www-community/attacks/Session_fixation
            //explanation: attacker sets a session id for the user, user logs in, attacker uses the same session id to access the account
            session_regenerate_id(true);

            // Successful login
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['email'] = $email;
            $_SESSION['sex'] = $user['sex'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['permission_id'] = $user['permission_id'];
            $_SESSION['account_status'] = $user['account_status'];

            // Redirect based on user type and status
            // Providers: pending, active, rejected, suspended
            if ($user['permission_id'] === 'provider') {
                if ($user['account_status'] === 'active') {
                    //CHANGE THIS BEFORE I UPDATE DB online
                    header("Location: /pages/Provider_Home.php");
                    exit();
                } else if ($user['account_status'] === 'suspended') {
                    $credentialErr = "Your account has been suspended. Please contact support.";
                } else if ($user['account_status'] === 'pending') {
                    $credentialErr = "Your provider account is pending approval";
                } else if ($user['account_status'] === 'rejected') {
                    $credentialErr = "Your provider account has been rejected";
                }
            // Customers: active, suspended, deleted
            } else if ($user['permission_id'] === 'customer') {
                if ($user['account_status'] === 'active') {
                    header("Location: /index.php");
                    exit();
                } else if ($user['account_status'] === 'suspended') {
                    $credentialErr = "Your account has been suspended. Please contact support.";
                } else if ($user['account_status'] === 'deleted') {
                    $credentialErr = "This account has been deleted and can no longer be accessed";
                }
            // Admins: active, suspended, deleted
            } else if ($user['permission_id'] === 'admin') {
                if ($user['account_status'] === 'active') {
                    header("Location: /index.php");
                    exit();
                } else if ($user['account_status'] === 'suspended') {
                    $credentialErr = "Your account has been suspended. Please contact support.";
                } else if ($user['account_status'] === 'deleted') {
                    $credentialErr = "This account has been deleted and can no longer be accessed";
                }
            }
        } else {
            // Invalid credentials
            $credentialErr = "Invalid email or password";
        }
    }
}

function test_input($login_credentials)
{
    return trim($login_credentials);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>sign in</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/Images/tickify logo squared.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="/styles/sign_in.css">
    <link rel="stylesheet" href="/styles/footer.css">
    <script src="/javascript/sign_in.js" defer></script>
</head>

<body class="login">
    <?php include __DIR__ . '/../includes/General_header.php'; ?>
    <main class="login-card">
        <div class="login-left-panel">
            <div class="login-left-top-section">
                <div class="login-left-logo-image">
                    <img src="/Images/Tickify_Logo.png" alt="" draggable="false">
                </div>
                <div class="login-left-logo-text">
                    Event Booking Made Easy
                </div>
            </div>
            <div class="login-left-image">
                <img width="100%" height="100%"
                    src="https://www.radiogong.de/_default_upload_bucket/2682509/image-thumb__2682509__gallery-image/Party.e0b3a488.jpg"
                    alt="party with confetti on an organized event" draggable="false">
            </div>
        </div>

        <div class="login-right-panel">
            <section class="login-right-panel-top">
                <h1>
                    Sign into your account
                </h1>
            </section>
            <section class="login-right-panel-bottom">
                <div class="login-input-container">

                    <form class="login-right-panel-bottom" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <label for="email" class="login-input-label">
                            E-mail:
                        </label>
                        <div class="signin-input-field-container">
                            <input class="signin-input-field email-field" type="email" name="email" placeholder="example@email.com">
                            <span class="error">
                                * <?php echo htmlspecialchars($emailErr); ?>
                            </span>
                        </div>
                        <label for="password" class="login-input-label">
                            Password:
                        </label>
                        <div class="signin-input-field-container">
                            <input class="signin-input-field password-field" type="password" name="password" id="password-field" placeholder="Enter your password" maxlength="32" autocomplete="current-password">
                            <button class="toggle-password" type="button" id="toggle-password">
                                <img src="/Images/show.svg" alt="Show password" draggable="false">
                            </button>
                            <span class="error">
                                * <?php echo htmlspecialchars($passwordErr); ?>
                            </span>
                        </div>
                        <span class="credential-error">
                            <?php echo "<p>$credentialErr</p>"; ?>
                            <?php echo '<p>' . htmlspecialchars($credentialErr) . '</p>'; ?>
                            <input type="submit" value="Login" class="signin-submit-button">
                        </span>
                        <input type="submit" value="Login" class="signin-submit-button">
                    </form>
                    <div class="login-sign-up-link">
                        <a href="sign_up.php">
                            <p>
                                Sign Up instead?
                            </p>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>