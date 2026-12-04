<!DOCTYPE html>
<html>
<head>
    <style>
        header{
            display: flex;
            justify-content: space-between;
			align-items: center;
            height: 60px;
            background-color: #23a66d;
			color: black;
			
        }
        nav{
            display: flex;
            justify-content: space-evenly;
            width: 300px;
			padding-right: 10px;
			
        }
        a{
			color: inherit;
        	text-decoration: none;

        }
		h1 {
			font-size: 22px;
		}

		.time{
			padding-left: 10px;
			padding-right: 10px;
		}

		.logo {
			padding-left: 20px;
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
        </nav>
    </header>
</body>