function validateForm(){
    var name=document.getElementById("name").value;
    var no=document.getElementById("phone").value;
    var email=document.getElementById("email").value;
    var pwd=document.getElementById("pwd").value;
    var pwd_confirm=document.getElementById("pwd-confirm").value;

    if (no.length !== 10) {
        alert("Please enter a valid 10-digit number.");
        document.reg.no.focus();
        return false;
    }
    //Check if any field is empty
    if(name =="" || no =="" || email =="" || pwd =="" || pwd_confirm =="" ){
        alert("Please fill the Fields.");
        document.reg.name.focus();
        return false;
    }
   
    //Basic email validation
        var emailRegex=/^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!emailRegex.test(email)){
            alert("Please enter a valid email address.");
            document.reg.email.focus();
            return false;
         }
         //password length check
         if(pwd.length < 8){
            alert("Password must be at least 8 characters long.");
            document.reg.pwd.focus();
            return false;
         }
         //password match check
         if(pwd!==pwd_confirm) {
            alert("Passwords do not match.");
            document.reg.pwd_confirm.focus();
            return false;
        }  
        alert("Form Submitted Successfully");
        return true;            
        }











    
        