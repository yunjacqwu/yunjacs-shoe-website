<?php
    // Opening splash, shown before every visit to login and register (including refresh).
    // The flag is consumed by the next login/register GET, so a refresh shows the splash again.
    session_start();
    $_SESSION['splash_ok'] = true;

    $allowed = ['login.php', 'register.php'];
    $next = in_array($_GET['next'] ?? '', $allowed, true) ? $_GET['next'] : 'login.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Redirect after the fade-out finishes (2.2s total, see animation below) -->
    <meta http-equiv="refresh" content="2.2;url=<?= htmlspecialchars($next . '?intro=1') ?>">
    <title>SHOE</title>
    <link rel="stylesheet" href="css/montserrat.css">
    <style>
        html, body { margin: 0; height: 100%; background: #ffffff; }
        .splash { position: fixed; inset: 0; display: flex; align-items: center; justify-content: center; }
        /* Fade in 0-0.6s, hold until 1.6s, fade out 1.6-2.0s, then blank until the redirect at 2.2s */
        /* Opacity only (no movement), so it stays on even when "reduce motion" is set in Windows */
        .splash img {
            width: 285px; height: auto;
            animation: splash-fade 2.2s ease both;
        }
        @keyframes splash-fade {
            0%   { opacity: 0; }
            27%  { opacity: 1; }
            73%  { opacity: 1; }
            91%  { opacity: 0; }
            100% { opacity: 0; }
        }
        .skip {
            position: absolute; right: 24px; bottom: 24px;
            display: inline-flex; align-items: center; min-height: 44px; padding: 8px 16px;
            font: 14px "Montserrat", Arial, sans-serif; color: #6b6b6b;
            border: 1px solid #c8c8c8; border-radius: 999px; text-decoration: none;
        }
        .skip:focus-visible { outline: 3px solid #097642; outline-offset: 2px; }
    </style>
</head>
<body>
    <main class="splash">
        <img src="img/shoe-logo.svg" alt="SHOE" width="285" height="116">
    </main>
    <a class="skip" href="<?= htmlspecialchars($next . '?intro=1') ?>">Lewati</a>
</body>
</html>
