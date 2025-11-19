<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>sign in</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="styles/sign_in.css">
    <script src="javascript/sign_in.js" defer></script>
</head>

<?php
$emailErr = $passwordErr = "";
$email = $password = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["email"])) {
        $emailErr = "E-mail is required";
    } else {
        $email = test_input($email);
    }
    if (empty($_POST["password"])) {
        $passwordErr = "password is required";
    } else {
        $password = test_input($password);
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
    return htmlspecialchars(stripslashes(trim($login_credentials)));
}
?>

<body class="login">
    <main class="login-card">
        <div class="login-left-panel">
            <section class="login-left-panel-top">
                <div class="login-left-top-section">
                    <div class="login-left-logo-image">
                        <svg fill="#ffffffff" width="50%" height="100%" version="1.1" id="Capa_1" viewBox="0 0 403.571 403.571" xml:space="preserve" sodipodi:docname="show-tickets-svgrepo-com.svg" inkscape:version="1.4.2 (ebf0e940, 2025-05-08)" xmlns:inkscape="http://www.inkscape.org/namespaces/inkscape" xmlns:sodipodi="http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd" xmlns="http://www.w3.org/2000/svg" xmlns:svg="http://www.w3.org/2000/svg">
                            <g
                                id="g8"
                                transform="matrix(1.2483276,0,0,1.2483276,0,-19.102602)">
                                <g
                                    id="Layer_5_45_">
                                    <g
                                        id="g7"
                                        transform="matrix(1,-0.08561469,0,1,0,13.823819)">
                                        <g
                                            id="g6"
                                            transform="matrix(0.94208418,0.00611807,0,0.87062361,9.3514067,20.221071)">
                                            <g
                                                id="g5">
                                                <path
                                                    d="m 320.701,89.183 c 1.227,-1.301 2.23,-3.831 2.23,-5.62 v -3.386 c 0,-1.79 -1.462,-3.252 -3.252,-3.252 H 3.252 C 1.463,76.925 0,78.388 0,80.177 v 3.386 c 0,1.789 1.002,4.319 2.229,5.62 0,0 9.557,10.152 9.557,20.066 0,9.914 -9.557,20.065 -9.557,20.065 C 1.002,130.617 0,133.147 0,134.935 v 4.122 c 0,1.79 1.002,4.318 2.229,5.622 0,0 9.557,10.152 9.557,20.065 0,9.914 -9.557,20.066 -9.557,20.066 C 1.002,186.112 0,188.642 0,190.431 v 4.123 c 0,1.788 1.002,4.318 2.229,5.621 0,0 9.557,10.152 9.557,20.066 0,9.913 -9.557,20.065 -9.557,20.065 C 1.002,241.608 0,244.138 0,245.927 v 1.759 c 0,1.789 1.463,3.253 3.252,3.253 h 316.427 c 1.79,0 3.252,-1.464 3.252,-3.253 v -1.759 c 0,-1.79 -1.003,-4.319 -2.23,-5.621 0,0 -9.557,-10.152 -9.557,-20.065 0,-9.914 9.557,-20.066 9.557,-20.066 1.227,-1.303 2.23,-3.833 2.23,-5.621 v -4.123 c 0,-1.789 -1.003,-4.318 -2.23,-5.621 0,0 -9.557,-10.152 -9.557,-20.066 0,-9.914 9.557,-20.065 9.557,-20.065 1.227,-1.303 2.23,-3.832 2.23,-5.622 v -4.122 c 0,-1.789 -1.003,-4.318 -2.23,-5.621 0,0 -9.557,-10.151 -9.557,-20.065 0,-9.914 9.557,-20.066 9.557,-20.066 z m -29.492,140.614 c 0,1.789 -1.463,3.252 -3.252,3.252 H 34.974 c -1.79,0 -3.253,-1.463 -3.253,-3.252 V 98.066 c 0,-1.789 1.464,-3.252 3.253,-3.252 h 252.982 c 1.79,0 3.252,1.463 3.252,3.252 z"
                                                    id="path1"
                                                    sodipodi:nodetypes="csssssscscsscscsscscsssssscscsscscsscsccsssssscc" />
                                                <path
                                                    d="m 263.448,118.397 c 0,1.789 -1.464,3.252 -3.253,3.252 H 62.736 c -1.789,0 -3.252,-1.463 -3.252,-3.252 v -3.152 c 0,-1.789 1.463,-3.253 3.252,-3.253 h 197.459 c 1.789,0 3.253,1.464 3.253,3.253 z"
                                                    id="path2"
                                                    sodipodi:nodetypes="sssssssss" />
                                                <path
                                                    d="m 263.448,212.619 c 0,1.789 -1.464,3.252 -3.253,3.252 H 62.736 c -1.789,0 -3.252,-1.463 -3.252,-3.252 v -3.152 c 0,-1.789 1.463,-3.252 3.252,-3.252 h 197.459 c 1.789,0 3.253,1.463 3.253,3.252 z"
                                                    id="path3"
                                                    sodipodi:nodetypes="sssssssss" />


                                            </g>

                                        </g>

                                    </g>
                                </g>
                            </g>
                        </svg>
                    </div>
                    <div class="login-left-logo-text">
                        <h2>
                            Tickify
                        </h2>
                        Event Booking Made Easy
                    </div>
                </div>
                <div class="login-left-image">
                    <img width="100%" height="100%"
                        src="https://www.radiogong.de/_default_upload_bucket/2682509/image-thumb__2682509__gallery-image/Party.e0b3a488.jpg"
                        alt="party with confettion on an organized event">
                </div>
                <div class="login-left-bullet-points">
                    <dl>
                        <dt>
                            Discover Events
                        </dt>
                        <dd>
                            - Explore a wide range of events happening around you.
                        </dd>
                        <dt>
                            Easy Booking
                        </dt>
                        <dd>
                            - Secure your tickets with just a few clicks.
                        </dd>
                        <dt>
                            Personalized Recommendations
                        </dt>
                        <dd>
                            - Get suggestions based on your interests.
                        </dd>
                    </dl>
                </div>
            </section>
            <section class="login-left-stats">

            </section>
        </div>

        <div class="login-right-panel">
            <section class="login-right-panel-top">
                <h1>
                    Sign into your account
                </h1>
            </section>
            <section class="login-right-panel-bottom">

                <form class="login-right-panel-bottom" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="login-input-container">
                        <label for="email" class="login-input-label">
                            E-mail:
                        </label>
                        <br>

                        <input class="signin-input-field" type="text" name="email">
                        <span class="error">
                            * <?php echo $emailErr; ?>
                        </span>

                        <br>
                        <br>

                        <label for="password" class="login-input-label">
                            Password:
                        </label>
                        <br>

                        <input class="signin-input-field" type="text" name="password">
                        <span class="error">
                            * <?php echo $passwordErr; ?>
                        </span>
                        <br>
                        <br>
                        <input type="submit" value="Login" class="signin-submit-button">
                    </div>
                </form>
                <?php
                echo $email;
                echo "<br>";
                echo $password;
                echo "<br>";

                ?>
                <div class="login-sign-up-link">
                    <a href="registerPage.php">
                        <p>
                            Sign Up instead?
                        </p>
                    </a>
                </div>
            </section>
        </div>
    </main>
</body>

</html>