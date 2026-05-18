<nav class="mgr-sidenav" id="mgrSidenav">
  <div class="mgr-nav-items">
    <?php
    $navItems = [
      'dashboard'    => ['icon' => 'icon-home',           'label' => 'Home'],
      'medicines'    => ['icon' => 'icon-pill',           'label' => 'Medicines'],
      'calendar'     => ['icon' => 'icon-calendar',       'label' => 'Calendar'],
      'appointments' => ['icon' => 'icon-stethoscope',    'label' => 'Appointments'],
      'alerts'       => ['icon' => 'icon-bell',           'label' => 'Notifications'],
      'messages'     => ['icon' => 'icon-mail',           'label' => 'Messages'],
    ];
    foreach ($navItems as $key => $item):
    ?>
    <a href="index.php?page=manager&tab=<?= $key ?>"
       class="m-nav-item <?= ($activeTab ?? '') === $key ? 'active' : '' ?>"
       style="text-decoration:none;">
      <div class="m-nav-icon" style="position:relative;overflow:visible;">
        <svg class="icon icon-sm"><use href="#<?= $item['icon'] ?>"/></svg>
        <?php if ($key === 'alerts'): ?>
        <span id="missedDoseBadge" style="display:none;position:absolute;top:-8px;right:-8px;background:#EF4444;color:#fff;border-radius:50%;font-size:0.75rem;font-weight:900;width:20px;height:20px;line-height:20px;text-align:center;border:2px solid #fff;pointer-events:none;z-index:10;"></span>
        <?php endif; ?>
      </div>
      <div class="m-nav-label"><?= $item['label'] ?></div>
      <?php if ($key === 'alerts'): ?>
      <span id="missedDoseBadgeLabel" style="display:none;background:#EF4444;color:#fff;border-radius:999px;font-size:0.6rem;font-weight:800;padding:2px 7px;min-width:20px;text-align:center;line-height:15px;margin-left:auto;flex-shrink:0;"></span>
      <?php endif; ?>
    </a>
    <?php endforeach; ?>
  </div>
  <div class="mgr-sidenav-footer">
    <a href="index.php?page=auth&action=logout" class="m-nav-item" style="text-decoration:none;color:var(--muted);" onclick="event.preventDefault();showLogoutModal();">
      <div class="m-nav-icon"><svg class="icon icon-sm"><use href="#icon-logout"/></svg></div>
      <div class="m-nav-label mgr-logout-label">Log Out</div>
    </a>
  </div>
</nav>

<?php include __DIR__ . '/global_alerts.php'; ?>
