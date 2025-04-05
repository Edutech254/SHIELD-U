<?php
session_start();
include("php/config.php");

// Check if the user is logged in
if (!isset($_SESSION['id'])) {
    header('Location: Sign up.php');
    exit;
}

// Fetch user details if needed
$id = $_SESSION['id'];
$query = mysqli_query($con, "SELECT * FROM users WHERE Id = $id") or die("An Error Occurred");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Sign up.css">
    <title>Change Profile</title>
</head>
<body>
    <div class="nav">
        <div class="logo">
            <p><a href="home.php">USER DETAILS</a></p>
        </div>
    
        <div class="right-links">
            <a href="#">Change Profile</a>  
            <a href="php/logout.php"><button class="btn">Log out</button></a>
        </div>
    </div>

    <div class="container">
        <div class="box form-box">

        <?php  
        if(isset($_POST['submit'])){
            $username = $_POST['username'];
            $email = $_POST['email'];
            $age = $_POST['age'];

            $id = $_SESSION['id'];
            $edit_query = mysqli_query($con, "UPDATE users SET Username = '$username', Email = '$email', Age = '$age' WHERE Id = $id") or die("An Error Occurred");
           
            if($edit_query){
                echo "<div class='message'>
                        <p>Your Profile was updated successfully</p>
                    </div><br>";
                echo "<a href='home.php'><button class='btn'>Go Back</button>";
            }
        } else {
            $id = $_SESSION['id'];
            $query = mysqli_query($con, "SELECT * FROM users WHERE Id = $id") or die("An Error Occurred");

            while ($result = mysqli_fetch_assoc($query)) {
                $res_Uname = $result['Username'];
                $res_email = $result['Email'];
                $res_age = $result['Age'];
                $res_id = $result['Id'];
            }
        ?>

            <header>Change Profile</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" value="<?php echo $res_Uname; ?>" autocomplete="off" required>
                </div>
                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?php echo $res_email; ?>" autocomplete="off" required>
                </div>
                <div class="field input">
                    <label for="age">Age</label>
                    <input type="number" name="age" id="age" value="<?php echo $res_age; ?>" autocomplete="off" required>
                </div>
                <div class="field">
                    <input type="submit" name="submit" class="btn" value="Update">
                </div>
            </form>
        </div>
        <?php } ?>
    </div>
</body>
</html>