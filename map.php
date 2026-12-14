<?php require_once "session.php";?>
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
		<?php
		    $envPath = dirname(__DIR__, 3) . '/.env';
		    $env = parse_ini_file($envPath);
		
		    $googleMapsUrl = $env['MAP_API'];
		?>
        <script
            async
            src="<?= htmlspecialchars($googleMapsUrl, ENT_QUOTES, 'UTF-8') ?>">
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