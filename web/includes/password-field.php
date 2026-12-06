<?php // Password input with a show/hide button. Set $pw to the field's name (also its id) before including. ?>
<div class="pw-wrap">
  <input id="<?= $pw ?>" name="<?= $pw ?>" type="password" placeholder="Password" required autocomplete="<?= $pw === 'current_password' ? 'current-password' : 'new-password' ?>" />
  <button type="button" class="pw-toggle" data-target="<?= $pw ?>" aria-label="Show password" aria-pressed="false"><i class="fa-regular fa-eye" aria-hidden="true"></i></button>
</div>
