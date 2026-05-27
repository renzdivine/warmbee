<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <title><?= htmlspecialchars($pageTitle ?? 'WarmBee') ?> - WarmBee</title>
  <meta name="description" content="WarmBee connects family caregivers with elders, ensuring medicines are taken on time.">
  <link rel="icon" type="image/png" href="assets/images/logo/final_logo_round.png">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
  <link rel="stylesheet" href="assets/css/splash.css?v=<?= time() ?>">
  <link rel="stylesheet" href="assets/css/welcome.css?v=<?= time() ?>">
  <link rel="stylesheet" href="assets/css/auth.css?v=<?= time() ?>">
  <link rel="stylesheet" href="assets/css/manager.css?v=<?= time() ?>">
  <link rel="stylesheet" href="assets/css/elder.css?v=<?= time() ?>">
  <link rel="stylesheet" href="assets/css/alarm.css">
  <link rel="stylesheet" href="assets/css/responsive.css?v=<?= time() ?>">
  <style id="nav-pre-style">
    /* Suppress sidenav WIDTH transition on initial load only */
    .mgr-sidenav, .elder-sidenav { transition: none !important; }
    html.mgr-pre-collapsed .mgr-sidenav { width: 76px; }
    html.eld-pre-collapsed .elder-sidenav { width: 76px; }
  </style>
  <script>
    (function() {
      // Apply dark mode and high contrast before paint to prevent flash
      if (localStorage.getItem('warmbee_dark') === '1')
        document.documentElement.classList.add('dark');
      if (localStorage.getItem('warmbee_contrast') === '1')
        document.documentElement.classList.add('high-contrast');
      // Apply saved font size
      var fs = localStorage.getItem('warmbee_font_scale');
      var sizes = ['11px','12px','13px','14px','15px'];
      if (fs && sizes[fs-1]) document.documentElement.style.fontSize = sizes[fs-1];
      if (window.innerWidth > 900) {
        if (localStorage.getItem('mgrNavCollapsed') === '1')
          document.documentElement.classList.add('mgr-pre-collapsed');
        if (localStorage.getItem('eldNavCollapsed') === '1')
          document.documentElement.classList.add('eld-pre-collapsed');
      }
    })();
  </script>
</head>
<body>
