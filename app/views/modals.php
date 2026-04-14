<!-- Medicine Alarm Overlay -->
<div id="medAlarm" role="alertdialog" aria-modal="true" aria-labelledby="alarmMedName">
  <div class="alarm-box">
    <div class="alarm-title">⏰ Time for your medicine</div>
    <div style="display:flex;align-items:center;gap:24px;margin:20px 0 28px;position:relative;z-index:1;">
      <div style="position:relative;flex-shrink:0;">
        <div class="alarm-pulse-ring">
          <div id="alarmMedPhoto" style="width:100%;height:100%;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center;background:var(--amber-l);">
            <span style="font-size:3rem;">💊</span>
          </div>
        </div>
      </div>
      <div style="text-align:left;">
        <div class="alarm-med-name" id="alarmMedName">Metformin 500mg</div>
        <div class="alarm-instruction" id="alarmInstruction">1 tablet · Take with lunch</div>
      </div>
    </div>
    <button class="alarm-took-btn" onclick="alarmTook()">✅ I Took It</button>
    <button class="alarm-snooze-btn" onclick="alarmSnooze()">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      Remind me in 15 minutes
    </button>
    <button class="alarm-skip-btn" onclick="alarmSkip()">Skip this dose</button>
    <div class="alarm-countdown">Auto-snooze in <span id="alarmCountdown">8:00</span></div>
    <div class="alarm-progress"><div class="alarm-progress-fill" id="alarmProgressFill"></div></div>
  </div>
</div>

<!-- Add Medicine Modal -->
<div class="overlay hidden" id="addMedModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Add New Medicine</span>
      <button class="modal-close" onclick="closeModal('addMedModal')"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Medicine Name</label><input class="form-control" type="text" placeholder="e.g., Amlodipine"></div>
        <div class="form-group"><label class="form-label">Dosage</label><input class="form-control" type="text" placeholder="e.g., 5mg"></div>
      </div>
      <div class="form-group"><label class="form-label">Instructions</label><input class="form-control" placeholder="e.g., Take 1 tablet with water"></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Reminder Time</label><input class="form-control" type="time" value="08:00"></div>
        <div class="form-group"><label class="form-label">Starting Stock</label><input class="form-control" type="number" placeholder="e.g., 30"></div>
      </div>
      <div class="form-group"><label class="form-label">Low Stock Alert</label><input class="form-control" type="number" placeholder="e.g., 10"><div class="form-hint">Notify when stock drops below this number.</div></div>
      <div class="form-group">
        <label class="form-label">Pill Photo</label>
        <div class="upload-box" onclick="showToast('success','Upload feature active')">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--brand-dd)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 8px;display:block;"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
          <div class="small fw-700" style="color:var(--brand-dd);">Upload pill photo</div>
          <div class="tiny text-muted">Helps elder identify the correct medicine</div>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Pill Color</label>
        <div style="display:flex;align-items:center;gap:8px;">
          <div class="color-option sel" style="background:var(--blue);"></div>
          <div class="color-option" style="background:var(--brand);"></div>
          <div class="color-option" style="background:var(--amber);"></div>
          <div class="color-option" style="background:var(--red);"></div>
          <div class="color-option" style="background:#38A89D;"></div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('addMedModal')">Cancel</button>
      <button class="btn btn-brand" onclick="closeModal('addMedModal');showToast('success','Medicine added successfully')">Save Medicine</button>
    </div>
  </div>
</div>

<!-- Edit Medicine Modal -->
<div class="overlay hidden" id="editMedModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Edit Medicine — Amlodipine 5mg</span>
      <button class="modal-close" onclick="closeModal('editMedModal')"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Medicine Name</label><input class="form-control" value="Amlodipine"></div>
        <div class="form-group"><label class="form-label">Dosage</label><input class="form-control" value="5mg"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Reminder Time</label><input class="form-control" type="time" value="08:00"></div>
        <div class="form-group"><label class="form-label">Current Stock</label><input class="form-control" type="number" value="28"></div>
      </div>
      <div class="form-group"><label class="form-label">Instructions</label><input class="form-control" value="Take 1 tablet with water"></div>
      <div class="form-group">
        <label class="form-label">Update Pill Photo</label>
        <div class="upload-box" onclick="showToast('success','Upload feature active')">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--brand-dd)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 6px;display:block;"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
          <div class="small fw-700" style="color:var(--brand-dd);">Click to upload new photo</div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-danger btn-sm" onclick="closeModal('editMedModal');showToast('error','Medicine removed')">Remove</button>
      <div style="flex:1;"></div>
      <button class="btn btn-ghost" onclick="closeModal('editMedModal')">Cancel</button>
      <button class="btn btn-brand" onclick="closeModal('editMedModal');showToast('success','Changes saved')">Save Changes</button>
    </div>
  </div>
</div>

<!-- Add Appointment Modal -->
<div class="overlay hidden" id="addApptModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Add Appointment</span>
      <button class="modal-close" onclick="closeModal('addApptModal')"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg></button>
    </div>
    <div class="modal-body">
      <div class="form-group"><label class="form-label">Doctor Name</label><input class="form-control" placeholder="e.g., Dr. Maria Santos"></div>
      <div class="form-group"><label class="form-label">Specialty</label><input class="form-control" placeholder="e.g., Cardiologist"></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Date</label><input class="form-control" type="date"></div>
        <div class="form-group"><label class="form-label">Time</label><input class="form-control" type="time"></div>
      </div>
      <div class="form-group"><label class="form-label">Clinic / Hospital</label><input class="form-control" placeholder="e.g., Heart Center, Cebu City"></div>
      <div class="form-group"><label class="form-label">Notes</label><textarea class="form-control" rows="2" placeholder="Bring records, fasting required, etc."></textarea></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('addApptModal')">Cancel</button>
      <button class="btn btn-brand" onclick="closeModal('addApptModal');showToast('success','Appointment saved')">Save Appointment</button>
    </div>
  </div>
</div>
