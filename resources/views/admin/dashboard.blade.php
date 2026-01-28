<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Feedback System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 260px;
            background: #1e293b;
            color: white;
            height: 100vh;
            position: sticky;
            top: 0;
            box-shadow: 2px 0 8px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #f8fafc;
            letter-spacing: -0.5px;
        }

        .sidebar-header p {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 0.25rem;
        }

        .sidebar nav {
            padding: 1.5rem 0;
        }

        .nav-item {
            padding: 0.75rem 1.5rem;
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .nav-item:hover {
            background: #334155;
            color: #f8fafc;
            border-left-color: #3b82f6;
        }

        .nav-item.active {
            background: #334155;
            color: #3b82f6;
            border-left-color: #3b82f6;
        }

        .logout-btn {
            margin-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 1.5rem !important;
            color: #f87171 !important;
        }

        .logout-btn:hover {
            background: rgba(248, 113, 113, 0.1) !important;
            border-left-color: #ef4444 !important;
        }

        .content {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
            max-width: 1400px;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 1.875rem;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: #64748b;
            font-size: 0.95rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
            transition: box-shadow 0.2s ease;
        }

        .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }

        .stat-card .stat-label {
            color: #10b981;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .section {
            background: white;
            padding: 0;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
        }

        .section-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .section-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #0f172a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th, td {
            padding: 1.25rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }

        th {
            font-weight: 700;
            color: #1e293b;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: #f8fafc;
        }

        td {
            color: #475569;
            font-size: 0.9rem;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.625rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-new {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-resolved {
            background: #d1fae5;
            color: #065f46;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #94a3b8;
        }

        .empty-state p {
            margin-top: 0.5rem;
            font-size: 0.9rem;
        }

        /* Hamburger Menu */
        .hamburger {
            display: none;
            position: fixed;
            top: 1.5rem;
            left: 1rem;
            z-index: 1001; /* Higher than sidebar z-index */
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            color: #1e293b;
            font-size: 1.25rem;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: all 0.2s;
        }
        
        .hamburger:hover {
            background: #f8fafc;
            transform: translateY(1px);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 40;
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 260px;
                height: 100vh;
                position: fixed;
                left: -260px;
                top: 0;
                z-index: 1005; /* Higher than hamburger (1001) */
                transition: left 0.3s ease;
                box-shadow: 4px 0 16px rgba(0,0,0,0.1);
            }

            .sidebar.active {
                left: 0;
            }

            .sidebar-overlay.active {
                display: block;
            }

            .hamburger {
                display: flex;
            }

            .content {
                padding: 1rem;
                padding-top: 5rem; /* Space for hamburger */
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
            
            .section {
                 overflow-x: auto;
            }
            
            table {
                min-width: 600px; /* Ensure table scrolls */
            }
        }
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>Admin Panel</h2>
            <p>Feedback Management System</p>
        </div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="nav-item active">Dashboard</a>
            <a href="{{ route('admin.teachers.index') }}" class="nav-item">Teachers</a>
            <a href="{{ route('admin.courses.index') }}" class="nav-item">Courses</a>
            <a href="{{ route('admin.questions.index') }}" class="nav-item">Questions</a>
            <a href="{{ route('logout') }}" class="nav-item logout-btn">Logout</a>
        </nav>
    </div>

    <div class="content">
        <button class="hamburger" id="hamburgerBtn">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="page-header">
            <h1>Dashboard Overview</h1>
            <p>System statistics and recent activity</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Teachers</h3>
                <div class="stat-value">{{ $teacherCount }}</div>
                <div class="stat-label">Active in system</div>
            </div>
            <div class="stat-card">
                <h3>Active Feedbacks</h3>
                <div class="stat-value">{{ $activeFeedbacks }}</div>
                <div class="stat-label">Currently live</div>
            </div>
            <div class="stat-card">
                <h3>Bug Reports</h3>
                <div class="stat-value">{{ $bugReports->count() }}</div>
                <div class="stat-label">Recent submissions</div>
            </div>
        </div>

        <div class="section">
            <div class="section-header">
                <h2>Recent Bug Reports</h2>
            </div>
            @if($bugReports->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th style="width: 20%;">Module</th>
                            <th style="width: 20%;">Role</th>
                            <th style="width: 15%;">Status</th>
                            <th style="width: 30%;">Description</th>
                            <th style="width: 15%;">Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bugReports as $bug)
                        <tr>
                            <td><strong>{{ $bug->module_name }}</strong></td>
                            <td>{{ $bug->role }}</td>
                            <td>
                                <span class="badge badge-{{ strtolower($bug->status) == 'new' ? 'new' : 'resolved' }}">
                                    {{ $bug->status }}
                                </span>
                            </td>
                            <td>{{ Str::limit($bug->description, 50) }}</td>
                            <td>{{ \Carbon\Carbon::parse($bug->timestamp)->format('M d, Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <p><strong>No bug reports available</strong></p>
                    <p>Bug reports will appear here once submitted</p>
                </div>
            @endif
        </div>
    </div>
    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const hamburgerBtn = document.getElementById('hamburgerBtn');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        }

        hamburgerBtn.addEventListener('click', toggleSidebar);
        sidebarOverlay.addEventListener('click', toggleSidebar);
    </script>
</body>
</html>
