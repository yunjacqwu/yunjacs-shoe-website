<?php // Sidebar of the account pages (Figma "Navigation" card). Set $accountActive to 'profile', 'orders' or 'settings' before including. ?>
<?php $accountActive = $accountActive ?? ''; ?>
<nav class="account-nav" aria-label="Account">
  <h2>Navigation</h2>
  <ul>
    <li><a class="<?= $accountActive === 'profile' ? 'active' : '' ?>" href="profile.php"<?= $accountActive === 'profile' ? ' aria-current="page"' : '' ?>><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 3h8v10H3zM13 3h8v6h-8zM3 15h8v6H3zM13 11h8v10h-8z"/></svg> Dashboard</a></li>
    <li><a class="<?= $accountActive === 'orders' ? 'active' : '' ?>" href="orders.php"<?= $accountActive === 'orders' ? ' aria-current="page"' : '' ?>><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Order History</a></li>
    <li><a class="<?= $accountActive === 'settings' ? 'active' : '' ?>" href="settings.php"<?= $accountActive === 'settings' ? ' aria-current="page"' : '' ?>><i class="bi bi-gear" aria-hidden="true"></i> Settings</a></li>
    <li><a class="logout" href="../logout.php"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Log-out</a></li>
  </ul>
</nav>
