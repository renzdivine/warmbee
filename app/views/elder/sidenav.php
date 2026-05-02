<nav class="elder-sidenav" id="elderSidenav">
  <div style="padding:12px 4px 16px;text-align:center;border-bottom:2px solid var(--bee-ll);margin-bottom:12px;overflow:hidden;">
    <div class="e-side-av" style="display:flex;justify-content:center;">
      <?php if (!empty($elder['photo_url'])): ?>
        <img src="<?= htmlspecialchars($elder['photo_url']) ?>" class="img-zoom" style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2.5px solid var(--bee);">
      <?php else: ?>
        <svg class="icon" style="color:var(--bee);width:52px;height:52px;"><use href="#icon-user-circle"/></svg>
      <?php endif; ?>
    </div>
    <div class="e-side-name" style="font-family:'Nunito',sans-serif;font-size:1rem;font-weight:800;color:var(--ink);margin-top:4px;"><?= htmlspecialchars($elder['name'] ?? '') ?></div>
    <div class="e-side-badge" style="font-size:0.72rem;font-weight:700;color:var(--bee-dd);background:var(--bee-ll);border-radius:var(--r-pill);padding:4px 10px;margin:6px auto 0;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;">
      <svg class="icon icon-sm" style="flex-shrink:0;"><use href="#icon-star"/></svg> Explorer Bee
    </div>
  </div>
  <div class="elder-nav-items">
    <?php
    $navItems = [
      'home'          => ['icon' => 'icon-home',      'label' => 'Home'],
      'schedules'     => ['icon' => 'icon-clock',     'label' => 'My Routine'],
      'history'       => ['icon' => 'icon-calendar',  'label' => 'History'],
      'appointments'  => ['icon' => 'icon-calendar',  'label' => 'Appointments'],
      'notifications' => ['icon' => 'icon-bell',      'label' => 'Notifications'],
      'profile'       => ['icon' => 'icon-user',      'label' => 'Profile'],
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
</nav>
