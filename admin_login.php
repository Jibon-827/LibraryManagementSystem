<?php include('conn/loginAdmin.php');?>
<?php include('stocks/header.php')?>
<div class="content">
    <h2 class="center">Admin-Log in</h2>
	<form id="registrationForm" onsubmit="return validateLogin()" method="post">
            <label for="username">User name</label>
            <input type="text" id="username" name="username" >

            <label for="password">Password</label>
            <input type="password" id="password" name="password" >

            <!--hidden feild-->
            <!---input type ="hidden" name="redirect" value= "<!?php echo htmlspecialchars($_GET['redirect']??'index.php'); ?>"---->
            <button type="submit">Login</button>
        </form>
</div>


<?php include('stocks/footer.php')?>