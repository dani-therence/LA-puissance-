<?php
require_once '../../config/database.php';
require_once '../../models/Medicament.php';

$database = new Database();
$db = $database->getConnection();
$medicament = new Medicament($db);

$medicament->id = isset($_GET['id']) ? $_GET['id'] : die('ID manquant');

if ($medicament->delete()) {
    header("Location: index.php");
} else {
    echo "Erreur lors de la suppression";
}
