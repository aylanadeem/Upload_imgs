<?php
require_once "database.php";

if (isset($_POST["submit"])) {
    $name = $_POST["name"];
    $img_name = $_FILES["image"]["name"];
    $img_ext = pathinfo($img_name, PATHINFO_EXTENSION); 
    $allowed_types = array("jpg", "jpeg", "png", "gif");
    $temp_name = $_FILES["image"]["tmp_name"]; 
    $target_path = "uploads/" . $img_name;

    if (in_array($img_ext, $allowed_types)) {
        if (move_uploaded_file($temp_name, $target_path)) {
            $sql = "INSERT INTO user_data (name, image) VALUES ('$name', '$img_name')";
            if (mysqli_query($conn, $sql)) {
                header("location:show.php");
                exit();
                
            } else {
                echo "Database insert error: " . mysqli_error($conn);
            }
        } else {
            echo "Error uploading file!";
        }
    } else {
        echo "Invalid file type!";
    }
}
?>
