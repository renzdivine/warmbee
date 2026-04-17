<nav class="elder-sidenav" id="elderSidenav">
  <div style="padding:12px 4px 16px;text-align:center;border-bottom:2px solid var(--bee-ll);margin-bottom:12px;overflow:hidden;">
    <div style="display:flex;justify-content:center;">
      <svg class="icon" style="color:var(--bee);width:52px;height:52px;"><use href="#icon-user-circle"/></svg>
    </div>
    <div class="e-side-name" style="font-family:'Nunito',sans-serif;font-size:1rem;font-weight:800;color:var(--ink);margin-top:4px;"><?= htmlspecialchars($elder['name'] ?? '') ?></div>
    <div style="font-size:0.72rem;font-weight:700;color:var(--bee-dd);background:var(--bee-ll);border-radius:var(--r-pill);padding:4px 10px;margin:6px auto 0;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;">
      <svg class="icon icon-sm" style="flex-shrink:0;"><use href="#icon-star"/></svg> Explorer Bee
    </div>
  </div>
  <div class="elder-nav-items">
    <?php
    $navItems = [
      'home'          => ['icon' => 'icon-home',      'label' => 'Home Base'],
      'history'       => ['icon' => 'icon-file-text', 'label' => 'Quest History'],
      'appointments'  => ['icon' => 'icon-calendar',  'label' => 'Appointments'],
      'notifications' => ['icon' => 'icon-bell',      'label' => 'Notifications'],
      'profile'       => ['icon' => 'icon-user',      'label' => 'My Profile'],
    ];
    foreach ($navItems as $key => $item):
    ?>
    <a href="index.php?page=elder&tab=<?= $key ?>"
       class="e-nav-item <?= ($activeTab ?? '') === $key ? 'active' : '' ?>"
       style="text-decoration:none;">
      <div class="e-nav-icon"><svg class="icon"><use href="#<?= $item['icon'] ?>"/></svg></div>
      <div class="e-nav-label"><?= $item['label'] ?></div>
    </a>
    <?php endforeach; ?>
  </div>
  <div class="elder-sidenav-footer">
    <a href="index.php?page=auth&action=logout"
       style="display:flex;align-items:center;gap:12px;padding:14px 16px;width:100%;border:2px solid var(--rule-2);border-radius:var(--r-xl);background:transparent;font-family:'Nunito',sans-serif;text-decoration:none;transition:all 0.2s;color:var(--red);"
       onmouseover="this.style.background='var(--red-l)'" onmouseout="this.style.background='transparent'">
      <svg class="icon"><use href="#icon-logout"/></svg>
      <span class="elder-logout-label" style="font-size:0.95rem;font-weight:800;">Log Out</span>
    </a>
  </div>
</nav>
