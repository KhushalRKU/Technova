<?php
/**
 * Database Connection Class
 */

class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $user = DB_USER;
    private $password = DB_PASS;
    private $conn;

    // Connect to database
    public function connect() {
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name);

        // Check connection
        if ($this->conn->connect_error) {
            die('Connection Error: ' . $this->conn->connect_error);
        }

        // Set charset
        $this->conn->set_charset("utf8mb4");

        return $this->conn;
    }

    // Get connection
    public function getConnection() {
        if (!$this->conn) {
            $this->connect();
        }
        return $this->conn;
    }

    // Close connection
    public function closeConnection() {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    // Execute query
    public function query($sql) {
        return $this->conn->query($sql);
    }

    // Prepare statement
    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }

    // Last inserted ID
    public function lastInsertId() {
        return $this->conn->insert_id;
    }

    // Affected rows
    public function affectedRows() {
        return $this->conn->affected_rows;
    }

    // Get error
    public function getError() {
        return $this->conn->error;
    }

    // Begin transaction
    public function beginTransaction() {
        return $this->conn->begin_transaction();
    }

    // Commit transaction
    public function commit() {
        return $this->conn->commit();
    }

    // Rollback transaction
    public function rollback() {
        return $this->conn->rollback();
    }

    // Execute with parameters
    public function executeQuery($sql, $params = array(), $types = '') {
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return false;
        }

        if (!empty($params)) {
            if (empty($types)) {
                // Auto-detect types if not provided
                $types = '';
                foreach ($params as $param) {
                    if (is_int($param)) {
                        $types .= 'i';
                    } elseif (is_float($param)) {
                        $types .= 'd';
                    } else {
                        $types .= 's';
                    }
                }
            }
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        return $stmt;
    }
}

// Create global database instance
$db = new Database();
$db->connect();
?>
