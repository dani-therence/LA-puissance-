<?php
class Medicament {
    private $conn;
    private $table = "medicament";

    public $id;
    public $nom;
    public $categorie;
    public $stock_actuel;
    public $seuil_min;
    public $date_expiration;
    public $prix;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll($page = 1, $perPage = 10, $search = '', $categorie = '') {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT * FROM " . $this->table . " WHERE 1=1";
        
        if ($search) {
            $query .= " AND nom LIKE :search";
        }
        if ($categorie) {
            $query .= " AND categorie = :categorie";
        }
        
        $query .= " ORDER BY nom LIMIT :offset, :perPage";
        
        $stmt = $this->conn->prepare($query);
        
        if ($search) {
            $searchTerm = "%{$search}%";
            $stmt->bindParam(":search", $searchTerm);
        }
        if ($categorie) {
            $stmt->bindParam(":categorie", $categorie);
        }
        
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->bindParam(":perPage", $perPage, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    public function count($search = '', $categorie = '') {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE 1=1";
        
        if ($search) {
            $query .= " AND nom LIKE :search";
        }
        if ($categorie) {
            $query .= " AND categorie = :categorie";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($search) {
            $searchTerm = "%{$search}%";
            $stmt->bindParam(":search", $searchTerm);
        }
        if ($categorie) {
            $stmt->bindParam(":categorie", $categorie);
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
            $this->categorie = $row['categorie'];
            $this->stock_actuel = $row['stock_actuel'];
            $this->seuil_min = $row['seuil_min'];
            $this->date_expiration = $row['date_expiration'];
            $this->prix = $row['prix'];
            return true;
        }
        return false;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (nom, categorie, stock_actuel, seuil_min, date_expiration, prix) VALUES (:nom, :categorie, :stock, :seuil, :expiration, :prix)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":categorie", $this->categorie);
        $stmt->bindParam(":stock", $this->stock_actuel);
        $stmt->bindParam(":seuil", $this->seuil_min);
        $stmt->bindParam(":expiration", $this->date_expiration);
        $stmt->bindParam(":prix", $this->prix);
        
        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE " . $this->table . " SET nom=:nom, categorie=:categorie, stock_actuel=:stock, seuil_min=:seuil, date_expiration=:expiration, prix=:prix WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":categorie", $this->categorie);
        $stmt->bindParam(":stock", $this->stock_actuel);
        $stmt->bindParam(":seuil", $this->seuil_min);
        $stmt->bindParam(":expiration", $this->date_expiration);
        $stmt->bindParam(":prix", $this->prix);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }

    public function updateStock($quantite) {
        $query = "UPDATE " . $this->table . " SET stock_actuel = stock_actuel + ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $quantite);
        $stmt->bindParam(2, $this->id);
        return $stmt->execute();
    }

    public function getAlertes() {
        $query = "SELECT *, 
                  CASE 
                    WHEN stock_actuel <= seuil_min THEN 'rupture'
                    WHEN DATEDIFF(date_expiration, CURDATE()) <= 30 THEN 'expiration'
                    ELSE NULL
                  END as type_alerte
                  FROM " . $this->table . "
                  WHERE stock_actuel <= seuil_min OR DATEDIFF(date_expiration, CURDATE()) <= 30
                  ORDER BY stock_actuel ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getCategories() {
        $query = "SELECT DISTINCT categorie FROM " . $this->table . " ORDER BY categorie";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_medicaments,
                    SUM(stock_actuel) as stock_total,
                    SUM(CASE WHEN stock_actuel <= seuil_min THEN 1 ELSE 0 END) as ruptures,
                    SUM(CASE WHEN DATEDIFF(date_expiration, CURDATE()) <= 30 THEN 1 ELSE 0 END) as expirations
                  FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
