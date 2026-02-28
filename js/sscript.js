document.addEventListener('DOMContentLoaded', function() {
    const fixed = document.getElementById('fixed');
    const navbar=document.getElementById('menu');
    fixed.addEventListener('click', function(){


        if (navbar.style.display === 'flex') {
            navbar.style.display = 'none';
        } else {
            navbar.style.display = 'flex';
        }
    });
});
//To validate add car form
        function validateAddCar() {
            var make = document.getElementById("make").value;
            var model = document.getElementById("model").value;
            var year = document.getElementById("year").value;
            var mileage = document.getElementById("mileage").value;
            var location = document.getElementById("location").value;
            var price = document.getElementById("price").value;
        
            
            if (make === "") {
                alert("Please enter your make.");
                return false;
            }
            else if (model === "") {
                alert("Please enter your model.");
                return false;
            }
            else if (year === "") {
                alert("Please enter your phone.");
                return false;
            }
            else if (mileage === "") {
                alert("Please enter your mileage.");
                return false;
            }
            
            else if (location === "") {
                alert("Please enter your location.");
                return false;
            }
            else if (price === "") {
                alert("Please enter your price.");
                return false;
            }

        
        
            return true;
        }

     //To validate login form
	function validateLogin() {

		var username = document.getElementById("username").value;
		var password = document.getElementById("password").value;
	
		if (username === "") {
			alert("Please enter your username.");
			return false;
		}

		else if (password === "") {
			alert("Please enter your password.");
			return false;
		}
	
	
		return true;
	}
//To validate search page form
	function validateSearch() {
		var model = document.getElementById("model").value;
		var location = document.getElementById("location").value;
	
		if (model === "") {
			alert("Please enter your model.");
			return false;
		}
		
		else if (location === "") {
			alert("Please enter your location.");
			return false;
		}
		return true;
	}

   //To validate register form 

function validateForm() {
    var name = document.getElementById("name").value;
    var address = document.getElementById("address").value;
    var phone = document.getElementById("phone").value;
    var email = document.getElementById("email").value;
    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;

    
    if (name === "") {
        alert("Please enter your name.");
        return false;
    }
    else if (address === "") {
        alert("Please enter your address.");
        return false;
    }
    else if (phone === "") {
        alert("Please enter your phone.");
        return false;
    }
    else if (email === "") {
        alert("Please enter your email.");
        return false;
    }
    
    else if (username === "") {
        alert("Please enter your username.");
        return false;
    }
    else if (!/^[a-zA-Z]+$/.test(username)) {
        alert("Username must only contain alphabets.");
        return false;
    }
    else if (password === "") {
        alert("Please enter your password.");
        return false;
    }
    else if (!/^(?=.*[a-zA-Z])(?=.*\d)(?=.*[$@#?]).{6,10}$/.test(password)) {
        alert("Password must be between 6 and 10 characters and contain alphabets, numbers, and special characters: ?$#@");
        return false;
    }


    return true;
}