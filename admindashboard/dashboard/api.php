<?php
header("Content-Type: application/json");
$host = "localhost"; // DB host
$user = "root";      // DB user
$pass = "";          // DB password
$db   = "dbtuts";    // Your DB

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Example stats
$data = [];

// Application completion rate
$res = $conn->query("SELECT 
    (SUM(is_submitted)/COUNT(*))*100 AS completion_rate 
    FROM applicants");
$data['completion_rate'] = round($res->fetch_assoc()['completion_rate'], 2);

// Enrollment count per program
$res = $conn->query("SELECT p.program_name, COUNT(a.application_id) AS total 
    FROM applications a 
    JOIN programs p ON a.program_id=p.program_id 
    -- WHERE a.status='accepted'
    GROUP BY p.program_id");
$data['enrollments'] = [];
while($row = $res->fetch_assoc()) { 


    $data['enrollments'][] = $row; 

}
// Academic calendar events
$res = $conn->query("SELECT event_id, title, description, event_type, system_phase, batch, start_date, end_date, visibility 
                     FROM academic_calendar 
                     ORDER BY start_date ASC");

$data['calendar_events'] = [];
while($row = $res->fetch_assoc()) {
    $data['calendar_events'][] = $row;
}
// Leads by Sources
$res = $conn->query("
    SELECT ref_source AS source, COUNT(*) AS total
    FROM applicants
    WHERE ref_source IS NOT NULL
    GROUP BY ref_source
");
$data['leads_by_sources'] = [];
while ($row = $res->fetch_assoc()) {
    $data['leads_by_sources'][] = $row;
}


// Inquiries (from `contactus` table)
$res = $conn->query("SELECT name, status FROM contactus ORDER BY id DESC LIMIT 5");
$data['inquiries'] = [];
while($row = $res->fetch_assoc()) { $data['inquiries'][] = $row; }
// Application status distribution
$res = $conn->query("SELECT status, COUNT(*) AS total FROM applications GROUP BY status");
$data['status_distribution'] = [];
while ($row = $res->fetch_assoc()) {
    $data['status_distribution'][] = $row;
}


echo json_encode($data);
$conn->close();
?>
