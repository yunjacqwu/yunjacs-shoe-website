<?php
// Billing fields shared by Checkout and Settings (Figma "Billing Information").
// Set $bf (values by field name) and $idp (prefix for the element ids) before including; the caller supplies the grid.
$provinces = $provinces ?? include __DIR__ . '/provinces.php';
$e = fn($key) => htmlspecialchars($bf[$key] ?? '');
?>
<div class="field"><label for="<?= $idp ?>first_name">First name</label><input id="<?= $idp ?>first_name" name="first_name" type="text" value="<?= $e('first_name') ?>" placeholder="Your first name" maxlength="100" required autocomplete="given-name" /></div>
<div class="field"><label for="<?= $idp ?>last_name">Last name</label><input id="<?= $idp ?>last_name" name="last_name" type="text" value="<?= $e('last_name') ?>" placeholder="Your last name" maxlength="100" autocomplete="family-name" /></div>
<div class="field span-2"><label for="<?= $idp ?>company">Company Name <span class="optional">(optional)</span></label><input id="<?= $idp ?>company" name="company" type="text" value="<?= $e('company') ?>" placeholder="Company name" maxlength="100" autocomplete="organization" /></div>
<div class="field span-4"><label for="<?= $idp ?>address">Street Address</label><input id="<?= $idp ?>address" name="address" type="text" value="<?= $e('address') ?>" placeholder="Street, house number, RT/RW" maxlength="255" required autocomplete="street-address" /></div>
<div class="field"><label for="<?= $idp ?>country">Country / Region</label><div class="select-wrap"><select id="<?= $idp ?>country" name="country"><option value="Indonesia" selected>Indonesia</option></select></div></div>
<div class="field"><label for="<?= $idp ?>province">States</label>
  <div class="select-wrap"><select id="<?= $idp ?>province" name="province" required>
    <option value="">Selects</option>
    <?php foreach ($provinces as $p) { ?><option value="<?= htmlspecialchars($p) ?>"<?= ($bf['province'] ?? '') === $p ? ' selected' : '' ?>><?= htmlspecialchars($p) ?></option><?php } ?>
  </select></div>
</div>
<div class="field"><label for="<?= $idp ?>city">City</label><input id="<?= $idp ?>city" name="city" type="text" value="<?= $e('city') ?>" placeholder="City" maxlength="100" required autocomplete="address-level2" /></div>
<div class="field"><label for="<?= $idp ?>postal_code">Zip Code</label><input id="<?= $idp ?>postal_code" name="postal_code" type="text" value="<?= $e('postal_code') ?>" placeholder="12345" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" required autocomplete="postal-code" /></div>
<div class="field span-2"><label for="<?= $idp ?>email">Email</label><input id="<?= $idp ?>email" name="email" type="email" value="<?= $e('email') ?>" placeholder="Email Address" maxlength="191" required autocomplete="email" /></div>
<div class="field span-2"><label for="<?= $idp ?>phone">Phone</label><input id="<?= $idp ?>phone" name="phone" type="tel" value="<?= $e('phone') ?>" placeholder="Phone number" inputmode="numeric" pattern="[0-9]{10,13}" maxlength="13" required autocomplete="tel" /></div>
