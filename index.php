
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
				background-color: lightgray;
				border-radius: 15px;
			}
			.workImg {
				object-fit: cover;
				height: 500px;
				width: 500px;
				border: 10px solid #23a66d;
				
			}
			.container.work{
				padding-top: 0;
			}
			.content {
				padding: 50px;
				
			}
			.titles.oppro{
				margin: 50px;
				margin-left: 30px;
				padding-left: 50;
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
			<img src="back1.jpg" alt="Service Image" class="image">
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
			<div class="container work"> <img class="workImg" src="work.jpg"></div>
		</div>

        <div class="imageContainer two">
			<img src="back.jpg" alt="Service Image 2" class="image two">
			<div class="overlay"></div>
			<div class="tagline"> Click here to volunteer </div>
		</div>
            
        <h1 class="titles oppro">Opprotunities</h1>
        <div class="container">
			
			<div>
	            <p class="paragraph two">
	    			Opportunities to volunteer
	            </p>
			</div>
			<div>
				<p class="paragraph three">
	    			Opportunities to host events
	            </p>
			</div>
        </div>

		<?php
            include 'footer.php';
        ?>
    </body>
</html>
