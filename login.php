<?php
    session_start();
    if(isset($_SESSION['login'])) {
        header('location: ' . ($_SESSION['role'] == 'admin' ? 'adminpanel/index.php' : 'web/indexu.php'));
        exit;
    }
    require "config.php";
    if($_SERVER['REQUEST_METHOD'] === 'GET') {
        if(empty($_SESSION['splash_ok'])) {
            header('location: splash.php?next=login.php');
            exit;
        }
        unset($_SESSION['splash_ok']);
    }

    // Handle the login before any HTML is sent, so the redirect headers can be used.
    // Page fade-in only when arriving from the splash (?intro=1 on a GET), never on form posts
    $bodyClass = ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['intro'])) ? 'intro' : '';
    $loginError = '';
    $loginTarget = '';
    if(isset($_POST['loginbtn'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $result = mysqli_stmt_get_result(db_exec($con, "SELECT * FROM users WHERE email = ?", 's', [$email]));

        //cek username
        if(mysqli_num_rows($result)===1){
            //cek password
            $row = mysqli_fetch_assoc($result);
            if(password_verify($password, $row['password'])) {
                //set session
                $_SESSION['login'] = true;
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['role'] = $row['role'];
                //home page for this role, reached after the success state on the button
                $loginTarget = $row['role'] == 'admin' ? 'adminpanel/index.php' : 'web/indexu.php?from=login';
                $bodyClass = 'leaving';
            }
            else
            {
                $loginError = 'Wrong password!';
            }
        }
        else {
            $loginError = 'Account not available!';
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if($loginTarget !== '') { ?>
    <meta http-equiv="refresh" content="2.5;url=<?= htmlspecialchars($loginTarget) ?>">
    <?php } ?>
    <title>Login Account</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="<?= $bodyClass ?>">
    <div class="wrapper">
        <div class="container main flex-column position-relative">
            <div class="row">
                <div class="col-md-6 side-image" aria-hidden="true">
                    <!-------Image slideshow: crossfades through the list, see css/login.css-------->
                    <?php foreach (['img/login.png', 'img/login1.jpg', 'img/login2.jpg', 'img/login3.jpg', 'img/login4.jpg'] as $i => $src) { ?>
                    <span class="slide" style="--i: <?= $i ?>; background-image: url('<?= $src ?>')"></span>
                    <?php } ?>
                </div>
                <div class="col-md-6 right flex-colimn">
                    <div class="input-box">
                        <form action="" method="post">
                        <header>Log in account</header>
                            <div class="input-field">
                                <input class="input" type="text" name="email" required autocomplete="off">
                                <label for="email">Email</label>
                            </div>
                            <div class="input-field">
                                <input class="input" type="password" name="password" required>
                                <label for="password">Password</label>
                            </div>
                            <div class="input-field">
                                <button class="submit<?= $loginTarget !== '' ? ' is-success' : '' ?>" type="submit" name="loginbtn"<?= $loginTarget !== '' ? ' disabled' : '' ?>>
                                    <?php if($loginTarget !== '') { ?>
                                    <span class="btn-loading" role="status"><span class="spinner" aria-hidden="true"></span> Memproses...</span>
                                    <span class="btn-success"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Login berhasil</span>
                                    <?php } else { ?>
                                    Login
                                    <?php } ?>
                                </button>
                            </div>
                            <div class="signin">
                                <span>Create new account? <a href="register.php">Register here</a></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="position-absolute bottom-0 start-50 translate-middle-x" style="width: 900px">
                <?php if($loginError !== '') { ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($loginError) ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>



</body>
</html>
