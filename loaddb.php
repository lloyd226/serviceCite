<?php

	//Loads env file from hosting directory (safer than public posting secrets)
    $envPath = dirname(__DIR__, 3) . '/.env';
	$env = parse_ini_file($envPath);

	//Establishes db connection
    $conn = new mysqli(
        $env['DB_HOST'],
        $env['DB_USER'],
        $env['DB_PASS'],
        $env['DB_NAME']
    );
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
?>
