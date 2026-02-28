<?php include('conn/loginQuery.php');?>
<?php include('stocks/header.php')?>
<div class="content">
    <h2 class="center">Log in</h2>
	<form id="registrationForm" onsubmit="return validateLogin()" method="post">
            <label for="student_id">Student ID</label>
            <input type="text" id="student_id" name="student_id" >

            <label for="password">Password</label>
            <input type="password" id="password" name="password" >

            <button type="submit">Login</button>
        </form>
</div>


<?php include('stocks/footer.php')?>