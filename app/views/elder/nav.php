<div class="elder-topnav">
  <button onclick="toggleElderSidenav()" aria-label="Toggle navigation menu" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;border:1.5px solid var(--rule);background:var(--surface);color:var(--muted);cursor:pointer;flex-shrink:0;margin-left:16px;">
    <svg class="icon icon-sm"><use href="#icon-menu"/></svg>
  </button>
  <span class="warmbee-brand-name" style="margin-left:4px;font-size:1.35rem;">Warm<span class="bee">Bee</span></span>
  <?php
    $navElderPhoto = null;
    if (!empty($_SESSION['user_id'])) {
        require_once BASE_PATH . '/app/models/UserModel.php';
        $navElderRow   = (new UserModel())->findById((int)$_SESSION['user_id']);
        $navElderPhoto = $navElderRow['user_PhotoURL'] ?? null;
    }
  ?>
  <a href="index.php?page=elder&tab=profile" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;background:var(--bee-ll);border:2px solid var(--bee-l);color:var(--bee-dd);text-decoration:none;flex-shrink:0;margin-left:auto;margin-right:16px;overflow:hidden;" title="Profile">
    <?php if (!empty($navElderPhoto)): ?>
      <img src="<?= htmlspecialchars($navElderPhoto) ?>" style="width:40px;height:40px;object-fit:cover;border-radius:50%;" alt="Profile">
    <?php else: ?>
      <svg class="icon icon-sm"><use href="#icon-user"/></svg>
    <?php endif; ?>
  </a>
</div>
<div style="height:3px;background:linear-gradient(90deg,var(--bee) 0%,var(--amber) 100%);"></div>
