<?php require_once "session.php";?>
<!DOCTYPE html>
<html>
  <head>
    <style>
      header {
        display: flex;
        justify-content: space-between;
		align-items: center;
        height: 60px;
        background-color: #23a66d;
		color: white;
		position: sticky;
		top: 0;
		z-index: 1000;
		font-family: "Segoe UI", Arial, sans-serif;
      }
      .time {
        padding-left: 10px;
        padding-right: 10px;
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
      .headerRight {
          display: flex;
          align-items: center;
          gap: 30px;
          padding-right: 20px;
      }
      nav {
          display: flex;
          gap: 20px;
      }
      .welcomeMessage {
          font-weight: 600;
          white-space: nowrap;
      }
      nav a {
        color: white;
        text-decoration: none;
      }
      nav a:hover {
        opacity: 0.8;
      }
      h1 {
        font-size: 22px;
      }
    </style>
    
  </head>
  <body>
    <!-- Main Navigation Header -->
    <header>
        <h1 class="logo">
            <img class="logoImg" src="images/logo.png">
            <span>ServiceCite</span>
        </h1>

        <div class="headerRight">

            <?php if(isset($_SESSION['loggedIn'])): ?>
                <span class="welcomeMessage">
                    Welcome, <?= htmlspecialchars($_SESSION['name']) ?>
                </span>
            <?php endif; ?>

            <nav>
                <a href="index.php">Home</a>
                <a href="events.php">Events</a>
                <a href="calendar.php">Calendar</a>
                <a href="map.php">Map</a>

                <?php if(isset($_SESSION['loggedIn'])): ?>
                    <a href="addEvent.php">Add Event</a>
                    <a href="logout.php">Sign Out</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
  </body>
</html>