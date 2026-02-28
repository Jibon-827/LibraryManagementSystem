
<?php  

session_start();

include('conn/conn.php');


if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(isset($_POST['student_id']) && isset($_POST['password'])){

        $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
        $password = $_POST['password'];
    

    $sql = "SELECT * FROM user WHERE student_id = ?";
    $query = $conn->prepare($sql);
    $query->bind_param("s", $student_id);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows == 1) {
        
        $row = $result->fetch_assoc();
        $password_hash = $row['password'];

        // password_verify
        if (password_verify($password, $password_hash)) {

            $_SESSION["logged"] = $row['student_id'];
            $_SESSION['logSucc']="Login Successfull: ".$row['name'];

            header("Location: index.php");
            exit();
        } else {
            echo "<script> alert('Wrong password.'); </script>";
        }
    } else {
        echo "<script> alert('Invalid username.'); </script>";
        
    }
    
    }else {
        echo "<script>alert('Please enter both Student ID and Password.');</script>";
    } 
}
?>