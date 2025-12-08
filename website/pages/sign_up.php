<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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