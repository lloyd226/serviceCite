<?php require_once "session.php";?>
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
    </style>
  </head>

  <body>
    <?php include 'header.php'; ?>

    <div id="calendar"></div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.js"></script>

    <script src="calendar.js"></script>

    <?php include 'footer.php'; ?>
  </body>
</html>
