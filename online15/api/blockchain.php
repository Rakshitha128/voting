<?php
class Block {
    public $index;
    public $timestamp;
    public $vote;
    public $previousHash;
    public $hash;
    public $nonce;

    public function __construct($index, $vote, $previousHash) {
        $this->index = $index;
        $this->timestamp = time();
        $this->vote = $vote;
        $this->previousHash = $previousHash;
        $this->nonce = 0;
        $this->hash = $this->calculateHash();
    }

    public function calculateHash() {
        return hash('sha256', 
            $this->index . 
            $this->timestamp . 
            json_encode($this->vote) . 
            $this->previousHash . 
            $this->nonce
        );
    }

    public function mineBlock($difficulty) {
        while (substr($this->hash, 0, $difficulty) !== str_repeat("0", $difficulty)) {
            $this->nonce++;
            $this->hash = $this->calculateHash();
        }
    }
}

class VoteData {
    public $voter_id;
    public $candidate_id;
    public $timestamp;
    public $department;

    public function __construct($voter_id, $candidate_id, $department) {
        $this->voter_id = hash('sha256', $voter_id); // Hash voter ID for privacy
        $this->candidate_id = $candidate_id;
        $this->timestamp = time();
        $this->department = $department;
    }
}

class Blockchain {
    private $chain;
    private $difficulty;
    private $db_conn;
    
    public function __construct($db_conn, $difficulty = 4) {
        $this->chain = [];
        $this->difficulty = $difficulty;
        $this->db_conn = $db_conn;
        $this->loadChainFromDB();
        if (empty($this->chain)) {
            $this->createGenesisBlock();
        }
    }

    private function createGenesisBlock() {
        $genesisVote = new VoteData("genesis", "genesis", "system");
        $block = new Block(0, $genesisVote, "0");
        $this->chain[] = $block;
        $this->saveBlockToDB($block);
    }

    public function getLatestBlock() {
        return end($this->chain);
    }

    public function addVote($voter_id, $candidate_id, $department) {
        $vote = new VoteData($voter_id, $candidate_id, $department);
        $previousBlock = $this->getLatestBlock();
        $newBlock = new Block(count($this->chain), $vote, $previousBlock->hash);
        $newBlock->mineBlock($this->difficulty);
        
        if ($this->isValidBlock($newBlock, $previousBlock)) {
            $this->chain[] = $newBlock;
            $this->saveBlockToDB($newBlock);
            return true;
        }
        return false;
    }

    private function saveBlockToDB($block) {
        $stmt = $this->db_conn->prepare("
            INSERT INTO blockchain_votes 
            (block_index, timestamp, vote_data, previous_hash, block_hash, nonce) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param(
            "iisssi",
            $block->index,
            $block->timestamp,
            json_encode($block->vote),
            $block->previousHash,
            $block->hash,
            $block->nonce
        );
        
        return $stmt->execute();
    }

    public function loadChainFromDB() {
        $query = "SELECT * FROM blockchain_votes ORDER BY block_index ASC";
        $result = $this->db_conn->query($query);
        
        $this->chain = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $block = new Block(
                    $row['block_index'],
                    json_decode($row['vote_data']),
                    $row['previous_hash']
                );
                $block->timestamp = $row['timestamp'];
                $block->hash = $row['block_hash'];
                $block->nonce = $row['nonce'];
                $this->chain[] = $block;
            }
        }
    }

    public function isValidChain() {
        for ($i = 1; $i < count($this->chain); $i++) {
            $currentBlock = $this->chain[$i];
            $previousBlock = $this->chain[$i - 1];

            if (!$this->isValidBlock($currentBlock, $previousBlock)) {
                return false;
            }
        }
        return true;
    }

    private function isValidBlock($currentBlock, $previousBlock) {
        if ($currentBlock->previousHash !== $previousBlock->hash) {
            return false;
        }

        if ($currentBlock->hash !== $currentBlock->calculateHash()) {
            return false;
        }

        return true;
    }

    public function getVotesForCandidate($candidate_id) {
        $votes = 0;
        foreach ($this->chain as $block) {
            if ($block->index === 0) continue; // Skip genesis block
            if ($block->vote->candidate_id === $candidate_id) {
                $votes++;
            }
        }
        return $votes;
    }

    public function hasVoted($voter_id) {
        $hashedVoterId = hash('sha256', $voter_id);
        foreach ($this->chain as $block) {
            if ($block->index === 0) continue; // Skip genesis block
            if ($block->vote->voter_id === $hashedVoterId) {
                return true;
            }
        }
        return false;
    }

    public function getVoteHistory() {
        $history = [];
        foreach ($this->chain as $block) {
            if ($block->index === 0) continue; // Skip genesis block
            $history[] = [
                'timestamp' => date('Y-m-d H:i:s', $block->timestamp),
                'department' => $block->vote->department,
                'block_hash' => $block->hash
            ];
        }
        return $history;
    }
}
?>