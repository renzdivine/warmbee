<div id="logoutModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,25,35,0.55);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
  <div style="background:#fff;border-radius:20px;max-width:380px;width:100%;box-shadow:0 24px 60px rgba(0,0,0,0.2);animation:slideUpFade 0.2s ease;overflow:hidden;">
    <!-- Header -->
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:var(--canvas-2);border-bottom:1.5px solid var(--rule);">
      <div style="font-size:0.95rem;font-weight:700;color:var(--ink-3);">Log Out</div>
      <button onclick="closeLogoutModal()" style="background:transparent;border:none;cursor:pointer;color:var(--muted);width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;transition:background 0.15s,color 0.15s;" onmouseenter="this.style.background='var(--red-l)';this.style.color='var(--red)'" onmouseleave="this.style.background='transparent';this.style.color='var(--muted)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <!-- Body -->
    <div style="padding:20px 20px 8px;display:flex;align-items:flex-start;gap:14px;">
      <div style="width:48px;height:48px;border-radius:14px;background:var(--red-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg class="icon" style="color:var(--red);width:24px;height:24px;"><use href="#icon-logout"/></svg>
      </div>
      <div style="font-size:0.9rem;color:var(--muted);font-weight:600;line-height:1.5;padding-top:4px;">Are you sure you want to log out of WarmBee?</div>
    </div>
    <!-- Footer -->
    <div style="padding:14px 20px;border-top:1.5px solid var(--rule);display:flex;gap:10px;justify-content:flex-end;margin-top:12px;">
      <button onclick="closeLogoutModal()" style="padding:9px 18px;border-radius:10px;border:1.5px solid var(--rule-2);background:transparent;font-family:'Plus Jakarta Sans',sans-serif;font-size:0.85rem;font-weight:700;color:var(--muted);cursor:pointer;transition:background 0.15s;" onmouseenter="this.style.background='var(--canvas-2)'" onmouseleave="this.style.background='transparent'">Cancel</button>
      <a href="index.php?page=auth&action=logout" style="padding:9px 18px;border-radius:10px;border:none;background:var(--red);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.85rem;font-weight:700;color:#fff;cursor:pointer;text-decoration:none;display:flex;align-items:center;gap:6px;transition:background 0.15s;" onmouseenter="this.style.background='#dc2626'" onmouseleave="this.style.background='var(--red)'">
        <svg class="icon icon-sm" style="color:#fff;"><use href="#icon-logout"/></svg> Log Out
      </a>
    </div>
  </div>
</div>
