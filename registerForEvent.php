<?php

    //Load in the sesion and db
    require_once 'session.php';
    require_once 'loaddb.php';

    //If user isn't logged in, back out (just in case)
    if (!isset($_SESSION['loggedIn'])) {
        header("Location: login.php");
        exit();
    }

    //If the user is an org, back out (just in case)
    if ($_SESSION['accountType'] !== 'User') {
        header("Location: index.php");
        exit();
    }

    //If no event id was passed, back out (just in case)
    if (!isset($_POST['eventId'])) {
        header("Location: events.php");
        exit();
    }

    //Pull the attendance record from the db to check if they've already registered
    $eventId = (int)$_POST['eventId'];
    $memberId = (int)$_SESSION['userId'];
    $sql = "
    SELECT *
    FROM Attendance
    WHERE eveId = ?
    AND memId = ?
    ";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param(
        "ii",
        $eventId,
        $memberId
    );
    $stmt->execute();

    //If they're already registered, back out
    if ($stmt->get_result()->num_rows > 0) {

        $stmt->close();
        $conn->close();

        header(
            "Location: displayEvent.php?id=$eventId&alreadyregistered=1"
        );

        exit();
    }

    $stmt->close();

    //Record attendance for the member
    $sql = "
    INSERT INTO Attendance
    (eveId, memId)
    VALUES (?, ?)
    ";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param(
        "ii",
        $eventId,
        $memberId
    );
    if (!$stmt->execute()) {
        die("Registration failed: " . $stmt->error);
    }

    $stmt->close();

    //Update signed up users
    $sql = "
    UPDATE Events
    SET signedUp = signedUp + 1
    WHERE eventId = ?
    ";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param(
        "i",
        $eventId
    );
    if (!$stmt->execute()) {
        die("Failed to update signup count: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();

    header(
        "Location: displayEvent.php?id=$eventId&registered=1"
    );

    exit();

?>
