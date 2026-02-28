<?php include('addBookQuery.php');


if(!isset($_SESSION["admin_log"] )){
    header("location: admin_login.php");
    exit;
}

include('stocks/header.php');
?>

<!--add car form-->
<div class="content">
    <h2 class="center">Add Book</h2>
    <form id="addCarForm" onsubmit="return validateForm()" method="post" enctype="multipart/form-data">
        <label for="book_name">Name:</label>
        <input type="text" id="book_name" name="book_name" >

        <label for="details">Details:</label>
        <input type="text" id="details" name="details" >

        <label for="year">Year:</label>
        <input type="number" id="year" name="year" min="1800" max="2099" >

        <label for="images">Image:</label>
        <input type="file" name="image" accept="image/*" />

        <label for="availability">Availability:</label>
        <input type="text" id="availability" name="availability">

        <label for="author">Author:</label>
        <input type="text" id="author" name="author">

        <button type="submit" name="submit" >Add Book</button>
    </form>
    
</div>
<?php
include('stocks/footer.php');
?>