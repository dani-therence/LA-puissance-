<?php
// Configuration globale des chemins
define('BASE_PATH', __DIR__);
define('BASE_URL', '/');

// Fonction helper pour les URLs
function url($path = '') {
    return BASE_URL . ltrim($path, '/');
}

// Fonction helper pour les chemins de fichiers
function path($file = '') {
    return BASE_PATH . '/' . ltrim($file, '/');
}
