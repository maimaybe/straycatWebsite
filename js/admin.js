/* ============================================================
   PawsCare Portal — Admin JavaScript
   File: js/admin.js
   Description: Revenue chart rendering, member table with
                client-side filter/search/pagination, edit modal,
                stat counter animation, and CSV export.
   ============================================================ */

'use strict';

/* ══════════════════════════════════════════════════════════════
   DATA  (replace with PHP/CI backend fetch later)
══════════════════════════════════════════════════════════════ */
const MEMBERS = [
  { id:1, name:'Ahmad Rizal',   email:'ahmad@gmail.com',   type:'Individual', plan:'supporter', status:'active',  joined:'1 Feb 2025',  lastPay:'1 Jul 2025',  avatar:'AR', color:'#1B6B4A' },
  { id:2, name:'Siti Nabilah',  email:'siti@hotmail.com',  type:'Volunteer',  plan:'guardian',  status:'active',  joined:'14 Mar 2025', lastPay:'1 Jul 2025',  avatar:'SN', color:'#534AB7' },
  { id:3, name:'Raj Kumar',     email:'raj@abc.com',       type:'Corporate',  plan:'guardian',  status:'pending', joined:'2 Jul 2025',  lastPay:'—',           avatar:'RK', color:'#E8580A' },
  { id:4, name:'Mei Ling',      email:'meiling@yahoo.com', type:'Individual', plan:'basic',     status:'expired', joined:'10 Jan 2025', lastPay:'1 May 2025',  avatar:'ML', color:'#888'    },
  { id:5, name:'Hafiz Azman',   email:'hafiz@yahoo.com',   type:'Volunteer',  plan:'supporter', status:'active',  joined:'5 Mar 2025',  lastPay:'1 Jul 2025',  avatar:'HA', color:'#1B6B4A' },
  { id:6, name:'Priya Devi',    email:'priya@gmail.com',   type:'Individual', plan:'guardian',  status:'active',  joined:'20 Feb 2025', lastPay:'1 Jul 2025',  avatar:'PD', color:'#8B3A8B' },
  { id:7, name:'Khairul Amri',  email:'khairul@gmail.com', type:'Corporate',  plan:'guardian',  status:'pending', joined:'3 Jul 2025',  lastPay:'—',           avatar:'KA', color:'#E8580A' },
  { id:8, name:'Nurul Ain',     email:'nurul@gmail.com',   type:'Individual', plan:'basic',     status:'active',  joined:'15 Apr 2025', lastPay:'1 Jul 2025',  avatar:'NA', color:'#2D9162' },
];

const PLAN_LABELS = { basic:'Basic Cat Friend', supporter:'Cat Supporter', guardian:'Cat Guardian' };

const REVENUE_DATA = [
  { month:'Feb', guardian:800,  supporter:600, basic:120 },
  { month:'Mar', guardian:960,  supporter:690, basic:150 },
  { month:'Apr', guardian:1040, supporter:720, basic:160 },
  { month:'May', guardian:1120, supporter:780, basic:170 },
  { month:'Jun', guardian:1200, supporter:840, basic:180 },
  { month:'Jul', guardian:1440, supporter:720, basic:180 },
];

/* ══════════════════════════════════════════════════════════════
   STATE
══════════════════════════════════════════════════════════════ */
let currentFilter  = 'all';   // 'all' | 'active' | 'pending' | 'expired'
let currentSearch  = '';
let currentPage    = 1;
const PAGE_SIZE    = 5;
let editingId      = null;     // member id being edited in modal

/* ══════════════════════════════════════════════════════════════
   STAT COUNTER ANIMATION
══════════════════════════════════════════════════════════════ */
function animateAdminCounters() {
  const counters = [
    { id:'admin-count-members',  target:87,   prefix:'',   suffix:'' },
    { id:'admin-count-active',   target:72,   prefix:'',   suffix:'' },
    { id:'admin-count-cats',     target:312,  prefix:'',   suffix:'' },
  ];

  counters.forEach(({ id, target, prefix, suffix }) => {
    const el = document.getElementById(id);
    if (!el) return;
    let cur = 0;
    const step = Math.max(1, Math.ceil(target / 60));
    const t = setInterval(() => {
      cur = Math.min(cur + step, target);
      el.textContent = prefix + cur + suffix;
      if (cur >= target) clearInterval(t);
    }, 25);
  });

  // Revenue counter (RM — animate separately)
  const revEl = document.getElementById('admin-count-revenue');
  if (revEl) {
    let cur = 0;
    const target = 2340;
    const step = Math.ceil(target / 60);
    const t = setInterval(() => {
      cur = Math.min(cur + step, target);
      revEl.textContent = 'RM' + cur.toLocaleString();
      if (cur >= target) clearInterval(t);
    }, 25);
  }
}

