<?php include 'include/cn.php';


if (!isset($_SESSION['RoleID']) || $_SESSION['RoleID'] != '1') {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Dashboard Admin</title>
  <link rel="icon" type="image/png" href="../img/logo-ang.png">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --bg: #f4f7fb;
      --bg2: #ffffff;
      --bg3: #eef2f7;
      --bg4: #dfe6ef;

      --border: rgba(15, 23, 42, 0.08);
      --border2: rgba(15, 23, 42, 0.14);

      --text: #1e293b;
      --text2: #475569;
      --text3: #94a3b8;

      --accent: #3b82f6;
      --accent2: #2563eb;

      --green: #10b981;
      --red: #ef4444;
      --amber: #f59e0b;
      --purple: #8b5cf6;
      --teal: #14b8a6;

      /* --sidebar-w: 230px;
      --header-h: 62px; */
      --radius: 10px;
      --radius-lg: 14px;

      --font: 'DM Sans', sans-serif;
      --mono: 'DM Mono', monospace;
    }

    html {
      font-size: 14px;
    }

    body {
      font-family: var(--font);
      background: linear-gradient(to bottom right, #f8fbff, #eef4ff);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      overflow-x: hidden;
    }

    /* ── Content ── */
    /* .content { padding: 28px; flex: 1; } */

    /* ── Page sections ── */
    .page {
      display: none;
    }

    .page.active {
      display: block;
    }

    /* ── Section Header ── */
    .section-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      margin-bottom: 22px;
    }

    .section-title {
      font-size: 20px;
      font-weight: 600;
      color: var(--text);
      letter-spacing: -0.3px;
    }

    .section-sub {
      font-size: 13px;
      color: var(--text3);
      margin-top: 3px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: 8px;
      font-family: var(--font);
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      transition: all .15s;
      border: none;
    }

    .btn-primary {
      background: var(--accent);
      color: #fff;
    }

    .btn-primary:hover {
      background: var(--accent2);
    }

    .btn-ghost {
      background: var(--bg3);
      color: var(--text2);
      border: 1px solid var(--border);
    }

    .btn-ghost:hover {
      border-color: var(--border2);
      color: var(--text);
    }

    .btn svg {
      width: 14px;
      height: 14px;
      stroke: currentColor;
      fill: none;
      stroke-width: 2;
    }

    /* ── Metric cards ── */
    .metrics-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 14px;
      margin-bottom: 22px;
    }

    .metric-card {
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 20px 22px;
      position: relative;
      overflow: hidden;
      transition: border-color .2s;
    }

    .metric-card:hover {
      border-color: var(--border2);
    }

    .metric-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      border-radius: 14px 14px 0 0;
    }

    .mc-blue::before {
      background: var(--accent);
    }

    .mc-green::before {
      background: var(--green);
    }

    .mc-purple::before {
      background: var(--purple);
    }

    .mc-amber::before {
      background: var(--amber);
    }

    .mc-label {
      font-size: 12px;
      color: var(--text3);
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .mc-icon {
      width: 28px;
      height: 28px;
      border-radius: 7px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .mc-icon svg {
      width: 14px;
      height: 14px;
      stroke: currentColor;
      fill: none;
      stroke-width: 2;
      stroke-linecap: round;
      stroke-linejoin: round;
    }

    .mc-icon-blue {
      background: rgba(79, 142, 247, 0.12);
      color: var(--accent);
    }

    .mc-icon-green {
      background: rgba(34, 201, 122, 0.12);
      color: var(--green);
    }

    .mc-icon-purple {
      background: rgba(155, 127, 250, 0.12);
      color: var(--purple);
    }

    .mc-icon-amber {
      background: rgba(245, 166, 35, 0.12);
      color: var(--amber);
    }

    .mc-value {
      font-size: 26px;
      font-weight: 600;
      color: var(--text);
      letter-spacing: -0.8px;
      margin-bottom: 8px;
      font-variant-numeric: tabular-nums;
    }

    .mc-delta {
      font-size: 12px;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .delta-up {
      color: var(--green);
    }

    .delta-down {
      color: var(--red);
    }

    .mc-delta span {
      color: var(--text3);
    }
    .sparkline {
      position: absolute;
      bottom: 0;
      right: 0;
      opacity: 0.3;
    }

    /* ── Charts grid ── */
    .charts-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-bottom: 22px;
    }

    .chart-card {
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 22px;
    }

    .chart-card-wide {
      grid-column: 1 / -1;
    }

    .chart-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 18px;
    }

    .chart-title {
      font-size: 14px;
      font-weight: 500;
      color: var(--text);
    }

    .chart-sub {
      font-size: 12px;
      color: var(--text3);
      margin-top: 2px;
    }

    .chart-tabs {
      display: flex;
      gap: 2px;
      background: var(--bg3);
      border-radius: 8px;
      padding: 3px;
    }

    .chart-tab {
      padding: 5px 12px;
      border-radius: 6px;
      font-size: 12px;
      color: var(--text3);
      cursor: pointer;
      transition: all .15s;
    }

    .chart-tab.active {
      background: var(--bg4);
      color: var(--text);
    }

    .legend-row {
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
      margin-bottom: 14px;
    }

    .legend-item {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      color: var(--text2);
    }

    .legend-dot {
      width: 8px;
      height: 8px;
      border-radius: 2px;
    }

    /* ── Table ── */
    .table-card {
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      overflow: hidden;
      margin-bottom: 22px;
    }

    .metric-card,
    .chart-card,
    .table-card,
    .customer-card,
    .settings-panel,
    .settings-nav {
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    }

    .table-card-header {
      padding: 18px 22px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead th {
      padding: 12px 22px;
      text-align: left;
      font-size: 11px;
      font-weight: 600;
      color: var(--text3);
      letter-spacing: 0.5px;
      text-transform: uppercase;
      background: var(--bg3);
      border-bottom: 1px solid var(--border);
    }

    tbody tr {
      border-bottom: 1px solid var(--border);
      transition: background .15s;
    }

    tbody tr:last-child {
      border-bottom: none;
    }

    tbody tr:hover {
      background: var(--bg3);
    }

    tbody td {
      padding: 14px 22px;
      font-size: 13px;
      color: var(--text2);
    }

    .td-main {
      color: var(--text);
      font-weight: 500;
    }

    .td-mono {
      font-family: var(--mono);
      font-size: 12px;
    }

    .status {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 600;
    }

    .status::before {
      content: '';
      width: 5px;
      height: 5px;
      border-radius: 50%;
    }

    .st-green {
      background: rgba(34, 201, 122, 0.12);
      color: var(--green);
    }

    .st-green::before {
      background: var(--green);
    }

    .st-amber {
      background: rgba(245, 166, 35, 0.12);
      color: var(--amber);
    }

    .st-amber::before {
      background: var(--amber);
    }

    .st-red {
      background: rgba(242, 92, 92, 0.12);
      color: var(--red);
    }

    .st-red::before {
      background: var(--red);
    }

    .st-blue {
      background: rgba(79, 142, 247, 0.12);
      color: var(--accent);
    }

    .st-blue::before {
      background: var(--accent);
    }

    /* ── Product row ── */
    .prod-info {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .prod-img {
      width: 34px;
      height: 34px;
      border-radius: 8px;
      background: var(--bg4);
      border: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
    }

    .progress-bar {
      height: 4px;
      background: var(--bg4);
      border-radius: 4px;
      overflow: hidden;
      width: 80px;
    }

    .progress-fill {
      height: 100%;
      border-radius: 4px;
      background: var(--accent);
    }

    /* ── Two col layout ── */
    .two-col {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-bottom: 22px;
    }

    .three-col {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 14px;
      margin-bottom: 22px;
    }

    /* ── Activity feed ── */
    .activity-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 14px 22px;
      border-bottom: 1px solid var(--border);
    }

    .activity-item:last-child {
      border-bottom: none;
    }

    .activity-icon {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      margin-top: 1px;
    }

    .activity-icon svg {
      width: 14px;
      height: 14px;
      stroke: currentColor;
      fill: none;
      stroke-width: 2;
      stroke-linecap: round;
      stroke-linejoin: round;
    }

    .ai-green {
      background: rgba(34, 201, 122, 0.12);
      color: var(--green);
    }

    .ai-blue {
      background: rgba(79, 142, 247, 0.12);
      color: var(--accent);
    }

    .ai-amber {
      background: rgba(245, 166, 35, 0.12);
      color: var(--amber);
    }

    .ai-red {
      background: rgba(242, 92, 92, 0.12);
      color: var(--red);
    }

    .activity-text {
      font-size: 13px;
      color: var(--text2);
      line-height: 1.5;
      flex: 1;
    }

    .activity-text strong {
      color: var(--text);
      font-weight: 500;
    }

    .activity-time {
      font-size: 11px;
      color: var(--text3);
      margin-top: 3px;
    }

    /* ── Funnel ── */
    .funnel-step {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px 22px;
      border-bottom: 1px solid var(--border);
    }

    .funnel-step:last-child {
      border-bottom: none;
    }

    .funnel-name {
      font-size: 13px;
      color: var(--text);
      width: 120px;
      flex-shrink: 0;
    }

    .funnel-bar-wrap {
      flex: 1;
      height: 8px;
      background: var(--bg4);
      border-radius: 4px;
      overflow: hidden;
    }

    .funnel-fill {
      height: 100%;
      border-radius: 4px;
    }

    .funnel-val {
      font-size: 13px;
      color: var(--text2);
      font-family: var(--mono);
      width: 60px;
      text-align: right;
    }

    .funnel-pct {
      font-size: 11px;
      color: var(--text3);
      width: 40px;
      text-align: right;
    }

    /* ── Customer cards ── */
    .customer-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
      margin-bottom: 22px;
    }

    .customer-card {
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 20px;
      transition: border-color .2s;
    }

    .customer-card:hover {
      border-color: var(--border2);
    }

    .cust-top {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 14px;
    }

    .cust-avatar {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      font-weight: 600;
      flex-shrink: 0;
    }

    .cust-name {
      font-size: 14px;
      font-weight: 500;
      color: var(--text);
    }

    .cust-email {
      font-size: 12px;
      color: var(--text3);
    }

    .cust-stats {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
    }

    .cust-stat {
      background: var(--bg3);
      border-radius: 8px;
      padding: 8px 10px;
    }

    .cust-stat-label {
      font-size: 10px;
      color: var(--text3);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 3px;
    }

    .cust-stat-val {
      font-size: 14px;
      font-weight: 600;
      color: var(--text);
    }

    /* ── Settings ── */
    .settings-grid {
      display: grid;
      grid-template-columns: 220px 1fr;
      gap: 20px;
    }

    .settings-nav {
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 10px;
      height: fit-content;
    }

    .settings-nav-item {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 9px 12px;
      border-radius: 7px;
      font-size: 13px;
      color: var(--text2);
      cursor: pointer;
      transition: all .15s;
    }

    .settings-nav-item:hover {
      background: var(--bg3);
      color: var(--text);
    }

    .settings-nav-item.active {
      background: rgba(79, 142, 247, 0.1);
      color: var(--accent);
    }

    .settings-nav-item svg {
      width: 15px;
      height: 15px;
      stroke: currentColor;
      fill: none;
      stroke-width: 1.8;
    }

    .settings-panel {
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 26px;
    }

    .settings-section {
      margin-bottom: 30px;
    }

    .settings-section:last-child {
      margin-bottom: 0;
    }

    .settings-section-title {
      font-size: 14px;
      font-weight: 500;
      color: var(--text);
      margin-bottom: 4px;
    }

    .settings-section-sub {
      font-size: 12px;
      color: var(--text3);
      margin-bottom: 16px;
    }

    .settings-divider {
      border: none;
      border-top: 1px solid var(--border);
      margin: 24px 0;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-bottom: 14px;
    }

    .form-field {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-label {
      font-size: 12px;
      font-weight: 500;
      color: var(--text2);
    }

    .form-input {
      background: var(--bg3);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 9px 12px;
      font-family: var(--font);
      font-size: 13px;
      color: var(--text);
      outline: none;
      transition: border-color .15s;
    }

    .form-input:focus {
      border-color: var(--accent);
    }

    .form-input::placeholder {
      color: var(--text3);
    }

    .toggle-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 0;
      border-bottom: 1px solid var(--border);
    }

    .toggle-row:last-child {
      border-bottom: none;
    }

    .toggle-info {
      font-size: 13px;
      color: var(--text);
    }

    .toggle-sub {
      font-size: 12px;
      color: var(--text3);
      margin-top: 2px;
    }

    .toggle {
      width: 36px;
      height: 20px;
      background: var(--bg4);
      border-radius: 20px;
      position: relative;
      cursor: pointer;
      transition: background .2s;
      flex-shrink: 0;
    }

    .toggle.on {
      background: var(--accent);
    }

    .toggle::after {
      content: '';
      position: absolute;
      width: 14px;
      height: 14px;
      background: #fff;
      border-radius: 50%;
      top: 3px;
      left: 3px;
      transition: left .2s;
    }

    .toggle.on::after {
      left: 19px;
    }

    /* ── Animations ── */
    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(12px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .page.active .metric-card,
    .page.active .chart-card,
    .page.active .table-card,
    .page.active .customer-card {
      animation: fadeUp .35s ease both;
    }

    .metric-card:nth-child(1) {
      animation-delay: 0s;
    }

    .metric-card:nth-child(2) {
      animation-delay: .05s;
    }

    .metric-card:nth-child(3) {
      animation-delay: .1s;
    }

    .metric-card:nth-child(4) {
      animation-delay: .15s;
    }

    .chart-card:nth-child(1) {
      animation-delay: .15s;
    }

    .chart-card:nth-child(2) {
      animation-delay: .2s;
    }

    .customer-card:nth-child(1) {
      animation-delay: 0s;
    }

    .customer-card:nth-child(2) {
      animation-delay: .06s;
    }

    .customer-card:nth-child(3) {
      animation-delay: .12s;
    }

    /* ── Scrollbar ── */
    ::-webkit-scrollbar {
      width: 5px;
      height: 5px;
    }

    ::-webkit-scrollbar-track {
      background: transparent;
    }

    ::-webkit-scrollbar-thumb {
      background: var(--bg4);
      border-radius: 4px;
    }

    /* ── Responsive hint ── */
    @media (max-width: 1100px) {
      .metrics-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .customer-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 820px) {
      .sidebar {
        transform: translateX(-100%);
      }

      .main {
        margin-left: 0;
      }

      .charts-grid,
      .two-col,
      .three-col,
      .settings-grid {
        grid-template-columns: 1fr;
      }

      .chart-card-wide {
        grid-column: auto;
      }
    }
  </style>
</head>

<body>
  <?php include 'include/adminsbd.php'; ?>
  <?php include 'include/adminhd.php'; ?>

  <!-- Content -->
  <div class="content">
    <!-- ═══ PAGE: DASHBOARD ═══ -->
    <div class="page active" id="page-dashboard">
      <div class="section-header">
        <div>
          <div class="section-title">Overview</div>
          <div class="section-sub">Tracking all key metrics for May 2026</div>
        </div>
        <div style="display:flex;gap:8px;">
          <button class="btn btn-ghost">
            <svg viewBox="0 0 24 24">
              <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
              <polyline points="7 10 12 15 17 10" />
              <line x1="12" y1="15" x2="12" y2="3" />
            </svg>
            Export
          </button>
          <button class="btn btn-primary">
            <svg viewBox="0 0 24 24">
              <line x1="12" y1="5" x2="12" y2="19" />
              <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            New Report
          </button>
        </div>
      </div>

      <!-- Metrics -->
      <div class="metrics-grid">
        <div class="metric-card mc-blue">
          <div class="mc-label">
            <div class="mc-icon mc-icon-blue"><svg viewBox="0 0 24 24">
                <line x1="12" y1="1" x2="12" y2="23" />
                <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
              </svg></div>
            Total Revenue
          </div>
          <div class="mc-value">$148,320</div>
          <div class="mc-delta delta-up">▲ 12.4% <span>vs last month</span></div>
        </div>
        <div class="metric-card mc-green">
          <div class="mc-label">
            <div class="mc-icon mc-icon-green"><svg viewBox="0 0 24 24">
                <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z" />
                <line x1="3" y1="6" x2="21" y2="6" />
                <path d="M16 10a4 4 0 01-8 0" />
              </svg></div>
            Total Orders
          </div>
          <div class="mc-value">2,841</div>
          <div class="mc-delta delta-up">▲ 8.1% <span>vs last month</span></div>
        </div>
        <div class="metric-card mc-purple">
          <div class="mc-label">
            <div class="mc-icon mc-icon-purple"><svg viewBox="0 0 24 24">
                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 00-3-3.87" />
                <path d="M16 3.13a4 4 0 010 7.75" />
              </svg></div>
            Customers
          </div>
          <div class="mc-value">1,204</div>
          <div class="mc-delta delta-up">▲ 5.7% <span>vs last month</span></div>
        </div>
        <div class="metric-card mc-amber">
          <div class="mc-label">
            <div class="mc-icon mc-icon-amber"><svg viewBox="0 0 24 24">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
              </svg></div>
            Avg. Order Value
          </div>
          <div class="mc-value">$52.20</div>
          <div class="mc-delta delta-down">▼ 2.3% <span>vs last month</span></div>
        </div>
      </div>

      <!-- Charts -->
      <div class="charts-grid">
        <div class="chart-card chart-card-wide">
          <div class="chart-header">
            <div>
              <div class="chart-title">Revenue & Orders — 12 months</div>
              <div class="chart-sub">Monthly performance trend</div>
            </div>
            <div class="chart-tabs">
              <div class="chart-tab active" onclick="switchTab(this,'revenue')">Revenue</div>
              <div class="chart-tab" onclick="switchTab(this,'orders')">Orders</div>
            </div>
          </div>
          <div class="legend-row">
            <div class="legend-item">
              <div class="legend-dot" style="background:#4f8ef7"></div>Actual
            </div>
            <div class="legend-item">
              <div class="legend-dot" style="background:#3b6fd4;opacity:.4"></div>Target
            </div>
          </div>
          <div style="position:relative;width:100%;height:240px;">
            <canvas id="mainChart" role="img" aria-label="Revenue trend over 12 months showing growth">Revenue from $98k in June 2025 to $148k in May 2026.</canvas>
          </div>
        </div>

        <div class="chart-card">
          <div class="chart-header">
            <div>
              <div class="chart-title">Sales by Channel</div>
              <div class="chart-sub">Distribution this month</div>
            </div>
          </div>
          <div style="position:relative;width:100%;height:220px;">
            <canvas id="channelChart" role="img" aria-label="Doughnut chart: Online 48%, Retail 28%, Wholesale 14%, Partner 10%">Online 48% Retail 28% Wholesale 14% Partner 10%</canvas>
          </div>
          <div class="legend-row" style="justify-content:center;margin-top:12px;">
            <div class="legend-item">
              <div class="legend-dot" style="background:#4f8ef7"></div>Online 48%
            </div>
            <div class="legend-item">
              <div class="legend-dot" style="background:#22c97a"></div>Retail 28%
            </div>
            <div class="legend-item">
              <div class="legend-dot" style="background:#f5a623"></div>Wholesale 14%
            </div>
            <div class="legend-item">
              <div class="legend-dot" style="background:#9b7ffa"></div>Partner 10%
            </div>
          </div>
        </div>

        <div class="chart-card">
          <div class="chart-header">
            <div>
              <div class="chart-title">Conversion Funnel</div>
              <div class="chart-sub">Current pipeline stages</div>
            </div>
          </div>
          <div style="padding: 8px 0;">
            <div class="funnel-step">
              <div class="funnel-name">Visitors</div>
              <div class="funnel-bar-wrap">
                <div class="funnel-fill" style="width:100%;background:var(--accent)"></div>
              </div>
              <div class="funnel-val">48,201</div>
              <div class="funnel-pct">100%</div>
            </div>
            <div class="funnel-step">
              <div class="funnel-name">Leads</div>
              <div class="funnel-bar-wrap">
                <div class="funnel-fill" style="width:62%;background:var(--purple)"></div>
              </div>
              <div class="funnel-val">29,885</div>
              <div class="funnel-pct">62%</div>
            </div>
            <div class="funnel-step">
              <div class="funnel-name">Prospects</div>
              <div class="funnel-bar-wrap">
                <div class="funnel-fill" style="width:28%;background:var(--teal)"></div>
              </div>
              <div class="funnel-val">13,496</div>
              <div class="funnel-pct">28%</div>
            </div>
            <div class="funnel-step">
              <div class="funnel-name">Qualified</div>
              <div class="funnel-bar-wrap">
                <div class="funnel-fill" style="width:12%;background:var(--amber)"></div>
              </div>
              <div class="funnel-val">5,784</div>
              <div class="funnel-pct">12%</div>
            </div>
            <div class="funnel-step">
              <div class="funnel-name">Closed Won</div>
              <div class="funnel-bar-wrap">
                <div class="funnel-fill" style="width:6%;background:var(--green)"></div>
              </div>
              <div class="funnel-val">2,841</div>
              <div class="funnel-pct">5.9%</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Orders -->
      <div class="table-card">
        <div class="table-card-header">
          <div>
            <div class="chart-title">Recent Orders</div>
            <div class="chart-sub">Last 10 transactions</div>
          </div>
          <button class="btn btn-ghost" onclick="showPage('orders', document.querySelector('.nav-item:nth-child(3)'))">View all →</button>
        </div>
        <table>
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Product</th>
              <th>Date</th>
              <th>Amount</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="td-main td-mono">#ORD-4821</td>
              <td class="td-main">Sarah Johnson</td>
              <td>Wireless Pro Headset</td>
              <td>May 27, 2026</td>
              <td>$189.00</td>
              <td><span class="status st-green">Completed</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4820</td>
              <td class="td-main">Marcus Lee</td>
              <td>Smart Watch X2</td>
              <td>May 27, 2026</td>
              <td>$329.00</td>
              <td><span class="status st-green">Completed</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4819</td>
              <td class="td-main">Priya Patel</td>
              <td>Laptop Stand Pro</td>
              <td>May 26, 2026</td>
              <td>$79.99</td>
              <td><span class="status st-blue">Processing</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4818</td>
              <td class="td-main">Carlos Rivera</td>
              <td>USB-C Hub 7-in-1</td>
              <td>May 26, 2026</td>
              <td>$54.00</td>
              <td><span class="status st-amber">Pending</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4817</td>
              <td class="td-main">Emma Wilson</td>
              <td>Portable Speaker Mini</td>
              <td>May 25, 2026</td>
              <td>$99.00</td>
              <td><span class="status st-red">Cancelled</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ═══ PAGE: ANALYTICS ═══ -->
    <div class="page" id="page-analytics">
      <div class="section-header">
        <div>
          <div class="section-title">Analytics</div>
          <div class="section-sub">Deep dive into performance data</div>
        </div>
        <button class="btn btn-primary">Export PDF</button>
      </div>
      <div class="metrics-grid">
        <div class="metric-card mc-blue">
          <div class="mc-label">
            <div class="mc-icon mc-icon-blue"><svg viewBox="0 0 24 24">
                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                <polyline points="17 6 23 6 23 12" />
              </svg></div>Conversion Rate
          </div>
          <div class="mc-value">5.9%</div>
          <div class="mc-delta delta-up">▲ 0.4% vs last month</div>
        </div>
        <div class="metric-card mc-green">
          <div class="mc-label">
            <div class="mc-icon mc-icon-green"><svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
              </svg></div>Bounce Rate
          </div>
          <div class="mc-value">38.2%</div>
          <div class="mc-delta delta-down">▼ 1.8% improvement</div>
        </div>
        <div class="metric-card mc-purple">
          <div class="mc-label">
            <div class="mc-icon mc-icon-purple"><svg viewBox="0 0 24 24">
                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                <circle cx="9" cy="7" r="4" />
              </svg></div>New Visitors
          </div>
          <div class="mc-value">14,820</div>
          <div class="mc-delta delta-up">▲ 22% vs last month</div>
        </div>
        <div class="metric-card mc-amber">
          <div class="mc-label">
            <div class="mc-icon mc-icon-amber"><svg viewBox="0 0 24 24">
                <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
              </svg></div>Session Duration
          </div>
          <div class="mc-value">3m 42s</div>
          <div class="mc-delta delta-up">▲ 14s longer</div>
        </div>
      </div>
      <div class="charts-grid">
        <div class="chart-card chart-card-wide">
          <div class="chart-header">
            <div>
              <div class="chart-title">Traffic Sources</div>
              <div class="chart-sub">Monthly breakdown by acquisition channel</div>
            </div>
          </div>
          <div class="legend-row">
            <div class="legend-item">
              <div class="legend-dot" style="background:#4f8ef7"></div>Organic
            </div>
            <div class="legend-item">
              <div class="legend-dot" style="background:#22c97a"></div>Paid
            </div>
            <div class="legend-item">
              <div class="legend-dot" style="background:#9b7ffa"></div>Referral
            </div>
            <div class="legend-item">
              <div class="legend-dot" style="background:#f5a623"></div>Direct
            </div>
          </div>
          <div style="position:relative;width:100%;height:260px;">
            <canvas id="trafficChart" role="img" aria-label="Stacked bar chart of traffic sources over 12 months">Traffic breakdown by channel over the year.</canvas>
          </div>
        </div>
        <div class="chart-card">
          <div class="chart-header">
            <div>
              <div class="chart-title">Device Breakdown</div>
              <div class="chart-sub">Sessions by device type</div>
            </div>
          </div>
          <div style="position:relative;width:100%;height:220px;">
            <canvas id="deviceChart" role="img" aria-label="Doughnut chart showing device split">Mobile 54%, Desktop 36%, Tablet 10%</canvas>
          </div>
          <div class="legend-row" style="justify-content:center;margin-top:12px;">
            <div class="legend-item">
              <div class="legend-dot" style="background:#4f8ef7"></div>Mobile 54%
            </div>
            <div class="legend-item">
              <div class="legend-dot" style="background:#9b7ffa"></div>Desktop 36%
            </div>
            <div class="legend-item">
              <div class="legend-dot" style="background:#2dd4c0"></div>Tablet 10%
            </div>
          </div>
        </div>
        <div class="chart-card">
          <div class="chart-header">
            <div>
              <div class="chart-title">Hourly Traffic</div>
              <div class="chart-sub">Average sessions by hour today</div>
            </div>
          </div>
          <div style="position:relative;width:100%;height:220px;">
            <canvas id="hourlyChart" role="img" aria-label="Bar chart showing hourly traffic peaks">Peak traffic around 10am–2pm.</canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- ═══ PAGE: ORDERS ═══ -->
    <div class="page" id="page-orders">
      <div class="section-header">
        <div>
          <div class="section-title">Orders</div>
          <div class="section-sub">All sales transactions</div>
        </div>
        <div style="display:flex;gap:8px;">
          <button class="btn btn-ghost">Filter</button>
          <button class="btn btn-primary">+ New Order</button>
        </div>
      </div>
      <div class="table-card">
        <div class="table-card-header">
          <div class="chart-title">All Orders (2,841)</div>
          <div style="display:flex;gap:6px;">
            <button class="btn btn-ghost" style="font-size:12px;padding:6px 12px;">All</button>
            <button class="btn btn-ghost" style="font-size:12px;padding:6px 12px;">Completed</button>
            <button class="btn btn-ghost" style="font-size:12px;padding:6px 12px;">Pending</button>
            <button class="btn btn-ghost" style="font-size:12px;padding:6px 12px;">Cancelled</button>
          </div>
        </div>
        <table>
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Items</th>
              <th>Date</th>
              <th>Amount</th>
              <th>Payment</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="td-main td-mono">#ORD-4821</td>
              <td class="td-main">Sarah Johnson</td>
              <td>1 item</td>
              <td>May 27, 2026</td>
              <td>$189.00</td>
              <td>Credit Card</td>
              <td><span class="status st-green">Completed</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4820</td>
              <td class="td-main">Marcus Lee</td>
              <td>2 items</td>
              <td>May 27, 2026</td>
              <td>$329.00</td>
              <td>PayPal</td>
              <td><span class="status st-green">Completed</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4819</td>
              <td class="td-main">Priya Patel</td>
              <td>1 item</td>
              <td>May 26, 2026</td>
              <td>$79.99</td>
              <td>Credit Card</td>
              <td><span class="status st-blue">Processing</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4818</td>
              <td class="td-main">Carlos Rivera</td>
              <td>3 items</td>
              <td>May 26, 2026</td>
              <td>$54.00</td>
              <td>Bank Transfer</td>
              <td><span class="status st-amber">Pending</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4817</td>
              <td class="td-main">Emma Wilson</td>
              <td>1 item</td>
              <td>May 25, 2026</td>
              <td>$99.00</td>
              <td>Credit Card</td>
              <td><span class="status st-red">Cancelled</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4816</td>
              <td class="td-main">Jordan Smith</td>
              <td>2 items</td>
              <td>May 25, 2026</td>
              <td>$244.00</td>
              <td>PayPal</td>
              <td><span class="status st-green">Completed</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4815</td>
              <td class="td-main">Aisha Brown</td>
              <td>1 item</td>
              <td>May 24, 2026</td>
              <td>$189.00</td>
              <td>Credit Card</td>
              <td><span class="status st-green">Completed</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4814</td>
              <td class="td-main">Ravi Kumar</td>
              <td>4 items</td>
              <td>May 24, 2026</td>
              <td>$512.00</td>
              <td>Bank Transfer</td>
              <td><span class="status st-blue">Processing</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4813</td>
              <td class="td-main">Yuki Tanaka</td>
              <td>1 item</td>
              <td>May 23, 2026</td>
              <td>$54.00</td>
              <td>PayPal</td>
              <td><span class="status st-green">Completed</span></td>
            </tr>
            <tr>
              <td class="td-main td-mono">#ORD-4812</td>
              <td class="td-main">Nina Okonkwo</td>
              <td>2 items</td>
              <td>May 23, 2026</td>
              <td>$408.00</td>
              <td>Credit Card</td>
              <td><span class="status st-amber">Pending</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ═══ PAGE: PRODUCTS ═══ -->
    <div class="page" id="page-products">
      <div class="section-header">
        <div>
          <div class="section-title">Products</div>
          <div class="section-sub">Inventory and performance</div>
        </div>
        <button class="btn btn-primary">+ Add Product</button>
      </div>
      <div class="table-card">
        <div class="table-card-header">
          <div class="chart-title">Product Catalog (24)</div>
        </div>
        <table>
          <thead>
            <tr>
              <th>Product</th>
              <th>SKU</th>
              <th>Category</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Revenue</th>
              <th>Trend</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="prod-info">
                  <div class="prod-img">🎧</div><span class="td-main">Wireless Pro Headset</span>
                </div>
              </td>
              <td class="td-mono">WPH-001</td>
              <td>Audio</td>
              <td>$189.00</td>
              <td>342</td>
              <td>$38,140</td>
              <td><span class="status st-green">↑ Hot</span></td>
            </tr>
            <tr>
              <td>
                <div class="prod-info">
                  <div class="prod-img">⌚</div><span class="td-main">Smart Watch X2</span>
                </div>
              </td>
              <td class="td-mono">SWX-002</td>
              <td>Wearables</td>
              <td>$329.00</td>
              <td>218</td>
              <td>$29,860</td>
              <td><span class="status st-green">↑ Hot</span></td>
            </tr>
            <tr>
              <td>
                <div class="prod-info">
                  <div class="prod-img">🔊</div><span class="td-main">Portable Speaker Mini</span>
                </div>
              </td>
              <td class="td-mono">PSM-003</td>
              <td>Audio</td>
              <td>$99.00</td>
              <td>487</td>
              <td>$21,500</td>
              <td><span class="status st-amber">→ Stable</span></td>
            </tr>
            <tr>
              <td>
                <div class="prod-info">
                  <div class="prod-img">💻</div><span class="td-main">Laptop Stand Pro</span>
                </div>
              </td>
              <td class="td-mono">LSP-004</td>
              <td>Accessories</td>
              <td>$79.99</td>
              <td>630</td>
              <td>$15,220</td>
              <td><span class="status st-amber">→ Stable</span></td>
            </tr>
            <tr>
              <td>
                <div class="prod-info">
                  <div class="prod-img">🔌</div><span class="td-main">USB-C Hub 7-in-1</span>
                </div>
              </td>
              <td class="td-mono">UCH-005</td>
              <td>Accessories</td>
              <td>$54.00</td>
              <td>175</td>
              <td>$9,450</td>
              <td><span class="status st-red">↓ Slow</span></td>
            </tr>
            <tr>
              <td>
                <div class="prod-info">
                  <div class="prod-img">📷</div><span class="td-main">Webcam HD 4K</span>
                </div>
              </td>
              <td class="td-mono">WHD-006</td>
              <td>Video</td>
              <td>$149.00</td>
              <td>89</td>
              <td>$8,940</td>
              <td><span class="status st-green">↑ Hot</span></td>
            </tr>
            <tr>
              <td>
                <div class="prod-info">
                  <div class="prod-img">🖱️</div><span class="td-main">Ergonomic Mouse</span>
                </div>
              </td>
              <td class="td-mono">ERM-007</td>
              <td>Peripherals</td>
              <td>$69.00</td>
              <td>512</td>
              <td>$7,590</td>
              <td><span class="status st-amber">→ Stable</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ═══ PAGE: CUSTOMERS ═══ -->
    <div class="page" id="page-customers">
      <div class="section-header">
        <div>
          <div class="section-title">Customers</div>
          <div class="section-sub">1,204 active accounts</div>
        </div>
        <button class="btn btn-primary">+ Add Customer</button>
      </div>
      <div class="customer-grid">
        <div class="customer-card">
          <div class="cust-top">
            <div class="cust-avatar" style="background:rgba(79,142,247,0.15);color:var(--accent)">SJ</div>
            <div>
              <div class="cust-name">Sarah Johnson</div>
              <div class="cust-email">sarah.j@email.com</div>
            </div><span class="status st-green" style="margin-left:auto">VIP</span>
          </div>
          <div class="cust-stats">
            <div class="cust-stat">
              <div class="cust-stat-label">Total Spent</div>
              <div class="cust-stat-val">$4,280</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Orders</div>
              <div class="cust-stat-val">23</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Lifetime</div>
              <div class="cust-stat-val">2.4 yrs</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">LTV Score</div>
              <div class="cust-stat-val">94/100</div>
            </div>
          </div>
        </div>
        <div class="customer-card">
          <div class="cust-top">
            <div class="cust-avatar" style="background:rgba(34,201,122,0.15);color:var(--green)">ML</div>
            <div>
              <div class="cust-name">Marcus Lee</div>
              <div class="cust-email">m.lee@techcorp.io</div>
            </div><span class="status st-blue" style="margin-left:auto">Pro</span>
          </div>
          <div class="cust-stats">
            <div class="cust-stat">
              <div class="cust-stat-label">Total Spent</div>
              <div class="cust-stat-val">$3,140</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Orders</div>
              <div class="cust-stat-val">17</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Lifetime</div>
              <div class="cust-stat-val">1.1 yrs</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">LTV Score</div>
              <div class="cust-stat-val">78/100</div>
            </div>
          </div>
        </div>
        <div class="customer-card">
          <div class="cust-top">
            <div class="cust-avatar" style="background:rgba(155,127,250,0.15);color:var(--purple)">PP</div>
            <div>
              <div class="cust-name">Priya Patel</div>
              <div class="cust-email">priya.p@studio.co</div>
            </div><span class="status st-amber" style="margin-left:auto">New</span>
          </div>
          <div class="cust-stats">
            <div class="cust-stat">
              <div class="cust-stat-label">Total Spent</div>
              <div class="cust-stat-val">$430</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Orders</div>
              <div class="cust-stat-val">4</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Lifetime</div>
              <div class="cust-stat-val">3 mos</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">LTV Score</div>
              <div class="cust-stat-val">42/100</div>
            </div>
          </div>
        </div>
        <div class="customer-card">
          <div class="cust-top">
            <div class="cust-avatar" style="background:rgba(245,166,35,0.15);color:var(--amber)">CR</div>
            <div>
              <div class="cust-name">Carlos Rivera</div>
              <div class="cust-email">carlos@rivco.mx</div>
            </div><span class="status st-green" style="margin-left:auto">VIP</span>
          </div>
          <div class="cust-stats">
            <div class="cust-stat">
              <div class="cust-stat-label">Total Spent</div>
              <div class="cust-stat-val">$6,810</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Orders</div>
              <div class="cust-stat-val">41</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Lifetime</div>
              <div class="cust-stat-val">3.8 yrs</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">LTV Score</div>
              <div class="cust-stat-val">98/100</div>
            </div>
          </div>
        </div>
        <div class="customer-card">
          <div class="cust-top">
            <div class="cust-avatar" style="background:rgba(45,212,192,0.15);color:var(--teal)">EW</div>
            <div>
              <div class="cust-name">Emma Wilson</div>
              <div class="cust-email">emma.w@design.uk</div>
            </div><span class="status st-blue" style="margin-left:auto">Pro</span>
          </div>
          <div class="cust-stats">
            <div class="cust-stat">
              <div class="cust-stat-label">Total Spent</div>
              <div class="cust-stat-val">$2,090</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Orders</div>
              <div class="cust-stat-val">12</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Lifetime</div>
              <div class="cust-stat-val">8 mos</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">LTV Score</div>
              <div class="cust-stat-val">65/100</div>
            </div>
          </div>
        </div>
        <div class="customer-card">
          <div class="cust-top">
            <div class="cust-avatar" style="background:rgba(242,92,92,0.15);color:var(--red)">JS</div>
            <div>
              <div class="cust-name">Jordan Smith</div>
              <div class="cust-email">j.smith@mail.com</div>
            </div><span class="status st-amber" style="margin-left:auto">New</span>
          </div>
          <div class="cust-stats">
            <div class="cust-stat">
              <div class="cust-stat-label">Total Spent</div>
              <div class="cust-stat-val">$680</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Orders</div>
              <div class="cust-stat-val">6</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">Lifetime</div>
              <div class="cust-stat-val">5 mos</div>
            </div>
            <div class="cust-stat">
              <div class="cust-stat-label">LTV Score</div>
              <div class="cust-stat-val">51/100</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ═══ PAGE: REPORTS ═══ -->
    <div class="page" id="page-reports">
      <div class="section-header">
        <div>
          <div class="section-title">Reports</div>
          <div class="section-sub">Scheduled & generated reports</div>
        </div>
        <button class="btn btn-primary">+ Generate Report</button>
      </div>
      <div class="three-col">
        <div class="table-card" style="margin-bottom:0;">
          <div class="table-card-header">
            <div class="chart-title">Recent Reports</div>
          </div>
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Generated</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="td-main">Q1 2026 Sales Summary</td>
                <td>Monthly</td>
                <td>Apr 1, 2026</td>
                <td><span class="status st-green">Ready</span></td>
              </tr>
              <tr>
                <td class="td-main">April Revenue Deep Dive</td>
                <td>Custom</td>
                <td>May 2, 2026</td>
                <td><span class="status st-green">Ready</span></td>
              </tr>
              <tr>
                <td class="td-main">Top Customers LTV</td>
                <td>Customer</td>
                <td>May 10, 2026</td>
                <td><span class="status st-green">Ready</span></td>
              </tr>
              <tr>
                <td class="td-main">Channel Attribution</td>
                <td>Analytics</td>
                <td>May 15, 2026</td>
                <td><span class="status st-amber">Pending</span></td>
              </tr>
              <tr>
                <td class="td-main">May 2026 Full Report</td>
                <td>Monthly</td>
                <td>Scheduled</td>
                <td><span class="status st-blue">Queued</span></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="chart-card" style="display:flex;flex-direction:column;gap:0;">
          <div class="chart-header">
            <div>
              <div class="chart-title">Recent Activity</div>
              <div class="chart-sub">System events & alerts</div>
            </div>
          </div>
          <div style="margin: 0 -22px;">
            <div class="activity-item">
              <div class="activity-icon ai-green"><svg viewBox="0 0 24 24">
                  <polyline points="20 6 9 17 4 12" />
                </svg></div>
              <div>
                <div class="activity-text"><strong>Order #4821 completed</strong> — Sarah Johnson paid $189.00</div>
                <div class="activity-time">2 minutes ago</div>
              </div>
            </div>
            <div class="activity-item">
              <div class="activity-icon ai-blue"><svg viewBox="0 0 24 24">
                  <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                  <circle cx="9" cy="7" r="4" />
                  <line x1="19" y1="8" x2="19" y2="14" />
                  <line x1="22" y1="11" x2="16" y2="11" />
                </svg></div>
              <div>
                <div class="activity-text"><strong>New customer registered</strong> — Jordan Smith joined</div>
                <div class="activity-time">18 minutes ago</div>
              </div>
            </div>
            <div class="activity-item">
              <div class="activity-icon ai-amber"><svg viewBox="0 0 24 24">
                  <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                  <line x1="12" y1="9" x2="12" y2="13" />
                  <line x1="12" y1="17" x2="12.01" y2="17" />
                </svg></div>
              <div>
                <div class="activity-text"><strong>Low stock alert</strong> — Webcam HD 4K (89 units left)</div>
                <div class="activity-time">1 hour ago</div>
              </div>
            </div>
            <div class="activity-item">
              <div class="activity-icon ai-red"><svg viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10" />
                  <line x1="15" y1="9" x2="9" y2="15" />
                  <line x1="9" y1="9" x2="15" y2="15" />
                </svg></div>
              <div>
                <div class="activity-text"><strong>Order #4817 cancelled</strong> — Emma Wilson, $99.00 refunded</div>
                <div class="activity-time">3 hours ago</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ═══ PAGE: SETTINGS ═══ -->
    <div class="page" id="page-settings">
      <div class="section-header">
        <div>
          <div class="section-title">Settings</div>
          <div class="section-sub">Manage your account and preferences</div>
        </div>
        <button class="btn btn-primary">Save Changes</button>
      </div>
      <div class="settings-grid">
        <div class="settings-nav">
          <div class="settings-nav-item active"><svg viewBox="0 0 24 24">
              <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
              <circle cx="9" cy="7" r="4" />
            </svg>Profile</div>
          <div class="settings-nav-item"><svg viewBox="0 0 24 24">
              <rect x="2" y="3" width="20" height="14" rx="2" />
              <path d="M8 21h8m-4-4v4" />
            </svg>Appearance</div>
          <div class="settings-nav-item"><svg viewBox="0 0 24 24">
              <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9" />
              <path d="M13.73 21a2 2 0 01-3.46 0" />
            </svg>Notifications</div>
          <div class="settings-nav-item"><svg viewBox="0 0 24 24">
              <rect x="3" y="11" width="18" height="11" rx="2" />
              <path d="M7 11V7a5 5 0 0110 0v4" />
            </svg>Security</div>
          <div class="settings-nav-item"><svg viewBox="0 0 24 24">
              <line x1="12" y1="1" x2="12" y2="23" />
              <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
            </svg>Billing</div>
          <div class="settings-nav-item"><svg viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="3" />
              <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z" />
            </svg>Integrations</div>
        </div>
        <div class="settings-panel">
          <div class="settings-section">
            <div class="settings-section-title">Personal Information</div>
            <div class="settings-section-sub">Update your name, email and role.</div>
            <div class="form-row">
              <div class="form-field"><label class="form-label">First Name</label><input class="form-input" type="text" value="Alex" /></div>
              <div class="form-field"><label class="form-label">Last Name</label><input class="form-input" type="text" value="Kim" /></div>
            </div>
            <div class="form-row">
              <div class="form-field"><label class="form-label">Email Address</label><input class="form-input" type="email" value="alex.kim@vanta.io" /></div>
              <div class="form-field"><label class="form-label">Role</label><input class="form-input" type="text" value="Sales Manager" /></div>
            </div>
          </div>
          <hr class="settings-divider" />
          <div class="settings-section">
            <div class="settings-section-title">Notifications</div>
            <div class="settings-section-sub">Choose what updates you receive.</div>
            <div class="toggle-row">
              <div>
                <div class="toggle-info">New order alerts</div>
                <div class="toggle-sub">Get notified when a new order comes in</div>
              </div>
              <div class="toggle on" onclick="this.classList.toggle('on')"></div>
            </div>
            <div class="toggle-row">
              <div>
                <div class="toggle-info">Weekly summary emails</div>
                <div class="toggle-sub">Receive a report every Monday morning</div>
              </div>
              <div class="toggle on" onclick="this.classList.toggle('on')"></div>
            </div>
            <div class="toggle-row">
              <div>
                <div class="toggle-info">Low stock warnings</div>
                <div class="toggle-sub">Alert when inventory drops below threshold</div>
              </div>
              <div class="toggle" onclick="this.classList.toggle('on')"></div>
            </div>
            <div class="toggle-row">
              <div>
                <div class="toggle-info">Customer signup alerts</div>
                <div class="toggle-sub">Notify on every new customer registration</div>
              </div>
              <div class="toggle" onclick="this.classList.toggle('on')"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div><!-- /content -->
  </div><!-- /main -->

</body>

</html>