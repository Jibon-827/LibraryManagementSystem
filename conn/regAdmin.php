
<?php
include('conn/conn.php');

if($_SERVER["REQUEST_METHOD"] == "POST"){

if (isset($_POST['username'], $_POST['address'],$_POST['email'], $_POST['phone'],$_POST['password'] )){



$username = mysqli_real_escape_string($conn, $_POST['username']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$phone = mysqli_real_escape_string($conn,$_POST['phone']);
$password =$_POST['password'];
$password_hash=password_hash($password, PASSWORD_BCRYPT);

$check_sql = "SELECT * FROM admin WHERE username = ? OR email = ?";
$check_query = $conn->prepare($check_sql);
$check_query->bind_param("ss" , $username, $email);
$check_query->execute();
$check_result = $check_query-> get_result();

if($check_result->num_rows > 0) {

    echo "<script>alert('ID or Email already exists,');</script>";
}else{
        $sql = "INSERT INTO admin (username, address, email, phone, password) VALUES (?, ?, ?, ?, ?)";
        $query = $conn->prepare($sql);
        $query->bind_param("sssss", $username, $address, $email, $phone, $password_hash);
        $result = $query->execute();

        if ($result) {
            header("Location: admin_login.php");
            exit();
        } else {
            echo "Error executing sql query". $sql . "<br>" . $conn->error;
        }
        $query->close();
        $conn->close();
}
}
}
?>

