<?php
session_start();

class Auth {
    public static function login($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_nom'] = $user->nom;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_role'] = $user->role;
        $_SESSION['user_avatar'] = $user->avatar;
        $_SESSION['logged_in'] = true;
    }

    public static function logout() {
        session_unset();
        session_destroy();
    }

    public static function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public static function check() {
        if (!self::isLoggedIn()) {
            self::setFlash('error', 'Vous devez être connecté pour accéder à cette page');
            header("Location: /TP PHP/auth/login.php");
            exit();
        }
    }

    public static function requireRole($roles) {
        self::check();
        
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        
        if (!in_array($_SESSION['user_role'], $roles)) {
            self::setFlash('error', 'Accès refusé : permissions insuffisantes');
            header("Location: /TP PHP/index.php");
            exit();
        }
    }

    public static function isAdmin() {
        return self::isLoggedIn() && $_SESSION['user_role'] === 'Admin';
    }

    public static function isPharma() {
        return self::isLoggedIn() && ($_SESSION['user_role'] === 'Admin' || $_SESSION['user_role'] === 'Pharmacien');
    }

    public static function user() {
        if (self::isLoggedIn()) {
            return (object)[
                'id' => $_SESSION['user_id'],
                'nom' => $_SESSION['user_nom'],
                'email' => $_SESSION['user_email'],
                'role' => $_SESSION['user_role'],
                'avatar' => $_SESSION['user_avatar']
            ];
        }
        return null;
    }

    public static function setFlash($type, $message) {
        $_SESSION['flash_type'] = $type;
        $_SESSION['flash_message'] = $message;
    }

    public static function getFlash() {
        if (isset($_SESSION['flash_message'])) {
            $flash = [
                'type' => $_SESSION['flash_type'],
                'message' => $_SESSION['flash_message']
            ];
            unset($_SESSION['flash_type']);
            unset($_SESSION['flash_message']);
            return $flash;
        }
        return null;
    }

    public static function validatePassword($password) {
        $errors = [];
        
        if (strlen($password) < 4) {
            $errors[] = "Le mot de passe doit contenir au moins 4 caractères";
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = "Le mot de passe doit contenir au moins une lettre majuscule";
        }
        
        return $errors;
    }

    public static function logActivity($db, $action, $entite, $entite_id = null, $details = null) {
        if (self::isLoggedIn()) {
            $query = "INSERT INTO log_activite (utilisateur_id, action, entite, entite_id, details, ip_address) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            $ip = $_SERVER['REMOTE_ADDR'];
            $stmt->execute([$_SESSION['user_id'], $action, $entite, $entite_id, $details, $ip]);
        }
    }

    public static function sendEmail($to, $subject, $message) {
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: Pharmacie Manager <noreply@pharmacie.ga>" . "\r\n";
        
        return mail($to, $subject, $message, $headers);
    }
}
