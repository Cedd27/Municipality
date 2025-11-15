<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements and Alerts</title>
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
            padding: 12px 30px;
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
            gap: 15px;
        }

        .nav-tabs a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            padding: 6px 10px;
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
            font-size: 13px;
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
            width: 180px;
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
            margin-bottom: 30px;
            color: #333;
        }

        .main-container {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 30px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }

        .announcements-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .announcement-card {
            background-color: white;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .card-image {
            width: 100%;
            height: 150px;
            background: linear-gradient(135deg, #e8e8e8 0%, #d0d0d0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
        }

        .card-image-placeholder {
            width: 80px;
            height: 80px;
            background-color: #b8b8b8;
            border-radius: 50%;
        }

        .card-content {
            padding: 20px;
        }

        .card-type {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .card-title {
            font-size: 15px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            height: 20px;
            background-color: #e8e8e8;
            border-radius: 3px;
            width: 70%;
        }

        .card-description {
            font-size: 13px;
            color: #666;
            line-height: 1.5;
            margin-bottom: 15px;
            background-color: #f0f0f0;
            border-radius: 3px;
            height: 60px;
        }

        .card-date {
            font-size: 12px;
            color: #999;
            margin-bottom: 12px;
        }

        .read-more {
            color: #2d7a3a;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .read-more:hover {
            text-decoration: underline;
        }

        .sidebar-section-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .alert-category {
            display: inline-block;
            padding: 6px 12px;
            background-color: #c41e3a;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .category-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .category-tag {
            padding: 6px 12px;
            background-color: #f0f0f0;
            color: #666;
            border-radius: 3px;
            font-size: 12px;
            cursor: pointer;
        }

        .alert-item {
            background-color: white;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .alert-title {
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .alert-badge {
            background-color: #c41e3a;
            color: white;
            font-size: 10px;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: 600;
        }

        .alert-description {
            font-size: 12px;
            color: #666;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        .alert-meta {
            font-size: 11px;
            color: #999;
        }

        .alert-meta-label {
            font-weight: 600;
            color: #666;
        }

        .footer {
            background-color: #4caf50;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .dropdown-select {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 11px;
            background-color: white;
            cursor: pointer;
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
                <a href="heatmap.php">Heatmap</a>
                <a class="active" href="announcement.php">Announcements</a>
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
                <div class="sidebar-item">🗺️ Heatmap</div>
                <div class="sidebar-item active">📢 Announcements</div>
                <div class="sidebar-item">🩹 First Aid Resources</div>
                <div class="sidebar-item">⚙️ Settings</div>
            </div>

            <button class="logout-btn">👤 Logout</button>
        </div>

        <div class="content">
            <h1 class="page-title">Announcements and Alerts</h1>

            <div class="main-container">
                <div>
                    <h2 class="section-title">Recent Municipal Announcements</h2>
                    <div class="announcements-grid">
                        <div class="announcement-card">
                            <div class="card-image">
                                <div class="card-image-placeholder"></div>
                            </div>
                            <div class="card-content">
                                <div class="card-type">Community Event</div>
                                <div class="card-title"></div>
                                <div class="card-description"></div>
                                <div class="card-date"></div>
                                <a class="read-more" href="#">Read More</a>
                            </div>
                        </div>

                        <div class="announcement-card">
                            <div class="card-image">
                                <div class="card-image-placeholder"></div>
                            </div>
                            <div class="card-content">
                                <div class="card-type">Public Service</div>
                                <div class="card-title"></div>
                                <div class="card-description"></div>
                                <div class="card-date"></div>
                                <a class="read-more" href="#">Read More</a>
                            </div>
                        </div>

                        <div class="announcement-card">
                            <div class="card-image">
                                <div class="card-image-placeholder"></div>
                            </div>
                            <div class="card-content">
                                <div class="card-type">Policy Update</div>
                                <div class="card-title"></div>
                                <div class="card-description"></div>
                                <div class="card-date"></div>
                                <a class="read-more" href="#">Read More</a>
                            </div>
                        </div>

                        <div class="announcement-card">
                            <div class="card-image">
                                <div class="card-image-placeholder"></div>
                            </div>
                            <div class="card-content">
                                <div class="card-type">Maintenance</div>
                                <div class="card-title"></div>
                                <div class="card-description"></div>
                                <div class="card-date"></div>
                                <a class="read-more" href="#">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="section-title">Browse Alert Categories</h2>
                    
                    <div class="alert-category">Disaster Warnings</div>
                    
                    <div class="category-tags">
                        <div class="category-tag">Public Works</div>
                        <div class="category-tag">Road Closures</div>
                    </div>

                    <div class="category-tags">
                        <div class="category-tag">Health Advisories</div>
                    </div>

                    <div class="alert-category" style="background-color: #c41e3a;">Emergency Evacuation</div>
                    
                    <div class="category-tags">
                        <div class="category-tag">Water Interruption</div>
                    </div>

                    <h3 style="font-size: 13px; font-weight: 600; margin: 25px 0 15px 0; color: #333;">Active Safety Alerts</h3>

                    <div class="alert-item">
                        <div class="alert-title">
                            <span>Typhoon Warning -</span>
                            <div class="alert-badge">Urgent</div>
                        </div>
                        <div class="alert-description"></div>
                        <div class="alert-meta">
                            <span class="alert-meta-label">Issued:</span> <span></span>
                        </div>
                        <div class="alert-meta">
                            <span class="alert-meta-label">Source:</span> <span></span>
                        </div>
                    </div>

                    <h3 style="font-size: 13px; font-weight: 600; margin: 25px 0 15px 0; color: #333;">Scheduled Alerts</h3>

                    <div class="alert-item">
                        <div class="alert-title">
                            <span>Water Interruption -</span>
                            <select class="dropdown-select">
                                <option>Issued</option>
                            </select>
                        </div>
                        <div style="font-size: 12px; color: #666;">District 3</div>
                    </div>

                    <div class="alert-item">
                        <div class="alert-title">
                            <span>Wind Signal</span>
                            <select class="dropdown-select">
                                <option>Issued</option>
                            </select>
                        </div>
                        <div style="font-size: 12px; color: #666;">Advisory - Moderate Levels</div>
                    </div>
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