<div class="mgr-topnav">
  <button onclick="toggleMgrSidenav()" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;border:1.5px solid var(--rule);background:var(--surface);color:var(--muted);cursor:pointer;flex-shrink:0;margin-left:16px;">
    <svg class="icon icon-sm"><use href="#icon-menu"/></svg>
  </button>
  <span class="warmbee-brand-name" style="margin-left:4px;font-size:1.35rem;">Warm<span class="bee">Bee</span></span>
  <?php
    $navMgrPhoto = null;
    if (!empty($_SESSION['cm_id'])) {
        require_once BASE_PATH . '/app/models/CoManagerModel.php';
        $navMgrRow   = (new CoManagerModel())->findById((int)$_SESSION['cm_id']);
        $navMgrPhoto = $navMgrRow['cm_PhotoURL'] ?? null;
    }
  ?>
  <a href="index.php?page=manager&tab=profile" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;background:var(--brand-ll);border:2px solid var(--brand-l);color:var(--brand-dd);text-decoration:none;flex-shrink:0;margin-right:16px;margin-left:auto;overflow:hidden;" title="Profile">
    <?php if (!empty($navMgrPhoto)): ?>
      <img src="<?= htmlspecialchars($navMgrPhoto) ?>" style="width:40px;height:40px;object-fit:cover;border-radius:50%;" alt="Profile">
    <?php else: ?>
      <svg class="icon icon-sm"><use href="#icon-user"/></svg>
    <?php endif; ?>
  </a>
</div>
<div style="height:3px;background:linear-gradient(90deg,var(--brand) 0%,var(--brand-dd) 100%);"></div>