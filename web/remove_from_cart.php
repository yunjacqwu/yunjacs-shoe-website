<?php
session_start();
include('../config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    // Only delete rows that belong to the logged-in user
    db_exec($con, "DELETE FROM cart WHERE id = ? AND user_id = ?", 'ii', [(int)$_POST['cart_id'], (int)$_SESSION['user_id']]);
}
