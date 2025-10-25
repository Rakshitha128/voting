<?php
require('api/connect.php');

// Create blockchain_votes table
$sql_blockchain = "CREATE TABLE IF NOT EXISTS blockchain_votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    block_index INT NOT NULL,
    timestamp BIGINT NOT NULL,
    vote_data TEXT NOT NULL,
    previous_hash VARCHAR(64) NOT NULL,
    block_hash VARCHAR(64) NOT NULL,
    nonce INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create voting_session table
$sql_voting = "CREATE TABLE IF NOT EXISTS voting_session (
    id INT PRIMARY KEY DEFAULT 1,
    status ENUM('active', 'inactive') DEFAULT 'inactive',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

// Create results table
$sql_results = "CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    winner_name VARCHAR(255) NOT NULL,
    total_votes INT NOT NULL,
    blockchain_verified BOOLEAN DEFAULT 0,
    announced_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Execute queries
if ($conn->query($sql_blockchain) === TRUE) {
    echo "Blockchain table created successfully<br>";
} else {
    echo "Error creating blockchain table: " . $conn->error . "<br>";
}

if ($conn->query($sql_voting) === TRUE) {
    echo "Voting session table created successfully<br>";
    // Insert initial voting session record
    $conn->query("INSERT IGNORE INTO voting_session (id, status) VALUES (1, 'inactive')");
} else {
    echo "Error creating voting session table: " . $conn->error . "<br>";
}

if ($conn->query($sql_results) === TRUE) {
    echo "Results table created successfully<br>";
} else {
    echo "Error creating results table: " . $conn->error . "<br>";
}

$conn->close();
?>