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
document.addEventListener('DOMContentLoaded', function() {
    const alert = document.getElementById('alert');
    const close=document.getElementById('close');
    close.addEventListener('click', function(){
        alert.style.display = 'none';
    });
});
function validateForm() {
    var name = document.getElementById("name").value;
    var address = document.getElementById("address").value;
    var phone = document.getElementById("phone").value;
    var email = document.getElementById("email").value;
    var student_id = document.getElementById("student_id").value;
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
    
    else if (student_id === "") {
        alert("Please enter your student_id.");
        return false;
    }
    else if (password === "") {
        alert("Please enter your password.");
        return false;
    }


    return true;
}
     //To validate login form
	function validateLogin() {

		var student_id = document.getElementById("student_id").value;
		var password = document.getElementById("password").value;
	
		if (student_id === "") {
			alert("Please enter your student id.");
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
		var book_name = document.getElementById("book_name").value;
		var author = document.getElementById("author").value;
	
		if (book_name === "") {
			alert("Please enter name of Book.");
			return false;
		}
		
		else if (author === "") {
			alert("Please enter author name.");
			return false;
		}
		return true;
	}

   //To validate register form 

