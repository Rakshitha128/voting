<?php
session_start();

// Check if the teacher is logged in
if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../routes/login_teacher.html");
    exit();
}

// Fetch teacher details from the session
$teacher_id = $_SESSION['teacher_id'];
$teacher_name = $_SESSION['teacher_name'];
$teacher_department = $_SESSION['department'];  // Fetch the department from the session
$teacher_photo = $_SESSION['photo'];  // Fetch the photo filename from the session
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
    <style>
        /* Add your custom styles here */
        #Profile {
            background-color: #171c48;
            padding: 20px;
            text-align: left;
            color: white;
            height: 250px;
            font-size: 20px;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }

        #Profile {
            width: 55%;
            float: left;
        }

        #headerSection, #menuSection, #bodySection {
            margin: 20px;
        }

        #menuSection {
            margin-top: 20px;
            text-align: center;
            width:30%;
            float:right;
        }

        #menuLinks {
            display: none; /* Initially hide the links */
            margin-top: 30px;
        }

        .menuButton {
            display: block;
            background-color: grey;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            margin: 10px auto;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            cursor: pointer;
            width: 200px;
            text-align: center;
        }

        .menuButton:hover {
            background-color: grey;
        }

        #menuToggleBtn {
            background-color: #828dff;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 18px;
        }

        #menuToggleBtn:hover {
            background-color: #828dff;
        }

    </style>
    <script>
        // Function to toggle the visibility of menu links
        function toggleMenu() {
            const menuLinks = document.getElementById('menuLinks');
            if (menuLinks.style.display === 'none' || menuLinks.style.display === '') {
                menuLinks.style.display = 'block';
            } else {
                menuLinks.style.display = 'none';
            }
        }
    </script>
</head>
<body>
    <div id="mainSection">
        <center>
            <div id="headerSection">
                <a href="login_teacher.html"><button id="logoutbtn">Logout</button></a>
                <a href="../"><button id="logoutbtn" style="float:left">Home</button></a>
                <h1>Faculty Coordinator Panel </h1>
            </div>
        </center>
        <hr>
        <div id="mainpanel">
            <div id="Profile">
            <?php if (!empty($teacher_photo)): ?>
                    <img   style="float:right" src= "../uploads/<?php echo htmlspecialchars($teacher_photo); ?>" height="150" width="150"><br><br>
                    <?php endif; ?>
                <b>Name:</b> <?php echo htmlspecialchars($teacher_name); ?><br><br>
                <b>Teacher ID:</b> <?php echo htmlspecialchars($teacher_id); ?><br><br>
                
                <!-- Only display department if it's available -->
                <?php if (!empty($teacher_department)): ?>
                    <b>Department:</b> <?php echo htmlspecialchars($teacher_department); ?><br><br>
                <?php endif; ?>
            </div>

            <!-- Menu Section -->
            <div id="menuSection">
                <button id="menuToggleBtn" onclick="toggleMenu()">Monitor and Guide Voting</button>
                <div id="menuLinks">
                    <a href="verify_voters.php" class="menuButton">Verify or Reject Students</a>
                    <a href="../api/manage_voting.php" class="menuButton">Manage Voting</a>
                    <a href="view_vote_status.php" class="menuButton">View Vote Status</a>
                    <a href="announce_results.php" class="menuButton">Announce Results</a>
                </div>
            
<br><br><br><br><br>

<?php
// Add this to your teacher's dashboard or create a new file like verify_votes.php
require_once('../api/verify_results.php');

// Create a new verifier instance
$verifier = new ResultVerifier($conn);

// Run the verification
$verification = $verifier->verifyVotes();

// Display the results
if ($verification['status']) {
    echo '<div class="alert alert-success">
            All votes are verified and secure in the blockchain
          </div>';
} else {
    echo '<div class="alert alert-danger">
            Warning: ' . $verification['message'] . '
          </div>';
}
?>

</div>
        </div>
    </div>
</body>
</html>
