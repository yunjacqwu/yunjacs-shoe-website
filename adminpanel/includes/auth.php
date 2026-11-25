<?php
// Admin-only guard: every adminpanel page must require this file first.
session_start();
if (!isset($_SESSION['login']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('location: ../login.php');
    exit;
}
