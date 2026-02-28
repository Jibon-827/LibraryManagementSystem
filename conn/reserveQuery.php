
<?php  

session_start();


$reserved_by =isset( $_SESSION["logged"]) ? $_SESSION["logged"] : '';

$book_name = isset ($_GET["book_name"]) ? $_GET["book_name"] : '';


include('conn/conn.php');

if($_SERVER["REQUEST_METHOD"] == "POST"){

if(empty($reserved_by)){

    $_SESSION['error'] = "Login first";
    header("Location: login.php");
    exit;
}


    
    $reserved_for = isset ($_POST['book_name']) ? $_POST['book_name']: '';
    $status=0;

    //the query for availability from book table
    $sql_availability = "SELECT availability FROM book WHERE book_name = ?";
    $query_avail = $conn->prepare($sql_availability);
    $query_avail->bind_param("s", $reserved_for);
    $query_avail->execute();
    $query_avail->bind_result($availability);
    $query_avail->fetch();
    $query_avail->close();

if($availability > 0){
    //to insert into the reservation table
    $sql = "INSERT INTO reservation (reserved_by, reserved_for, status, quantity) VALUES (?, ?, ?, ?)";

    $query = $conn->prepare($sql);
    $query -> bind_param("ssii", $reserved_by, $reserved_for, $status, $availability);
    $result = $query ->execute();


        if ($result) {
            $_SESSION['ReserveSucc']="Reserved Successfully";
            header("Location: index.php");
        }else{
           
            echo "Error executing sql query". $sql . "<br>" . $conn->error;
        }

        $query->close();
    }else{
        echo"The book is not available for reservation";
    }
        $conn->close();
}

?>