<?php
include('conn/conn.php');
session_start();
if(!isset($_SESSION["admin_log"])){
    header("Location: admin_login.php");
}
if (isset($_POST['submit'])) {
    $book_name = mysqli_real_escape_string($conn, $_POST['book_name']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $availability = mysqli_real_escape_string($conn, $_POST['availability']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);

    // Check if file was uploaded without errors
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_file = $_FILES['image'];

        $image_extension = strtolower(pathinfo($image_file['name'], PATHINFO_EXTENSION));
        
        // Generate a new unique file name (e.g., using timestamp or unique ID)
        $new_filename = time() . "." . $image_extension;
        
        // Define the target directory
        $target_dir = __DIR__ . "/images/";
        $target_file = $target_dir . $new_filename;

        // Ensure the 'images' directory exists and has write permissions
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);  // Create the directory if it doesn't exist
        }

            // Move the uploaded file to the target directory
            if (move_uploaded_file($image_file["tmp_name"], $target_file)) {
                
    $sql = "INSERT INTO book (book_name, details, image, year, availability, author) VALUES (?, ?, ?, ?, ?, ?)";
    $query = $conn->prepare($sql);

    // Bind parameters (sssiis = string, string, string, integer, integer, string)
    $query->bind_param("ssssis", $book_name, $details, $new_filename, $year, $availability, $author);
    $result = $query->execute();
            } else {
                echo "Sorry, there was an error moving your file.";
            }
        } 
     else {
        echo "Error: " . $_FILES['image']['error'];
    }
}
?>