<!DOCTYPE html>
<html>
    <head>
        <title>Login Page</title>
        <link rel="stylesheet" href="./style.css" />
        <style>
            body {
                background: linear-gradient(135deg, #f4f8f2, #e8f5e9);
                font-family: "Segoe UI", Arial, sans-serif;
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
                background: rgba(255,255,255,0.8);
                backdrop-filter: blur(10px);
                border-radius: 24px;
                box-shadow: 0 15px 40px rgba(0,0,0,0.08);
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
                    0 10px 30px rgba(0,0,0,0.08),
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
                    0 15px 40px rgba(0,0,0,0.12),
                    0 8px 25px rgba(76,175,80,0.3);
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
                gap: 1rem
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

                box-shadow: 0 15px 40px rgba(0,0,0,0.08);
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
                border-color: #4CAF50;
                box-shadow: 0 0 0 4px rgba(76,175,80,0.15);
            }

            .login-btn {
                width: 100%;
                padding: 14px;

                border: none;
                border-radius: 12px;

                background: #4CAF50;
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

                border: 2px solid #4CAF50;
                border-radius: 12px;

                background: white;
                color: #4CAF50;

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

        </style>
        <script>
            /*
            * Hides the login choices and displays
            * the login form for the selected login type
            */
            function showLoginForm(type)
            {
                document.getElementById('iconContainer').style.display = 'none';
                document.getElementById('loginFormContainer').style.display = 'flex';
                document.getElementById('loginTitle').innerText = type + ' Login';
                document.getElementById('loginType').value = type;
            }

            /*
            * Returns user to the original
            * three login options screen
            */
            function showChoices()
            {
                document.getElementById('iconContainer').style.display = 'flex';
                document.getElementById('loginFormContainer').style.display = 'none';
            }
        </script>
    </head>

    <body>
		<!-- Places header at the top  -->
        <?php
            include 'header.php';
            include 'hero.php'
        ?>
		<div class="innerContainer" id="iconContainer"> 
            <div style="text-align:center;">
                <h1 style="color:#2e4d27;">Welcome Back</h1>
                <p style="color:gray;">
                    Choose how you'd like to access the community.
                </p>
            </div>
            <div id="loginOptions">
                <div class="loginContainer">
                    <div class="circle" onclick="showLoginForm('New User')">
                        <img src="saplingTransp.png" class="loginPic">
                    </div>
                    <h2>New User Login</h2>
                </div>
                <div class="loginContainer" onclick="showLoginForm('User')">
                    <div class="circle">
                        <img src="singleTreeTransp.png" class="loginPic">
                    </div>
                    <h2>User Login</h2>
                </div>
                <div class="loginContainer" onclick="showLoginForm('Organization')">
                    <div class="circle">
                        <img src="forestLogoTransp.png" class="loginPic">
                    </div>
                    <h2>Organization Login</h2>
                </div>
            </div>
        </div>
        <!-- Hidden login form. Displayed after user selects a login type -->
        <div class="innerContainer" id="loginFormContainer">
            <h2 id="loginTitle"></h2>
            <p class="loginSubtitle">
                Sign in to access your account and community resources.
            </p>

            <form action="processLogin.php" method="post">

                <input type="hidden" id="loginType" name="loginType">

                <input
                    type="text"
                    name="username"
                    placeholder="Username or Email"
                    required>

                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    required>

                <button type="submit" class="login-btn">
                    Sign In
                </button>

                <button type="button" class="back-btn" onclick="showChoices()">
                    ← Back
                </button>

            </form>
        </div>
		<?php
            include 'footer.php';
        ?>
    </body>
</html>