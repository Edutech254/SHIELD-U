<?php
session_start();
include("php/config.php");

if (!isset($_SESSION['id'])) {
    header("Location: register.php");
    exit();
}

$id = $_SESSION['id'];

// Fetch user details
$result = mysqli_query($conn, "SELECT * FROM users WHERE Id = '$id'");
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $username = $row['Username'];
    $email = $row['Email'];
    $age = $row['Age'];
} else {
    echo "<div class='message'>
            <p>User not found.</p>
          </div><br>";
    exit();
}

// Handle form submission for updating user details
if (isset($_POST['update'])) {
    $new_username = mysqli_real_escape_string($conn, $_POST['username']);
    $new_email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_age = mysqli_real_escape_string($conn, $_POST['age']);

    $update_query = "UPDATE users SET Username = '$new_username', Email = '$new_email', Age = '$new_age' WHERE Id = '$id'";
    if (mysqli_query($conn, $update_query)) {
        echo "<div class='message'>
                <p>Profile updated successfully!</p>
              </div><br>";
        // Refresh the page to show updated values
        header("Refresh:2");
    } else {
        echo "<div class='message'>
                <p>Error updating profile: " . mysqli_error($conn) . "</p>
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
    <title>Edit Profile</title>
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
            <header>Edit Profile</header>
            <form action="edit.php" method="post">
                <div class="field input">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" value="<?php echo $username; ?>" required>
                </div>

                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?php echo $email; ?>" required>
                </div>

                <div class="field input">
                    <label for="age">Age</label>
                    <input type="number" name="age" id="age" value="<?php echo $age; ?>" required>
                </div>
                <div class="field">
                    <input type="submit" name="update" value="Update" class="btn">
                </div>
                <div class="hero-btn">
                    <a href="home.php">Go back </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>