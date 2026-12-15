<?php
    //Load in the db
  	require_once "loaddb.php";

	//Grab form values from the previous page
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $type = trim($_POST["type"]);
    $date = $_POST["date"];
    $time = $_POST["time"];
    $requiredSignups = (int)$_POST["requiredSignups"];
    $zipCode = trim($_POST['zipCode']);

	//Pattern match zipCode to enforce size
    if (!preg_match('/^\d{5}$/', $zipCode)) {
        die("ZIP code must be exactly 5 digits.");
    }

    $address =
        trim($_POST['streetAddress']) . ', ' .
        trim($_POST['city']) . ', ' .
        trim($_POST['state']) . ' ' .
        $zipCode;

	//Insert new event following validation
    $stmt = $conn->prepare("INSERT INTO Events (eventName, description, type, needed, address, date, time) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssisss", $title, $description, $type, $requiredSignups, $address, $date, $time);
    $stmt->execute();
    $stmt->close();
    $conn->close();

	//Redirect to events
    header("Location: events.php");
    exit();
    
?>
