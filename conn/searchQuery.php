
<?php  
include('conn/conn.php');

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $get_book = mysqli_real_escape_string($conn,$_POST['book_name']);
    $get_author = mysqli_real_escape_string($conn,$_POST['author']);
    $book_name = "%" . $get_book . "%" ;
    $author ="%" . $get_author . "%" ;
    $sql = "SELECT * FROM book WHERE book_name LIKE ? AND author LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $book_name, $author);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows>0) {
        // Redirect to bookDetails.php and pass book_name and author
        header("location: bookDetails.php?book_name=$book_name&author=$author");
        exit();
    }
    else{
        echo "<script> alert('Please check your details again'); </script>";
    } 
}
?>