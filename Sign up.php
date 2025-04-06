<?php
session_start();
include("php/config.php");

if (isset($_POST['submit'])) {
    // Access form data only after the form is submitted
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $age = isset($_POST['age']) ? $_POST['age'] : '';
    $password = isset($_POST['password']) ? mysqli_real_escape_string($conn, $_POST['password']) : '';

    // Verifying the unique email
    $result = mysqli_query($conn, "SELECT Email FROM users WHERE Email = '$email'");
    if (mysqli_num_rows($result) != 0) {
        echo "<div class='message'>
                <p>Email already exists. Please use a different email.</p>
              </div><br>";
        echo "<a href='register.php'><button class='btn'>Go Back</button></a>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT); // Hash the password
        mysqli_query($conn, "INSERT INTO users (Username, Email, Age, Password) VALUES ('$username', '$email', '$age', '$hashedPassword')") or die("An Error Occurred");

        echo "<div class='message'>
                <p>Registration successful! You can now log in.</p>
              </div><br>";
        echo "<a href='Sign up.php'><button class='btn'>Go to Login</button></a>";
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
    <title>Register</title>
</head>
<body>
    <div class="container">
        <div class="box form-box">
            <header>Sign Up</header>
            <form action="Sign up.php" method="post">
                <div class="field input">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" autocomplete="off" required>
                </div>
                
                <div class="field input">
                    <label for="age">Age</label>
                    <input type="number" name="age" id="age" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" autocomplete="off" required>
                </div>

                <div class="field">
                    <input type="submit" name="submit" class="btn" value="Register" required>
                </div>

                <div class="links">
                    Already have an account? <a href="register.php">Sign In</a>
                </div>
            </form>
        </div>
    </div>  
</body>
</html>