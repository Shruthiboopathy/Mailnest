<!doctype html>
<html lang="en">
  <head>
    <title>Emaillogin</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="style_content.css" />
    <!-- <link rel="content" href="content.html" /> -->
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

      #loginpage {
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
  </head>
  <body>
    <div id="loginpage">
      <form  action="login.php" method="POST" id="pwd_valid">
        <h2>LOGIN</h2>

        <div>
          <label>USERNAME</label>
          <input type="text" name="username" placeholder="Enter your Username" id="u_name" required />
        </div>

        <div>
          <label>PASSWORD</label>
          <input
            type="password"
            name="password"
            placeholder="Enter your password"
            id="pwd"
            required
          />
        </div>

        <div class="submit">
          <input type="submit" value="Login"/>
        </div>

        <div>
          <label>New User?</label>
          <a href="signup.php">signup</a>
        </div>
      </form>
    </div>

    <script>


    </script>
  </body>
</html>
