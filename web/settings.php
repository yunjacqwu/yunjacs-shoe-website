<?php
  session_start();
  if (!isset($_SESSION['login'])) {
    header('location: ../login.php');
    exit;
  }
  include('../config.php');
  $user_id = (int)$_SESSION['user_id'];
  $provinces = include __DIR__ . '/includes/provinces.php';
  $avatarDir = dirname(__DIR__) . '/uploads/avatars/';

  // Is this phone / email / name used by another account? (they are unique, as at registration)
  $takenByOther = function ($column, $value, $user_id) use ($con) {
    return (bool)mysqli_fetch_row(mysqli_stmt_get_result(db_exec($con, "SELECT 1 FROM users WHERE $column = ? AND id <> ? LIMIT 1", 'si', [$value, $user_id])));
  };

  // Each form posts here with its own "section"; the result goes back through the session (post/redirect/get)
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section = $_POST['section'] ?? '';
    $errors = [];
    $old = [];

    if ($section === 'account') {
      $old = [
        'first_name' => trim($_POST['first_name'] ?? ''),
        'last_name'  => trim($_POST['last_name'] ?? ''),
        'email'      => trim($_POST['email'] ?? ''),
        'phone'      => trim($_POST['phone'] ?? ''),
      ];
      $name = trim($old['first_name'] . ' ' . $old['last_name']);
      if ($old['first_name'] === '' || mb_strlen($name) > 100) $errors[] = 'Nama depan wajib diisi (nama lengkap maksimal 100 karakter).';
      if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 191) $errors[] = 'Format email tidak valid.';
      if (!preg_match('/^\d{10,13}$/', $old['phone'])) $errors[] = 'Nomor telepon harus 10 sampai 13 angka.';

      // Optional new profile photo: a real JPEG, PNG or WebP of at most 2 MB, saved under a random name
      $photo = $_FILES['avatar'] ?? null;
      $newAvatar = '';
      if ($photo && $photo['error'] !== UPLOAD_ERR_NO_FILE) {
        $mime = $photo['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($photo['tmp_name']) : '';
        $exts = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if ($photo['error'] === UPLOAD_ERR_INI_SIZE || $photo['error'] === UPLOAD_ERR_FORM_SIZE || ($photo['error'] === UPLOAD_ERR_OK && $photo['size'] > 2 * 1024 * 1024)) {
          $errors[] = 'Ukuran foto maksimal 2 MB.';
        } elseif ($photo['error'] !== UPLOAD_ERR_OK || !isset($exts[$mime]) || !getimagesize($photo['tmp_name'])) {
          $errors[] = 'Foto harus berupa gambar JPG, PNG, atau WebP.';
        } else {
          $newAvatar = 'u' . $user_id . '_' . bin2hex(random_bytes(8)) . '.' . $exts[$mime];
        }
      }

      if (!$errors) {
        foreach (['name' => [$name, 'Nama'], 'email' => [$old['email'], 'Email'], 'phone' => [$old['phone'], 'Nomor telepon']] as $column => [$value, $label]) {
          if ($takenByOther($column, $value, $user_id)) $errors[] = "$label sudah dipakai akun lain.";
        }
      }
      if (!$errors) {
        if ($newAvatar !== '') {
          if (!is_dir($avatarDir)) mkdir($avatarDir, 0755, true);
          if (move_uploaded_file($photo['tmp_name'], $avatarDir . $newAvatar)) {
            $previous = mysqli_fetch_row(mysqli_stmt_get_result(db_exec($con, "SELECT avatar FROM users WHERE id = ?", 'i', [$user_id])))[0] ?? '';
            db_exec($con, "UPDATE users SET avatar = ? WHERE id = ?", 'si', [$newAvatar, $user_id]);
            if ($previous !== '' && basename($previous) === $previous) @unlink($avatarDir . $previous);
          } else {
            $errors[] = 'Foto gagal disimpan. Coba lagi.';
          }
        }
        db_exec($con, "UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?", 'sssi', [$name, $old['email'], $old['phone'], $user_id]);
      }
    } elseif ($section === 'billing') {
      $old = [
        'first_name'  => trim($_POST['first_name'] ?? ''),
        'last_name'   => trim($_POST['last_name'] ?? ''),
        'company'     => trim($_POST['company'] ?? ''),
        'address'     => trim($_POST['address'] ?? ''),
        'country'     => trim($_POST['country'] ?? ''),
        'province'    => trim($_POST['province'] ?? ''),
        'city'        => trim($_POST['city'] ?? ''),
        'postal_code' => trim($_POST['postal_code'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'phone'       => trim($_POST['phone'] ?? ''),
      ];
      $billingName = trim($old['first_name'] . ' ' . $old['last_name']);
      if ($old['first_name'] === '' || mb_strlen($billingName) > 100) $errors[] = 'Nama depan wajib diisi (nama lengkap maksimal 100 karakter).';
      if (mb_strlen($old['company']) > 100) $errors[] = 'Nama perusahaan maksimal 100 karakter.';
      if ($old['address'] === '' || mb_strlen($old['address']) > 255) $errors[] = 'Alamat wajib diisi (maksimal 255 karakter).';
      if ($old['country'] !== 'Indonesia') $errors[] = 'Pengiriman saat ini hanya ke Indonesia.';
      if (!in_array($old['province'], $provinces, true)) $errors[] = 'Pilih provinsi.';
      if ($old['city'] === '' || mb_strlen($old['city']) > 100) $errors[] = 'Kota wajib diisi.';
      if (!preg_match('/^\d{5}$/', $old['postal_code'])) $errors[] = 'Kode pos harus 5 angka.';
      if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 191) $errors[] = 'Format email tidak valid.';
      if (!preg_match('/^\d{10,13}$/', $old['phone'])) $errors[] = 'Nomor telepon harus 10 sampai 13 angka.';
      if (!$errors) {
        db_exec(
          $con,
          "UPDATE users SET billing_name = ?, company = ?, address = ?, city = ?, province = ?, postal_code = ?, billing_email = ?, billing_phone = ? WHERE id = ?",
          'ssssssssi',
          [$billingName, $old['company'], $old['address'], $old['city'], $old['province'], $old['postal_code'], $old['email'], $old['phone'], $user_id]
        );
      }
    } elseif ($section === 'password') {
      $current = $_POST['current_password'] ?? '';
      $new = $_POST['new_password'] ?? '';
      $confirm = $_POST['confirm_password'] ?? '';
      $hash = mysqli_fetch_row(mysqli_stmt_get_result(db_exec($con, "SELECT password FROM users WHERE id = ?", 'i', [$user_id])))[0] ?? '';
      if (!password_verify($current, $hash)) $errors[] = 'Password saat ini salah.';
      if (strlen($new) < 8) $errors[] = 'Password baru minimal 8 karakter.';
      if ($new !== $confirm) $errors[] = 'Konfirmasi password tidak sama.';
      if (!$errors) {
        db_exec($con, "UPDATE users SET password = ? WHERE id = ?", 'si', [password_hash($new, PASSWORD_DEFAULT), $user_id]);
        session_regenerate_id(true);
      }
    } else {
      header('location: settings.php');
      exit;
    }

    $_SESSION['settings_flash'] = ['section' => $section, 'errors' => $errors, 'old' => $old];
    header('location: settings.php#' . $section);
    exit;
  }

  $flash = $_SESSION['settings_flash'] ?? null;
  unset($_SESSION['settings_flash']);

  $user = mysqli_fetch_assoc(mysqli_stmt_get_result(db_exec($con, "SELECT name, phone, email, address, city, province, postal_code, avatar, company, billing_name, billing_email, billing_phone FROM users WHERE id = ?", 'i', [$user_id])));
  if (!$user) {
    header('location: ../logout.php');
    exit;
  }
  $splitName = fn($full) => array_pad(explode(' ', $full, 2), 2, '');
  [$firstName, $lastName] = $splitName($user['name']);
  [$billFirst, $billLast] = $splitName($user['billing_name'] !== '' ? $user['billing_name'] : $user['name']);

  // Values shown in a form: what was just typed if that form failed, otherwise what is saved (billing starts from the account's details)
  $values = [
    'account' => ['first_name' => $firstName, 'last_name' => $lastName, 'email' => $user['email'], 'phone' => $user['phone']],
    'billing' => [
      'first_name' => $billFirst, 'last_name' => $billLast, 'company' => $user['company'],
      'address' => $user['address'], 'country' => 'Indonesia', 'province' => $user['province'], 'city' => $user['city'], 'postal_code' => $user['postal_code'],
      'email' => $user['billing_email'] !== '' ? $user['billing_email'] : $user['email'],
      'phone' => $user['billing_phone'] !== '' ? $user['billing_phone'] : $user['phone'],
    ],
  ];
  if ($flash && $flash['errors'] && isset($values[$flash['section']])) {
    $values[$flash['section']] = $flash['old'];
  }
  $v = fn($section, $key) => htmlspecialchars($values[$section][$key] ?? '');
  $avatarUrl = $user['avatar'] !== '' ? '../uploads/avatars/' . rawurlencode($user['avatar']) : '';

  // Message box of a form: errors, or "saved"
  $notice = function ($section, $savedText) use ($flash) {
    if (!$flash || $flash['section'] !== $section) return;
    if ($flash['errors']) {
      echo '<div class="form-notice error" role="alert"><ul>';
      foreach ($flash['errors'] as $e) echo '<li>' . htmlspecialchars($e) . '</li>';
      echo '</ul></div>';
    } else {
      echo '<div class="form-notice ok" role="status">' . htmlspecialchars($savedText) . '</div>';
    }
  };
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SHOE | Settings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="dropdowncat.css" />
    <link rel="stylesheet" href="page-banner.css?v=<?= filemtime(__DIR__ . '/page-banner.css') ?>" />
    <link rel="stylesheet" href="account.css?v=<?= filemtime(__DIR__ . '/account.css') ?>" />
  </head>

  <body class="account-page">
    <?php $navActive = 'profile'; include __DIR__ . '/includes/header.php'; ?>

    <section id="page-header" class="account-banner">
      <h2>#SettingProfile</h2>
      <p>Set your profile for detail identity</p>
    </section>

    <main class="account-wrap">
      <?php $accountActive = 'settings'; include __DIR__ . '/includes/account-nav.php'; ?>

      <div class="account-stack">
        <section class="account-card" id="account" aria-labelledby="account-title">
          <h2 id="account-title" class="account-card-title card-title-line">Account Settings</h2>
          <form class="settings-form" method="post" action="settings.php#account" enctype="multipart/form-data">
            <input type="hidden" name="section" value="account" />
            <?php $notice('account', 'Perubahan akun tersimpan.'); ?>
            <div class="account-split">
              <div class="account-fields">
                <div class="field"><label for="first_name">First name</label><input id="first_name" name="first_name" type="text" value="<?= $v('account', 'first_name') ?>" maxlength="100" required autocomplete="given-name" /></div>
                <div class="field"><label for="last_name">Last Name</label><input id="last_name" name="last_name" type="text" value="<?= $v('account', 'last_name') ?>" maxlength="100" autocomplete="family-name" /></div>
                <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="<?= $v('account', 'email') ?>" maxlength="191" required autocomplete="email" /></div>
                <div class="field"><label for="phone">Phone Number</label><input id="phone" name="phone" type="tel" value="<?= $v('account', 'phone') ?>" inputmode="numeric" pattern="[0-9]{10,13}" maxlength="13" required autocomplete="tel" /></div>
                <button type="submit" class="pill-btn">Save Changes</button>
              </div>
              <div class="avatar-pick">
                <?php if ($avatarUrl !== '') { ?>
                <img class="avatar-large" id="avatar-preview" src="<?= htmlspecialchars($avatarUrl) ?>" alt="Foto profil" />
                <?php } else { ?>
                <span class="avatar avatar-large" id="avatar-initial" aria-hidden="true"><?= htmlspecialchars(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></span>
                <img class="avatar-large" id="avatar-preview" src="" alt="Foto profil" hidden />
                <?php } ?>
                <label class="outline-btn" for="avatar">Chose Image</label>
                <input class="visually-hidden" id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" />
                <p class="avatar-hint" id="avatar-hint">JPG, PNG, atau WebP, maksimal 2 MB. Klik Save Changes untuk menyimpan.</p>
              </div>
            </div>
          </form>
        </section>

        <section class="account-card" id="billing" aria-labelledby="billing-title">
          <h2 id="billing-title" class="account-card-title card-title-line">Billing Address</h2>
          <form class="settings-form" method="post" action="settings.php#billing">
            <input type="hidden" name="section" value="billing" />
            <?php $notice('billing', 'Alamat tersimpan. Alamat ini terisi otomatis saat checkout.'); ?>
            <div class="settings-grid cols-4">
              <?php $bf = $values['billing']; $idp = 'b_'; include __DIR__ . '/includes/billing-fields.php'; ?>
            </div>
            <button type="submit" class="pill-btn">Save Changes</button>
          </form>
        </section>

        <section class="account-card" id="password" aria-labelledby="password-title">
          <h2 id="password-title" class="account-card-title card-title-line">Change Password</h2>
          <form class="settings-form" method="post" action="settings.php#password">
            <input type="hidden" name="section" value="password" />
            <?php $notice('password', 'Password berhasil diganti.'); ?>
            <div class="settings-grid cols-2">
              <div class="field span-2"><label for="current_password">Current Password</label><?php $pw = 'current_password'; include __DIR__ . '/includes/password-field.php'; ?></div>
              <div class="field"><label for="new_password">New Password</label><?php $pw = 'new_password'; include __DIR__ . '/includes/password-field.php'; ?></div>
              <div class="field"><label for="confirm_password">Confirm Password</label><?php $pw = 'confirm_password'; include __DIR__ . '/includes/password-field.php'; ?></div>
            </div>
            <button type="submit" class="pill-btn">Change Password</button>
          </form>
        </section>
      </div>
    </main>

    <?php $footerStyle = 'margin-top: 60px;'; include __DIR__ . '/includes/footer.php'; ?>
    <?php include __DIR__ . '/includes/scripts.php'; ?>
    <script>
      // Show / hide the typed password
      document.querySelectorAll('.pw-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var input = document.getElementById(btn.dataset.target);
          var show = input.type === 'password';
          input.type = show ? 'text' : 'password';
          btn.setAttribute('aria-pressed', show ? 'true' : 'false');
          btn.firstElementChild.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        });
      });

      // Preview the chosen photo before it is saved
      document.getElementById('avatar').addEventListener('change', function () {
        var file = this.files[0];
        var hint = document.getElementById('avatar-hint');
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
          this.value = '';
          hint.textContent = 'Ukuran foto maksimal 2 MB.';
          return;
        }
        var preview = document.getElementById('avatar-preview');
        var initial = document.getElementById('avatar-initial');
        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
        if (initial) initial.hidden = true;
        hint.textContent = file.name + ' dipilih. Klik Save Changes untuk menyimpan.';
      });
    </script>
  </body>
</html>
