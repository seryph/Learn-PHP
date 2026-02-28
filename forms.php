<?php


// basic form
if (isset($_GET['name'])) {
    $name = $_GET['name'];
    echo "Hello, " . htmlentities($name) . "!";
}




// file upload form
$moved = false;
$message = '';
$error = '';
$upload_path = 'uploads/';
$max_size = 52428800; // 50 MB
$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

function sanitize_filename($filename) {
    return preg_replace("/[^a-zA-Z0-9\.\-_]/", "_", $filename);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    $file_type = mime_content_type($file['tmp_name']);
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['error'] === UPLOAD_ERR_OK) {
        if (in_array($file_type, $allowed_types) && in_array($file_extension, $allowed_extensions)) {
            if ($file['size'] <= $max_size) {
                $filename = sanitize_filename($file['name']);
                $destination = $upload_path . $filename;

                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    $moved = true;
                    $message = "File uploaded successfully: " . htmlentities($filename);
                } else {
                    $error = "Failed to move uploaded file.";
                }
            } else {
                $error = "File size exceeds the maximum limit of 50 MB.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, and GIF are allowed.";
        }
    } else {
        $error = "File upload error: " . $file['error'];
    }
}






?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forms</title>
</head>
<body>

    

    <form action="forms.php" method="get">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name"><br><br>

        <input type="submit" value="Submit">
    </form>


<br>
<br>
<br>



<form action="forms.php" method="post" enctype="multipart/form-data">
    Select an image to upload:
    <input type="file" name="image" id="image">
    <input type="submit" value="Upload" name="submit">
  </form>


    <?php
    if ($moved) {
        echo "<p style='color: green;'>$message</p>";
    } elseif ($error) {
        echo "<p style='color: red;'>$error</p>";
    }
    ?>


    
</body>
</html>