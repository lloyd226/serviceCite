<?php

    require_once 'session.php';
    require_once 'loaddb.php';

    if (!isset($_SESSION['loggedIn'])) {
        header("Location: login.php");
        exit();
    }

    if ($_SESSION['accountType'] !== 'User') {
        header("Location: index.php");
        exit();
    }

    if (!isset($_POST['eventId'])) {
        header("Location: events.php");
        exit();
    }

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

    if ($stmt->get_result()->num_rows === 0) {

        $stmt->close();
        $conn->close();

        header(
            "Location: displayEvent.php?id=$eventId&notregistered=1"
        );

        exit();
    }

    $stmt->close();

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