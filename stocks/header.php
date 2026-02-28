<?php
	
	include('conn/conn.php');
	?>
<!doctype html>
<html>
<head>
	<meta charset = "UTF-8">
	<title>CIHE LMS</title>

	<link rel="icon" href="images/cihe.png" type="image/png">
	<link rel="stylesheet" href="styles/style.css">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script src="https://kit.fontawesome.com/ca6fc60e55.js" crossorigin="anonymous"></script>
	
</head>
<body >
	<!--Nav bar coding-->
	<nav class="navbar">
		<!--here comes our company logo-->
		<ul class="logo">
			<li><img src="images/cihe.png"   alt="cihe logo"></li>
			<li>CIHE Library</li>
		</ul>
		<!--all navigation menus-->
		<ul class="menu" id="menu">
			<li><a href="index.php">Home</a></li>
			<li class="dropdown">
				<a href="#" class="dropbtn">Student</a>
				<div class="dropdown-content">
					<a href="login.php">Login</a>
					<a href="registration.php">Registration</a>
					<a href="reserve_status.php">Reservation Status</a>
				</div>
			  </li>
			<li><a href="search.php">Search</a></li>
			<li class="dropdown">
				<a href="#" class="dropbtn">Admin</a>
				<div class="dropdown-content">
					<a href="admin_reg.php">Registration</a>
					<a href="admin_login.php">Login</a>
					<a href="reservation.php">Reservation</a>
					<a href="addBook.php">Add Book</a>
					<a href="editBook.php">Edit Book Details</a>
					<a href="book_issued.php">Book Issued</a>
				</div>
			  </li>
			<?php 
			
			if(isset($_SESSION["logged"]) ){
				echo "<li><a href='logout.php'>Logout: ".$_SESSION["logged"]."</i></a></li>";
			}elseif(isset($_SESSION["admin_log"])){
				echo "<li><a href='logout.php'>Logout: ".$_SESSION["admin_log"]."</i></a></li>";
			}
			
			?>
		</ul>
	</nav>
	<div class="fixed">
        <i class="fa-solid fa-bars " id="fixed"></i>
    </div>

	<?php
	
	if(isset($_SESSION['RegSucc'])){ ?>
			<div class="alert alert-warning alert-dismissible" id="alert">
			<?php echo $_SESSION['RegSucc']?>
			<button type="button" class="close" id="close"><span aria-hidden="true">&times;</span></button>
			</div>
		<?php unset($_SESSION['RegSucc']);
	}

	elseif(isset($_SESSION['logSucc'])){?>
		<div class="alert alert-warning alert-dismissible " id="alert">
			<?php echo $_SESSION['logSucc'] ?>
			<button type="button" class="close" id="close">
				<span aria-hidden="true">&times;</span>
			</button>
			</div>
		<?php unset($_SESSION['logSucc']);
	}
	elseif(isset($_SESSION['error'])){?>
		<div class="alert alert-warning alert-dismissible " id="alert">
			<?php echo $_SESSION['error'] ?>
			<button type="button" class="close" id="close">
				<span aria-hidden="true">&times;</span>
			</button>
			</div>
		<?php unset($_SESSION['error']);
	}
	elseif(isset($_SESSION['ReserveSucc'])){?>
		<div class="alert alert-warning alert-dismissible " id="alert">
			<?php echo $_SESSION['ReserveSucc'] ?>
			<button type="button" class="close" id="close">
				<span aria-hidden="true">&times;</span>
			</button>
			</div>
		<?php unset($_SESSION['ReserveSucc']);
	}

	
	?>