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

        <?php 
         include("php/config.php");
        if(isset($_POST['submit'])){
            $username = $_POST['username'];
            $email = $_POST['email'];
            $age = $_POST['age'];
            $password = $_POST['password'];

            //verifying the unique email

            $verify_query = mysqli_query($con, "SELECT Email FROM users WHERE Email = '$email'");
            if(mysqli_num_rows($verify_query) != 0){
                echo "<div class='message'>
                        <p>Email already exists</p>
                    </div><br>";
        echo "<a href='javascript:self.history.back()'><button class='btn'>Go Back</button>";
        }
        else{
            mysqli_query($con,"INSERT INTO users (Username, Email, Age, Password) VALUES ('$username', '$email', '$age', '$password')")or die("An Error Occurred");

            echo "<div class='message'>
                        <p>Your Registration was successful</p>
                    </div><br>";
        echo "<a href='Sign up.php'><button class='btn'>Login Now</button>";
        }
        }else{

        
        ?>
            <header>Sign Up</header>
            <form action="register.php" method="post">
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
                    Already have an account? <a href="Sign up.php">Sign In</a>
                </div>
            </form>
        </div>
        <?php } ?>
    </div>  
</body>
</html>