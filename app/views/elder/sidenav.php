<nav class="elder-sidenav" id="elderSidenav">
  <div class="elder-nav-items" style="padding-top:8px;">
    <?php
    $navItems = [
      'home'          => ['icon' => 'icon-home',        'label' => 'Home'],
      'schedules'     => ['icon' => 'icon-pill',        'label' => 'Medicines'],
      'calendar'      => ['icon' => 'icon-calendar',    'label' => 'Calendar'],
      'appointments'  => ['icon' => 'icon-stethoscope', 'label' => 'Appointments'],
      'notifications' => ['icon' => 'icon-bell',        'label' => 'Notifications'],
      'settings'      => ['icon' => 'icon-settings',    'label' => 'Settings'],
    ];
    foreach ($navItems as $key => $item):
    ?>
    <a href="index.php?page=elder&tab=<?= $key ?>"
       class="e-nav-item <?= ($activeTab ?? '') === $key ? 'active' : '' ?>"
       style="text-decoration:none;">
      <div class="e-nav-icon"><svg class="icon icon-sm"><use href="#<?= $item['icon'] ?>"/></svg></div>
      <div class="e-nav-label"><?= $item['label'] ?></div>
    </a>
    <?php endforeach; ?>
  </div>
  <div class="elder-sidenav-footer">
    <a href="index.php?page=auth&action=logout" class="e-nav-item" style="text-decoration:none;color:var(--muted);" onclick="event.preventDefault();showLogoutModal();">
      <div class="e-nav-icon"><svg class="icon icon-sm"><use href="#icon-logout"/></svg></div>
      <div class="e-nav-label elder-logout-label">Log Out</div>
    </a>
  </div>
</nav>
