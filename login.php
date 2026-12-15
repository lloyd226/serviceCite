<?php require_once "session.php";?>
<!DOCTYPE html>
<html>
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Login Page</title>
    <style>
      @media (max-width: 835px) {
        #loginOptions {
            flex-direction: column;
            align-items: center;
        }
        .innerContainer {
            width: 95%;
            padding: 1rem;
            box-sizing: border-box;
        }

        .circle {
            width: 180px;
            height: 180px;
        }

        .loginPic {
            max-width: 130px;
            max-height: 130px;
        }

        .accountTypeGroup {
            flex-direction: column;
        }

        #loginFormContainer {
            padding: 1.5rem;
        }
      }
      body {
        background: linear-gradient(135deg, #f4f8f2, #e8f5e9);
        margin: 0;
        min-height: 100vh;
      }
      .innerContainer {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: stretch;
        max-width: 1200px;
        margin: 3rem auto;
        padding: 2rem;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        height: 90%;
      }
      .loginContainer {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 1rem;
        transition: all 0.3s ease;
      }
      .loginContainer:hover {
        transform: translateY(-8px);
      }
      .circle {
        width: 240px;
        height: 240px;
        border: none;
        border-radius: 50%;
        background: white;
        box-shadow:
          0 10px 30px rgba(0, 0, 0, 0.08),
          0 4px 12px rgba(76, 175, 80, 0.2);
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        transition: all 0.3s ease;
      }
      .circle:hover {
        transform: scale(1.05);
        box-shadow:
          0 15px 40px rgba(0, 0, 0, 0.12),
          0 8px 25px rgba(76, 175, 80, 0.3);
      }
      .loginPic {
        max-width: 180px;
        max-height: 180px;
        object-fit: contain;
      }
      .loginContainer h2 {
        margin-top: 1.25rem;
        color: #2e4d27;
        font-weight: 600;
      }
      #loginOptions {
        display: flex;
        justify-content: center;
        gap: 1rem;
      }
      #loginFormContainer {
        display: none;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        max-width: 500px;
        margin: 4rem auto;
        padding: 3rem;
        background: white;
        border-radius: 24px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
      }
      #loginTitle {
        color: #2e4d27;
        margin-bottom: 2rem;
        font-size: 2rem;
      }
      #loginFormContainer form {
        width: 100%;
      }
      #loginFormContainer input {
        width: 100%;
        padding: 14px 18px;
        margin-bottom: 1rem;
        border: 1px solid #dcdcdc;
        border-radius: 12px;
        font-size: 1rem;
        box-sizing: border-box;
        transition: all 0.3s ease;
      }
      #loginFormContainer input:focus {
        outline: none;
        border-color: #4caf50;
        box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.15);
      }
      .login-btn {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 12px;
        background: #4caf50;
        color: white;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
      }
      .login-btn:hover {
        background: #3e9142;
      }
      .back-btn {
        width: 100%;
        padding: 14px;
        margin-top: 0.75rem;
        border: 2px solid #4caf50;
        border-radius: 12px;
        background: white;
        color: #4caf50;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
      }
      .back-btn:hover {
        background: #f3faf3;
      }
      .login-subtitle {
        color: gray;
        margin-bottom: 2rem;
        text-align: center;
      }
      .accountTypeGroup {
          display: flex;
          gap: 1rem;
          margin-bottom: 1.5rem;
      }

      .accountCard {
          flex: 1;
          display: flex;
          flex-direction: column;
          align-items: center;
          padding: 1.5rem;
          border: 2px solid #e0e0e0;
          border-radius: 16px;
          background: #fafafa;
          cursor: pointer;
          transition: all 0.25s ease;
          text-align: center;
          position: relative;
      }
    </style>
    <script>
    /*Name: showLoginForm
      Description: Swaps login page html to the user login form based on what type
      Inputs: type - Either new user, user or organization, for display purposes
      Outputs: None, changes html directly
    */
    function showLoginForm(type) {
        document.getElementById("iconContainer").style.display = "none";
        document.getElementById("loginFormContainer").style.display = "flex";

        if (type === "New User") {
            document.getElementById("loginTitle").innerText = "Create Account";
            document.getElementById("newUserFields").style.display = "block";
            document.getElementById("loginFields").style.display = "none";
        } else {
            document.getElementById("loginTitle").innerText = type + " Login";
            document.getElementById("loginType").value = type;
            document.getElementById("newUserFields").style.display = "none";
            document.getElementById("loginFields").style.display = "block";
        }
    }

    /*Name: showChoices
      Description: Swaps login page to login choice display
      Inputs: type - Either new user, user or organization, for display purposes
      Outputs: None, changes html directly
    */
    function showChoices() {
        document.getElementById("iconContainer").style.display = "flex";
        document.getElementById("loginFormContainer").style.display = "none";
    }
    </script>
  </head>

  <body>
    <?php include 'header.php'; include 'hero.php' ?>
    <div class="innerContainer" id="iconContainer">
      <div style="text-align: center">
        <h1 style="color: #2e4d27">Welcome Back</h1>
        <p style="color: gray">
          Choose how you'd like to access the community.
        </p>
      </div>
      <div id="loginOptions">
        <div class="loginContainer">
          <div class="circle" onclick="showLoginForm('New User')">
            <img src="images/saplingTransp.png" class="loginPic" />
          </div>
          <h2>New User Login</h2>
        </div>
        <div class="loginContainer" onclick="showLoginForm('User')">
          <div class="circle">
            <img src="images/singleTreeTransp.png" class="loginPic" />
          </div>
          <h2>User Login</h2>
        </div>
        <div class="loginContainer" onclick="showLoginForm('Organization')">
          <div class="circle">
            <img src="images/forestLogoTransp.png" class="loginPic" />
          </div>
          <h2>Organization Login</h2>
        </div>
      </div>
    </div>
    
    <!-- Hidden login form. Displayed after user selects a login type -->
    <div class="innerContainer" id="loginFormContainer">
      <h2 id="loginTitle"></h2>

      <!-- Existing Login Form -->
      <form action="processLogin.php" method="post" id="loginFields">
          <input type="hidden" id="loginType" name="loginType">

          <input
              type="text"
              name="username"
              placeholder="Username or Email"
              required
          >

          <input
              type="password"
              name="password"
              placeholder="Password"
              required
          >

          <button type="submit" class="login-btn">
              Sign In
          </button>

          <button type="button" class="back-btn" onclick="showChoices()">
              ← Back
          </button>
      </form>

      <!-- New User Registration Form -->
      <form action="registerUser.php" method="post"
            id="newUserFields"
            style="display:none; width:100%;">

          <input
              type="text"
              name="memberName"
              placeholder="Full Name / Organization Name"
              required
          >

          <input
              type="email"
              name="email"
              placeholder="Email Address"
              required
          >

          <input
              type="password"
              name="password"
              placeholder="Create Password"
              required
          >

          <div class="accountTypeGroup">
              <label class="accountCard">
                  <input
                      type="radio"
                      name="accountType"
                      value="User"
                      required
                  >
                  <span class="accountIcon">👤</span>
                  <span class="accountTitle">Community Member</span>
                  <span class="accountDesc">
                      Sign up to discover and join service opportunities.
                  </span>
              </label>

              <label class="accountCard">
                  <input
                      type="radio"
                      name="accountType"
                      value="Organization"
                  >
                  <span class="accountIcon">🏢</span>
                  <span class="accountTitle">Organization</span>
                  <span class="accountDesc">
                      Create events and connect with volunteers.
                  </span>
              </label>
          </div>

          <button type="submit" class="login-btn">
              Create Account
          </button>

          <button type="button" class="back-btn" onclick="showChoices()">
              ← Back
          </button>

      </form>
    </div>
    <?php include 'footer.php'; ?>
  </body>
</html>
