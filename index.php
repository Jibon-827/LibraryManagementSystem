<?php include('stocks/header.php');
	?>
	<div class="content">
		<section class="products">
			<h2>Gallery</h2>
			<span class="bb"></span>
<!--Description of top products-->
				<div class="product_desc">

				<?php 
				$sql = "SELECT * FROM book Order BY id DESC ";
				$result = $conn->query($sql);
				
				while($row = $result->fetch_assoc()) {
				?>
					<div class="s">
						<img src="images/<?php echo $row['image']?>" alt="">
						<p><strong>Name:</strong> <?php echo $row['book_name']?></p>
					<p><strong>Author:</strong> <?php echo $row['author']?></p>
						<p><strong>Availability:</strong> <?php echo $row['availability']?></p>
					</div>
					<?php }?>
					
				</div>
		</section>
	</div>

	
	<?php include('stocks/footer.php')?>