
<?php  
session_start();
if(!isset($_SESSION["admin_log"])){
    header("Location: admin_login.php");
}
include('conn/conn.php');
if (isset($_POST['submit'])) {
    $status=1; 
    $reserved_by=$_POST['reserved_by'];
    $reserved_for=$_POST['reserved_for'];

    $sql = "UPDATE reservation SET status = ? WHERE reserved_by = ? AND reserved_for=?";

    $sql1 = "UPDATE book SET availability = availability-1 WHERE book_name=?";

    
    $query = $conn->prepare($sql); 

    $query1 = $conn->prepare($sql1); 

    $query->bind_param("iss", $status, $reserved_by, $reserved_for);

    $query1->bind_param("s", $reserved_for);
    
    $result = $query->execute();
    $result1 = $query1->execute();

    if ($result) {
        header("Location: reservation.php");
    } else {
        echo "Error updating reservation status: " . $conn->error;
    }

    // Close the statement and connection
    $query->close();
    $conn->close();
}
else if (isset($_POST['decline'])) {
    $status=2; 
    $reserved_by=$_POST['reserved_by'];
    $reserved_for=$_POST['reserved_for'];

    $sql = "UPDATE reservation SET status = ? WHERE reserved_by = ? AND reserved_for=?";
    
    $query = $conn->prepare($sql); 

    $query->bind_param("iss", $status, $reserved_by, $reserved_for);

    $result = $query->execute();

    if ($result) {
        header("Location: reservation.php");
    } else {
        echo "Error updating reservation status: " . $conn->error;
    }

    // Close the statement and connection
    $query->close();
    $conn->close();
}
?>