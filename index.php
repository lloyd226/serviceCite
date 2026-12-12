
<html>
    <head>
        <title>Service Cite Home Page</title>
        <style>
            body {
                margin: 0;
            }
			h2 {
				margin: auto;
				padding-top: 100px;
				max-width: 400px;
				font-size: 30px !important;
				
			}
			h3 {
				margin: 0;
			}
			p {
				padding-left: 20px;
			}
			.imageContainer {
				position: relative;
            	display: inline-block;
            	width: 100%;
			}
			.image {
				width: 100%;
            	height: 600px;
            	display: block;
				object-fit: cover;
    			object-position: center;
			}
			.image.two{
				height: 400px;
			}
			.overlay{
				position: absolute;
				top: 0;
				left: 0;
				width: 100%;
				height: 100%;
				background-color: rgba(0, 0, 0, 0.5); 
			}
			.tagline {
				position: absolute;
				top: 30%;
            	left: 18%;
				color: white;
				max-width: 300px;
				font-size: 22px;
			}
			.container {
				display: flex;
				margin: 50px;
				margin-left: 30px;
				margin-right: 30px;
				justify-content: space-between;
			}
			.container.one{
				background: white;
			    border-radius: 16px;
			    overflow: hidden;
			    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
			    transition: transform 0.3s ease;
			}
			.container.one:hover{
				transform: translateY(-8px);
			}
			.workImg {
				border-radius: 0 16px 16px 0;
				height: 400px;
    			background-size: cover;
    			background-position: center;
				object-fit: cover;
				width: 700px;
				
				
			}
			.container.work{
				padding-top: 0;
				margin: 0;
			}
			.content {
				padding: 50px;
				
			}
			.titles.oppro{
				margin: 50px;
				margin-left: 30px;
				padding-left: 50;
			}

			.volunteer{
				background: white;
			    border-radius: 16px;
			    overflow: hidden;
			    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
			    transition: transform 0.3s ease;
				width: 500px;
				margin-left: 80px;
				padding: 50px;
			}

			.host{
				background: white;
			    border-radius: 16px;
			    overflow: hidden;
			    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
			    transition: transform 0.3s ease;
				width: 500px;
				margin-right: 80px;
				padding: 50px;
			}
			.volunteer:hover{
				transform: translateY(-8px);
			}
			.host:hover{
				transform: translateY(-8px);
			}

        </style>
    </head>

    <body>
		<!-- Places header at the top  -->
        <?php
            include 'header.php';
        ?>

		<!-- Hero Section -->
		<div class="imageContainer"> 
			<img src="images/back1.jpg" alt="Service Image" class="image">
			<div class="overlay"></div>
			<div class="tagline"> <span>"To serve, To save"</span> Supporting the Greater Boston Community Through Service </div>
		</div>

		<div class="container one"> 
			<div class="content">
				<h1 class="titles"> Who we are</h1>
		        <p class="paragraph">
		            We are a nonprofit focused on bla bla bla
		        </p>
			</div>
			<div class="container work"> <img class="workImg" src="images/team.jpg"></div>
		</div>

        <div class="imageContainer two">
			<img src="images/back.jpg" alt="Service Image 2" class="image two">
			<div class="overlay"></div>
			<div class="tagline"> Click here to volunteer </div>
		</div>
            
        <div class="container">
			
			<div class="volunteer">
				<h3>Volunteer</h3>
	            <p>
	    			Make a difference in your community by discovering volunteer opportunities that align with your interests and passions. Whether you're looking to lend a helping hand, 						gain experience, or meet like-minded people, CivicCircle makes it easy to find events, get involved, and turn your time into meaningful impact.
	            </p>
			</div>
			<div class="Host">
				<h3>Host an Event</h3>
				<p>
	    			Have an idea or cause worth supporting? CivicCircle makes it easy for organizations and community members to create events and connect with volunteers who are ready to 					help. Post your opportunity, bring people together, and turn your vision into action. Every great community initiative starts with someone willing to lead.
	            </p>
			</div>
        </div>

		<?php
            include 'footer.php';
        ?>
    </body>
</html>
