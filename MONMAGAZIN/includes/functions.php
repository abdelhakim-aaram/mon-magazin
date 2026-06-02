<?php
// includes/functions.php

// Initialisation globale de la session sur toutes les pages du site
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Connexion à la base de données MySQL via PDO
 */
function dbConnect() {
    $host = 'localhost';
    $dbname = 'mon_magasin';
    $username = 'root';
    $password = ''; // Laisse vide sous XAMPP/WampServer par défaut
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die('<div class="alert alert-danger m-3">❌ Erreur de connexion BDD : ' . htmlspecialchars($e->getMessage()) . '</div>');
    }
}

/**
 * Sécurise l'affichage des données (failles XSS)
 */
function e(string $texte): string {
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

function getCurrentPage(): string {
    return isset($_GET['page']) ? $_GET['page'] : 'accueil';
}

function isActivePage(string $page): bool {
    return getCurrentPage() === $page;
}

function activeClass(string $page): string {
    return isActivePage($page) ? 'active fw-bold' : '';
}

/**
 * Liste mise à jour incluant la gestion de la page d'authentification / espace membre
 */
function getNavLinks(): array {
    $links = [
        'accueil'    => 'Accueil',
        'menu'       => 'Menu',
        'newsletter' => 'Newsletter',
        'contact'    => 'Contact',
        'gagner'     => 'Gagner',
        'panier'     => 'Panier',
        'profil'     => 'Profil',
        'inscription'     => 'inscription'
    ];
    
    // Ajout dynamique du lien Compte
    $links['compte'] = 'Compte';
    
    return $links;
}