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
      nav {
        display: flex;
        justify-content: space-evenly;
        padding-right: 10px;
        width: 400px;
      }
      nav a {
        text-decoration: none;
		color: inherit;
      }
      nav a:hover {
        opacity: 0.8;
      }
      h1 {
        font-size: 22px;
      }
	  .headernav {
		  color: white;
	  }
    </style>
  </head>
  <body>
    <!-- Main Navigation Header -->
    <header>
      <h1 class="logo"> <img class="logoImg" src="images/logo.png"> <span>ServiceCite </span></h1>
      <nav class="headernav">
        <a href="index.php">Home</a>
        <a href="events.php">Events</a>
        <a href="calendar.php">Calendar</a>
        <a href="login.php">Login</a>
        <a href="addEvent.php">Add Event</a>
		<a href="map.php">Map</a> 
      </nav>
    </header>
  </body>
</html>
