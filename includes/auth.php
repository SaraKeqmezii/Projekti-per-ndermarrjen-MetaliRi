<?php
session_start();

if(!isset($_SESSION['is_loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: /"); // send back to home
    exit;
}
?>
