<?php

    //Load in session and db
    require_once 'session.php';
    require_once 'loaddb.php';

    //If the user isn't logged in, kick them back to the login
    if (!isset($_SESSION['loggedIn'])) {
        header("Location: login.php");
        exit();
    }

    //If the current account is not a user account, kick back to home page
    if ($_SESSION['accountType'] !== 'User') {
        header("Location: index.php");
        exit();
    }

    //If we didn't receive the event from the previous form, kick back to events
    if (!isset($_POST['eventId'])) {
        header("Location: events.php");
        exit();
    }

    //Setup sql query vars
    $eventId = (int)$_POST['eventId'];
    $memberId = (int)$_SESSION['userId'];

    //Pull user attendance record from the db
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

    //If the user hasn't registered, kick them back and display that 
    if ($stmt->get_result()->num_rows === 0) {

        $stmt->close();
        $conn->close();

        header(
            "Location: displayEvent.php?id=$eventId&notregistered=1"
        );

        exit();
    }

    $stmt->close();

    //Remove record from attendance 
    $sql = "
    DELETE FROM Attendance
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
    if (!$stmt->execute()) {
        die("Unregister failed: " . $stmt->error);
    }

    $stmt->close();

    //Update number of signed up users for the event (can't be negative) 
    $sql = "
    UPDATE Events
    SET signedUp = GREATEST(signedUp - 1, 0)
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
        "Location: displayEvent.php?id=$eventId&unregistered=1"
    );

    exit();

?>
