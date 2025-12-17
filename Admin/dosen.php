<?php
session_start();

if (!isset($_SESSION['level']) || $_SESSION['level'] != 'dosen') {
    header("Location: ../index.php");
    exit;
}
?>
