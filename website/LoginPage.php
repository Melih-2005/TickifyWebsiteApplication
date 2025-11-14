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

function test_input($data)
{
    /*
     * $data = trim($data);
     * $data = stripslashes($data);
     * $data = htmlspecialchars($data);
     * return $data;
    */
    return htmlspecialchars(stripslashes(trim($data)));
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