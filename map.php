<html>
    <head>
        <title>Add a Map with Markers using HTML</title>
        <style>
            gmp-map {
                height: 90%;
            }
            html,
            body {
                height: 100%;
                margin: 0;
                padding: 0;
            }
        </style>
        <script type="module" src="./index.js"></script>
        <script
            async
            src="https://maps.googleapis.com/maps/api/js?loading=async&key=AIzaSyDj-VE5Y3M53NbVlGZ4dtXXZNhlX2Gyg8o&libraries=maps,marker">
		</script>
    </head>
    <body>
		<?php
            include 'header.php';
        ?>
        <gmp-map
			id="map"
            center="37.5504, -122.3293"
            zoom="13"
            map-id="DEMO_MAP_ID">
				<gmp-advanced-marker
	                position="37.5542, -122.313057"
	                title="San MAteo, CA"></gmp-advanced-marker>
        </gmp-map>

		<div id="add"> Add location </div>
		<script>
			var x = document.getElementById("add");

			x.addEventListener("click", function() {
			    document.getElementById("map").innerHTML += `
	   				<gmp-advanced-marker
                		position="37.5585,  -122.2711"
                		title="Foster City, CA"></gmp-advanced-marker>
				`
			});
		</script>

		<?php
            include 'footer.php';
        ?>
    </body>
</html>