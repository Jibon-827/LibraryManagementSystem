
<?php


include('conn/conn.php');

if($_SERVER['REQUEST_METHOD'] == "POST") {

if(isset($_POST['name'], $_POST['address'], $_POST['email'], $_POST['phone'], $_POST['student_id'], $_POST['password'] )){

$name = mysqli_real_escape_string($conn, $_POST['name']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$phone = mysqli_real_escape_string($conn,$_POST['phone']);
$student_id = mysqli_real_escape_string($conn,$_POST['student_id']);
$password =$_POST['password'];
$password_hash=password_hash($password, PASSWORD_BCRYPT);

$check_sql = "SELECT  * FROM user WHERE student_id = ? OR email = ?";
$check_query = $conn->prepare($check_sql);
$check_query->bind_param("ss" , $student_id, $email);
$check_query->execute();
$check_result = $check_query-> get_result();

if($check_result->num_rows > 0) {

    echo "<script>alert('Student ID or Email already exists,');</script>";
}else{


        $sql = "INSERT INTO user (name, address, email, phone, student_id, password) VALUES (?, ?, ?, ?, ?, ?)";
        $query = $conn->prepare($sql);
        $query->bind_param("ssssss", $name, $address, $email, $phone, $student_id, $password_hash);
        $result = $query->execute();

        if ($result) {
            $_SESSION['RegSucc']="Registered Successfully";
            header("Location: login.php");
            exit();
        } else {
            echo "Error executing sql query". $sql . "<br>" . $conn->error;
        }
        $query->close();
    }
        $check_query->close();
        $conn->close();
}else{

    echo"<script>alert('Please fill all required fields.');</script>";
}
}
?>

