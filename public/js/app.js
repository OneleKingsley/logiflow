/* ============================================================
   LMS — shared shell, guards, UI helpers (vanilla JS)
   ============================================================ */

(function (global) {
  'use strict';

  /* ---------------- formatting ---------------- */

  function fmtMoney(n) { return global.LMS.naira(n || 0); }

  function fmtDate(iso) {
    if (!iso) return '—';
    const d = new Date(iso);
    return d.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
  }

  function fmtDateTime(iso) {
    if (!iso) return '—';
    const d = new Date(iso);
    return d.toLocaleDateString('en-GB', { day: 'numeric', month: 'short' }) + ', ' +
      d.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
  }

  function timeAgo(iso) {
    if (!iso) return '—';
    const s = Math.floor((Date.now() - new Date(iso).getTime()) / 1000);
    if (s < 60) return 'just now';
    if (s < 3600) return Math.floor(s / 60) + 'm ago';
    if (s < 86400) return Math.floor(s / 3600) + 'h ago';
    return Math.floor(s / 86400) + 'd ago';
  }

  /* ---------------- status badges ---------------- */

  const STATUS = {
    pending:      { label: 'Pending',      cls: 'bg-amber-50 text-amber-700 ring-amber-600/20' },
    assigned:     { label: 'Assigned',     cls: 'bg-sky-50 text-sky-700 ring-sky-600/20' },
    in_transit:   { label: 'In Transit',   cls: 'bg-indigo-50 text-indigo-700 ring-indigo-600/20' },
    delivered:    { label: 'Delivered',    cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
    failed:       { label: 'Failed',       cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
    cancelled:    { label: 'Cancelled',    cls: 'bg-gray-100 text-gray-600 ring-gray-500/20' },
    paid:         { label: 'Paid',         cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
    unpaid:       { label: 'Unpaid',       cls: 'bg-amber-50 text-amber-700 ring-amber-600/20' },
    active:       { label: 'Active',       cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
    suspended:    { label: 'Suspended',    cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
    not_required: { label: 'No amount',    cls: 'bg-gray-100 text-gray-600 ring-gray-500/20' },
    remitted:     { label: 'Remitted',     cls: 'bg-sky-50 text-sky-700 ring-sky-600/20' },
    reconciled:   { label: 'Reconciled',   cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
  };

  function badge(status) {
    const s = STATUS[status] || { label: status, cls: 'bg-gray-100 text-gray-600 ring-gray-500/20' };
    return '<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset ' + s.cls + '">' + s.label + '</span>';
  }

  function eventIcon(type) {
    const map = {
      created: '📦', assigned: '👤', in_transit: '🚚', otp_requested: '📲', otp_verified: '✅',
      otp_failed: '⚠️', delivered: '🏁', failed: '❌', cancelled: '✖️', payment_collected: '💸'
    };
    return map[type] || '•';
  }

  /* ---------------- icons (inline SVG, lucide-style) ---------------- */

  const ICONS = {
    box: '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
    truck: '<path d="M5 19H3a1 1 0 0 1-1-1v-6a1 1 0 0 1 1-1h1"/><path d="M13 19h1.5a1 1 0 0 0 .9-.5l1.8-3.6a1 1 0 0 0 .1-.5V9a1 1 0 0 0-1-1h-5"/><path d="M5 19a2 2 0 1 0 4 0 2 2 0 0 0-4 0Z"/><path d="M15 19a2 2 0 1 0 4 0 2 2 0 0 0-4 0Z"/><path d="M3 8h9v7H3z"/>',
    users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    user: '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
    chart: '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
    bell: '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
    shield: '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>',
    check: '<path d="M20 6 9 17l-5-5"/>',
    x: '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
    plus: '<path d="M5 12h14"/><path d="M12 5v14"/>',
    search: '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
    logout: '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
    home: '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/>',
    building: '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>',
    file: '<path d="M14 2v6h6"/><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>',
    settings: '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.74l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.28.48a2 2 0 0 0 .73 2.73l.15.09a2 2 0 0 1 1 1.74v.5a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.28.48a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.74V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.74l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.28-.48a2 2 0 0 0-.73-2.73l-.15-.09a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.28-.48a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.74V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/>',
    scroll: '<path d="M19 17V5a2 2 0 0 0-2-2H4"/><path d="M8 21h12a2 2 0 0 0 2-2v-1a1 1 0 0 0-1-1H11a1 1 0 0 0-1 1v1a2 2 0 1 1-4 0V5a2 2 0 1 0-4 0v2a1 1 0 0 0 1 1h3"/>',
    phone: '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
    pin: '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
    clock: '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
    alert: '<circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/>',
    card: '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>',
    wallet: '<path d="M19 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0 0 4h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5"/><circle cx="16" cy="14" r="1"/>',
    download: '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',
    eye: '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
  };

  function icon(name, cls) {
    return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' + (cls || 'w-5 h-5 shrink-0') + '" aria-hidden="true">' + (ICONS[name] || ICONS.box) + '</svg>';
  }

  /* ---------------- toast ---------------- */

  function toast(msg, type) {
    let wrap = document.getElementById('lms-toasts');
    if (!wrap) {
      wrap = document.createElement('div');
      wrap.id = 'lms-toasts';
      wrap.className = 'fixed top-4 right-4 z-[100] flex flex-col gap-2';
      document.body.appendChild(wrap);
    }
    const el = document.createElement('div');
    const palette = {
      success: 'bg-emerald-600 text-white',
      error: 'bg-rose-600 text-white',
      info: 'bg-gray-900 text-white'
    };
    el.className = 'lms-scale-in ' + (palette[type] || palette.info) + ' shadow-lg rounded-lg px-4 py-3 text-sm font-medium max-w-sm flex items-center gap-2';
    el.innerHTML = icon(type === 'success' ? 'check' : type === 'error' ? 'alert' : 'bell', 'w-4 h-4') + '<span>' + msg + '</span>';
    wrap.appendChild(el);
    setTimeout(function () {
      el.style.transition = 'all .4s';
      el.style.opacity = '0';
      el.style.transform = 'translateX(24px)';
      setTimeout(function () { el.remove(); }, 400);
    }, 3200);
  }

  /* ---------------- modal ---------------- */

  function openModal(title, bodyHtml, opts) {
    closeAllModals();
    const wrap = document.createElement('div');
    wrap.id = 'lms-modal';
    wrap.className = 'fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4';
    wrap.innerHTML =
      '<div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" data-close></div>' +
      '<div class="lms-scale-in relative w-full sm:max-w-lg bg-white shadow-2xl rounded-t-2xl sm:rounded-2xl max-h-[90vh] overflow-y-auto">' +
      '<div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">' +
      '<h3 class="font-semibold text-gray-900">' + title + '</h3>' +
      '<button class="text-gray-400 hover:text-gray-600" data-close>' + icon('x', 'w-5 h-5') + '</button></div>' +
      '<div class="px-6 py-5">' + bodyHtml + '</div>' +
      '</div>';
    document.body.appendChild(wrap);
    wrap.querySelectorAll('[data-close]').forEach(function (b) {
      b.addEventListener('click', closeAllModals);
    });
    if (opts && opts.onOpen) opts.onOpen(wrap);
    return wrap;
  }

  function closeAllModals() {
    const m = document.getElementById('lms-modal');
    if (m) m.remove();
  }

  /* ---------------- shell (dashboards) ---------------- */

  const NAV = {
    company: [
      { href: 'app.html', label: 'Overview', icon: 'home', key: 'app' },
      { href: 'deliveries.html', label: 'Deliveries', icon: 'box', key: 'deliveries' },
      { href: 'customers.html', label: 'Customers', icon: 'users', key: 'customers' },
      { href: 'riders.html', label: 'Riders', icon: 'truck', key: 'riders' },
      { href: 'reconciliation.html', label: 'Reconciliation', icon: 'wallet', key: 'reconciliation' },
      { href: 'reports.html', label: 'Reports', icon: 'chart', key: 'reports' },
      { href: 'notifications.html', label: 'Notifications', icon: 'bell', key: 'notifications' },
      { href: 'audit.html', label: 'Audit Log', icon: 'scroll', key: 'audit' },
      { href: 'settings.html', label: 'Settings', icon: 'settings', key: 'settings' },
    ],
    rider: [
      { href: 'rider-today.html', label: 'My Deliveries', icon: 'box', key: 'rider-today' },
      { href: 'rider-history.html', label: 'History', icon: 'scroll', key: 'rider-history' },
      { href: 'rider-profile.html', label: 'Profile', icon: 'user', key: 'rider-profile' },
    ],
    admin: [
      { href: 'admin.html', label: 'Overview', icon: 'home', key: 'admin' },
      { href: 'admin-companies.html', label: 'Companies', icon: 'building', key: 'admin-companies' },
      { href: 'admin-requests.html', label: 'Requests', icon: 'file', key: 'admin-requests' },
      { href: 'admin-plans.html', label: 'Plans & Billing', icon: 'card', key: 'admin-plans' },
      { href: 'admin-notifications.html', label: 'Notifications', icon: 'bell', key: 'admin-notifications' },
      { href: 'admin-audit.html', label: 'Audit Log', icon: 'scroll', key: 'admin-audit' },
    ],
  };

  function guard(allowedRoles) {
    const user = global.LMS.api.currentUser();
    if (!user) { location.replace('login.html'); return null; }
    if (allowedRoles && allowedRoles.indexOf(user.role) === -1) { location.replace(roleHome(user.role)); }
    return user;
  }

  function roleHome(role) {
    if (role === 'platform_admin') return 'admin.html';
    if (role === 'rider') return 'rider-today.html';
    return 'app.html';
  }

  function shell(section, activeKey, pageTitle, pageSub) {
    const user = guard(section === 'company' ? ['company_owner', 'dispatcher'] : section === 'rider' ? ['rider'] : ['platform_admin']);
    if (!user) return null;

    const items = NAV[section];
    const isOwner = user.role === 'company_owner';
    const isRider = user.role === 'rider';
    const brand = section === 'admin' ? 'LogiFlow' : (isRider ? 'LogiFlow Rider' : 'LogiFlow');
    const sub = isOwner ? 'Operations' : isRider ? 'LogiFlow · Rider' : 'Admin Console';

    const navHtml = items.map(function (n) {
      const active = n.key === activeKey;
      return '<a href="' + n.href + '" class="nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition ' +
        (active ? 'active bg-sky-50 text-sky-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900') + '">' +
        icon(n.icon, 'w-5 h-5 ' + (active ? 'text-sky-600' : 'text-gray-400 group-hover:text-gray-600')) +
        '<span>' + n.label + '</span></a>';
    }).join('');

    const roleTag = {
      platform_admin: 'Platform Admin',
      company_owner: 'Owner',
      dispatcher: 'Dispatcher',
      rider: 'Rider'
    }[user.role];

    const shellHtml =
      '<div class="min-h-screen bg-gray-50 flex">' +
        /* sidebar */
        '<aside class="hidden md:flex w-64 shrink-0 flex-col border-r border-gray-200 bg-white sticky top-0 h-screen">' +
          '<div class="h-16 flex items-center gap-3 px-5 border-b border-gray-100">' +
            '<a href="' + (section === 'admin' ? 'admin.html' : 'app.html') + '" class="flex items-center gap-2.5">' +
              '<img src="assets/img/LogiFlow_ico.jpg" alt="LogiFlow" class="w-9 h-9 rounded-xl bg-sky-600 text-white shadow-md shadow-sky-600/30">' +
              '<span class="text-[15px] font-bold tracking-tight text-gray-900">' + brand + '</span>' +
            '</a>' +
          '</div>' +
          '<div class="px-4 pt-4 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">' + sub + '</div>' +
          '<nav class="flex-1 px-3 space-y-1 overflow-y-auto">' + navHtml + '</nav>' +
          '<div class="px-4 py-4 border-t border-gray-100">' +
            '<div class="flex items-center gap-3 mb-3">' +
              '<span class="grid place-items-center w-9 h-9 rounded-full bg-sky-100 text-sky-700 text-sm font-bold">' +
                user.full_name.split(' ').map(function (w) { return w[0]; }).join('') + '</span>' +
              '<div class="min-w-0">' +
                '<p class="text-sm font-semibold text-gray-900 truncate">' + user.full_name + '</p>' +
                '<p class="text-xs text-gray-500">' + roleTag + '</p>' +
              '</div>' +
            '</div>' +
            '<a href="index.html" class="flex items-center gap-2 text-xs text-gray-500 hover:text-gray-800 mb-2">' + icon('home', 'w-4 h-4') + ' Back to site</a>' +
            '<button id="lms-logout" class="w-full flex items-center justify-center gap-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg px-3 py-2 transition">' + icon('logout', 'w-4 h-4') + ' Sign out</button>' +
          '</div>' +
        '</aside>' +
        /* topbar + main */
        '<div class="flex-1 flex flex-col min-w-0">' +
          '<header class="h-16 bg-white/80 backdrop-blur border-b border-gray-200 sticky top-0 z-30 flex items-center justify-between px-4 sm:px-6 gap-4">' +
            '<div class="min-w-0"><h1 class="text-lg font-bold text-gray-900 truncate">' + pageTitle + '</h1>' +
            (pageSub ? '<p class="text-xs text-gray-500 truncate hidden sm:block">' + pageSub + '</p>' : '') +
            '</div>' +
            '<div class="flex items-center gap-3">' +
              '<a href="index.html" class="hidden sm:flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-sky-600">' + icon('home', 'w-4 h-4') + ' Public site</a>' +
              '<span class="hidden sm:inline text-[11px] font-bold px-2 py-1 rounded-md bg-sky-50 text-sky-700 uppercase tracking-wide">' + roleTag + '</span>' +
            '</div>' +
          '</header>' +
          '<main class="flex-1 p-4 sm:p-6 max-w-[1400px] w-full">' +
            '<div id="lms-page"></div>' +
          '</main>' +
        '</div>' +
      '</div>';

    document.body.insertAdjacentHTML('afterbegin', shellHtml);
    document.getElementById('lms-logout').addEventListener('click', function () {
      global.LMS.api.logout();
      location.href = 'login.html';
    });
    return { user: user, page: document.getElementById('lms-page') };
  }

  /* ---------------- KPI + charts ---------------- */

  function kpi(label, value, sub, delta, deltaGood) {
    const d = (delta === null || delta === undefined) ? '' :
      '<span class="text-xs font-semibold ' + (deltaGood ? 'text-emerald-600' : 'text-rose-500') + '">' + (deltaGood ? '▲' : '▼') + ' ' + delta + '</span>';
    return '<div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-5 lms-fade-up">' +
      '<div class="flex items-start justify-between">' +
      '<div><p class="text-xs font-semibold uppercase tracking-wider text-gray-400">' + label + '</p>' +
      '<p class="mt-1.5 text-3xl font-bold text-gray-900 tracking-tight">' + value + '</p></div>' +
      (d ? '<div class="bg-emerald-50 rounded-lg p-1.5">' + d + '</div>' : '') +
      '</div>' + (sub ? '<p class="mt-2 text-xs text-gray-500">' + sub + '</p>' : '') + '</div>';
  }

  /* SVG column chart */
  function barChart(data, opts) {
    opts = opts || {};
    const w = 560, h = 200, pad = 28, bw = Math.min(40, (w - pad * 2) / data.length - 14);
    const max = Math.max.apply(null, data.map(function (d) { return d.v; }).concat([1]));
    let bars = '';
    data.forEach(function (d, i) {
      const bh = Math.round(((h - pad * 2) * d.v) / max);
      const x = pad + i * ((w - pad * 2) / data.length) + ((w - pad * 2) / data.length - bw) / 2;
      const y = h - pad - bh;
      bars += '<g class="lms-bar-grow" style="animation-delay:' + (i * 70) + 'ms">' +
        '<rect x="' + x + '" y="' + y + '" width="' + bw + '" height="' + bh + '" rx="6" class="fill-sky-500 hover:fill-sky-600" ><title>' + d.label + ': ' + d.v + '</title></rect>' +
        '<text x="' + (x + bw / 2) + '" y="' + (h - pad + 16) + '" text-anchor="middle" class="fill-gray-400 text-[11px] font-medium">' + d.label + '</text></g>';
    });
    return '<svg viewBox="0 0 ' + w + ' ' + h + '" class="w-full">' +
      '<line x1="' + pad + '" y1="' + (h - pad) + '" x2="' + (w - pad) + '" y2="' + (h - pad) + '" class="stroke-gray-200" stroke-width="1"/>' + bars + '</svg>';
  }

  /* SVG donut */
  function donut(segments, size, label) {
    size = size || 180;
    const total = segments.reduce(function (a, s) { return a + s.v; }, 0) || 1;
    const r = 60, c = 2 * Math.PI * r;
    let off = 0, arcs = '';
    segments.forEach(function (s) {
      const frac = s.v / total;
      arcs += '<circle r="' + r + '" cx="80" cy="80" fill="none" stroke="' + s.color + '" stroke-width="18" ' +
        'stroke-dasharray="' + (frac * c).toFixed(2) + ' ' + (c - frac * c).toFixed(2) + '" stroke-dashoffset="' + (-off * c).toFixed(2) + '" ' +
        'transform="rotate(-90 80 80)"><title>' + s.label + ': ' + s.v + '</title></circle>';
      off += frac;
    });
    return '<div class="flex items-center gap-5 flex-wrap">' +
      '<svg width="' + size + '" height="' + size + '" viewBox="0 0 160 160"><circle r="60" cx="80" cy="80" fill="none" stroke="#f3f4f6" stroke-width="18"/>' +
      arcs +
      '<text x="80" y="76" text-anchor="middle" class="fill-gray-900 font-bold" font-size="24">' + total + '</text>' +
      '<text x="80" y="96" text-anchor="middle" class="fill-gray-400 text-[11px] font-semibold uppercase tracking-wide">' + label + '</text></svg>' +
      '<ul class="space-y-2 text-sm">' + segments.map(function (s) {
        return '<li class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full" style="background:' + s.color + '"></span>' +
          '<span class="text-gray-600">' + s.label + '</span><span class="font-semibold text-gray-900 ml-auto pl-4">' + s.v + '</span></li>';
      }).join('') + '</ul></div>';
  }

  /* phone-frame SMS preview */
  function smsPreview(from, text, time) {
    return '<div class="phone-frame">' +
      '<div class="flex items-center justify-between px-4 py-2 border-b border-gray-100">' +
      '<span class="text-xs font-bold text-gray-700">Messages</span><span class="text-[10px] text-gray-400">SIM 1</span></div>' +
      '<div class="p-3 space-y-2">' +
      '<p class="text-[10px] text-center text-gray-400">' + (time || fmtDateTime(new Date().toISOString())) + '</p>' +
      '<div class="max-w-[90%] bg-gray-100 rounded-2xl rounded-tl-sm px-3.5 py-2.5">' +
      '<p class="text-[10px] font-bold text-sky-600 mb-0.5">' + from + '</p>' +
      '<p class="text-xs text-gray-800 leading-relaxed">' + text + '</p></div></div></div>';
  }

  global.LMSUI = {
    shell: shell,
    guard: guard,
    badge: badge,
    icon: icon,
    toast: toast,
    openModal: openModal,
    closeAllModals: closeAllModals,
    fmtMoney: fmtMoney,
    fmtDate: fmtDate,
    fmtDateTime: fmtDateTime,
    timeAgo: timeAgo,
    kpi: kpi,
    barChart: barChart,
    donut: donut,
    smsPreview: smsPreview,
    eventIcon: eventIcon,
    STATUS: STATUS,
    roleHome: roleHome,
  };

})(window);
