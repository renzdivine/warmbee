<div class="page" id="page-affirmations">
  <div class="flex-between mb-14">
    <div><div class="h2">Daily Affirmations</div><div class="small text-muted mt-6">Send encouraging messages to Rosa. She sees the latest one on her home screen.</div></div>
  </div>
  <div class="g2">
    <div class="card card-p">
      <div class="h3 mb-14" style="display:flex;align-items:center;gap:8px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--brand-dd)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        Send a Message
      </div>
      <div class="form-group">
        <label class="form-label">Your message to Rosa</label>
        <textarea class="form-control" id="affirmationText" rows="4" placeholder="e.g., You are doing amazing, Mama! We are so proud of you every single day."></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Sign as</label>
        <input class="form-control" id="affirmationFrom" value="Maria, your daughter">
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
        <div class="small text-muted fw-700" style="width:100%;margin-bottom:6px;">Quick messages:</div>
        <button class="btn btn-ghost btn-sm" onclick="setAffirmation('You are loved every single day. We are so proud of you, Mama!')">Loved every day</button>
        <button class="btn btn-ghost btn-sm" onclick="setAffirmation('Keep going, Mama! Your strength inspires us all.')">Keep going</button>
        <button class="btn btn-ghost btn-sm" onclick="setAffirmation('Good morning! Wishing you a healthy and happy day today.')">Good morning</button>
        <button class="btn btn-ghost btn-sm" onclick="setAffirmation('We are thinking of you and sending you all our love.')">Thinking of you</button>
      </div>
      <button class="btn btn-brand" style="width:100%;" onclick="sendAffirmation()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" x2="11" y1="2" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        Send to Rosa
      </button>
    </div>
    <div class="card">
      <div class="card-header"><span class="card-header-title">Sent Messages</span><span class="badge badge-brand">3 sent</span></div>
      <div style="padding:0;">
        <div style="padding:16px 20px;border-bottom:1.5px solid var(--rule);background:var(--brand-lll);border-left:3px solid var(--brand);">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;"><span class="badge badge-brand">Active · Showing now</span><span class="tiny text-muted mono">Today, 7:30 AM</span></div>
          <div class="small fw-700" style="color:var(--ink);line-height:1.6;">"You are loved every single day. We are so proud of you, Mama!"</div>
          <div class="tiny text-muted mt-6">— Maria, your daughter</div>
        </div>
        <div style="padding:16px 20px;border-bottom:1.5px solid var(--rule);">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;"><span class="badge badge-neutral">Yesterday</span><span class="tiny text-muted mono">Mar 31, 8:00 AM</span></div>
          <div class="small fw-700" style="color:var(--ink);line-height:1.6;">"Good morning Mama! Don't forget to take your medicine. We love you!"</div>
          <div class="tiny text-muted mt-6">— Juan, your son</div>
        </div>
        <div style="padding:16px 20px;">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;"><span class="badge badge-neutral">2 days ago</span><span class="tiny text-muted mono">Mar 30, 9:15 AM</span></div>
          <div class="small fw-700" style="color:var(--ink);line-height:1.6;">"Keep going, Mama! Your strength inspires us all. See you Sunday!"</div>
          <div class="tiny text-muted mt-6">— Maria, your daughter</div>
        </div>
      </div>
    </div>
  </div>
</div>
