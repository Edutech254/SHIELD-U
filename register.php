<?php
session_start();
include("php/config.php");

if (isset($_POST['submit'])) {
    // Access form data
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if the email exists in the database
    $result = mysqli_query($conn, "SELECT * FROM users WHERE Email = '$email'");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Verify the password
        if (password_verify($password, $row['Password'])) {
            // Set session variables
            $_SESSION['valid'] = true;
            $_SESSION['id'] = $row['Id'];
            $_SESSION['username'] = $row['Username'];

            // Redirect to home page
            header("Location: home.php");
            exit();
        } else {
            echo "<div class='message'>
                    <p>Invalid password. Please try again.</p>
                  </div><br>";
        }
    } else {
        echo "<div class='message'>
                <p>Email not found. Please register first.</p>
              </div><br>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Sign up.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>Log In</title>
</head>
<body>
    <div class="container">
        <div class="box form-box">
            <header>Log In</header>
            <form action="register.php" method="post">
                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" autocomplete="off" required>
                </div>

                <div class="field">
                    <a href="home.php"></a>
                    <input type="submit" name="submit" value="Log In" class="btn">
                </div>

                <div class="links">
                    Don't have an account? <a href="Sign up.php">Sign Up</a>
                </div>
            </form>
        </div>
    </div>  
</body>
</html>