<!DOCTYPE html>
<html>
  <head>
    <style>
      footer {
        display: flex;
        justify-content: space-between;
        height: 150px;
        background-color: gray;
        color: black;
        align-items: center;
      }
	  .logo {
        	padding-left: 20px;
			display: flex;
			align-items: center;
      }
	  .logoImg {
			max-width: 40px;
			height: 40px;
			align-items: center;
	  }
      nav {
        display: flex;
        justify-content: space-evenly;
        padding-right: 10px;
        width: 400px;
      }
      a {
        text-decoration: none;
		
      }
      h1 {
        font-size: 22px;
      }
	  .footerNav {
		color: black !important;;
	  }
    </style>
  </head>
  <body>
    <!-- Main Navigation Header -->
    <footer>
      <h1 class="logo"> <img class="logoImg" src="images/logo.png"> <span>ServiceCite </span></h1>
      <nav class="footerNav">
        <a href="index.php">Home</a>
        <a href="events.php">Events</a>
        <a href="calander.php">Calander</a>
        <a href="login.php">Login</a>
      </nav>
    </footer>
  </body>
</html>
