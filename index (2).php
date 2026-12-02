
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
            	height: 500px;
            	display: block;
				object-fit: cover;
    			object-position: center;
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

			

        </style>
    </head>

    <body>
		<!-- Places header at the top  -->
        <?php
            include 'header.php';
        ?>

		<!-- Hero Section -->
		<div class="imageContainer"> 
			<img src="back.jpg" alt="Cafe Image" class="image">
			<div class="overlay"></div>
			<div class="tagline"> "To serve, To save" Supporting the Greater Boston Community Through Service </div>
		</div>



			
		</div>
    </body>
</html>
