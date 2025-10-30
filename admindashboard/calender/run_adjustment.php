<?php
include '../dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $program_id = intval($_POST['program_id']);
    $batch_id   = intval($_POST['batch_id']); // using batch_id from your DB

    if (!$program_id || !$batch_id) {
        die("Program ID and Batch ID are required.");
    }

    // 1️⃣ Get total seats for this program
    $sql = "SELECT a_seats FROM programs WHERE program_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $program_id);
    $stmt->execute();
    $stmt->bind_result($total_seats);
    $stmt->fetch();
    $stmt->close();

    if (!$total_seats) {
        die("Program not found.");
    }

    // 2️⃣ Reject only unpaid/expired accepted students (NOT nulls)
    $mysqli->query("
        UPDATE applications
        SET status = 'rejected'
        WHERE program_id = $program_id
          AND status = 'accepted'
          AND tuition_fee_status IN ('unpaid', 'expired')
    ");

    // 3️⃣ Count how many accepted (only paid ones remain)
    $sql = "SELECT COUNT(*) FROM applications WHERE program_id = ? AND status = 'accepted'";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $program_id);
    $stmt->execute();
    $stmt->bind_result($accepted_count);
    $stmt->fetch();
    $stmt->close();

    $remaining_seats = $total_seats - $accepted_count;

    // 4️⃣ Fill remaining seats from shortlisted
    if ($remaining_seats > 0) {
        $sql = "
            UPDATE applications
            SET status = 'accepted',
                tuition_fee_status = 'unpaid',
                batch_id = ?
            WHERE program_id = ?
              AND status = 'shortlisted'
            ORDER BY merit_position ASC
            LIMIT $remaining_seats
        ";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ii", $batch_id, $program_id);
        $stmt->execute();
        $stmt->close();
    }

    echo "Auto adjustment completed for Program ID $program_id, Batch ID $batch_id";
}
?>
