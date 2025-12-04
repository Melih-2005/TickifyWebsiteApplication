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

        $stmt = $db_conn->prepare("SELECT user_id, email, user_password FROM user_account WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['user_password'])) {
            // Successful login
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['email'] = $email;
            $_SESSION['password'] = $password;
            $_SESSION['firstname'] = $user['first_name'];
            $_SESSION['lastname'] = $user['last_name'];

            // If password is anyhow old Bcrypt hashed, it gets converted to Argon2id on successful login.
            // Upgrade the hash if it's outdated:
            if (password_needs_rehash($user['user_password'], PASSWORD_ARGON2ID)) {
                $new_hash = password_hash($submitted_password, PASSWORD_ARGON2ID);
                $update_stmt = $db_conn->prepare("UPDATE user_account SET user_password = :new_hash WHERE user_id = :user_id");
                $update_stmt->execute([
                    'new_hash' => $new_hash,
                    'user_id' => $user['user_id']
                ]);
            }


            header("Location: /index.php");
            exit();
        } else {
            // Invalid credentials
            $credentialErr = "Invalid email or password";
        }
    }
}

function test_input($login_credentials)
{
    /*
     * $data = trim($login_credentials);
     * $data = stripslashes($login_credentials);
     * $data = htmlspecialchars($login_credentials);
     * return $login_credentials;
    */
    return htmlspecialchars($login_credentials);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>sign in</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="/styles/sign_in.css">
    <script src="/javascript/sign_in.js" defer></script>
</head>

<body class="login">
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
                            <input class="signin-input-field email-field" type="text" name="email" placeholder="example@email.com">
                            <span class="error">
                                * <?php echo $emailErr; ?>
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
                                * <?php echo $passwordErr; ?>
                            </span>
                        </div>
                        <span class="credential-error">
                            <?php echo "<p>$credentialErr</p>"; ?>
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
</body>

</html>