<?php include('conn/searchQuery.php')?>
<?php include('stocks/header.php')?>

<div class="content">
    <h2 class="center">Search Books</h2>
        <form id="registrationForm" method="post" onsubmit="return validateSearch()">
            <label for="book_name">Book name</label>
            <input type="text" id="book_name" name="book_name">

            <label for="author">Author</label>
            <input type="text" id="author" name="author" >

            <button type="submit" name="submit" >Search</button>
        </form>
</div>


<?php include('stocks/footer.php')?>