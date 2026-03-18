
<!DOCTYPE HTML>
<html>
<head>
  <link rel="stylesheet" href="reg_wev.css">
  <title>Sign In</title>
</head>
<body">
  <nav>
    <a href="Register.html">
      <button class="bar">Register</button>
    </a>
  </nav>
  <form class="signin-form" action="" method="POST">
    <h2 class="heading">Sign In</h2>
    <img src="signin.jpg" class="sgin" alt="Picture">
    <div class="input-container">
      <label for="email"></label>
      <input type="email" id="Empr_username" name="Email" size="27" placeholder="Enter your email" oninput="validateUsername(this)">
      <div id="username-error" class="error-message" name="username-error"></div>
    </div>
    <div class="input-container">
      <label for="password"></label>
      <input type="password" id="Empr_password" name="password" size="27" placeholder="Enter your password" oninput="validatePassword(this)">
      <div id="password-error" class="error-message" name="password-error"></div>
    </div>
    <div>
      <button type="submit" onclick="authenticate(event)">Sign In</button>
      <a href="Forgetpassword.html">Forgot Password?</a>
    </div>
  </form>
  <script>
    function validateUsername(input) {
      var errorContainer = document.getElementsByName("username-error")[0];

      if (input.value === "") {
        errorContainer.textContent = "Email is required";
        input.classList.add("input-error");
      } else {
        errorContainer.textContent = "";
        input.classList.remove("input-error");
      }
    }

    function validatePassword(input) {
      var errorContainer = document.getElementsByName("password-error")[0];

      if (input.value === "") {
        errorContainer.textContent = "Password is required";
        input.classList.add("input-error");
      } else {
        errorContainer.textContent = "";
        input.classList.remove("input-error");
      }
    }

    function authenticate(event) {
      event.preventDefault();
      var form = event.target.form;
      var usernameInput = document.getElementById("Empr_username");
      var passwordInput = document.getElementById("Empr_password");
      var username = usernameInput.value;
      var password = passwordInput.value;

      if (username === "" || password === "") {
        alert("Please fill in all fields.");
        return true;
      }

      // Validation code
      var usernameError = document.getElementsByName("username-error")[0];
      var passwordError = document.getElementsByName("password-error")[0];

      usernameError.textContent = "";
      passwordError.textContent = "";

      if (username.length < 6) {
        usernameError.textContent = "Username must be at least 6 characters long";
        usernameInput.classList.add("input-error");
        return true;
      }

      if (password.length < 8) {
        passwordError.textContent = "Password must be at least 8 characters long";
        passwordInput.classList.add("input-error");
        return true;
      }

      // Submit the form
      form.submit();
    }
  </script>
</body>
</html>










<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="reg_wev.css">
</head>
<body>
    <div class="login">
        <h1>Login</h1>
        <form>
            <label>Email</label>
            <input type="email" name="" required>
            <div id="email-error" class="error-message" name="email-error"></div>
            <label>Password</label>
            <input type="password" name="" required>
            <input type="submit" onclick="validateLoginForm(event)" value="Register">
            <div id="upswd1-error" class="error-message" name="upswd1-error"></div>
            <p>Not have an account?<a href="wev_reg.html">Signup Here</a></p>
        </form>
</body>
</html> -->