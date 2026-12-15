<?php
require_once "session.php";
require_once "loaddb.php";

$result = $conn->query("SELECT eventId, eventName, date, time FROM Events ORDER BY date ASC");

$calendarEvents = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $hasTime = !empty($row['time']);

        $calendarEvents[] = [
            "id"     => $row['eventId'],
            "title"  => $row['eventName'],
            "start"  => $hasTime ? $row['date'] . "T" . $row['time'] : $row['date'],
            "allDay" => !$hasTime,
            "url"    => "displayEvent.php?id=" . $row['eventId'],
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />

    <title>My Calendar</title>

    <link
      href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.css"
      rel="stylesheet"
    />

    <style>
      #calendar {
        max-width: 1100px;
        margin: 40px auto;
        padding: 20px;
        padding-top: 50px;
      }
      body {
        margin: 0;
        font-family: Arial, sans-serif;
      }
		.fc-event-time, 
		.fc-event-title {
			color: black;
			text-decoration: none !important;
		}
		.fc-daygrid-event-dot {
			    border: 4px solid black;
		}
		.fc-daygrid-event {
			white-space: wrap
		}
    </style>

	
  </head>

  <body>

    <?php include 'header.php'; ?>

    <div id="calendar"></div>

    <script>
      const calendarEvents = <?php echo json_encode($calendarEvents, JSON_HEX_TAG | JSON_HEX_AMP); ?>;
    </script>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.js"></script>

    <script src="calendar.js"></script>

    <?php include 'footer.php'; ?>
  </body>
</html>