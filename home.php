<?php
session_start();
include("php/config.php");

if (!isset($_SESSION['valid'])) {
    header('Location: Sign up.php');
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "shield_u");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user details
$id = $_SESSION['id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE Id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$query = $stmt->get_result();
while ($userResult = $query->fetch_assoc()) {
    $res_Uname = $userResult['Username'];
    $res_email = $userResult['Email'];
    $res_age = $userResult['Age'];
    $res_id = $userResult['Id'];
}
$stmt->close();

// Fetch posts
$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Sign up.css">
    <title>Home</title>
</head>
<body>
    <div class="nav">
        <div class="logo">
            <p>USER DETAILS</p>
        </div>

        <div class="right-links">
            <?php 
            echo "<a href='edit.php?Id=$res_id'>Change Profile</a>";
            ?>
            <a href="php/logout.php"><button class="btn">Log out</button></a>
        </div>
    </div>

    <main>
        <div class="main-box top">
            <div class="top">
                <div class="box">
                    <p><b> Welcome <br><?php echo $res_Uname ?></b>, </p>
                </div>
                <div class="box">
                    <p><b>Your email is <br><?php echo $res_email ?>.</b></p>
                </div>
            </div>
            <div class="bottom">
                <div class="box">
                    <p><b>Age  <br><?php echo $res_age ?> years old</b></p> 
                </div>
            </div>

            <!-- Create a New Post Button -->
            <div class="post-button-container" style="text-align: center; margin: 20px 0;">
                <a href="Posts.html">
                    <button class="btn-post">Create a New Post</button>
                </a>
            </div>
        </div>  

        <!-- Recent Posts Section -->
        <h1 style="text-align: center;">Recent Posts</h1>
        <div class="posts-container">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="box">
                        <?php if ($row['type'] == 'photo'): ?>
                            <img src="<?php echo $row['content']; ?>" alt="Uploaded Photo">
                        <?php else: ?>
                            <p><?php echo htmlspecialchars($row['content']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No posts available.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>

<?php $conn->close(); ?>