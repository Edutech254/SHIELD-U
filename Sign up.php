<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Sign up.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>Login</title>
</head>
<body>
<div class="container">
    <div class="box form-box">
        <?php
        include("php/config.php");
        if(isset($_POST['submit'])){
            $email = mysqli_real_escape_string($con, $_POST['email']);
            $password = mysqli_real_escape_string($con, $_POST['password']);
            
            $result = mysqli_query($con, "SELECT * FROM users WHERE Email = '$email' AND Password = '$password'") or die("An Error Occurred");
            $row = mysqli_fetch_assoc($result);

            if(is_array($row) && !empty($row)){
                $_SESSION['valid'] = $row['Email'];
                $_SESSION['username'] = $row['Username'];
                $_SESSION['Age'] = $row['Age'];
                $_SESSION['id'] = $row['Id'];
            }else{
                echo "<div class='message'>
                        <p>Wrong Email or password</p>
                    </div><br>";
        echo "<a href='Sign up.php'><button class='btn'>Go Back</button>";
        }
        if(isset($_SESSION['valid'])){
            header('Location: home.php');
            }
        }else{
        
        ?>

        <header>Login</header>
        <form action="" method="post">
            <div class="field input">
                <label for="email">email</label>
                <input type="text" name="email" id="email" required>
            </div>
            <div class="field input">
                <label for="password">password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="field">
                <input type="submit" name="submit" class="btn" value="Login" required>
            </div>
            <div class="links">
                Don't have an account? <a href="register.php">Sign Up</a> <br>Contact admin if forgot password <br> 
            </div>
        </form>
    </div>
    <?php } ?>
</div>
</body>
</html>