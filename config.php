<?php
    $con = mysqli_connect("localhost","root","","toko_online");

    // Check connection
    if (mysqli_connect_errno()) {
        echo "Failed to connect MySQL: " . mysqli_connect_error();
        exit();
    }
    mysqli_set_charset($con, "utf8mb4");

    // Run a query with bound parameters. Returns a statement, or false on failure.
    if (!function_exists('db_exec')) {
        function db_exec($con, $sql, $types = '', $params = []) {
            $stmt = mysqli_prepare($con, $sql);
            if ($types !== '') {
                mysqli_stmt_bind_param($stmt, $types, ...$params);
            }
            return mysqli_stmt_execute($stmt) ? $stmt : false;
        }
    }
?>
