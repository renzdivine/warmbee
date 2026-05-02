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
</nav>

<?php include __DIR__ . '/global_alerts.php'; ?>
