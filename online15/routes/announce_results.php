<?php
session_start();

// Check if the teacher is logged in
if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../routes/login_teacher.html");
    exit();
}

// Database connection
require('../api/connect.php');

// Initialize the announcement status variable
$announcement_status = null;

// Handle result announcement
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fetch the winner (highest votes)
    $query = "SELECT name, votes FROM students WHERE role = 2 ORDER BY votes DESC LIMIT 1";
    $result = $conn->query($query);
    $winner = $result->fetch_assoc();

    if ($winner) {
        // Store the result in the results table
        $name = $winner['name'];
        $votes = $winner['votes'];
        $query = "INSERT INTO results (winner_name, total_votes) VALUES ('$name', '$votes')";
        $conn->query($query);
        // Set flag for results announced
        $announcement_status = 1;
    } else {
        $announcement_status = 0;
    }
}

// Fetch results status from the database
$query_status = "SELECT * FROM results ORDER BY announced_at DESC LIMIT 1";
$result_status = $conn->query($query_status);
$final_result = $result_status->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announce Results</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
</head>
<body>
<div id="headerSection">
    <a href="../routes/login_teacher.html"><button id="logoutbtn">Logout</button></a>
    <a href="../routes/dashboard_teacher.php"><button id="logoutbtn" style="float:left">Go Back</button></a>
    <h1>Announce Election Results</h1>
</div>
<hr>
    
<div id="bodySection">
    <center><br><br>

    <?php if ($announcement_status == 1): ?>
        <p>Results have already been announced.</p>
    <?php else: ?>
        <form method="POST">
            <button type="submit" style="width:30%">Announce Results</button>
        </form>
    <?php endif; ?>

    

    



<?php
// Add this to your results announcement page
require_once('../api/verify_results.php');

// Create a verifier instance
$verifier = new ResultVerifier($conn);

// Announce the results
$announcement = $verifier->announceResults();

if ($announcement['status']) {
    echo '<div class="success-message">
            <h2>Election Results</h2>
            <p>Winner: ' . $announcement['winner']['name'] . '</p>
            <p>Total Votes: ' . $announcement['winner']['votes'] . '</p>
            <p>✓ Verified by Blockchain</p>
          </div>';
} else {
    echo '<div class="error-message">
            Error: ' . $announcement['message'] . '
          </div>';
}
?>


<a href="dashboard_teacher.php">Back to Dashboard</a>
</center>
</div>
</body>
</html>