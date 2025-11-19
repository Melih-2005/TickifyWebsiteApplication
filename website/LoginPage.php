<!Doctype>
<html>
<head>
    <title>Tickify login</title>
    <link rel="stylesheet" href="/styles/LoginPage.css">
</head>
<body class="page">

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

<main class="box">
    <div class="upper-box">
        <h1>
            Login
        </h1>
    </div>
    <div class="lower-box">
        <section>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                E-mail: <input type="text" name="email">
                <span class="error">
                    * <?php echo $emailErr; ?>
                </span>
                <br>
                <br>
                Password: <input type="text" name="password">
                <span class="error">
                * <?php echo $passwordErr; ?>

                </span>
                <br>
                <br>
                <input type="submit">
            </form>

            <?php
            echo $email;
            echo "<br>";
            echo $password;
            echo "<br>";

            /*
            echo 'Client IP making the request(DSGVO konform, vertrau!): ' . $_SERVER['REMOTE_ADDR'];
            $url = 'http://ip-api.com/php/'. $_SERVER['REMOTE_ADDR'] . '?fields=continent,country,regionName,city,district,zip,lat,lon,query';
            $data = unserialize(file_get_contents($url));
            foreach ($data as $key => $value) {
                echo $key . ': ' . $value . '<br>';
            }
            */

            ?>
        </section>
        <section>
            <a href="registerPage.php">
                <u>
                    Sign Up instead?
                </u>
            </a>
        </section>
    </div>

</main>


</body>
</html>