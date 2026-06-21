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
  <link rel="stylesheet" href="index.css">
</head>

<body>
  <?php include 'include/adminsbd.php'; ?>
  <?php include 'include/adminhd.php'; ?>

  <!-- Content -->
  <div class="content">
    <!-- ═══ PAGE: DASHBOARD ═══ -->
    <?php require 'dashboard.php';?>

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