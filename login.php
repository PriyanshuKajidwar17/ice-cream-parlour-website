<?php
session_start();
include('db.php');

// Redirect logged-in users to the home page only if they are not accessing the login page intentionally
if (isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    header("Location: index.php");
    exit;
}

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Use prepared statements for security
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Check password using password_verify
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id']; // Save user session
            header("Location: index.php");
            exit;
        } else {
            $error_message = "Invalid username or password!";
        }
    } else {
        $error_message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICYCO - LOGIN</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/style2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="mediaqueries.css">
</head>

<body>

    <!-- Preloader -->
    <div id="preloader">
        <img src="images/logo.png" alt="Preloader" class="preloader-icon">
        <p class="loading-text">Loading...</p>
    </div>

    <!-- scroll progress -->
    <div class="scroll-progress"></div>

    <a href="./index.php">
        <div id="logo">
            <img src="https://github.com/DharshiBalasubramaniyam/ice-cream-parlour-website/blob/master/images/logo.png?raw=true" width="15%">
        </div>
    </a>

    <h1 style="margin-bottom: 10px;">Login to IcyCo</h1>

    <form method="POST" action="">
        <?php if (isset($error_message)) : ?>
            <p style="color: red; margin-bottom: 10px;"><?= $error_message ?></p>
        <?php endif; ?>
        <div class="input-fields">
            <input type="email" name="email" class="input-field" placeholder="Email" required>
        </div>

        <div class="input-fields">
            <div class="password-container">
                <input type="password" name="password" class="input-field" id="password-input-field" placeholder="Password" required>
                <i style="margin-top: 5px;" class="fa-solid fa-eye-slash" id="toggle-password"></i>
            </div>
        </div>

        <div class="check-container">
            <div class="check-button">
                <input type="checkbox">
                <span>Remember me</span>
            </div>
            <div class="forget-button">
                <a href="#" style="color: var(--main-color);">Forgot your password?</a>
            </div>
        </div>

        <div class="signin-btn">
            <button type="submit">Sign in</button>
        </div>
    </form>

    <div id="line-container">
        <br>
        <span>Don't have an account?</span><a href="./signup.php" class="register-now-link">Create account</a>
    </div>

    <div class="sep-container">
        <div class="sep-line"></div>
        <div><p>or</p></div>
        <div class="sep-line"></div>
    </div>

    <div class="social-link-2">
        <a href=""><img src="images/social-icons/google.png" width="25px" height="25px"></a>
        <a href=""><img src="images/social-icons/Facebook.svg" width="25px" height="25px"></a>
        <a href=""><img src="images/social-icons/github.png" width="25px" height="25px"></a>
    </div>

    <script src="script/login.js"></script>
    <script src="./script/nav.js"></script>
    <script src="./script/topscrollindicator.js"></script>
</body>
</html>
