<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heatmap Visualization</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .top-bar {
            background-color: #2d7a3a;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }

        .nav-tabs {
            display: flex;
            gap: 20px;
        }

        .nav-tabs a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            padding: 8px 12px;
            border-radius: 3px;
            cursor: pointer;
        }

        .nav-tabs a.active {
            background-color: white;
            color: #2d7a3a;
            font-weight: 600;
        }

        .search-box {
            padding: 8px 15px;
            border: none;
            border-radius: 3px;
            width: 200px;
        }

        .search-icon {
            width: 25px;
            height: 25px;
            background-color: #c41e3a;
            border-radius: 50%;
            cursor: pointer;
        }

        .main-wrapper {
            display: flex;
            flex: 1;
        }

        .sidebar {
            width: 200px;
            background-color: #4caf50;
            color: white;
            padding: 20px 0;
        }

        .sidebar-section {
            margin-bottom: 25px;
        }

        .sidebar-title {
            font-size: 11px;
            font-weight: 700;
            padding: 0 20px;
            margin-bottom: 12px;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sidebar-item {
            padding: 12px 20px;
            font-size: 13px;
            cursor: pointer;
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }

        .sidebar-item:hover {
            background-color: rgba(0, 0, 0, 0.1);
        }

        .sidebar-item.active {
            background-color: rgba(255, 255, 255, 0.2);
            border-left-color: white;
        }

        .logout-btn {
            margin: 30px 20px;
            padding: 12px;
            background-color: white;
            color: #4caf50;
            border: none;
            border-radius: 3px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
        }

        .content {
            flex: 1;
            padding: 30px 40px;
            background-color: #f5f5f5;
            overflow-y: auto;
        }

        .page-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .page-description {
            font-size: 14px;
            color: #666;
            margin-bottom: 30px;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            padding: 25px;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 20px;
            height: 20px;
            background-color: #ddd;
            border-radius: 3px;
            display: inline-block;
            margin-bottom: 12px;
        }

        .stat-label {
            font-size: 12px;
            color: #666;
            font-weight: 600;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .stat-change {
            font-size: 12px;
            color: #999;
        }

        .main-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
        }

        .filter-panel {
            background-color: white;
            padding: 25px;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            height: fit-content;
        }

        .filter-section {
            margin-bottom: 25px;
        }

        .filter-label {
            font-size: 12px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 13px;
        }

        .date-range {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .legend {
            background-color: #f9f9f9;
            padding: 12px;
            border-radius: 3px;
            margin-bottom: 15px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            font-size: 12px;
            color: #666;
        }

        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .clear-filters-btn {
            width: 100%;
            padding: 10px;
            background-color: white;
            color: #333;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .search-barangay {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 13px;
            margin-top: 10px;
        }

        .map-container {
            background-color: white;
            padding: 25px;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .map-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }

        .map-placeholder {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 16px;
            border: 2px dashed #ddd;
        }

        .footer {
            background-color: #4caf50;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .footer-left {
            display: flex;
            gap: 30px;
            font-size: 13px;
        }

        .footer-link {
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .footer-right {
            display: flex;
            gap: 15px;
        }

        .footer-icon {
            width: 20px;
            height: 20px;
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
            cursor: pointer;
        }

        .copyright {
            font-size: 12px;
            color: white;
        }

        .placeholder-bar {
            background-color: #e8e8e8;
            height: 12px;
            border-radius: 2px;
            width: 70%;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <div class="top-bar-left">
            <div class="logo"></div>
            <div class="nav-tabs">
                <a href="analytics.php">Analytics</a>
                <a href="reports.php">Report</a>
                <a href="hotlines.php">Hotlines</a>
                <a class="active" href="heatmap.php">Heatmap</a>
                <a href="announcement.php">Announcements</a>
                <a href="firstaid.php">Resources</a>
            </div>
        </div>
        <div style="display: flex; gap: 15px; align-items: center;">
            <input type="text" class="search-box" placeholder="Search analytics reports...">
            <div class="search-icon"></div>
        </div>
    </div>

    <div class="main-wrapper">
        <div class="sidebar">
            <div class="sidebar-section">
                <div class="sidebar-title">Official Tools</div>
                <div class="sidebar-item">📊 Analytics Dashboard</div>
                <div class="sidebar-item">📋 Submit Report</div>
                <div class="sidebar-item">☎️ Hotlines</div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Explore</div>
                <div class="sidebar-item active">🗺️ Heatmap</div>
                <div class="sidebar-item">📢 Announcements</div>
                <div class="sidebar-item">🩹 First Aid Resources</div>
                <div class="sidebar-item">⚙️ Settings</div>
            </div>

            <button class="logout-btn">👤 Logout</button>
        </div>

        <div class="content">
            <h1 class="page-title">Heatmap Visualization</h1>
            <p class="page-description">Analyze incident hotspots across barangays with interactive filters.</p>

            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon"></div>
                    <div class="stat-label">Total Incidents</div>
                    <div class="stat-value" style="width: 80%; height: 40px; background-color: #e8e8e8; border-radius: 3px;"></div>
                    <div class="stat-change" style="margin-top: 12px; height: 14px; background-color: #f0f0f0; border-radius: 2px; width: 60%;"></div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon"></div>
                    <div class="stat-label">High-Risk Barangays</div>
                    <div class="stat-value" style="width: 40px; height: 40px; background-color: #e8e8e8; border-radius: 3px;"></div>
                    <div class="stat-change" style="margin-top: 12px; height: 14px; background-color: #f0f0f0; border-radius: 2px; width: 80%;"></div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon"></div>
                    <div class="stat-label">Incidents Resolved</div>
                    <div class="stat-value" style="width: 60px; height: 40px; background-color: #e8e8e8; border-radius: 3px;"></div>
                    <div class="stat-change" style="margin-top: 12px; height: 14px; background-color: #f0f0f0; border-radius: 2px; width: 70%;"></div>
                </div>
            </div>

            <div class="main-container">
                <div class="filter-panel">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; color: #333;">Filter Options</h3>

                    <div class="filter-section">
                        <div class="filter-label">Incident Type</div>
                        <select class="filter-input">
                            <option>All Incidents</option>
                        </select>
                    </div>

                    <div class="filter-section">
                        <div class="filter-label">Date Range</div>
                        <div style="font-size: 11px; color: #999; margin-bottom: 8px;">Date Range</div>
                        <div class="date-range">
                            <input type="text" class="filter-input" placeholder="Start Date">
                            <input type="text" class="filter-input" placeholder="End Date">
                        </div>
                    </div>

                    <div class="filter-section">
                        <div class="filter-label">Incident Rate Legend</div>
                        <div class="legend">
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #d32f2f;"></div>
                                <span>High Incidence (16+)</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #ffc107;"></div>
                                <span>Moderate Incidence (6-15)</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #2196f3;"></div>
                                <span>Low Incidence (0-5)</span>
                            </div>
                        </div>
                    </div>

                    <input type="text" class="search-barangay" placeholder="🔍 Search barangay...">

                    <button class="clear-filters-btn" style="margin-top: 20px;">Clear Filters</button>
                </div>

                <div class="map-container">
                    <h3 class="map-title">Incident Heatmap by Barangay</h3>
                    <div class="map-placeholder">Interactive Incident Map Placeholder</div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="footer-left">
            <a class="footer-link" href="#">Quick Links</a>
            <a class="footer-link" href="#">About</a>
            <a class="footer-link" href="#">Help</a>
        </div>
        <div class="copyright">© 2025 Synergy. All Rights Reserved.</div>
        <div class="footer-right">
            <div class="footer-icon"></div>
            <div class="footer-icon"></div>
            <div class="footer-icon"></div>
            <div class="footer-icon"></div>
        </div>
    </div>
</body>
</html>