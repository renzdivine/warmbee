<nav class="mgr-sidenav" id="mgrSidenav">
  <div class="mgr-nav-items">
    <?php
    $navItems = [
      'dashboard'    => ['icon' => 'icon-home',           'label' => 'Dashboard'],
      'medicines'    => ['icon' => 'icon-pill',           'label' => 'Medicines'],
      'schedules'    => ['icon' => 'icon-clock',          'label' => 'Schedules'],
      'doselog'      => ['icon' => 'icon-file-text',      'label' => 'Dose Log'],
      'alerts'       => ['icon' => 'icon-alert-triangle', 'label' => 'Alerts'],
      'appointments' => ['icon' => 'icon-calendar',       'label' => 'Appointments'],
      'messages'     => ['icon' => 'icon-mail',           'label' => 'Messages'],
      'profile'      => ['icon' => 'icon-user',           'label' => 'Profile'],
    ];
    foreach ($navItems as $key => $item):
    ?>
    <a href="index.php?page=manager&tab=<?= $key ?>"
       class="m-nav-item <?= ($activeTab ?? '') === $key ? 'active' : '' ?>"
       style="text-decoration:none;">
      <div class="m-nav-icon"><svg class="icon icon-sm"><use href="#<?= $item['icon'] ?>"/></svg></div>
      <div class="m-nav-label"><?= $item['label'] ?></div>
    </a>
    <?php endforeach; ?>
  </div>
  <div class="mgr-sidenav-footer">
    <a href="index.php?page=auth&action=logout"
       style="display:flex;align-items:center;gap:12px;padding:14px 16px;width:100%;border:2px solid var(--rule-2);border-radius:var(--r-xl);background:transparent;cursor:pointer;font-family:'Plus Jakarta Sans',sans-serif;text-decoration:none;transition:all 0.2s;color:var(--red);"
       onmouseover="this.style.background='var(--red-l)'" onmouseout="this.style.background='transparent'">
      <svg class="icon"><use href="#icon-logout"/></svg>
      <span class="mgr-logout-label" style="font-size:0.95rem;font-weight:700;">Log Out</span>
    </a>
  </div>
</nav>
