<?php 
session_start();
include("connect.php");
require_once("blockchain.php");

// Initialize blockchain
$blockchain = new Blockchain($conn);

$votes = $_POST['cvotes'];
$total_votes = $votes + 1;
$cid = $_POST['cid'];
$uid = $_SESSION['userdata']['id'];
$department = $_SESSION['userdata']['department'];

// Check if voting is allowed
$voting_query = "SELECT status FROM voting_session WHERE id = 1";
$voting_result = $conn->query($voting_query);
$voting_status = ($voting_result && $row = $voting_result->fetch_assoc()) ? $row['status'] : 'inactive';

if ($voting_status !== 'active') {
    echo '
    <script>
    alert("Voting is not currently active!");
    window.location ="../routes/dashboard_student.php";
    </script>';
    exit();
}

// Check if user has already voted in blockchain
if ($blockchain->hasVoted($uid)) {
    echo '
    <script>
    alert("You have already voted! This was detected in the blockchain.");
    window.location ="../routes/dashboard_student.php";
    </script>';
    exit();
}

// Add vote to blockchain
if ($blockchain->addVote($uid, $cid, $department)) {
    // Update traditional database
    $update_votes = mysqli_query($conn, "UPDATE students SET votes='$total_votes' WHERE id='$cid'");
    $update_user_status = mysqli_query($conn, "UPDATE students SET status=1 WHERE id='$uid'");
    
    if ($update_votes && $update_user_status) {
        // Update session
        $_SESSION['userdata']['status'] = 1;
        
        // Fetch updated candidate data
        $candidates = mysqli_query($conn, "SELECT * FROM students WHERE role=2");
        $_SESSION['candidatesdata'] = mysqli_fetch_all($candidates, MYSQLI_ASSOC);
        
        echo '
        <script>
        alert("Vote recorded successfully in blockchain!");
        window.location ="../routes/dashboard_student.php";
        </script>';
    }
} else {
    echo '
    <script>
    alert("Error recording vote in blockchain!");
    window.location ="../routes/dashboard_student.php";
    </script>';
}
?>