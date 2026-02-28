<?php 
session_start();
include('stocks/header.php');
include('conn/conn.php');
if(!isset($_SESSION["admin_log"])){
    header("Location: admin_login.php");
}
?>
<div class="content">
    <h2 class="center">Edit Book Details</h2>

    <form id="addCarForm" >
    <table>
  <tr>
    <th>Book Name</th>
    <th>Author</th>
    <th>Action</th>
  </tr>
  <?php
        $reserved_by=$_SESSION['admin_log'];
		$sql = "SELECT * FROM book ORDER BY id ";
		$result = $conn->query($sql);
		while($row = $result->fetch_assoc()) {
		?>
  <tr>
    <td><?php echo $row["book_name"]?></td>
    <td><?php echo $row["author"]?></td>
    <td><a class="edit" href="edit_book_details.php?id=<?php echo $row["id"]?>">Edit Book</a></td>
  </tr>
  <?php }
?>
</table>
    </form>
	
    
</div>
<?php include('stocks/footer.php')?>