<div class="page" id="page-appointments">
  <div class="flex-between mb-14">
    <div class="small text-muted">2 upcoming appointments</div>
    <button class="btn btn-brand" onclick="openModal('addApptModal')">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
      Add Appointment
    </button>
  </div>

  <div class="appt-item">
    <div class="appt-date"><div class="appt-month">APR</div><div class="appt-day">5</div></div>
    <div style="flex:1;"><div class="h3">Dr. Maria Santos</div><div class="small text-muted">Cardiologist · 10:00 AM</div><div class="tiny text-muted mt-6">Heart Center, Cebu City</div></div>
    <span class="badge badge-blue">Tomorrow</span>
  </div>
  <div class="appt-item">
    <div class="appt-date" style="background:var(--brand-d);"><div class="appt-month">APR</div><div class="appt-day">8</div></div>
    <div style="flex:1;"><div class="h3">Dr. Jose Cruz</div><div class="small text-muted">Endocrinologist · 2:30 PM</div><div class="tiny text-muted mt-6">Diabetes Clinic, Mandaue</div></div>
    <span class="badge badge-brand">In 7 days</span>
  </div>

  <div class="divider" style="margin:24px 0;"></div>
  <div class="flex-between mb-14"><div class="h3">Past Appointments</div><span class="badge badge-neutral">3 records</span></div>

  <div class="card">
    <div style="padding:0;">
      <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1.5px solid var(--rule);">
        <div style="background:var(--canvas-2);color:var(--muted);border-radius:var(--r-md);padding:8px 12px;text-align:center;flex-shrink:0;min-width:52px;"><div class="tiny fw-800" style="text-transform:uppercase;">MAR</div><div style="font-size:1.3rem;font-weight:900;line-height:1;font-family:'DM Mono',monospace;">15</div></div>
        <div style="flex:1;"><div class="small fw-700">Dr. Maria Santos — Cardiology</div><div class="tiny text-muted mt-6">10:00 AM · Heart Center, Cebu City</div><div class="tiny text-muted mt-6" style="font-style:italic;">Notes: BP stable. Continue Amlodipine. Follow-up in 3 weeks.</div></div>
        <span class="badge badge-neutral">Done</span>
      </div>
      <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1.5px solid var(--rule);">
        <div style="background:var(--canvas-2);color:var(--muted);border-radius:var(--r-md);padding:8px 12px;text-align:center;flex-shrink:0;min-width:52px;"><div class="tiny fw-800" style="text-transform:uppercase;">FEB</div><div style="font-size:1.3rem;font-weight:900;line-height:1;font-family:'DM Mono',monospace;">28</div></div>
        <div style="flex:1;"><div class="small fw-700">Dr. Jose Cruz — Endocrinology</div><div class="tiny text-muted mt-6">2:30 PM · Diabetes Clinic, Mandaue</div><div class="tiny text-muted mt-6" style="font-style:italic;">Notes: HbA1c improved. Metformin dosage maintained.</div></div>
        <span class="badge badge-neutral">Done</span>
      </div>
      <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;">
        <div style="background:var(--canvas-2);color:var(--muted);border-radius:var(--r-md);padding:8px 12px;text-align:center;flex-shrink:0;min-width:52px;"><div class="tiny fw-800" style="text-transform:uppercase;">JAN</div><div style="font-size:1.3rem;font-weight:900;line-height:1;font-family:'DM Mono',monospace;">10</div></div>
        <div style="flex:1;"><div class="small fw-700">Dr. Maria Santos — Cardiology</div><div class="tiny text-muted mt-6">9:00 AM · Heart Center, Cebu City</div><div class="tiny text-muted mt-6" style="font-style:italic;">Notes: Annual checkup. All vitals normal. Continue current medications.</div></div>
        <span class="badge badge-neutral">Done</span>
      </div>
    </div>
  </div>
</div>
