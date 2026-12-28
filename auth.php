<?php
// Include at the top of every page that needs login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['sumipavi_admin'])) {
    header('Location: login.php');
    exit;
}
