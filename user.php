<?php
/*
 * User Class
 * This class is used for database related (connect fetch, and insert) operations
 * @author    Prasanga Dhakal
 */
require_once __DIR__ . '/includes/db.php';

class User{

    private $db;
    private $dbHost;
    private $dbUsername;
    private $dbPassword;
    private $dbName;
    private $userTbl    = "users";

    public function __construct(){
        // Database settings come from the environment so credentials are not
        // stored in the repository. The defaults match config.php.
        $this->dbHost     = getenv('TOURBY_DB_HOST') ?: 'localhost';
        $this->dbUsername = getenv('TOURBY_DB_USER') ?: 'root';
        $this->dbPassword = getenv('TOURBY_DB_PASSWORD') ?: '';
        $this->dbName     = getenv('TOURBY_DB_NAME') ?: 'db_weguide';

        if(!isset($this->db)){
            // Connect to the database
            $conn = new mysqli($this->dbHost, $this->dbUsername, $this->dbPassword, $this->dbName);
            if($conn->connect_error){
                die("Failed to connect with MySQL: " . $conn->connect_error);
            }else{
                $this->db = $conn;
            }
        }
    }

    /*
     * Returns rows from the database based on the conditions
     * @param string name of the table
     * @param array select, where, order_by, limit and return_type conditions
     */
    public function getRows($conditions = array()){
        $sql = 'SELECT ';
        $sql .= array_key_exists("select",$conditions)?$conditions['select']:'*';
        $sql .= ' FROM '.$this->userTbl;

        $params = array();
        if(array_key_exists("where",$conditions)){
            $clauses = array();
            foreach($conditions['where'] as $key => $value){
                $clauses[] = $key.' = ?';
                $params[] = $value;
            }
            $sql .= ' WHERE '.implode(' AND ', $clauses);
        }

        if(array_key_exists("order_by",$conditions)){
            $sql .= ' ORDER BY '.$conditions['order_by'];
        }

        if(array_key_exists("start",$conditions) && array_key_exists("limit",$conditions)){
            $sql .= ' LIMIT ?, ?';
            $params[] = (int)$conditions['start'];
            $params[] = (int)$conditions['limit'];
        }elseif(!array_key_exists("start",$conditions) && array_key_exists("limit",$conditions)){
            $sql .= ' LIMIT ?';
            $params[] = (int)$conditions['limit'];
        }

        $data = '';
        $returnType = (array_key_exists("return_type",$conditions) && $conditions['return_type'] != 'all')
            ? $conditions['return_type'] : 'all';

        if($returnType === 'count'){
            $stmt = db_run_statement($this->db, $sql, $params);
            if(!$stmt){
                return false;
            }
            $stmt->store_result();
            $data = $stmt->num_rows;
            $stmt->close();
        }elseif($returnType === 'single'){
            $rows = db_all($this->db, $sql, $params);
            if($rows !== false && !empty($rows)){
                $data = $rows[0];
            }
        }elseif($returnType === 'all'){
            $rows = db_all($this->db, $sql, $params);
            if($rows !== false){
                $data = $rows;
            }
        }
        return !empty($data)?$data:false;
    }

    /*
     * Find an active account by email address.
     */
    public function findByEmail($email){
        $row = db_one($this->db, 'SELECT * FROM '.$this->userTbl.' WHERE email = ? AND status = 1 LIMIT 1', array($email));
        return $row ? $row : false;
    }

    /*
     * Replace the stored password hash for a user.
     */
    public function updatePasswordHash($id, $hash){
        return db_exec($this->db, 'UPDATE '.$this->userTbl.' SET password = ? WHERE id = ?', array($hash, (int)$id));
    }

    /*
     * Verify credentials and transparently upgrade legacy MD5 hashes.
     * Returns the user row on success, or false when authentication fails.
     */
    public function authenticate($email, $password){
        $user = $this->findByEmail($email);
        if(!$user){
            return false;
        }
        $stored = $user['password'];
        $valid = password_verify($password, $stored);
        $isLegacyMd5 = (strlen($stored) === 32 && ctype_xdigit($stored));
        if(!$valid && $isLegacyMd5){
            $valid = hash_equals(strtolower($stored), md5($password));
        }
        if(!$valid){
            return false;
        }
        if($isLegacyMd5 || password_needs_rehash($stored, PASSWORD_DEFAULT)){
            $this->updatePasswordHash($user['id'], password_hash($password, PASSWORD_DEFAULT));
        }
        return $user;
    }

    /*
     * Insert data into the database
     * @param string name of the table
     * @param array the data for inserting into the table
     */
    public function insert($data){
        if(!empty($data) && is_array($data)){
            $columns = array_keys($data);
            $placeholders = implode(', ', array_fill(0, count($columns), '?'));
            $sql = 'INSERT INTO '.$this->userTbl.' ('.implode(', ', $columns).') VALUES ('.$placeholders.')';
            if(!db_exec($this->db, $sql, array_values($data))){
                return false;
            }
            return $this->db->insert_id;
        }else{
            return false;
        }
    }
    public function getLastIndex()
    {
        return $this->db->insert_id;
    }
}
