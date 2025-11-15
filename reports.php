<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
        }

        .header {
            background-color: #2d5f2e;
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-logo {
            font-weight: bold;
            font-size: 14px;
        }

        .nav-items {
            display: flex;
            gap: 20px;
            font-size: 13px;
        }

        .search-box {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            width: 200px;
            font-size: 12px;
        }

        .container {
            display: flex;
            height: calc(100vh - 50px);
        }

        .sidebar {
            background-color: #4a9d5f;
            color: white;
            width: 180px;
            padding: 20px 10px;
            overflow-y: auto;
        }

        .sidebar-section {
            margin-bottom: 30px;
        }

        .sidebar-title {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 12px;
            padding: 0 10px;
        }

        .sidebar-item {
            padding: 10px 12px;
            margin-bottom: 5px;
            border-radius: 4px;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sidebar-item.active {
            background-color: rgba(255, 255, 255, 0.9);
            color: #2d5f2e;
            font-weight: 600;
        }

        .sidebar-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .logout {
            margin-top: auto;
            padding: 10px 12px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            font-size: 13px;
            cursor: pointer;
            text-align: center;
        }

        .main-content {
            flex: 1;
            padding: 40px;
            background-color: #f9f9f9;
            overflow-y: auto;
        }

        .page-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 30px;
            color: #333;
        }

        .form-section {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .form-description {
            font-size: 13px;
            color: #666;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #333;
        }

        .form-input, .form-textarea, .form-select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
            font-family: inherit;
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
            color: #999;
        }

        .form-select {
            background-color: white;
            cursor: pointer;
        }

        .file-upload {
            border: 2px dashed #ddd;
            border-radius: 4px;
            padding: 20px;
            text-align: center;
            background-color: #fafafa;
        }

        .file-upload-button {
            background-color: white;
            border: 1px solid #ddd;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: #333;
            display: inline-block;
        }

        .file-upload-text {
            font-size: 12px;
            color: #999;
            margin-top: 8px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .btn {
            padding: 10px 24px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-secondary {
            background-color: white;
            color: #333;
            border: 1px solid #ddd;
        }

        .btn-secondary:hover {
            background-color: #f5f5f5;
        }

        .btn-primary {
            background-color: #0066cc;
            color: white;
        }

        .btn-primary:hover {
            background-color: #0052a3;
        }

        .table-section {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .table-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .table-description {
            font-size: 13px;
            color: #666;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead {
            background-color: #f5f5f5;
            border-bottom: 1px solid #ddd;
        }

        th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            color: #666;
        }

        tr:hover {
            background-color: #fafafa;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-align: center;
            width: fit-content;
        }

        .status-in-progress {
            background-color: #6b9ed9;
            color: white;
        }

        .status-resolved {
            background-color: #66cc33;
            color: white;
        }

        .status-pending {
            background-color: #ffcc00;
            color: #333;
        }

        .status-rejected {
            background-color: #ff6666;
            color: white;
        }

        .action-icon {
            cursor: pointer;
            color: #999;
            font-size: 16px;
        }

        .total-reports {
            margin-top: 12px;
            font-size: 13px;
            color: #666;
        }

        .footer {
            background-color: #2d5f2e;
            color: white;
            padding: 15px 20px;
            font-size: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-links {
            display: flex;
            gap: 20px;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .footer-icons {
            display: flex;
            gap: 15px;
        }

        .icon {
            width: 16px;
            height: 16px;
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 2px;
            cursor: pointer;
        }
    </style>
</head>
<body>
   <div class="header">
    <div class="header-logo">🔔 Analytics</div>

    <div class="nav-items">
        <a href="analytics.php">Analytics</a>
        <a href="reports.php" style="font-weight: bold; border-bottom: 2px solid white; padding-bottom: 2px;">Report</a>
        <a href="hotlines.php">Hotlines</a>
        <a href="heatmap.php">Heatmap</a>
        <a href="announcements.php">Announcements</a>
        <a href="firstaid.php">Resources</a>
    </div>
</div>

        <input type="text" class="search-box" placeholder="Search analytics reports...">
        <div style="width: 30px; height: 30px; background-color: rgba(255, 255, 255, 0.2); border-radius: 50%; cursor: pointer;"></div>
    </div>

    <div class="container">
        <div class="sidebar">
            <div class="sidebar-section">
                <div class="sidebar-title">Official Tools</div>
                <div class="sidebar-item">📊 Analytics Dashboard</div>
                <div class="sidebar-item active">📋 Submit Report</div>
                <div class="sidebar-item">🔥 Hotlines</div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Explore</div>
                <div class="sidebar-item">📍 Heatmap</div>
                <div class="sidebar-item">📢 Announcements</div>
                <div class="sidebar-item">🆘 First Aid Resources</div>
                <div class="sidebar-item">⚙️ Settings</div>
            </div>

            <div class="logout">👤 Logout</div>
        </div>

        <div class="main-content">
            <h1 class="page-title">Submit Report</h1>

            <div class="form-section">
                <h2 class="form-title">Submit New Incident Report</h2>
                <p class="form-description">Please provide details about the incident you wish to report.</p>

                <div class="form-group">
                    <label class="form-label">Incident Type</label>
                    <select class="form-select">
                        <option>Select incident type</option>
                        <option>Road Hazard</option>
                        <option>Public Nuisance</option>
                        <option>Infrastructure Damage</option>
                        <option>Environmental Issue</option>
                        <option>Emergency</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Detailed Description</label>
                    <textarea class="form-textarea" placeholder="Describe the incident, its location, specific details, and any other relevant information."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Upload Photos/Videos (Optional)</label>
                    <div class="file-upload">
                        <button class="file-upload-button">📁 Select Files</button>
                        <div class="file-upload-text">No files chosen</div>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-secondary">Clear Form</button>
                    <button class="btn btn-primary">Submit Report</button>
                </div>
            </div>

            <div class="table-section">
                <h2 class="table-title">My Incident Report History</h2>
                <p class="table-description">View and track the status of your submitted incident reports.</p>

                <table>
                    <thead>
                        <tr>
                            <th>Incident ID</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Date Submitted</th>
                            <th>Location</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="color: #ccc; text-align: center;">
                            <td colspan="6" style="padding: 40px;">No reports submitted yet</td>
                        </tr>
                    </tbody>
                </table>

                <div class="total-reports">Total Reports: 0</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="footer-links">
            <a>Quick Links</a>
            <a>About</a>
            <a>Help</a>
        </div>
        <div>© 2025 Synergy. All Rights Reserved.</div>
        <div class="footer-icons">
            <div class="icon"></div>
            <div class="icon"></div>
            <div class="icon"></div>
            <div class="icon"></div>
        </div>
    </div>
</body>
</html>