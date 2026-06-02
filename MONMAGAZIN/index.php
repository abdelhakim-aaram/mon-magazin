<?php
ob_start();
session_start();



require_once 'includes/functions.php';

$page = getCurrentPage();

include 'includes/header.php';

if ($page === 'accueil') {
    include 'pages/accueil.php';

} elseif ($page === 'menu') {
    include 'pages/menu.php';

} elseif ($page === 'newsletter') {
    include 'pages/newsletter.php';

} elseif ($page === 'contact') {
    include 'pages/contact.php';

} elseif ($page === 'gagner') {
    include 'pages/gagner.php';

} elseif ($page === 'panier') {
    include 'pages/panier.php';

} elseif ($page === 'produit') {   // ✅ FIX PROBLEM 1
    include 'pages/produit.php';

} elseif ($page === 'profil') {
    include 'pages/profil.php';

} elseif ($page === 'inscription') {
    include 'pages/inscription.php';

} elseif ($page === 'compte') {
    include 'pages/compte.php';



} else {
    include 'includes/404.php';
}

include 'includes/footer.php';


ob_end_flush(); 
?>