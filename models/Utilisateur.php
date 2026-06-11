<?php
class Utilisateur {
    private $conn;
    private $table = "utilisateur";

    public $id;
    public $nom;
    public $email;
    public $password;
    public $role;
    public $actif;
    public $avatar;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($email, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = ? AND actif = 1 LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row && password_verify($password, $row['password'])) {
            $this->id = $row['id'];
            $this->nom = $row['nom'];
            $this->email = $row['email'];
            $this->role = $row['role'];
            $this->avatar = $row['avatar'];
            
            $this->updateLastLogin();
            return true;
        }
        return false;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (nom, email, password, role) VALUES (:nom, :email, :password, :role)";
        $stmt = $this->conn->prepare($query);
        
        $hashedPassword = password_hash($this->password, PASSWORD_BCRYPT);
        
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":role", $this->role);
        
        return $stmt->execute();
    }

    public function readAll($page = 1, $perPage = 10, $search = '') {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT id, nom, email, role, actif, last_login, created_at FROM " . $this->table . " WHERE 1=1";
        
        if ($search) {
            $query .= " AND (nom LIKE :search OR email LIKE :search)";
        }
        
        $query .= " ORDER BY created_at DESC LIMIT :offset, :perPage";
        
        $stmt = $this->conn->prepare($query);
        
        if ($search) {
            $searchTerm = "%{$search}%";
            $stmt->bindParam(":search", $searchTerm);
        }
        
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->bindParam(":perPage", $perPage, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    public function count($search = '') {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE 1=1";
        
        if ($search) {
            $query .= " AND (nom LIKE :search OR email LIKE :search)";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($search) {
            $searchTerm = "%{$search}%";
            $stmt->bindParam(":search", $searchTerm);
        }
        
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->nom = $row['nom'];
            $this->email = $row['email'];
            $this->role = $row['role'];
            $this->actif = $row['actif'];
            $this->avatar = $row['avatar'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . " SET nom=:nom, email=:email, role=:role, actif=:actif WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":role", $this->role);
        $stmt->bindParam(":actif", $this->actif);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    public function updatePassword($newPassword) {
        $query = "UPDATE " . $this->table . " SET password=:password WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }

    public function generateResetToken() {
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        $query = "UPDATE " . $this->table . " SET reset_token=?, reset_token_expiry=? WHERE email=?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $token);
        $stmt->bindParam(2, $expiry);
        $stmt->bindParam(3, $this->email);
        
        if ($stmt->execute()) {
            return $token;
        }
        return false;
    }

    public function validateResetToken($token) {
        $query = "SELECT * FROM " . $this->table . " WHERE reset_token = ? AND reset_token_expiry > NOW() LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $token);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->id = $row['id'];
            $this->email = $row['email'];
            return true;
        }
        return false;
    }

    public function resetPassword($token, $newPassword) {
        if ($this->validateResetToken($token)) {
            $query = "UPDATE " . $this->table . " SET password=?, reset_token=NULL, reset_token_expiry=NULL WHERE id=?";
            $stmt = $this->conn->prepare($query);
            
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            $stmt->bindParam(1, $hashedPassword);
            $stmt->bindParam(2, $this->id);
            
            return $stmt->execute();
        }
        return false;
    }

    private function updateLastLogin() {
        $query = "UPDATE " . $this->table . " SET last_login = NOW() WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
    }

    public function emailExists($email) {
        $query = "SELECT id FROM " . $this->table . " WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function getStatsByRole() {
        $query = "SELECT role, COUNT(*) as count FROM " . $this->table . " WHERE actif = 1 GROUP BY role";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
