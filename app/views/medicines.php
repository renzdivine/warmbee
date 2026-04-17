<div class="page" id="page-medicines">
  <div class="flex-between mb-14">
    <div class="small text-muted">4 medicines registered for Rosa</div>
    <button class="btn btn-brand" onclick="openModal('addMedModal')">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
      Add Medicine
    </button>
  </div>
  <div class="alert alert-warn mb-14">
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
    <div><strong>Metformin 500mg</strong> is critically low (5 tablets). Rosa has been notified.</div>
  </div>
  <div class="table-wrap">
    <table><thead><tr><th>Medicine</th><th>Dosage</th><th>Schedule</th><th>Instructions</th><th>Stock</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <tr>
        <td><div class="flex-gap"><div class="pill-thumb pt-blue" style="width:32px;height:32px;"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg></div><span class="td-name">Amlodipine</span></div></td>
        <td class="mono" style="font-size:0.75rem;">5mg</td><td>08:00 AM</td><td class="text-muted">With water</td>
        <td><div class="small fw-700">28 tablets</div><div class="stock-bar" style="width:70px;"><div class="stock-fill" style="width:80%;background:var(--brand);"></div></div></td>
        <td><span class="badge badge-brand">Good</span></td>
        <td><button class="btn btn-ghost btn-sm" onclick="openModal('editMedModal')"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg></button></td>
      </tr>
      <tr>
        <td><div class="flex-gap"><div class="pill-thumb pt-amber" style="width:32px;height:32px;"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg></div><span class="td-name">Metformin</span></div></td>
        <td class="mono" style="font-size:0.75rem;">500mg</td><td>12:00 PM</td><td class="text-muted">With lunch</td>
        <td><div class="small fw-700">5 tablets</div><div class="stock-bar" style="width:70px;"><div class="stock-fill" style="width:10%;background:var(--red);"></div></div></td>
        <td><span class="badge badge-red">Low</span></td>
        <td><div class="flex-gap"><button class="btn btn-ghost btn-sm" onclick="openModal('editMedModal')"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg></button><button class="btn btn-sm" style="background:var(--amber-l);color:var(--amber);border:1.5px solid var(--amber);" onclick="showToast('success','Stock updated')">+Stock</button></div></td>
      </tr>
      <tr>
        <td><div class="flex-gap"><div class="pill-thumb pt-red" style="width:32px;height:32px;"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg></div><span class="td-name">Losartan</span></div></td>
        <td class="mono" style="font-size:0.75rem;">50mg</td><td>08:00 PM</td><td class="text-muted">At bedtime</td>
        <td><div class="small fw-700">20 tablets</div><div class="stock-bar" style="width:70px;"><div class="stock-fill" style="width:40%;background:var(--amber);"></div></div></td>
        <td><span class="badge badge-amber">Reorder</span></td>
        <td><button class="btn btn-ghost btn-sm" onclick="openModal('editMedModal')"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg></button></td>
      </tr>
      <tr>
        <td><div class="flex-gap"><div class="pill-thumb pt-brand" style="width:32px;height:32px;"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg></div><span class="td-name">Vitamin D</span></div></td>
        <td class="mono" style="font-size:0.75rem;">1000IU</td><td>09:00 AM</td><td class="text-muted">With breakfast</td>
        <td><div class="small fw-700">45 capsules</div><div class="stock-bar" style="width:70px;"><div class="stock-fill" style="width:90%;background:var(--brand);"></div></div></td>
        <td><span class="badge badge-brand">Good</span></td>
        <td><button class="btn btn-ghost btn-sm" onclick="openModal('editMedModal')"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg></button></td>
      </tr>
    </tbody></table>
  </div>
</div>
