
<?php include('conn/regAdmin.php');?>
<?php include('stocks/header.php')?>

<div class="content">
    <h2 class="center">Admin-Registration</h2>
    <form id="registrationForm" onsubmit="return validateForm()" method="post">
            <label for="name">User Name</label>
            <input type="text" id="username" name="username">
    
            <label for="address">Address</label>
            <input type="text" id="address" name="address" >
    
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" >
    
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" >
    
            <label for="password">Password</label>
            <input type="password" id="password" name="password" >
    
            <button type="submit" name="submit">Register</button>
        </form>
</div>
<?php include('stocks/footer.php')?>