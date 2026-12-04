<!DOCTYPE html>
<html>
<head>
    <style>
        footer{
            display: flex;
            justify-content: space-between;
            height: 150px;
            background-color: gray;
			color: black;
			align-items: center;

			
        }
        nav{
            display: flex;
            justify-content: space-evenly;
            width: 350px;
			
			
        }
        a{
			color: inherit;
        	text-decoration: none;
			padding: 20px;

        }
		h1 {
			font-size: 22px;
		}

		.logo {
			padding-left: 20px;
			
		}
    </style>
</head>
<body>

    <!-- Main Navigation Header -->
	<footer>
		<h1 class="logo">Our Service Name</h1>
	    <nav class="footerNav">
	        <a href="index.php">Home</a>
			<a href="events.php">Events</a>
            <a href="calander.php">Calander</a>
			<a href="login.php">Login</a>
	    </nav>
	</footer>
</body>
