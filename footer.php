
    <style>
      footer {
        display: flex;
        justify-content: space-between;
        height: 125px;
        background-color: gray;
        color: black;
        align-items: center;
		font-family: "Segoe UI", Arial, sans-serif;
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
		align-items: center;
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
		text-align: center;
      }
	  .footerNav {
		color: black !important;
	  }
    </style>
	<?php include_once "session.php"; ?>


      <!-- Main Navigation Header -->
      <footer>
		<a href="index.php" class="homelink">
        	<h1 class="logo">ServiceCite</h1>
		</a>

        <nav class="footerNav">
            <a href="index.php">Home</a>
            <a href="events.php">Events</a>
            <a href="calendar.php">Calendar</a>

			<!-- If user is logged in, make add event button visible and show welcome message -->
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

			<!-- Else, only show login -->
            <?php else: ?>

                <a href="login.php">Login</a>

            <?php endif; ?>
        </nav>
    </footer>
