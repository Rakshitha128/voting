<?php
session_start();

// Check if the teacher is logged in
if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../routes/login_teacher.html");
    exit();
}

// Database connection
require('../api/connect.php');

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch candidates and their votes
$query = "SELECT student_id,photo, name,class,department, votes FROM students WHERE role = 2 ORDER BY votes DESC";
$result = $conn->query($query);

// Check if the query was successful
if (!$result) {
    die("Error executing query: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote Status</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
    <style>
        /* Add styling to make the table more readable */
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 20px; /* Add space inside cells */
            text-align: center;
        }
        th {
            background-color: grey;
        }
        tr:hover {
            background-color: grey;
        }
        img {
            max-height: 80px; /* Limit the image size */
            max-width: 80px;
        }
    </style>
</head>
<body>
<div id="headerSection">
    <a href="../routes/login_teacher.html"><button id="logoutbtn">Logout</button></a>
    <a href="../routes/dashboard_teacher.php"><button id="logoutbtn" style="float:left">Go Back</button></a>
    <h1>Vote Status</h1>
</div>
<hr>

<div id="bodySection">
    <center><br><br>
    <!-- Display vote status -->
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Student ID</th>
                <th>Photo</th>
                <th>Name</th>
                <th>Class</th>
                <th>Department</th>
                <th>Votes</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                    <td>
                        <?php if (!empty($row['photo'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($row['photo']); ?>" alt="Student Photo">
                        <?php else: ?>
                            <span>No Photo</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['class']); ?></td>
                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                    <td><?php echo htmlspecialchars($row['votes']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No candidates or votes found.</p>
    <?php endif; ?>
    </center>
</div>
</body>
</html>
