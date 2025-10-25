<?php
require_once('blockchain.php');
require_once('connect.php');

class ResultVerifier {
    private $blockchain;
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->blockchain = new Blockchain($conn);
    }

    public function verifyVotes() {
        if (!$this->blockchain->isValidChain()) {
            return [
                'status' => false,
                'message' => 'Blockchain integrity check failed'
            ];
        }

        // Get all candidates
        $query = "SELECT id, votes FROM students WHERE role = 2";
        $result = $this->conn->query($query);

        while ($candidate = $result->fetch_assoc()) {
            $blockchain_votes = $this->blockchain->getVotesForCandidate($candidate['id']);
            if ($blockchain_votes != $candidate['votes']) {
                return [
                    'status' => false,
                    'message' => "Vote mismatch detected for candidate ID {$candidate['id']}"
                ];
            }
        }

        return [
            'status' => true,
            'message' => 'All votes verified successfully'
        ];
    }

    public function announceResults() {
        $verification = $this->verifyVotes();
        if (!$verification['status']) {
            return $verification;
        }

        // Get winner
        $query = "SELECT name, votes FROM students WHERE role = 2 ORDER BY votes DESC LIMIT 1";
        $result = $this->conn->query($query);
        $winner = $result->fetch_assoc();

        if (!$winner) {
            return [
                'status' => false,
                'message' => 'No candidates found'
            ];
        }

        // Record results
        $query = "INSERT INTO results (winner_name, total_votes, blockchain_verified) VALUES (?, ?, 1)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("si", $winner['name'], $winner['votes']);

        if ($stmt->execute()) {
            return [
                'status' => true,
                'message' => 'Results announced successfully',
                'winner' => $winner
            ];
        } else {
            return [
                'status' => false,
                'message' => 'Error recording results'
            ];
        }
    }
}
?>