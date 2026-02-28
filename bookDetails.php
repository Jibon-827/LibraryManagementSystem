<?php 

include('stocks/header.php');
include('conn/reserveQuery.php');

?>
<div class="content">
    <h2 class="center">Book Details</h2>

	<?php

    if(isset($_GET['book_name']) && isset ($_GET['author'])){

        
//sanitizing input values
		$get_book_name = trim($_GET['book_name']);
		$get_author = trim($_GET['author']);

//to debug
        //echo "Book Name: " . $get_book_name . "<br>";
        //echo "Author: " . $get_author. "<br>";
		
//preapre query with placeholders
        $sql = "SELECT * FROM book WHERE TRIM(book_name) LIKE ? AND TRIM(author) LIKE ? ";
		$stmt = $conn->prepare($sql);

        //wild cards for LIKE
        $like_book_name = "%" . $get_book_name ."%";
        $like_author = "%" .$get_author ."%";



        //bind param
        $stmt->bind_param("ss", $like_book_name, $like_author);

        //to execute query
        $stmt->execute();
        $result = $stmt->get_result();
		
	
        //check if there are any results
        if ($result->num_rows> 0){
           echo "<br>";
            while($row = $result->fetch_assoc()) {
	         echo "<br>";
            ?>
            <div class=book-details-wrapper>
    <form id="addCarForm" method="post">
	
    <div style ="margin-bottom: 10px; ">	
        <label for="book_name" style="font-weight: bold;"> Name:</label>
        <input type= "text" id= "book_name" readonly name="book_name" value="<?php echo $row["book_name"]; ?>">
            </div>

        <div style ="margin-bottom: 10px; ">   
       
        <label for="author" style="font-weight: bold;"> Author:</label>
        <input type= "text" id= "author" readonly name="author" value="<?php echo $row["author"]; ?>">
            </div>

    <div style ="margin-bottom: 10px; ">   
        
        <label for="details" style="font-weight: bold;"> Details:</label>
        <input type= "text" id= "details" readonly name="details" value="<?php echo $row["details"]; ?>">
        </div>

     <div style ="margin-bottom: 10px; ">  

     <label for="year" style="font-weight: bold;"> Published year:</label>
        <input type= "text" id= "year" readonly name="year" value="<?php echo $row["year"]; ?>">
        </div>


        <div style ="margin-bottom: 10px; ">
		
        <label for="availability" style="font-weight: bold;"> availability:</label>
        <input type= "text" id= "availability" readonly name="availability" value="<?php echo $row["availability"]; ?>">

        </div>
        <div class="book-cover-container">
    <div class="book-cover">

        <img src= "<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="Book Cover" width="150">

  </div>
     </div>

		<button type="submit" name="submit">Request to reserve</button>
    </form>

            </div>

  
            
<?php }

}else{
    echo"No book details found.";
}

//close prepared statement

$stmt->close();
}else{

    echo"Book name or author not provided";
}
    
?>
</div>
<?php include('stocks/footer.php')?>