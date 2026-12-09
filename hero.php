<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="style.css" />
        <style>
            .heroImage {
                width: 100%;
                height: 200px;
                display: block;
                object-fit: cover;
                object-position: center;
            }
            .overlay {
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
        <!-- Hero Section -->
		<div class="imageContainer"> 
			<img src="back1.jpg" alt="Service Image" class="heroImg">
			<div class="overlay"></div>
			<div class="tagline"> <span>"To serve, To save"</span> Supporting the Greater Boston Community Through Service </div>
		</div>
    </body>
</html>