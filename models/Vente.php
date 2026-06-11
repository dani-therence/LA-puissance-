<?php
class Vente {
    private $conn;
    private $table = "vente";

    public $id;
    public $medicament_id;
    public $quantite;
    public $montant;
    public $date;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll($page = 1, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT v.*, m.nom as medicament_nom 
                  FROM " . $this->table . " v
                  INNER JOIN medicament m ON v.medicament_id = m.id
                  ORDER BY v.date DESC, v.created_at DESC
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
            $query = "SELECT stock_actuel, prix FROM medicament WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $this->medicament_id);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($row['stock_actuel'] < $this->quantite) {
                throw new Exception("Stock insuffisant");
            }
            
            $this->montant = $row['prix'] * $this->quantite;
            
            $query = "INSERT INTO " . $this->table . " (medicament_id, quantite, montant, date) VALUES (:medicament_id, :quantite, :montant, :date)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":medicament_id", $this->medicament_id);
            $stmt->bindParam(":quantite", $this->quantite);
            $stmt->bindParam(":montant", $this->montant);
            $stmt->bindParam(":date", $this->date);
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

    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_ventes,
                    SUM(montant) as chiffre_affaires,
                    SUM(quantite) as quantite_vendue,
                    DATE(date) as date_vente
                  FROM " . $this->table . "
                  WHERE date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                  GROUP BY DATE(date)
                  ORDER BY date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getTotalCA() {
        $query = "SELECT SUM(montant) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
}
