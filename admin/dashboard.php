<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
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
</body>

</html>