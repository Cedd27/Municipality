<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #f5f5f5;
        }

        .header {
            background: linear-gradient(135deg, #c31739 0%, #690303 100%);
            color: white;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .header-left {
            display: flex;
            gap: 24px;
            align-items: center;
        }

        .header-nav {
            display: flex;
            gap: 16px;
            font-size: 13px;
        }

        .header-nav a {
            color: white;
            text-decoration: none;
            opacity: 0.9;
            transition: opacity 0.2s;
        }

        .header-nav a:hover {
            opacity: 1;
        }

        .header-nav a.active {
            opacity: 1;
            font-weight: 600;
        }

        .header-right {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-box {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 6px 12px;
            border-radius: 4px;
            color: white;
            font-size: 12px;
            width: 200px;
        }

        .search-box::placeholder {
            color: rgba(255,255,255,0.6);
        }

        .icon-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .icon-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .container {
            display: flex;
            min-height: calc(100vh - 60px);
        }

        .sidebar {
            width: 150px;
            background: #800209;
            color: rgb(255, 255, 255);
            padding: 20px 12px;
            overflow-y: auto;
        }

        .sidebar-section {
            margin-bottom: 24px;
        }

        .sidebar-title {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            opacity: 0.7;
            margin-bottom: 12px;
            padding: 0 8px;
        }

        .sidebar-item {
            padding: 10px 12px;
            font-size: 13px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sidebar-item:hover {
            background: rgba(0,0,0,0.2);
        }

        .sidebar-item.active {
            background: rgba(255,255,255,0.2);
            font-weight: 600;
        }

        .main-content {
            flex: 1;
            padding: 32px;
            overflow-y: auto;
            background-color: #f5f5f5;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .controls {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-secondary {
            background: white;
            color: #333;
            border: 1px solid #ddd;
        }

        .btn-secondary:hover {
            background: #f9f9f9;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .metric-card {
            background: white;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .metric-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .metric-value {
            font-size: 36px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .metric-change {
            font-size: 12px;
            color: #999;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 20px;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .chart-card {
            background: white;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .chart-placeholder {
            width: 100%;
            height: 300px;
            background: #f9f9f9;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
        }

        .breakdown-section {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .table-card {
            background: white;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .chart-small {
            width: 100%;
            height: 250px;
            background: #f9f9f9;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            text-align: left;
            padding: 12px 8px;
            font-weight: 600;
            color: #666;
            border-bottom: 1px solid #eee;
            background: #f9f9f9;
        }

        td {
            padding: 12px 8px;
            border-bottom: 1px solid #eee;
            color: #333;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 500;
            color: white;
        }

        .badge-pending {
            background: #ef4444;
        }

        .badge-resolved {
            background: #22c55e;
        }

        .badge-investigating {
            background: #f59e0b;
        }

        .footer {
            background: white;
            border-top: 1px solid #eee;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #666;
        }

        .footer-links a {
            color: #666;
            text-decoration: none;
            margin-right: 24px;
        }

        .footer-links a:hover {
            color: #333;
        }

        .placeholder-row {
            height: 200px;
            background: #f9f9f9;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-left">
            <div style="font-weight: 600;">📊</div>
            <div class="header-nav">
                <a href="#" class="active">Analytics</a>
                <a href="reports.php">Report</a>
                <a href="hotlines.php">Hotlines</a>
                <a href="heatmap.php">Heatmap</a>
                <a href="announcement.php">Announcements</a>
               
            </div>
        </div>
        <div class="header-right">
            <input type="text" class="search-box" placeholder="Search analytics reports...">
            <button class="icon-btn">👤</button>
        </div>
    </div>

    <!-- Main Container -->
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-section">
                <div class="sidebar-title">Official Tools</div>
                <div class="sidebar-item active">📊 Analytics Dashboard</div>
                <div class="sidebar-item">📄 Submit Report</div>
                <div class="sidebar-item">📞 Hotlines</div>
            </div>
            <div class="sidebar-section">
                <div class="sidebar-title">Explore</div>
                <div class="sidebar-item">🗺️ Heatmap</div>
                <div class="sidebar-item">📢 Announcements</div>
                <div class="sidebar-item">📚 First Aid Resources</div>
                <div class="sidebar-item">⚙️ Settings</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Analytics Dashboard</h1>
                <div class="controls">
                    <button class="btn btn-secondary">🔽 Filter By</button>
                    <button class="btn btn-secondary">📅 Last 30 Days</button>
                    <button class="btn btn-primary">📊 Generate Report</button>
                </div>
            </div>

            <!-- Metrics Grid -->
            <div class="metrics-grid">
                <div class="metric-card">
                    <div class="metric-label">Total Incidents Reported</div>
                    <div class="metric-value" style="color: #2563eb;">—</div>
                    <div class="metric-change">Compared to last month</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Incidents Resolved</div>
                    <div class="metric-value" style="color: #22c55e;">—</div>
                    <div class="metric-change">Compared to last month</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Average Resolution Time</div>
                    <div class="metric-value" style="color: #ef4444;">—</div>
                    <div class="metric-change">Compared to last month</div>
                </div>
            </div>

            <!-- Core Trends Section -->
            <h2 class="section-title">Core Trends</h2>
            <div class="charts-grid">
                <div class="chart-card">
                    <h3 style="font-size: 14px; font-weight: 600; margin-bottom: 16px; color: #333;">Incident Trends Over Time</h3>
                    <div class="chart-placeholder">[Line Chart Placeholder]</div>
                </div>
                <div class="chart-card">
                    <h3 style="font-size: 14px; font-weight: 600; margin-bottom: 16px; color: #333;">Incidents by Barangay</h3>
                    <div class="chart-placeholder">[Bar Chart Placeholder]</div>
                </div>
            </div>

            <!-- Incident Breakdown Section -->
            <h2 class="section-title">Incident Breakdown</h2>
            <div class="breakdown-section">
                <div class="chart-card">
                    <h3 style="font-size: 14px; font-weight: 600; margin-bottom: 16px; color: #333;">Incidents by Type</h3>
                    <div class="chart-small">[Donut Chart Placeholder]</div>
                </div>
                <div class="table-card">
                    <h3 style="font-size: 14px; font-weight: 600; margin-bottom: 16px; color: #333;">Top 5 Incident Types</h3>
                    <div class="placeholder-row"></div>
                </div>
            </div>

            <!-- Operational Focus Section -->
            <h2 class="section-title">Operational Focus</h2>
            <div class="breakdown-section">
                <div class="table-card">
                    <h3 style="font-size: 14px; font-weight: 600; margin-bottom: 16px; color: #333;">Identified Danger Zones</h3>
                    <div class="placeholder-row"></div>
                </div>
                <div class="table-card">
                    <h3 style="font-size: 14px; font-weight: 600; margin-bottom: 16px; color: #333;">Recent Incident Alerts</h3>
                    <div class="placeholder-row"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-links">
            <a href="#">Logout</a>
            <a href="#">Quick Links</a>
            <a href="#">About</a>
            <a href="#">Help</a>
        </div>
        <div>© 2025 Analytics Platform. All Rights Reserved.</div>
        <div style="display: flex; gap: 16px;">
            <span>📞</span>
            <span>🔒</span>
            <span>📊</span>
            <span>📱</span>
        </div>
    </div>
</body>
</html>