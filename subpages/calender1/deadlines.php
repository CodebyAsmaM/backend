

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Calendar Example</title>
    <link rel="stylesheet" href="deadlines.css">
    <link rel="stylesheet" href="../header_cards.css">

    <!-- ✅ FullCalendar v6 CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.8/main.min.css">
    
    <!-- ✅ Custom CSS -->
    <style>
      
    </style>
</head>
<body>
     <!----------------------------------Navbar ------------------------------------------------------->
     <?php include '../../navbar.php'; ?>
    <!------------------------------------Heading---------------------------------->
    <div class="header">
        <h1>Deadlines</h1>
    </div>


    <div id="calendar"></div>

    <!-- ✅ Table of Deadlines -->
    <h2>List of Deadlines</h2>
    <table class="deadline">
        <thead>
            <tr>
                <th>Deadline Title</th>
                <th>Deadline Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Example: Fetching deadlines from database
            include '../../dbconnection.php';
            $sql = "SELECT event_id, title, start_date,end_date FROM academic_calendar";
            $result = $mysqli->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr >
                            <td >" . $row['title'] . "</td>
                             <td >" . $row['start_date'] . "</td>
                              <td >" . $row['end_date'] . "</td>
                         
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No deadlines found</td></tr>";
            }

            $mysqli->close();
            ?>
        </tbody>
    </table>

    <!-- ✅ FullCalendar v6 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.15/index.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.15/index.global.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.15/index.global.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.15/index.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth', // ✅ Month grid view
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: 'fetchevents.php', // ✅ Fetch events from database
                editable: true,
                selectable: true,
                eventClick: function(info) {
                    // Redirect to managedeadlines.php when event title is clicked
                    window.location.href = "../../admindashboard/calender/managedeadlines.php";
                    // You can also pass event id here if required
                    // window.location.href = "../../admindashboard/calender/managedeadlines.php?id=" + info.event.id;
                }
            });

            calendar.render();
        });
    </script>
     <!----------------------------------FooterSection -------------------------------------------------->
     <?php include '../../footer.php'; ?>
</body>
</html>


   