/* ══════════════════════════════════════════════════════════════
   REVENUE CHART
══════════════════════════════════════════════════════════════ */
function renderRevenueChart() {
  const container = document.getElementById('revenue-chart');
  if (!container) return;

  // find the max total for scaling
  const maxTotal = Math.max(...REVENUE_DATA.map(d => d.guardian + d.supporter + d.basic));

  container.innerHTML = REVENUE_DATA.map((d, i) => {
    const total      = d.guardian + d.supporter + d.basic;
    const pct        = (total / maxTotal) * 100;
    const guardianH  = (d.guardian  / total * pct).toFixed(1);
    const supporterH = (d.supporter / total * pct).toFixed(1);
    const basicH     = (d.basic     / total * pct).toFixed(1);
    const isCurrent  = i === REVENUE_DATA.length - 1;

    return `
      <div class="rev-bar-wrap">
        <div style="display:flex;flex-direction:column;justify-content:flex-end;width:100%;flex:1;gap:2px;">
          <div class="rev-bar" style="height:${guardianH}%;background:var(--g700);"></div>
          <div class="rev-bar" style="height:${supporterH}%;background:var(--g500);"></div>
          <div class="rev-bar" style="height:${basicH}%;background:var(--g100);border:1px solid var(--g300);"></div>
        </div>
        <span class="rev-bar-label ${isCurrent ? 'current' : ''}">${d.month}</span>
      </div>`;
  }).join('');
}

/* ══════════════════════════════════════════════════════════════
   MEMBER TABLE
══════════════════════════════════════════════════════════════ */
function getFilteredMembers() {
  return MEMBERS.filter(m => {
    const matchSearch = !currentSearch ||
      m.name.toLowerCase().includes(currentSearch) ||
      m.email.toLowerCase().includes(currentSearch);

    const matchStatus = currentFilter === 'all' || m.status === currentFilter;

    return matchSearch && matchStatus;
  });
}

