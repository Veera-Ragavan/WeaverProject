function validateLoginForm() {
    var email = document.forms["wev"]["email"].value;
    var upswd1 = document.forms["wev"]["upswd1"].value;

    // Perform client-side validation if needed

    // AJAX request to send data to the server for login check
    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            // Response from the server
            var response = this.responseText;

            if (response === "success") {
                // Redirect to the home page upon successful login
                window.location.href = "home_page.php";
            } else {
                // Display error message on the same page
                alert("Invalid email or password");
                return false;
            }
        }
    };

    // Define the method, URL, and asynchronous flag
    xhttp.open("POST", "log_wev.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    
    // Send the data to the server
    xhttp.send("email=" + email + "&upswd1=" + upswd1);

    // Prevent the form from submitting in the traditional way
    return false;
}
