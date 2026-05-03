<?php
$allEldersData = $all_elders ?? [];
if (!empty($allEldersData) && count($allEldersData) > 1):
    $currentElderId = $elder['id'] ?? $elder['user_id'] ?? 0;
    $currentTab = $tab ?? 'dashboard';
?>
<div class="elder-selector-bar" style="margin-bottom:18px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:10px 16px;background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);">
  <svg class="icon icon-sm" style="color:var(--brand);flex-shrink:0;"><use href="#icon-users"/></svg>
  <label style="font-size:0.82rem;font-weight:700;color:var(--muted);white-space:nowrap;">Viewing elder:</label>
  <select onchange="window.location.href='index.php?page=manager&tab=<?= $currentTab ?>&elder_id=' + this.value"
    style="padding:7px 12px;border:1.5px solid var(--rule);border-radius:10px;background:var(--surface);font-size:0.88rem;font-weight:700;color:var(--ink);cursor:pointer;font-family:'Plus Jakarta Sans',sans-serif;min-width:160px;outline:none;transition:border-color 0.2s;"
    onfocus="this.style.borderColor='var(--brand)'" onblur="this.style.borderColor='var(--rule)'">
    <?php foreach ($allEldersData as $e):
        $eId = $e['id'] ?? $e['user_id'] ?? 0;
        $eName = htmlspecialchars($e['name'] ?? trim(($e['first_name'] ?? '') . ' ' . ($e['last_name'] ?? '')));
        $isSelected = ($eId == $currentElderId) ? 'selected' : '';
    ?>
    <option value="<?= $eId ?>" <?= $isSelected ?>><?= $eName ?></option>
    <?php endforeach; ?>
  </select>
  <span style="font-size:0.72rem;font-weight:600;color:var(--muted);margin-left:auto;"><?= count($allEldersData) ?> elders linked</span>
</div>
<?php endif; ?>
