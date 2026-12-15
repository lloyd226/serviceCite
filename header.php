<?php require_once "session.php";?>
<!DOCTYPE html>
<html>
  <head>
	  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
		.homelink {
			text-decoration: none;
			color: inherit;
			align-items: center;
			display: flex;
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
		}
		
		.headerRight {
		    display: flex;
		    align-items: center;
		    gap: 30px;
		    padding-right: 20px;
		}
		
		.welcomeMessage {
		    font-weight: 600;
		    white-space: nowrap;
		}
		
		nav {
		    display: flex;
		    gap: 20px;
		    align-items: center;
		}
		
		nav a {
		    color: white;
		    text-decoration: none;
		    text-align: center;
		}
		
		nav a:hover {
		    opacity: 0.8;
		}
		
		/* Hamburger hidden on desktop */
		.menuToggle {
		    display: none;
		    background: none;
		    border: none;
		    color: white;
		    font-size: 30px;
		    cursor: pointer;
		}
		
		/* MOBILE: 800px and below */
		@media screen and (max-width: 800px) {
		
		    .headerRight {
		        gap: 10px;
		        padding-right: 15px;
		    }
		
		    .welcomeMessage {
		        font-size: 12px;
		        white-space: normal;
		        text-align: center;
		    }
		
		    .menuToggle {
		        display: block;
		    }
		
		    nav {
		        display: none !important;
		        position: absolute;
		        top: 60px;
		        right: 0;
		        width: 200px;
		        background-color: #23a66d;
		        flex-direction: column;
		        gap: 0;
		        padding: 10px 0;
		        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
		    }
		
		    nav.active {
		        display: flex !important;
		    }
		
		    nav a {
		        padding: 12px;
		        width: 100%;
		        box-sizing: border-box;
		    }
		
		    nav a:hover {
		        background-color: #198653;
		        opacity: 1;
		    }
		}
    </style>
    
  </head>
  <body>
	  
    <!-- Main Navigation Header (Used on all pages except index) -->
    <header>
        <h1 class="logo">
			<a href="index.php" class="homelink">
	            <img class="logoImg" src="images/logo.png">
	            <span>ServiceCite</span>
			</a>
        </h1>

        <div class="headerRight">

			<!-- If user is logged in, display welcome message  -->
		    <?php if(isset($_SESSION['loggedIn'])): ?>
		        <span class="welcomeMessage">
		            Welcome, <?= htmlspecialchars($_SESSION['name']) ?>
		        </span>
		    <?php endif; ?>
		
		    <!-- Hamburger button -->
		    <button class="menuToggle" id="menuToggle"
		            aria-label="Toggle navigation"
		            aria-expanded="false">
		        &#9776;
		    </button>
		
		    <nav id="mainNav">
		        <a href="index.php">Home</a>
		        <a href="events.php">Events</a>
		        <a href="calendar.php">Calendar</a>

				<!-- Display addEvent and logout links if user is logged in -->
		        <?php if(isset($_SESSION['loggedIn'])): ?>
		            <a href="addEvent.php">Add Event</a>
		            <a href="logout.php">Sign Out</a>

				<!-- Else, display login link -->
		        <?php else: ?>
		            <a href="login.php">Login</a>
		        <?php endif; ?>
		    </nav>
		</div>
    </header>
 	 <script>
	    const menuToggle = document.getElementById("menuToggle");
		const mainNav = document.getElementById("mainNav");
		
		menuToggle.addEventListener("click", function() {
		
		    mainNav.classList.toggle("active");	
		    const isOpen = mainNav.classList.contains("active");
		    menuToggle.setAttribute("aria-expanded", isOpen);
		    menuToggle.innerHTML = isOpen ? "&times;" : "&#9776;";
		});
 	</script>
  </body>
</html>
