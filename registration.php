
<?php include('conn/regQuery.php');?>
<?php include('stocks/header.php')?>

<div class="content">
    <h2 class="center">Register your details here</h2>
    <form id="registrationForm" onsubmit="return validateForm()" method="post">
            <label for="name">Name</label>
            <input type="text" id="name" name="name">
    
            <label for="address">Address</label>
            <input type="text" id="address" name="address" >
    
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" >
    
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" >
    
            <label for="student_id">Student ID</label>
            <input type="text" id="student_id" name="student_id">
    
            <label for="password">Password</label>
            <input type="password" id="password" name="password" >
    
            <button type="submit" name="submit">Register</button>
        </form>
</div>
<?php include('stocks/footer.php')?>