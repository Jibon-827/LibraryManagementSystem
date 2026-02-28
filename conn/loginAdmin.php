<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['username'], $_POST['password'])) {
        include('conn/conn.php');

        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = $_POST['password'];

        $sql = "SELECT * FROM admin WHERE username = ?";
        $query = $conn->prepare($sql);
        $query->bind_param("s", $username);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION["admin_log"] = $row['username'];

                // Redirect to stored page or default to admin dashboard
                if (isset($_SESSION['redirect_to'])) {
                    $redirect_to = $_SESSION['redirect_to'];
                    unset($_SESSION['redirect_to']); // Clean up session variable
                    header("Location: $redirect_to");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                echo "<script>alert('Incorrect password.');</script>";
            }
        } else {
            echo "<script>alert('Invalid username.');</script>";
        }

        $query->close();
        $conn->close();
    } else {
        echo "<script>alert('Please enter both username and password.');</script>";
    }
}
?>
