<?php
if(isset($_POST["submit"])) {
    $target_dir = "uploads/";
    $allowed_types = array("jpg", "jpeg", "png", "gif");
    $max_file_size = 5 * 1024 * 1024; // 5 MB

    // Check if uploads directory exists, create it if not
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Loop through all uploaded files
    foreach($_FILES["file-upload"]["name"] as $key=>$name) {
        $target_file = $target_dir . basename($name);
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if file type is allowed
        if(!in_array($file_type, $allowed_types)) {
            echo "Sorry, only JPG, JPEG, PNG, and GIF files are allowed.";
            exit;
        }

        // Check if file size is within limits
        if($_FILES["file-upload"]["size"][$key] > $max_file_size) {
            echo "Sorry, your file is too large. Maximum file size is 5 MB.";
            exit;
        }

        // Move uploaded file to target directory
        if(move_uploaded_file($_FILES["file-upload"]["tmp_name"][$key], $target_file)) {
            echo "The file " . basename($name) . " has been uploaded successfully.";
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}
?>
