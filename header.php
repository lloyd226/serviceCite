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
        color: black;
      }
      .time {
        padding-left: 10px;
        padding-right: 10px;
      }
      .logo {
        padding-left: 20px;
      }
      nav {
        display: flex;
        justify-content: space-evenly;
        padding-right: 10px;
        width: 400px;
      }
      nav a {
        color: white;
        text-decoration: none;
        font-weight: bold;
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
      <h1 class="logo">Our Service Name</h1>
      <nav>
        <a href="index.php">Home</a>
        <a href="events.php">Events</a>
        <a href="calendar.php">Calendar</a>
        <a href="login.php">Login</a>
        <a href="addEvent.php">Add Event</a>
      </nav>
    </header>
  </body>
</html>
