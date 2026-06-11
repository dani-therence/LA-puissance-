<?php
class Sortie {
    private $conn;
    private $table = "sortie";

    public $id;
    public $medicament_id;
    public $quantite;
    public $date;
    public $motif;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll($page = 1, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT s.*, m.nom as medicament_nom 
                  FROM " . $this->table . " s
                  INNER JOIN medicament m ON s.medicament_id = m.id
                  ORDER BY s.date DESC, s.created_at DESC
                  LIMIT :offset, :perPage";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->bindParam(":perPage", $perPage, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function create() {
        $this->conn->beginTransaction();
        
        try {
            $query = "SELECT stock_actuel FROM medicament WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $this->medicament_id);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($row['stock_actuel'] < $this->quantite) {
                throw new Exception("Stock insuffisant");
            }
            
            $query = "INSERT INTO " . $this->table . " (medicament_id, quantite, date, motif) VALUES (:medicament_id, :quantite, :date, :motif)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":medicament_id", $this->medicament_id);
            $stmt->bindParam(":quantite", $this->quantite);
            $stmt->bindParam(":date", $this->date);
            $stmt->bindParam(":motif", $this->motif);
            $stmt->execute();
            
            $query = "UPDATE medicament SET stock_actuel = stock_actuel - :quantite WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":quantite", $this->quantite);
            $stmt->bindParam(":id", $this->medicament_id);
            $stmt->execute();
            
            $this->conn->commit();
            return true;
        } catch(Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
