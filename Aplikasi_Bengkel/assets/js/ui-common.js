/* ==========================================================================
   SHARED UI LAYOUT & SEQUENCE DIAGRAM TRACE WIDGET
   Merender Header DMS, Sidebar DMS, Footer, Auth Guard, dan Panel Trace SD
   ========================================================================== */

function requireAdminSession() {
  const sesi = DBStore.getSession();
  if (!sesi) {
    window.location.href = "index.html?auth=required";
    return null;
  }
  return sesi;
}

function handleAdminLogout() {
  AuthController.logout();
  window.location.href = "index.html?logout=1";
}

function renderAdminShell(activePageKey, breadcrumbTitle) {
  const sesi = requireAdminSession();
  if (!sesi) return null;

  const topbarEl = document.getElementById("dms-topbar-mount");
  if (topbarEl) {
    topbarEl.innerHTML = `
      <header class="dms-topbar">
        <div class="dms-brand-group">
          <a href="dashboard.html" class="bos-logo-box" style="text-decoration:none;">
            <span class="bos-logo-mark">BOS</span>
            <span class="bos-logo-sub">Bengkel<br>Hemat &amp; Baik</span>
          </a>
          <div class="dms-system-title">
            <span class="dealer-tag">Dealer</span>
            <span class="dms-name">DMS Management System</span>
          </div>
        </div>
        <div class="dms-topbar-right">
          <div class="dms-user-links">
            <span>Welcome <strong>${sesi.nama}</strong></span>
            <span>|</span>
            <a href="dashboard.html">Home</a>
            <span>|</span>
            <button type="button" onclick="handleAdminLogout()">Logout</button>
          </div>
          <div class="branch-pill">BOS CIPAYUNG <span>⌄</span></div>
        </div>
      </header>
      <nav class="dms-subnav" aria-label="Module Navigation">
        <div class="dms-module-tabs">
          <a href="sinkronisasi.html" class="dms-module-tab ${activePageKey === "sinkronisasi" ? "active" : ""}">Transaction</a>
          <a href="dashboard.html" class="dms-module-tab ${activePageKey !== "sinkronisasi" ? "active" : ""}">After Sales</a>
          <a href="barcode.html" class="dms-module-tab">Workshop</a>
        </div>
        <div class="dms-breadcrumb">
          Main &nbsp;|&nbsp; <strong>${breadcrumbTitle}</strong>
        </div>
      </nav>
    `;
  }

  const sidebarEl = document.getElementById("dms-sidebar-mount");
  if (sidebarEl) {
    sidebarEl.innerHTML = `
      <aside class="dms-sidebar">
        <div>
          <div class="sidebar-section-header">Smart Service • Menu</div>
          <ul class="sidebar-nav-list">
            <li class="sidebar-nav-item ${activePageKey === "dashboard" ? "active" : ""}">
              <a href="dashboard.html"><span class="sidebar-icon">▤</span> Dashboard</a>
            </li>
            <li class="sidebar-nav-item ${activePageKey === "sinkronisasi" ? "active" : ""}">
              <a href="sinkronisasi.html"><span class="sidebar-icon">▤</span> Sinkronisasi &amp; validasi</a>
            </li>
            <li class="sidebar-nav-item ${activePageKey === "barcode" ? "active" : ""}">
              <a href="barcode.html"><span class="sidebar-icon">▤</span> Barcode kendaraan</a>
            </li>
            <li class="sidebar-nav-item ${activePageKey === "rekap" ? "active" : ""}">
              <a href="rekap.html"><span class="sidebar-icon">▤</span> Rekap riwayat servis</a>
            </li>
          </ul>
        </div>
        <div class="sidebar-tree">
          <div class="sidebar-tree-item">▸ Transaction</div>
          <div class="sidebar-tree-item">▸ Master</div>
          <div class="sidebar-tree-item">▸ Reports</div>
          <div class="sidebar-tree-item">▸ Registers</div>
          <div class="sidebar-tree-item">▸ Control Panel</div>
          <div class="sidebar-tree-item expanded">⊟ After Sales</div>
          <div class="sidebar-tree-item expanded">⊟ Workshop</div>
          <div style="padding: 8px 14px 4px;">
            <a href="scanner.html" class="btn btn-secondary btn-sm btn-block" target="_blank" rel="noopener">
              Buka Portal Pelanggan ↗
            </a>
          </div>
        </div>
      </aside>
    `;
  }

  const footerEl = document.getElementById("dms-footer-mount");
  if (footerEl) {
    footerEl.innerHTML = `
      <footer class="dms-footer">
        <div><strong>BOS Cipayung</strong> / Smart Service &nbsp;•&nbsp; Transaksi sumber hanya dibaca</div>
        <div>Contoh data &nbsp;•&nbsp; 16 November 2026</div>
      </footer>
    `;
  }

  return sesi;
}

function mountSequenceTraceWidget() {
  const container = document.createElement("div");
  container.className = "sd-trace-widget";
  container.innerHTML = `
    <div id="sd-trace-panel" class="sd-trace-panel">
      <div class="sd-trace-head">
        <span>Log Sequence Diagram (SD 1 – SD 11)</span>
        <div style="display:flex;gap:8px;align-items:center;">
          <button type="button" onclick="clearSequenceTraces()" style="background:none;border:none;color:#b0caf2;font-size:11px;cursor:pointer;">Hapus</button>
          <button type="button" onclick="toggleSequenceTracePanel()" style="background:none;border:none;color:#ffffff;font-size:14px;cursor:pointer;">✕</button>
        </div>
      </div>
      <div id="sd-trace-list" class="sd-trace-list"></div>
    </div>
    <button type="button" class="sd-trace-toggle" onclick="toggleSequenceTracePanel()">
      <span>⚡</span> Trace Sequence Diagram
    </button>
  `;
  document.body.appendChild(container);
  refreshSequenceTraces();
}

function toggleSequenceTracePanel() {
  const panel = document.getElementById("sd-trace-panel");
  if (panel) {
    panel.classList.toggle("open");
    refreshSequenceTraces();
  }
}

function clearSequenceTraces() {
  DBStore.clearTraces();
  refreshSequenceTraces();
}

function refreshSequenceTraces() {
  const listEl = document.getElementById("sd-trace-list");
  if (!listEl) return;
  const traces = DBStore.getTraces();
  if (traces.length === 0) {
    listEl.innerHTML = `<div style="color:#9ab8e5;">Belum ada eksekusi tercatat. Lakukan aksi pada halaman untuk melihat alur method Sequence Diagram.</div>`;
    return;
  }
  listEl.innerHTML = traces
    .map(
      (t) => `
      <div class="sd-log-entry">
        <div style="color:#f6ab23;font-weight:700;">[${t.time}] ${t.sd}</div>
        <div>${t.step}</div>
      </div>`
    )
    .join("");
}

document.addEventListener("DOMContentLoaded", () => {
  mountSequenceTraceWidget();
});
