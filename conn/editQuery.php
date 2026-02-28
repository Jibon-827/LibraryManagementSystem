
<?php  
session_start();

include('conn/conn.php');
if (isset($_POST['submit'])) {
    $book_name = mysqli_real_escape_string($conn, $_POST['book_name']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $availability = mysqli_real_escape_string($conn, $_POST['availability']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $id=$_GET['id'];
                $sql = "UPDATE book SET book_name = ?, details=?,year=?, availability=?, author=?  WHERE id=?";
                $query = $conn->prepare($sql);

                $query->bind_param("sssisi", $book_name, $details, $year, $availability, $author,$id);

                $result = $query->execute();
                if($result){
                    header('Location: editBook.php');
                }
             else {
                echo "Sorry, there was an error moving your file.";
            }
}
else if (isset($_POST['delete'])) {

                $id=$_GET['id'];
                $sql = "DELETE FROM book WHERE id=?";
                $query = $conn->prepare($sql);

                $query->bind_param("i", $id);

                $result = $query->execute();
                if($result){
                    header('Location: editBook.php');
                }
             else {
                echo "Sorry, there was an error deleting.";
            }
}
?>