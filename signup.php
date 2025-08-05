<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = htmlspecialchars(trim($_POST['fname']));
    $lname = htmlspecialchars(trim($_POST['lname']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit();
    }

    if (strlen($password) < 6) {
        echo "Password must be at least 6 characters.";
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (fname, lname, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fname, $lname, $email, $hashedPassword);

    if ($stmt->execute()) {
        echo "Signup successful!";
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICYCO - SIGN-UP</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/style2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>

    <div id="preloader">
        <img src="images/logo.png" alt="Preloader" class="preloader-icon">
        <p class="loading-text">Loading...</p>
    </div>

    <!-- scroll progress -->
    <div class="scroll-progress"></div>

    <a href="./index.php">
        <div id="logo">
            <img src="https://github.com/DharshiBalasubramaniyam/ice-cream-parlour-website/blob/master/images/logo.png?raw=true"
                width="15%">
        </div>
    </a>

    <h1 style="text-align: center; margin-bottom: 20px;">Sign up to IcyCo</h1>

    <form action="signup.php" method="POST">
        <div id="name-fields">
            <div id="first-name-field">
                <input type="text" name="fname" class="input-field" required pattern="^[a-zA-Z\s]{3,50}$"
                    title="First name must be 3-50 characters long and contain only letters and spaces."
                    placeholder="First name">
            </div>
            <div id="last-name-field">
                <input type="text" name="lname" class="input-field" required pattern="^[a-zA-Z\s]{3,50}$"
                    title="Last name must be 3-50 characters long and contain only letters and spaces."
                    placeholder="Last name">
            </div>
        </div>

        <div class="input-fields">
            <input type="email" name="email" class="input-field" placeholder="Email" required>
        </div>

        <div class="input-fields">
            <div class="password-container">
                <input type="password" name="password" class="input-field" id="password-input-field"
                    placeholder="Password" required>
                <i style="margin-top: 5px;" class="fa-solid fa-eye-slash" id="toggle-password"></i>
            </div>
            <!-- Password strength meter -->
            <div id="password-strength-meter">
                <div id="strength-bar"></div>
                <p id="password-strength-text"></p>
            </div>
        </div>
        <div class="signin-btn">
            <button type="submit">Continue</button>
        </div>
    </form>

    <div class="terms">
        <br>
        By clicking Continue or registering through a third party you accept the Icyco
        <a href="#">Terms of Use and acknowledge the Privacy Statement and Cookie Policy</a>
    </div>
    <div id="line-container">
        <span>Already have an account?</span><a href="./login.php" class="register-now-link">Login</a>
        <div class="sep-container" style="margin-top: 5px;">
            <div class="sep-line"></div>
            <div>
                <p>or</p>
            </div>
            <div class="sep-line"></div>
        </div>
    </div>

    <div class="social-link-2">
        <a href="https://accounts.google.com/signin" target="_blank"><img src="images/social-icons/google.png"
                width="25px" height="25px"></a>
        <a href="https://www.facebook.com/login" target="_blank"><img src="images/social-icons/Facebook.svg" width="25px"
                height="25px"></a>
        <a href="https://github.com/login" target="_blank"><img src="images/social-icons/github.png" width="25px"
                height="25px"></a>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/zxcvbn/4.4.2/zxcvbn.js"></script>
    <script src="script/login.js"></script>
    <script src="./script/nav.js"></script>
    <script src="./script/topscrollindicator.js"></script>

</body>

</html>
