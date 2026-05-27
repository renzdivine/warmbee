<?php
// Gather elder data for the switcher
$navAllElders = $all_elders ?? [];
$navCurrentElder = $elder ?? null;
$navCurrentElderId = $navCurrentElder ? ($navCurrentElder['user_id'] ?? $navCurrentElder['id'] ?? 0) : 0;
$navCurrentTab = $tab ?? 'dashboard';
$navHasMultiple = count($navAllElders) > 1;
?>
<div class="mgr-topnav">
  <button onclick="toggleMgrSidenav()" aria-label="Toggle navigation menu" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;border:1.5px solid var(--rule);background:var(--surface);color:var(--muted);cursor:pointer;flex-shrink:0;margin-left:16px;">
    <svg class="icon icon-sm"><use href="#icon-menu"/></svg>
  </button>
  <span class="warmbee-brand-name" style="margin-left:4px;font-size:1.35rem;">Warm<span class="bee">Bee</span></span>

  <?php if ($navHasMultiple): ?>
  <!-- Elder Switcher Button -->
  <div class="elder-switcher-wrap" style="margin-left:auto;margin-right:8px;position:relative;">
    <button id="elderSwitcherBtn" class="elder-switcher-btn" onclick="toggleElderSwitcher(event)">
      <?php
        $swPhoto = $navCurrentElder['photo_url'] ?? $navCurrentElder['user_PhotoURL'] ?? '';
        $swName  = htmlspecialchars($navCurrentElder['name'] ?? trim(($navCurrentElder['first_name'] ?? '') . ' ' . ($navCurrentElder['last_name'] ?? '')));
        $swFirst = htmlspecialchars($navCurrentElder['first_name'] ?? ($navCurrentElder['user_FirstName'] ?? ''));
      ?>
      <?php if (!empty($swPhoto)): ?>
        <img src="<?= htmlspecialchars($swPhoto) ?>" class="elder-switcher-avatar" alt="">
      <?php else: ?>
        <div class="elder-switcher-avatar elder-switcher-avatar-placeholder">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
      <?php endif; ?>
      <span class="elder-switcher-name"><?= $swFirst ?: $swName ?></span>
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="elder-switcher-chevron"><polyline points="6 9 12 15 18 9"/></svg>
      <span id="elderSwitcherSosDot" class="elder-switcher-sos-dot" style="display:none;"></span>
    </button>

    <!-- Elder Dropdown -->
    <div id="elderSwitcherDropdown" class="elder-switcher-dropdown" style="display:none;">
      <div class="elder-switcher-dropdown-header">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <span>Switch Elder</span>
        <span class="elder-switcher-count"><?= count($navAllElders) ?></span>
      </div>
      <?php foreach ($navAllElders as $swElder):
        $swEId   = $swElder['user_id'] ?? $swElder['id'] ?? 0;
        $swEName = htmlspecialchars($swElder['name'] ?? trim(($swElder['first_name'] ?? '') . ' ' . ($swElder['last_name'] ?? '')));
        $swEPhoto = $swElder['photo_url'] ?? $swElder['user_PhotoURL'] ?? '';
        $swIsActive = ((int)$swEId === (int)$navCurrentElderId);
      ?>
      <a href="index.php?page=manager&tab=<?= $navCurrentTab ?>&elder_id=<?= $swEId ?>"
         class="elder-switcher-item <?= $swIsActive ? 'active' : '' ?>"
         data-elder-id="<?= $swEId ?>">
        <?php if (!empty($swEPhoto)): ?>
          <img src="<?= htmlspecialchars($swEPhoto) ?>" class="elder-switcher-item-avatar" alt="">
        <?php else: ?>
          <div class="elder-switcher-item-avatar elder-switcher-item-avatar-placeholder">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </div>
        <?php endif; ?>
        <div class="elder-switcher-item-info">
          <div class="elder-switcher-item-name"><?= $swEName ?></div>
          <?php if ($swIsActive): ?>
            <div class="elder-switcher-item-badge">Currently viewing</div>
          <?php endif; ?>
        </div>
        <?php if ($swIsActive): ?>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--brand)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
        <?php endif; ?>
        <span class="elder-switcher-item-sos" data-sos-elder="<?= $swEId ?>" style="display:none;">SOS</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <?php
    $navMgrPhoto = null;
    if (!empty($_SESSION['cm_id'])) {
        require_once BASE_PATH . '/app/models/CoManagerModel.php';
        $navMgrRow   = (new CoManagerModel())->findById((int)$_SESSION['cm_id']);
        $navMgrPhoto = $navMgrRow['cm_PhotoURL'] ?? null;
    }
  ?>
  <a href="index.php?page=manager&tab=profile" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;background:var(--brand-ll);border:2px solid var(--brand-l);color:var(--brand-dd);text-decoration:none;flex-shrink:0;margin-right:16px;<?= $navHasMultiple ? '' : 'margin-left:auto;' ?>;overflow:hidden;" title="Profile">
    <?php if (!empty($navMgrPhoto)): ?>
      <img src="<?= htmlspecialchars($navMgrPhoto) ?>" style="width:40px;height:40px;object-fit:cover;border-radius:50%;" alt="Profile">
    <?php else: ?>
      <svg class="icon icon-sm"><use href="#icon-user"/></svg>
    <?php endif; ?>
  </a>
</div>
<div style="height:3px;background:linear-gradient(90deg,var(--brand) 0%,var(--brand-dd) 100%);"></div>

<?php if ($navHasMultiple): ?>
<script>
function toggleElderSwitcher(e) {
  e.stopPropagation();
  const dd = document.getElementById('elderSwitcherDropdown');
  const btn = document.getElementById('elderSwitcherBtn');
  const isOpen = dd.style.display === 'block';
  dd.style.display = isOpen ? 'none' : 'block';
  btn.classList.toggle('open', !isOpen);
}
document.addEventListener('click', function(e) {
  const dd = document.getElementById('elderSwitcherDropdown');
  const btn = document.getElementById('elderSwitcherBtn');
  if (dd && !dd.contains(e.target) && !btn.contains(e.target)) {
    dd.style.display = 'none';
    btn.classList.remove('open');
  }
});
localStorage.setItem('wb_selected_elder', '<?= (int)$navCurrentElderId ?>');
</script>
<?php endif; ?>