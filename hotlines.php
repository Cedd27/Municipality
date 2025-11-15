<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Hotlines</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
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

        .container {
            display: flex;
            min-height: calc(100vh - 60px);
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
            font-size: 12px;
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

        .main-content {
            flex: 1;
            padding: 30px 40px;
            background-color: #f5f5f5;
        }

        .page-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .page-description {
            font-size: 14px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .search-section {
            margin-bottom: 30px;
        }

        .search-input {
            width: 100%;
            max-width: 500px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .section-subtitle {
            font-size: 12px;
            color: #999;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            background-color: white;
            border-collapse: collapse;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        thead {
            background-color: #f9f9f9;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            padding: 15px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 15px;
            font-size: 13px;
            color: #999;
            border-bottom: 1px solid #f0f0f0;
        }

        tr:hover {
            background-color: #fafafa;
        }

        .logo-cell {
            width: 50px;
        }

        .logo-img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #e0e0e0;
        }

        .placeholder {
            background-color: #e8e8e8;
            height: 16px;
            border-radius: 3px;
            display: inline-block;
        }

        .placeholder-text {
            width: 60%;
        }

        .placeholder-short {
            width: 40%;
        }

        .view-details {
            color: #2d7a3a;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .view-details:hover {
            text-decoration: underline;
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
                <a class="active" href="hotlines.php">Hotlines</a>
                <a href="heatmap.php">Heatmap</a>
                <a href="announcement.php">Announcements</a>
                <a href="firstaid.php">Resources</a>
            </div>
        </div>
        <div style="display: flex; gap: 15px; align-items: center;">
            <input type="text" class="search-box" placeholder="Search analytics reports...">
            <div class="search-icon"></div>
        </div>
    </div>

    <div class="container">
        <div class="sidebar">
            <div class="sidebar-section">
                <div class="sidebar-title">Official Tools</div>
                <div class="sidebar-item">📊 Analytics Dashboard</div>
                <div class="sidebar-item">📋 Submit Report</div>
                <div class="sidebar-item active">☎️ Hotlines</div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Explore</div>
                <div class="sidebar-item">🗺️ Heatmap</div>
                <div class="sidebar-item">📢 Announcements</div>
                <div class="sidebar-item">🩹 First Aid Resources</div>
                <div class="sidebar-item">⚙️ Settings</div>
            </div>

            <button class="logout-btn">👤 Logout</button>
        </div>

        <div class="main-content">
            <h1 class="page-title">Emergency Hotlines</h1>
            <p class="page-description">A quick and comprehensive reference for essential emergency contact numbers. Find immediate help from various agencies.</p>

            <div class="search-section">
                <input type="text" class="search-input" placeholder="🔍 Search agencies or numbers...">
            </div>

            <h2 class="section-title">Emergency Contact List</h2>
            <p class="section-subtitle">Quick access to essential services</p>

            <table>
                <thead>
                    <tr>
                        <th class="logo-cell">Logo</th>
                        <th>Agency</th>
                        <th>Description</th>
                        <th>Phone Number</th>
                        <th>Landline Number</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><div class="logo-img"></div></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><a class="view-details" href="#">View Details</a></td>
                    </tr>
                    <tr>
                        <td><div class="logo-img"></div></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><a class="view-details" href="#">View Details</a></td>
                    </tr>
                    <tr>
                        <td><div class="logo-img"></div></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><a class="view-details" href="#">View Details</a></td>
                    </tr>
                    <tr>
                        <td><div class="logo-img"></div></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><a class="view-details" href="#">View Details</a></td>
                    </tr>
                    <tr>
                        <td><div class="logo-img"></div></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><a class="view-details" href="#">View Details</a></td>
                    </tr>
                    <tr>
                        <td><div class="logo-img"></div></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><a class="view-details" href="#">View Details</a></td>
                    </tr>
                    <tr>
                        <td><div class="logo-img"></div></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><a class="view-details" href="#">View Details</a></td>
                    </tr>
                    <tr>
                        <td><div class="logo-img"></div></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><a class="view-details" href="#">View Details</a></td>
                    </tr>
                    <tr>
                        <td><div class="logo-img"></div></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-text"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><span class="placeholder placeholder-short"></span></td>
                        <td><a class="view-details" href="#">View Details</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>