document.addEventListener("DOMContentLoaded", function () {
  const calendarEl = document.getElementById("calendar");

  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: "dayGridMonth",

    headerToolbar: {
      left: "prev,next today",
      center: "title",
      right: "dayGridMonth,timeGridWeek,listMonth",
    },

    // Events come from the database via calendar.php.
    // Clicking one opens its displayEvent.php page.
    events: calendarEvents, 
  });

  calendar.render();
});
