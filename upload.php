<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "shield_u");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit_photo'])) {
    // Handle photo upload
    $file = $_FILES['file'];
    $fileName = $_FILES['file']['name'];
    $fileTmpName = $_FILES['file']['tmp_name'];
    $fileSize = $_FILES['file']['size'];
    $fileError = $_FILES['file']['error'];
    $fileType = $_FILES['file']['type'];

    $fileExt = explode('.', $fileName);
    $fileActualExt = strtolower(end($fileExt));

    $allowed = array('jpg', 'jpeg', 'png', 'pdf');
    if (in_array($fileActualExt, $allowed)) {
        if ($fileError === 0) {
            if ($fileSize < 5000000) { // 5 MB limit
                $fileNameNew = uniqid('', true) . "." . $fileActualExt;
                $fileDestination = 'uploads/' . $fileNameNew;

                if (!is_dir('uploads')) {
                    mkdir('uploads', 0777, true); // Create uploads directory if it doesn't exist
                }

                if (move_uploaded_file($fileTmpName, $fileDestination)) {
                    // Save photo path to the database
                    $stmt = $conn->prepare("INSERT INTO posts (type, content) VALUES (?, ?)");
                    $type = 'photo';
                    $stmt->bind_param("ss", $type, $fileDestination);

                    if ($stmt->execute()) {
                        header("Location: Posts.html?success=photo_uploaded");
                        exit();
                    } else {
                        echo "Error: " . $stmt->error;
                    }

                    $stmt->close();
                } else {
                    header("Location: Posts.html?error=move_failed");
                    exit();
                }
            } else {
                header("Location: Posts.html?error=file_too_big");
                exit();
            }
        } else {
            header("Location: Posts.html?error=upload_error");
            exit();
        }
    } else {
        header("Location: Posts.html?error=invalid_file_type");
        exit();
    }
}

if (isset($_POST['submit_text'])) {
    // Handle written text
    $text = $conn->real_escape_string($_POST['text']);

    // Save the text to the database
    $stmt = $conn->prepare("INSERT INTO posts (type, content) VALUES (?, ?)");
    $type = 'text';
    $stmt->bind_param("ss", $type, $text);

    if ($stmt->execute()) {
        header("Location: Posts.html?success=text_posted");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>