function renderMembersTable() {
  const tbody     = document.getElementById('members-tbody');
  const countLabel= document.getElementById('member-count-label');
  if (!tbody) return;

  const filtered  = getFilteredMembers();
  const total     = filtered.length;
  const totalPages= Math.max(1, Math.ceil(total / PAGE_SIZE));

  // Clamp page
  if (currentPage > totalPages) currentPage = totalPages;

  const start  = (currentPage - 1) * PAGE_SIZE;
  const paged  = filtered.slice(start, start + PAGE_SIZE);

  if (countLabel) {
    countLabel.textContent = `Showing ${paged.length} of ${total} members`;
  }

  if (paged.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="7" style="text-align:center;padding:32px;color:var(--ink3);">
          No members found.
        </td>
      </tr>`;
  } else {
    tbody.innerHTML = paged.map(m => `
      <tr>
        <td>
          <div class="member-info">
            <div class="member-avatar" style="background:${m.color};">${m.avatar}</div>
            <div>
              <div class="member-name">${m.name}</div>
              <div class="member-email">${m.email}</div>
            </div>
          </div>
        </td>
        <td><span class="badge badge--gray">${m.type}</span></td>
        <td style="font-size:13px;font-weight:500;">${PLAN_LABELS[m.plan]}</td>
        <td>${statusBadge(m.status)}</td>
        <td style="font-size:12px;color:var(--ink3);">${m.joined}</td>
        <td style="font-size:12px;color:var(--ink3);">${m.lastPay}</td>
        <td>
          <div style="display:flex;gap:6px;">
            <button class="action-btn" onclick="openModal(${m.id})">Edit</button>
            ${actionBtn(m.status, m.id)}
          </div>
        </td>
      </tr>`).join('');
  }

  renderPagination(totalPages);
}

function statusBadge(status) {
  const map = {
    active:  '<span class="badge badge--green">Active</span>',
    pending: '<span class="badge badge--orange">Pending</span>',
    expired: '<span class="badge badge--gray">Expired</span>',
  };
  return map[status] || '';
}

function actionBtn(status, id) {
  if (status === 'active')  return `<button class="action-btn action-btn--danger"  onclick="toggleStatus(${id},'suspend')">Suspend</button>`;
  if (status === 'pending') return `<button class="action-btn action-btn--success" onclick="toggleStatus(${id},'approve')">Approve</button>`;
  if (status === 'expired') return `<button class="action-btn action-btn--success" onclick="toggleStatus(${id},'reactivate')">Reactivate</button>`;
  return '';
}

/* ── Status toggle (demo) ─────────────────────────────────── */
function toggleStatus(id, action) {
  const member = MEMBERS.find(m => m.id === id);
  if (!member) return;

  const map = { suspend:'expired', approve:'active', reactivate:'active' };
  member.status = map[action] || member.status;
  renderMembersTable();
  showToast(`${member.name} status updated.`, 'success');
}

/* ══════════════════════════════════════════════════════════════
   PAGINATION
══════════════════════════════════════════════════════════════ */
function renderPagination(totalPages) {
  const container = document.getElementById('pagination');
  if (!container) return;

  let html = `<button class="page-btn" onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled style="opacity:.4;"' : ''}>←</button>`;

  for (let i = 1; i <= totalPages; i++) {
    if (totalPages > 7 && i > 3 && i < totalPages - 1 && Math.abs(i - currentPage) > 1) {
      if (i === 4) html += `<span class="page-btn" style="border:none;cursor:default;">…</span>`;
      continue;
    }
    html += `<button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="changePage(${i})">${i}</button>`;
  }

  html += `<button class="page-btn" onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled style="opacity:.4;"' : ''}>→</button>`;
  container.innerHTML = html;
}

function changePage(page) {
  const filtered   = getFilteredMembers();
  const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
  if (page < 1 || page > totalPages) return;
  currentPage = page;
  renderMembersTable();
}

/* ══════════════════════════════════════════════════════════════
   FILTER & SEARCH
══════════════════════════════════════════════════════════════ */
function setFilter(filter, btn) {
  currentFilter = filter;
  currentPage   = 1;

  document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
  if (btn) btn.classList.add('active');

  renderMembersTable();
}

function filterMembers() {
  const input = document.getElementById('member-search');
  currentSearch = input ? input.value.toLowerCase().trim() : '';
  currentPage   = 1;
  renderMembersTable();
}

/* ══════════════════════════════════════════════════════════════
   EDIT MODAL
══════════════════════════════════════════════════════════════ */
function openModal(id) {
  const member  = MEMBERS.find(m => m.id === id);
  if (!member) return;
  editingId = id;

  document.getElementById('modal-name').value   = member.name;
  document.getElementById('modal-email').value  = member.email;
  document.getElementById('modal-plan').value   = member.plan;
  document.getElementById('modal-status').value = member.status;

  document.getElementById('modal-overlay').classList.add('open');
}

function closeModal() {
  document.getElementById('modal-overlay').classList.remove('open');
  editingId = null;
}

function saveModal() {
  const member = MEMBERS.find(m => m.id === editingId);
  if (!member) return;

  member.name   = document.getElementById('modal-name').value.trim()  || member.name;
  member.email  = document.getElementById('modal-email').value.trim() || member.email;
  member.plan   = document.getElementById('modal-plan').value;
  member.status = document.getElementById('modal-status').value;

  closeModal();
  renderMembersTable();
  showToast('Member updated successfully.', 'success');
}

/* ══════════════════════════════════════════════════════════════
   CSV EXPORT
══════════════════════════════════════════════════════════════ */
function exportCSV() {
  const headers = ['ID','Name','Email','Type','Plan','Status','Joined','Last Payment'];
  const rows = MEMBERS.map(m => [
    m.id, m.name, m.email, m.type, PLAN_LABELS[m.plan], m.status, m.joined, m.lastPay
  ]);

  const csv = [headers, ...rows]
    .map(row => row.map(cell => `"${String(cell).replace(/"/g,'""')}"`).join(','))
    .join('\n');

  const blob = new Blob([csv], { type: 'text/csv' });
  const url  = URL.createObjectURL(blob);
  const a    = document.createElement('a');
  a.href     = url;
  a.download = 'pawscare_members.csv';
  a.click();
  URL.revokeObjectURL(url);
  showToast('Report exported.', 'success');
}

/* ══════════════════════════════════════════════════════════════
   TOAST NOTIFICATION
══════════════════════════════════════════════════════════════ */
function showToast(message, type = 'success') {
  let toast = document.getElementById('toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'toast';
    toast.className = 'toast';
    document.body.appendChild(toast);
  }
  toast.textContent  = message;
  toast.className    = `toast toast--${type} show`;
  clearTimeout(toast._timer);
  toast._timer = setTimeout(() => toast.classList.remove('show'), 3000);
}

/* ══════════════════════════════════════════════════════════════
   INITIALISE
══════════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  animateAdminCounters();
  renderRevenueChart();
  renderMembersTable();

  // Export button
  document.getElementById('btn-export')
    ?.addEventListener('click', exportCSV);

  // Add member button (demo — just shows toast)
  document.getElementById('btn-add-member')
    ?.addEventListener('click', () => showToast('Add member form coming soon.'));

  // Close modal on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
  });
});
