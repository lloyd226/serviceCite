<?php
    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);
    // error_reporting(E_ALL);
    $conn = new mysqli(
            "localhost",
            "u8h0b7asd6ofd",
            "whatdoyouwant",
            "dbxyaeanbse1np"
        );

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $type = trim($_POST["type"]);
    $date = $_POST["date"];
    $time = $_POST["time"];
    $requiredSignups = (int)$_POST["requiredSignups"];
    $zipCode = trim($_POST['zipCode']);
    if (!preg_match('/^\d{5}$/', $zipCode)) {
        die("ZIP code must be exactly 5 digits.");
    }

    $address =
        trim($_POST['streetAddress']) . ', ' .
        trim($_POST['city']) . ', ' .
        trim($_POST['state']) . ' ' .
        $zipCode;

    $stmt = $conn->prepare("INSERT INTO Events (eventName, description, type, needed, address, date, time) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssisss", $title, $description, $type, $requiredSignups, $address, $date, $time);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header("Location: events.php");
    exit();
    
?>