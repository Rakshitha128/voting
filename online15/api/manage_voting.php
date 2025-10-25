<?php
session_start();

// Check if the teacher is logged in
if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../routes/login_teacher.html");
    exit();
}

// Database connection
require('../api/connect.php');

// Initialize variables
$message = "";
$voting_status = "unknown";

// Handle voting session management
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $status = ($action === 'start') ? 'active' : 'inactive';

    // Update the voting session status
    $query = "UPDATE voting_session SET status = ? WHERE id = 1";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param("s", $status);
        if ($stmt->execute()) {
            $message = ($status === 'active') ? "Voting session started." : "Voting session stopped.";
        } else {
            $message = "Failed to execute query: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "Failed to prepare query: " . $conn->error;
    }

    // Redirect to the same page with a GET request to prevent form resubmission
    header("Location: manage_voting.php?message=" . urlencode($message));
    exit();
}

// Fetch current voting status
$query = "SELECT status FROM voting_session WHERE id = 1";
$result = $conn->query($query);

if ($result && $row = $result->fetch_assoc()) {
    $voting_status = $row['status'];
} else {
    $message = "Failed to retrieve voting status.";
}

// Retrieve message from the URL if available
if (isset($_GET['message'])) {
    $message = $_GET['message'];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Voting</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
</head>
<body>
<div id="headerSection">
    <a href="../routes/login_teacher.html"><button id="logoutbtn">Logout</button></a>
    <a href="../routes/dashboard_teacher.php"><button id="logoutbtn" style="float:left">Go Back</button></a>
    <h1>Manage Voting Process</h1>
</div>
<hr>
<div id="bodySection">
    <center>
        <br><br><br>
        <p>Current Status: <strong><?php echo htmlspecialchars($voting_status); ?></strong></p>

        <form method="POST">
            <?php if ($voting_status === 'inactive' || $voting_status === 'unknown'): ?>
                <button type="submit" name="action" value="start" style="width:30%">Start Voting</button>
            <?php else: ?>
                <button type="submit" name="action" value="stop" style="width:30%">Stop Voting</button>
            <?php endif; ?>
        </form>

        <p><?php echo htmlspecialchars($message); ?></p>
    </center>
</div>
</body>
</html>
