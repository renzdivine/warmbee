<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <title><?= htmlspecialchars($pageTitle ?? 'WarmBee') ?> - WarmBee</title>
  <meta name="description" content="WarmBee connects family caregivers with elders, ensuring medicines are taken on time.">
  <link rel="icon" type="image/png" href="assets/images/logo/final_logo_round.png">
  <?php if (!defined('APP_VER')) define('APP_VER', '2.5.0'); ?>
  <link rel="stylesheet" href="assets/css/style.css?v=<?= APP_VER ?>">
  <link rel="stylesheet" href="assets/css/splash.css?v=<?= APP_VER ?>">
  <link rel="stylesheet" href="assets/css/welcome.css?v=<?= APP_VER ?>">
  <link rel="stylesheet" href="assets/css/auth.css?v=<?= APP_VER ?>">
  <link rel="stylesheet" href="assets/css/manager.css?v=<?= APP_VER ?>">
  <link rel="stylesheet" href="assets/css/elder.css?v=<?= APP_VER ?>">
  <link rel="stylesheet" href="assets/css/alarm.css?v=<?= APP_VER ?>">
  <link rel="stylesheet" href="assets/css/responsive.css?v=<?= APP_VER ?>">
  <style id="nav-pre-style">
    /* Prevent sidebar flash/blink on page load */
    .mgr-sidenav, .elder-sidenav { transition: none !important; }
    html.mgr-pre-collapsed .mgr-sidenav { width: 76px; }
    html.eld-pre-collapsed .elder-sidenav { width: 76px; }
  </style>
  <script>
    (function() {
      // Only apply dark mode on app pages (manager/elder), NOT on welcome/auth/splash
      var page = '<?= $pageTitle ?? "Welcome" ?>';
      var authPages = ['Welcome','Two-Factor Authentication','Reset Password','Verify Identity','Set New Password','Verify Email'];
      var isAppPage = (authPages.indexOf(page) === -1);
      if (isAppPage && localStorage.getItem('warmbee_dark') === '1')
        document.documentElement.classList.add('dark');
      if (isAppPage && localStorage.getItem('warmbee_contrast') === '1')
        document.documentElement.classList.add('high-contrast');
      var fs = localStorage.getItem('warmbee_font_scale');
      var sizes = ['11px','12px','13px','14px','15px'];
      if (isAppPage && fs && sizes[fs-1]) document.documentElement.style.fontSize = sizes[fs-1];
      if (window.innerWidth > 900) {
        if (localStorage.getItem('mgrNavCollapsed') === '1')
          document.documentElement.classList.add('mgr-pre-collapsed');
        if (localStorage.getItem('eldNavCollapsed') === '1')
          document.documentElement.classList.add('eld-pre-collapsed');
      }
      // Sync all settings from server (cross-device sync) — only every 30 seconds
      if (isAppPage) {
        var lastSync = parseInt(sessionStorage.getItem('wb_last_sync') || '0');
        var now = Date.now();
        if (now - lastSync > 30000) {
          sessionStorage.setItem('wb_last_sync', String(now));
          fetch('index.php?page=api&action=sync_settings').then(function(r){return r.json();}).then(function(data){
            if (!data.settings) return;
            var s = data.settings;
            var serverDark = s.dark ? '1' : '0';
            if (serverDark !== localStorage.getItem('warmbee_dark')) {
              localStorage.setItem('warmbee_dark', serverDark);
              if (serverDark === '1') document.documentElement.classList.add('dark');
              else document.documentElement.classList.remove('dark');
              var dmToggle = document.getElementById('dmToggle');
              if (dmToggle) { dmToggle.checked = (serverDark === '1'); if (typeof updateDm === 'function') updateDm(); }
            }
            var serverContrast = s.contrast ? '1' : '0';
            if (serverContrast !== localStorage.getItem('warmbee_contrast')) {
              localStorage.setItem('warmbee_contrast', serverContrast);
              if (serverContrast === '1') document.documentElement.classList.add('high-contrast');
              else document.documentElement.classList.remove('high-contrast');
            }
            var serverFont = String(s.font_scale || 3);
            if (serverFont !== localStorage.getItem('warmbee_font_scale')) {
              localStorage.setItem('warmbee_font_scale', serverFont);
              var sizes = ['11px','12px','13px','14px','15px'];
              if (sizes[serverFont-1]) document.documentElement.style.fontSize = sizes[serverFont-1];
            }
            if (s.med_sound) localStorage.setItem('warmbee_med_sound', s.med_sound);
            if (s.med_vol) localStorage.setItem('warmbee_med_vol', String(s.med_vol));
            if (s.sos_sound) localStorage.setItem('warmbee_sos_sound', s.sos_sound);
            if (s.sos_vol) localStorage.setItem('warmbee_sos_vol', String(s.sos_vol));
            if (s.loc_enabled !== undefined) localStorage.setItem('wb_loc_enabled', String(s.loc_enabled));
          }).catch(function(){});
        }
      }
    })();
  </script>
</head>
<body>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var token = '<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>';
  document.querySelectorAll('form').forEach(function(form) {
    if (!form.querySelector('input[name="_csrf"]')) {
      var input = document.createElement('input');
      input.type = 'hidden'; input.name = '_csrf'; input.value = token;
      form.appendChild(input);
    }
  });
  var observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(m) {
      m.addedNodes.forEach(function(node) {
        if (node.nodeType === 1) {
          var forms = node.tagName === 'FORM' ? [node] : (node.querySelectorAll ? node.querySelectorAll('form') : []);
          forms.forEach(function(f) {
            if (!f.querySelector('input[name="_csrf"]')) {
              var i = document.createElement('input');
              i.type = 'hidden'; i.name = '_csrf'; i.value = token;
              f.appendChild(i);
            }
          });
        }
      });
    });
  });
  observer.observe(document.body, { childList: true, subtree: true });
});
</script>
