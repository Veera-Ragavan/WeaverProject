function validateForm(){
        var fname=document.getElementById("fname").value;
        var lname=document.getElementById("lname").value;
        var age=document.getElementById("age").value;
        var gender=document.getElementById("gender").value;
        var number=document.getElementById("number").value;
        var address=document.getElementById("address").value;
        var email=document.getElementById("email").value;
        var upswd1=document.getElementById("upswd1").value;
        var upswd2=document.getElementById("upswd2").value;

        //Check if any field is empty
        if(fname==="" || lname==="" || age==="" || gender==="" || number==="" || address==="" || upswd1==="" || upswd2==="" ){
            alert("Please fill the Fields.");
            document.wev.fname.focus();
            return false;
        }
        
        if (number.length !== 10) {
            alert("Please enter a valid 10-digit number.");
            document.wev.number.focus();
            return false;
        }
        
       
        //Basic email validation
            var emailRegex=/^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailRegex.test(email)){
                alert("Please enter a valid email address.");
                return false;
             }
             //password length check
             if(upswd1.length < 8){
                alert("Password must be at least 8 characters long.");
                return false;
             }
             //password match check
             if(upswd1!==upswd2) {
                alert("Passwords do not match.");
                document.wev.upswd2.focus();
                return false;
            }  
            alert("Form Submitted Successfully");
            return true;            
            }


 
