<!DOCTYPE html>
<html>
<head>
    <title>signup</title>
    
</head>

    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="style_content.css" />
    <style>
      body {
        background-image: url(wave.webp);
        background-repeat: no-repeat;
        background-position: center;
        background-size: cover;
        background-attachment: fixed; 
      }

      h2 {
        font-display: block;
        border-width: 3px;
        border: solid black;
        border-radius: 9px;
        display: flex;
        justify-content: center;
        align-items: center;
      }

      label {
        width: 300px;
        font-size: larger;
        display: inline-block;
        padding: 2%;
      } 

      #signup {
        display: flex;
        margin-top: 20px;
        align-items: center;
        justify-content: center;
      }

      input {
        width: 37.5%;
        padding: 10px;
        margin-bottom: 10px;
        border-radius: 9px;
        border: 1px solid #141313;
      }

      .submit {
        display: flex;
        justify-content: center;
        margin-top: 20px;
      }

      .submit input[type="submit"] {
        animation: pulse 2s infinite;
      }

      @keyframes pulse {
        0% {
          box-shadow: 0 0 0 0 rgba(75, 152, 235, 0.5);
        }
        70% {
          box-shadow: 0 0 0 10px rgba(149, 190, 234, 0);
        }
        100% {
          box-shadow: 0 0 0 0 rgba(0, 123, 255, 0);
        }
      } 
    </style>
<body> 
<div id="signup">
<form action="register.php" method="POST" id="pwd_valid">
    <h2>SIGN UP</h2>

<label>Username</label>
<input type="text" name="username" id="u_name" required>

<br><br>

<label>EmailID</label>
<input type="email" name="email" id="mail" required>

<br><br>

<label>Password</label>
<input type="password" name="password" id="pwd" required>

<br><br>

<label>Confirm Password</label>
<input type="password" name="confirm password" id="c_pwd" required>

<br><br>

<label>Mobile</label>
<input type="tel" name="mobile">

<br><br>

<div class="submit">
<input type="submit" value="Signup">
</div>

</form>
</div>
<script>
          
      document.getElementById("pwd_valid").addEventListener("submit", function (e) {
          let uname = document.getElementById("u_name").value;  
          let password = document.getElementById("pwd").value;
          let confirmPassword = document.getElementById("c_pwd").value;

          let errors = [];

          // if (uname.length < 3) {
          //   errors.push("Your username should contain minimum 3 letters");
          // }
          
          // if (!/[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]/.test(password)) {
          //   errors.push(
          //     "Your password must contain at least one special character.",
          //   );

          if (password.length < 8) {
            errors.push("Your password must be at least 8 characters long.");
          }
          if (!/[a-z]/.test(password)) {
            errors.push(
              "Your password must contain at least one lowercase letter.",
            );
          }
          if (!/[A-Z]/.test(password)) {
            errors.push(
              "Your password must contain at least one uppercase letter.",
            );
          }
          if (!/[0-9]/.test(password)) {
            errors.push("Your password must contain at least one digit.");
          }
          if (!/[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]/.test(password)) {
            errors.push(
              "Your password must contain at least one special character.",
            );
          }

        if (password !== confirmPassword) { 
            errors.push("Passwords doesn't match."); 
        } else { console.log("Passwords match."); 

        }
          // If there are errors, prevent form submission
          if (errors.length > 0) {
            e.preventDefault();
            alert(errors.join("\n"));
          } else {
            alert("Signup Successful!");
          }
        });

</script>
    
</body>
</html>