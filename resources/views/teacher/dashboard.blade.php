<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Feedback System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #eaeff5; min-height: 100vh; display: flex; }
        
        /* Sidebar Styles */
        .sidebar { width: 260px; background: #064e3b; color: white; height: 100vh; position: sticky; top: 0; box-shadow: 2px 0 8px rgba(0,0,0,0.1); }
        .sidebar-header { padding: 2.5rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { font-size: 1.25rem; font-weight: 600; color: #f8fafc; letter-spacing: -0.5px; }
        .sidebar-header p { font-size: 0.75rem; color: #a7f3d0; margin-top: 0.25rem; }
        .sidebar nav { padding: 1.5rem 0; }
        .nav-item { padding: 0.85rem 1.5rem; display: flex; align-items: center; color: #d1fae5; text-decoration: none; transition: all 0.2s ease; border-left: 4px solid transparent; font-weight: 500; font-size: 0.95rem; }
        .nav-item i { width: 20px; margin-right: 12px; font-size: 1.1rem; opacity: 0.8; }
        .nav-item:hover { background: #065f46; color: white; border-left-color: #34d399; }
        .nav-item.active { background: #065f46; color: white; border-left-color: #34d399; }
        .logout-btn { margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem !important; color: #fecaca !important; }
        .logout-btn:hover { background: rgba(239, 68, 68, 0.1) !important; border-left-color: #ef4444 !important; }

        /* Main Content */
        .content { flex: 1; padding: 2.5rem; overflow-y: auto; max-width: 1400px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; }
        .page-header h1 { font-size: 1.875rem; font-weight: 700; color: #0f172a; letter-spacing: -0.02em; }
        
        /* Stats Cards - Admin Style */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2.5rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.08); transition: box-shadow 0.2s ease; display: block; }
        .stat-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        
        .stat-card h3 { color: #64748b; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 0.75rem; }
        .stat-card .stat-value { font-size: 2rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem; }
        .stat-card .stat-label { font-size: 0.85rem; font-weight: 500; color: #10b981; }

        /* Table Styles */
        .section { background: white; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .section-header { padding: 1.5rem 1.75rem; border-bottom: 1px solid #f1f5f9; display: block; }
        .section-header h2 { font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem; }
        .section-header p { font-size: 0.85rem; color: #64748b; margin-top: 0; }
        
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 1rem 1.75rem; background: #f8fafc; color: #64748b; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #f1f5f9; }
        td { padding: 1.125rem 1.75rem; color: #475569; font-size: 0.9rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f8fafc; }

        .btn-action { padding: 0.5rem 1rem; border-radius: 8px; font-weight: 600; font-size: 0.825rem; cursor: pointer; border: none; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center; }
        .btn-view { background: #f1f5f9; color: #475569; }
        .btn-view:hover { background: #e2e8f0; color: #1e293b; }
        .btn-edit { background: #dcfce7; color: #166534; }
        .btn-edit:hover { background: #bbf7d0; }

        .status-badge { display: inline-flex; align-items: center; gap: 8px; font-weight: 600; font-size: 0.85rem; }
        .live-indicator { width: 10px; height: 10px; background: #22c55e; border-radius: 50%; box-shadow: 0 0 8px #22c55e; animation: pulse 2s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.4; } 100% { opacity: 1; } }

        .btn-danger { padding: 0.75rem 1.5rem; background: #ef4444; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.95rem; text-decoration: none; display: inline-flex; align-items: center; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2); transition: background 0.2s, transform 0.2s; }
        .btn-danger:hover { background: #dc2626; transform: translateY(-1px); }
        
        .badge { padding: 0.25rem 0.6rem; border-radius: 6px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .badge-draft { background: #fef3c7; color: #92400e; }
        .badge-closed { background: #f1f5f9; color: #475569; }
        .badge-live { background: #dcfce7; color: #15803d; }

        .empty-state { text-align: center; padding: 4rem 2rem; color: #94a3b8; }
        .btn-primary { padding: 0.75rem 1.5rem; background: #059669; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.95rem; text-decoration: none; display: inline-flex; align-items: center; box-shadow: 0 4px 6px -1px rgba(5, 150, 105, 0.2); }

        @media (max-width: 1024px) { 
            .stats-grid { grid-template-columns: 1fr; } 
        }

        /* Hamburger Menu */
        .hamburger {
            display: none;
            position: fixed;
            top: 1.5rem;
            left: 1rem;
            z-index: 1001;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            color: #064e3b;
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
                padding-top: 5rem;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
            
            .section {
                overflow-x: auto;
            }
            
            table {
                min-width: 600px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>Teacher Portal</h2>
            <p>Feedback System</p>
        </div>
        <nav>
            <a href="{{ route('teacher.dashboard') }}" class="nav-item active">Dashboard</a>
            <a href="{{ route('teacher.feedback.create') }}" class="nav-item">New Feedback</a>
            <a href="{{ route('logout') }}" class="nav-item logout-btn">Logout</a>
        </nav>
    </div>

    <div class="content">
        <button class="hamburger" id="hamburgerBtn">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="page-header">
            <h1>Teacher Dashboard</h1>
            <div style="display: flex; gap: 1rem;">
                <button class="btn-danger" onclick="openBugModal()">Report Issue</button>
                <a href="{{ route('teacher.feedback.create') }}" class="btn-primary">Create New Feedback</a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Subjects</h3>
                <div class="stat-value">{{ $totalSubjects }}</div>
                <div class="stat-label">Assigned Courses</div>
            </div>
            <div class="stat-card">
                <h3>Total Sections</h3>
                <div class="stat-value">{{ $totalSections }}</div>
                <div class="stat-label">Active Classes</div>
            </div>
            <div class="stat-card">
                <h3>Total Feedbacks</h3>
                <div class="stat-value">{{ $totalFeedbacks }}</div>
                <div class="stat-label">Sessions Created</div>
            </div>
        </div>

        <div class="section">
            <div class="section-header">
                <h2>All Feedback Sessions</h2>
                <p>Monitor your active and past feedback sessions</p>
            </div>
            @if(count($feedbacks) > 0)
                <table>
                    <thead>
                        <tr>
                            <th style="width: 15%;">Feedback Code</th>
                            <th style="width: 30%;">Subject Name</th>
                            <th style="width: 15%;">Semester</th>
                            <th style="width: 20%;">Status</th>
                            <th style="width: 20%; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feedbacks as $feedback)
                        <tr>
                            <td><code>{{ $feedback->feedback_code }}</code></td>
                            <td>
                                <strong>{{ $feedback->course->course_name }}</strong><br>
                                <small style="color: #94a3b8;">{{ $feedback->course->subject_code }} • Section {{ $feedback->section ?? 'N/A' }}</small>
                            </td>
                            <td>Semester {{ $feedback->semester ?? 'N/A' }}</td>
                            <td>
                                @if($feedback->status == 'live')
                                    @if($feedback->end_time && \Carbon\Carbon::now()->isAfter($feedback->end_time))
                                        <span class="badge">Expired</span>
                                        <div style="font-size: 0.75rem; color: #f87171; margin-top: 5px; font-weight: 500;">Session ended</div>
                                    @else
                                        <span class="badge badge-live">Live</span>
                                        @if($feedback->end_time)
                                            <div style="font-size: 0.75rem; color: #64748b; margin-top: 5px; font-weight: 500;">
                                                <i class="fa-regular fa-clock" style="margin-right: 4px;"></i>
                                                {{ (int) ceil(\Carbon\Carbon::now()->diffInSeconds($feedback->end_time) / 60) }} min left
                                            </div>
                                        @endif
                                    @endif
                                @elseif($feedback->status == 'draft')
                                    <span class="badge badge-draft">Draft</span>
                                @else
                                    <span class="badge badge-closed">Completed</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                    @if($feedback->status == 'draft')
                                        <form action="{{ route('teacher.feedback.launch', $feedback->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn-action btn-edit" style="background: #059669; color: white;">Launch</button>
                                        </form>
                                        <a href="{{ route('teacher.feedback.create', ['edit' => $feedback->id]) }}" class="btn-action" style="background: #f1f5f9; color: #475569; padding: 0.5rem;" title="Edit Draft">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    @elseif($feedback->status == 'live')
                                        @if(!($feedback->end_time && \Carbon\Carbon::now()->isAfter($feedback->end_time)))
                                            <form action="{{ route('teacher.feedback.stop', $feedback->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn-action" style="background: #ef4444; color: white;" onclick="return confirm('End this feedback session?')">Stop</button>
                                            </form>
                                            <div class="live-indicator" title="Live Now"></div>
                                        @else
                                            <a href="{{ route('teacher.feedback.show', $feedback->id) }}" class="btn-action btn-view" style="background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe;">View</a>
                                        @endif
                                    @else
                                        <a href="{{ route('teacher.feedback.show', $feedback->id) }}" class="btn-action btn-view" style="background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe;">View</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <h2>No sessions yet</h2>
                    <p>Start your first feedback session by clicking the button above.</p>
                </div>
            @endif
        </div>
    </div>

    @include('partials.bug_modal')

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
