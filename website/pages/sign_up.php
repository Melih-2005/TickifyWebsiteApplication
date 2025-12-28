<?php

function test_input($data)
{
    return trim($data);
}

function is_adult($dateStr)
{
    $dob = DateTime::createFromFormat('Y-m-d', $dateStr);
    if (!$dob) return false;
    $min = new DateTime('-18 years');
    return $dob <= $min;
}

// Initialize defaults to avoid undefined/null in htmlspecialchars
$firstName   = '';
$lastName    = '';
$sex         = '';
$dateOfBirth = '';
$emailRaw    = '';
$email       = '';
$phone       = '';
$companyName = '';
$password    = '';
$confirmPass = '';
$errors      = [];
$success     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Gather & normalize
    $firstName   = test_input($_POST['firstname'] ?? '');
    $lastName    = test_input($_POST['familyname'] ?? '');
    $sex         = strtolower(test_input($_POST['sex'] ?? ''));
    $dateOfBirth = test_input($_POST['dateOfBirth'] ?? '');
    $emailRaw    = test_input($_POST['email'] ?? '');
    $email       = strtolower($emailRaw);
    $phone       = test_input($_POST['phone-number'] ?? '');
    $companyName = test_input($_POST['company-name'] ?? '');
    $password    = $_POST['password'] ?? '';
    $confirmPass = $_POST['confirm-password'] ?? '';

    // Validate required
    if ($firstName === '') $errors['firstname'] = 'First name is required';
    if ($lastName === '')  $errors['familyname'] = 'Last name is required';
    if ($sex === '')       $errors['sex'] = 'Sex is required';
    if ($dateOfBirth === '') $errors['dateOfBirth'] = 'Date of birth is required';
    if ($email === '')     $errors['email'] = 'E-mail is required';
    if ($password === '')  $errors['password'] = 'Password is required';
    if ($confirmPass === '') $errors['confirm-password'] = 'Please confirm your password';

    // Field-specific checks
    if ($sex && !in_array($sex, ['male', 'female', 'other'], true)) {
        $errors['sex'] = 'Invalid value';
    }
    if ($dateOfBirth && !is_adult($dateOfBirth)) {
        $errors['dateOfBirth'] = 'You must be at least 18';
    }
    if ($email && !preg_match('/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/', $emailRaw)) {
        $errors['email'] = 'Invalid email format';
    }
    if ($email && $email !== $emailRaw) {
        // Enforce lowercase per DB constraint
        // not an error; we normalize silently
    }
    if ($phone !== '' && !preg_match('/^\+[0-9]{10,14}$/', $phone)) {
        $errors['phone-number'] = 'Use + and 10-14 digits (e.g., +491234567890)';
    }
    if ($password && $confirmPass && $password !== $confirmPass) {
        $errors['confirm-password'] = 'Passwords do not match';
    }
    if (!empty($companyName)) {
        $permissionId = 'provider'; // Provider account
        $accountStatus = 'pending'; // Needs admin approval
    } else {
        $permissionId = 'customer'; // Regular customer
        $accountStatus = 'active'; // Active immediately
    }

    if (!$errors) {
        // Hash password (DB has fallback bcrypt trigger, but prefer Argon2id here)
        $hashed = password_hash($password, PASSWORD_ARGON2ID);

        include_once '../includes/config.php';
        $db = connect_db();
        $stmt = $db->prepare("
            INSERT INTO user_account
              (email, first_name, last_name, sex, date_of_birth, phone_number, company_name, default_payment_method, permission_id, account_status, user_password)
            VALUES
              (:email, :first_name, :last_name, :sex, :dob, :phone, :company, :payment_method, :permission_id, :account_status, :pwd)
        ");

        try {
            $stmt->execute([
                'email'           => $email,
                'first_name'      => $firstName,
                'last_name'       => $lastName,
                'sex'             => $sex,
                'dob'             => $dateOfBirth,
                'phone'           => $phone !== '' ? $phone : null,
                'company'         => $companyName !== '' ? $companyName : null,
                'payment_method'  => null,
                'permission_id'   => $permissionId,
                'account_status'  => $accountStatus,
                'pwd'             => $hashed,
            ]);
            $success = 'Account created successfully.';
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'user_account_email_key')) {
                $errors['email'] = 'Email already registered';
            } else {
                $errors['general'] = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/Images/tickify logo squared.png">
    <title>Tickify - Sign Up</title>
    <link rel="stylesheet" href="/styles/sign_up.css">
    <script src="/javascript/sign_up.js" defer></script>
</head>

<body class="sign-up-body">
    <main class="sign-up-container">
        <section class="sign-up-left-panel">
            <div class="sign-up-left-panel-top">
                <h1>Welcome to Tickify!</h1>
                <p class="sign-up-left-panel-top-text">Your journey to efficient task management starts here.</p>
            </div>
            <div class="sign-up-left-panel-bottom">
                <img src="/Images/pexels-concert-1105666.jpg" alt="Tickify Logo" class="sign-up-logo">
            </div>
        </section>
        <section class="sign-up-right-panel">
            <div class="sign-up-right-panel-content">
                <div class="sign-up-right-panel-top">
                    <h1>Create Your Account</h1>
                    <p>Join thousands of users on Tickify</p>
                </div>
                <div class="sign-up-right-panel-bottom">
                    <form method="POST" action="">
                        <h3>Personal Information</h3>
                        <hr class="signup-divider">
                        <div class="sign-up-information-container">
                            <div class="personal-information-full-name">
                                <div class="sign-up-input-half sign-up-input"> <!-- space allows reference to both classes (sign-up-input & sign-up-input-half) -->
                                    <label for="First-Name">
                                        First name
                                        <?php if (!empty($errors['firstname'])) echo "<span class='error'>{$errors['firstname']}</span>"; ?>
                                    </label>
                                    <input type="text" id="First-Name" name="firstname" placeholder="Enter your first name" maxlength="128" autocomplete="given-name" value="<?php echo htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                                <div class="sign-up-input-half sign-up-input">
                                    <label for="Last-Name">
                                        Last name
                                        <?php if (!empty($errors['familyname'])) echo "<span class='error'>{$errors['familyname']}</span>"; ?>
                                    </label>
                                    <input type="text" id="Last-Name" name="familyname" placeholder="Enter your last name" maxlength="128" autocomplete="family-name" value="<?php echo htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                            <div class="sign-up-input">
                                <label for="sexselection">
                                    Sex
                                    <?php if (!empty($errors['sex'])) echo "<span class='error'>{$errors['sex']}</span>"; ?>
                                </label>
                                <select name="sex" id="sexselection" class="sign-up-sex-selection" aria-placeholder="Select your sex">
                                    <option value="" disabled selected> <!-- value isset & != "" -->
                                        Select your sex
                                    </option>
                                    <option value="male" <?= $sex === 'male' ? 'selected' : '' ?>>
                                        Male
                                    </option>
                                    <option value="female" <?= $sex === 'female' ? 'selected' : '' ?>>
                                        Female
                                    </option>
                                    <option value="other" <?= $sex === 'other' ? 'selected' : '' ?>>
                                        Other
                                    </option>
                                </select>
                            </div>
                            <div class="sign-up-input">
                                <label for="dateOfBirth">
                                    Date of Birth
                                    <?php if (!empty($errors['dateOfBirth'])) echo "<span class='error'>{$errors['dateOfBirth']}</span>"; ?>
                                </label>
                                <input type="date" id="dateOfBirth" name="dateOfBirth" class="sign-up-dateOfBirth" aria-placeholder="Select your date of birth" value="<?= htmlspecialchars($dateOfBirth) ?>">
                            </div>
                        </div>
                        <h3>Contact Information</h3>
                        <hr class="signup-divider">
                        <div class="sign-up-information-container">
                            <div class="sign-up-input">
                                <label for="company-name">
                                    Company Name (optional)
                                </label>
                                <input type="text" id="company-name" name="company-name" placeholder="Enter your company name" value="<?= htmlspecialchars($companyName) ?>">
                            </div>
                            <div class="sign-up-input">

                                <label for="email">
                                    E-mail
                                    <?php if (!empty($errors['email'])) echo "<span class='error'>{$errors['email']}</span>"; ?>
                                </label>
                                <input type="email" id="email" name="email" placeholder="example@email.com" value="<?= htmlspecialchars($email) ?>">
                            </div>
                            <div class="sign-up-input">
                                <label for="phone-number">
                                    Phone Number
                                    <?php if (!empty($errors['phone-number'])) echo "<span class='error'>{$errors['phone-number']}</span>"; ?>
                                </label>
                                <input type="tel" id="phone-number" name="phone-number" placeholder="+49 123 4567890" autocomplete="tel" value="<?= htmlspecialchars($phone) ?>">
                            </div>
                            <div class="sign-up-input">
                                <label for="address">
                                    Address
                                    <?php if (!empty($errors['address'])) echo "<span class='error'>{$errors['address']}</span>"; ?>
                                </label>
                                <input type="text" id="address" name="address" placeholder="Enter your address" autocomplete="street-address">
                            </div>
                        </div>

                        <h3>Billing Information</h3>
                        <hr class="signup-divider">
                        <div class="sign-up-information-container">
                            <div class="sign-up-input">
                                <label for="billing-address">
                                    Billing Address
                                    <?php if (!empty($errors['billing-address'])) echo "<span class='error'>{$errors['billing-address']}</span>"; ?>
                                </label>
                                <input type="text" id="billing-address" name="billing-address" placeholder="Enter your billing address" autocomplete="billing street-address">
                            </div>
                        </div>

                        <h3>Authentication</h3>
                        <hr class="signup-divider">
                        <div class="sign-up-information-container">
                            <div class="sign-up-input">
                                <label for="password">
                                    Password
                                    <?php if (!empty($errors['password'])) echo "<span class='error'>{$errors['password']}</span>"; ?>
                                </label>
                                <input type="password" id="password" name="password" placeholder="Create a strong password" maxlength="32" minlength="8" autocomplete="new-password">
                            </div>
                            <div class="sign-up-input">
                                <label for="confirm-password">
                                    Confirm Password
                                    <?php if (!empty($errors['confirm-password'])) echo "<span class='error'>{$errors['confirm-password']}</span>"; ?>
                                </label>
                                <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password" maxlength="32" minlength="8" autocomplete="new-password">
                            </div>
                        </div>
                        <input type="submit" value="Sign Up" class="sign-up-submit-button">
                    </form>
                    <div class="login-sign-in-link">
                        <a href="sign_in.php">
                            <p>
                                Sign in instead?
                            </p>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>
</body>

</html>