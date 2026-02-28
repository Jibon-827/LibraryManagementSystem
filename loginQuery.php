<?php  
// session_start(); // Remove this if session is already started in header.php
if (isset($_SESSION["logged"])) {
    header("location: index.php");
    exit;
}

include('conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['student_id']) && isset($_POST['password'])) {
        $username = mysqli_real_escape_string($conn, $_POST['student_id']);
        $password = $_POST['password']; // No need to escape password as it's hashed

        $sql = "SELECT * FROM user WHERE username = ?";
        $query = $conn->prepare($sql);
        $query->bind_param("s", $username);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $password_hash = $row['password'];

            // Verify password
            if (password_verify($password, $password_hash)) {
                $_SESSION["logged"] = $row['id'];
                $_SESSION['logSucc'] = "Login Successful";
                header("Location: addcar.php");
                exit();
            } else {
                echo "<script>alert('Wrong password.');</script>";
            }
        } else {
            echo "<script>alert('Invalid Student ID.');</script>";
        }
    } else {
        echo "<script>alert('Both Student ID and Password are required.');</script>";
    }
}
?>
