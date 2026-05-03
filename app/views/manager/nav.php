<div class="mgr-topnav">
  <button onclick="toggleMgrSidenav()" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;border:1.5px solid var(--rule);background:var(--surface);color:var(--muted);cursor:pointer;flex-shrink:0;margin-left:16px;">
    <svg class="icon icon-sm"><use href="#icon-menu"/></svg>
  </button>
  <div class="nav-logo" style="margin-left:12px;"><img src="assets/images/logo/final_logo.jpg" width="42" height="42" alt="WarmBee Logo" style="border-radius:22%;object-fit:cover;width:42px;height:42px;"></div>
  <span class="warmbee-brand-name" style="margin-left:10px;">Warm<span class="bee">Bee</span></span>
  <div style="width:1.5px;height:28px;background:var(--rule);margin:0 8px;"></div>
  <span class="badge badge-brand" style="font-size:0.7rem;">Manager</span>
  <?php
    $nav2faEnabled = false;
    if (!empty($_SESSION['cm_id'])) {
      require_once BASE_PATH . '/app/models/CoManagerModel.php';
      $navCms = new CoManagerModel();
      $nav2faEnabled = $navCms->is2faEnabled((int)$_SESSION['cm_id']);
    }
  ?>
  <?php if ($nav2faEnabled): ?>
    <span style="display:inline-flex;align-items:center;gap:3px;font-size:0.68rem;font-weight:800;color:#16a34a;background:#dcfce7;border:1.5px solid #bbf7d0;border-radius:20px;padding:2px 8px;">
      <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      Protected
    </span>
  <?php else: ?>
    <span style="display:inline-flex;align-items:center;gap:3px;font-size:0.68rem;font-weight:800;color:#dc2626;background:#fee2e2;border:1.5px solid #fecaca;border-radius:20px;padding:2px 8px;">
      <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      Unprotected
    </span>
  <?php endif; ?>
  <?php if (!empty($all_elders) && count($all_elders) > 1): ?>
  <div style="margin-left: 16px;">
      <select onchange="window.location.href='index.php?page=manager&tab=<?= htmlspecialchars($tab ?? 'dashboard') ?>&elder_id='+this.value" style="padding:6px 10px;border-radius:10px;border:2px solid var(--rule);font-weight:800;font-size:0.8rem;background:var(--surface);color:var(--ink);cursor:pointer;outline:none;">
          <?php foreach ($all_elders as $e): ?>
              <option value="<?= $e['id'] ?>" <?= ($elder && $elder['id'] == $e['id']) ? 'selected' : '' ?>>Managing: <?= htmlspecialchars($e['name']) ?></option>
          <?php endforeach; ?>
      </select>
  </div>
  <?php elseif (!empty($elder)): ?>
    <span style="margin-left: 16px; font-size:0.85rem; font-weight:800; color:var(--ink-2);background:var(--surface);padding:6px 12px;border-radius:10px;border:2px solid var(--rule);">Managing: <?= htmlspecialchars($elder['name']) ?></span>
  <?php endif; ?>
  <div style="margin-left:auto;display:flex;align-items:center;gap:14px;padding-right:8px;">
    <div id="mgrClock" style="font-size:0.78rem;font-weight:700;color:var(--muted);white-space:nowrap;display:flex;align-items:center;gap:5px;">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      <span id="mgrClockText">--:-- --</span>
    </div>
    <span style="font-size:0.9rem;font-weight:700;color:var(--ink);"><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></span>
    <a href="index.php?page=auth&action=logout" class="btn btn-ghost btn-sm" onclick="event.preventDefault();showLogoutModal();">
      <svg class="icon icon-sm"><use href="#icon-logout"/></svg> Log Out
    </a>
  </div>
</div>
<div style="height:3px;background:linear-gradient(90deg,var(--brand) 0%,var(--brand-dd) 100%);"></div>
