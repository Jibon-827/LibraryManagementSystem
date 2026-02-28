<?php


include('stocks/header.php');
include('conn/editQuery.php');

?>
<div class="content">
    <h2 class="center">Book Details</h2>

	<?php
		$get_id = mysqli_real_escape_string($conn,$_GET['id']);
		$sql = "SELECT * FROM book WHERE id=$get_id ";
		$result = $conn->query($sql);
		while($row = $result->fetch_assoc()) {
		?>
		
    <form id="addCarForm" method="post">

		<label>Name:</label>
        <input name="book_name" value="<?php echo $row["book_name"]?>">

        <label>Author:</label>
        <input  name="author" value="<?php echo $row["author"]?>">

        <label >Details:</label>
        <input  name="details" value="<?php echo $row["details"]?>">

        <label>Published year:</label>
        <input  name="year" value="<?php echo $row["year"]?>">

		<label>Available books:</label>
        <input  name="availability" value="<?php echo $row["availability"]?>">

		<div>
            <button type="submit" name="submit">Edit details</button>
            <button type="submit" name="delete" class="del">Delete book</button>
        </div>
    </form>
    
</div>

<?php }
?>
<?php include('stocks/footer.php')?>