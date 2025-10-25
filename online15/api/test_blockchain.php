<?php
require_once('blockchain.php');
require_once('connect.php');

class BlockchainTester {
    private $blockchain;
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->blockchain = new Blockchain($conn);
    }

    public function runTests() {
        echo "Starting Blockchain Tests...\n\n";
        
        // Test 1: Add votes and verify chain
        $this->testVoteAddition();
        
        // Test 2: Verify vote integrity
        $this->testVoteIntegrity();
        
        // Test 3: Test double voting prevention
        $this->testDoubleVoting();
        
        // Test 4: Test vote counting
        $this->testVoteCounting();
    }

    private function testVoteAddition() {
        echo "Test 1: Adding Votes to Blockchain\n";
        echo "------------------------------------\n";
        
        // Add test votes
        $testVotes = [
            ['voter_id' => 'student1', 'candidate_id' => 'candidate1', 'department' => 'CS'],
            ['voter_id' => 'student2', 'candidate_id' => 'candidate2', 'department' => 'IT'],
            ['voter_id' => 'student3', 'candidate_id' => 'candidate1', 'department' => 'CS']
        ];
        
        foreach ($testVotes as $vote) {
            $success = $this->blockchain->addVote(
                $vote['voter_id'],
                $vote['candidate_id'],
                $vote['department']
            );
            
            echo "Adding vote: Voter={$vote['voter_id']}, Candidate={$vote['candidate_id']}\n";
            echo "Result: " . ($success ? "Success" : "Failed") . "\n";
        }
        
        // Print the current blockchain state
        $this->printBlockchainState();
    }

    private function testVoteIntegrity() {
        echo "\nTest 2: Verifying Vote Integrity\n";
        echo "------------------------------------\n";
        
        $isValid = $this->blockchain->isValidChain();
        echo "Blockchain integrity check: " . ($isValid ? "PASSED" : "FAILED") . "\n";
        
        if ($isValid) {
            echo "All blocks are properly linked and hashes are valid.\n";
        } else {
            echo "WARNING: Chain integrity compromised!\n";
        }
    }

    private function testDoubleVoting() {
        echo "\nTest 3: Double Voting Prevention\n";
        echo "------------------------------------\n";
        
        $voterId = "student1";
        echo "Checking if voter '$voterId' has voted: ";
        $hasVoted = $this->blockchain->hasVoted($voterId);
        echo ($hasVoted ? "Yes" : "No") . "\n";
        
        // Try to vote again with the same ID
        if ($hasVoted) {
            echo "Attempting to vote again with same ID...\n";
            $result = $this->blockchain->addVote($voterId, 'candidate1', 'CS');
            echo "Second vote attempt: " . ($result ? "FAILED - Security Issue!" : "Blocked - Working Correctly") . "\n";
        }
    }

    private function testVoteCounting() {
        echo "\nTest 4: Vote Counting Verification\n";
        echo "------------------------------------\n";
        
        // Count votes for each candidate
        $candidates = ['candidate1', 'candidate2'];
        foreach ($candidates as $candidateId) {
            $votes = $this->blockchain->getVotesForCandidate($candidateId);
            echo "Candidate $candidateId total votes: $votes\n";
        }
    }

    private function printBlockchainState() {
        echo "\nCurrent Blockchain State:\n";
        echo "-------------------------\n";
        
        $history = $this->blockchain->getVoteHistory();
        foreach ($history as $index => $vote) {
            echo "Block " . ($index + 1) . ":\n";
            echo "Timestamp: " . $vote['timestamp'] . "\n";
            echo "Department: " . $vote['department'] . "\n";
            echo "Block Hash: " . substr($vote['block_hash'], 0, 15) . "...\n\n";
        }
    }
}

// Run the tests
try {
    $tester = new BlockchainTester($conn);
    $tester->runTests();
} catch (Exception $e) {
    echo "Error during testing: " . $e->getMessage() . "\n";
}
?>