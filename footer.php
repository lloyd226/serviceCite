<!DOCTYPE html>
<html>
  <head>
    <style>
      footer {
        display: flex;
        justify-content: space-between;
        height: 125px;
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
	  .userGreeting {
      	color: white;
      	font-weight: bold;
      }
	  .footerNav {
		color: black !important;
	  }
    </style>
	<?php include_once "session.php"; ?>
  </head>
  <body>
      <!-- Main Navigation Header -->
      <footer>
        <h1 class="logo">ServiceCite</h1>

        <nav class="footerNav">
            <a href="index.php">Home</a>
            <a href="events.php">Events</a>
            <a href="calendar.php">Calendar</a>
            <a href="map.php">Map</a>

            <?php if(isset($_SESSION['loggedIn'])): ?>

                <?php if(
                    isset($_SESSION['accountType']) &&
                    $_SESSION['accountType'] == 'Organization'
                ): ?>
                    <a href="addEvent.php">Add Event</a>
                <?php endif; ?>

                <span class="userGreeting">
                    Welcome,
                    <?= htmlspecialchars($_SESSION['name']) ?>
                </span>

                <a href="logout.php">Sign Out</a>

            <?php else: ?>

                <a href="login.php">Login</a>

            <?php endif; ?>
        </nav>
    </footer>
  </body>
</html>
