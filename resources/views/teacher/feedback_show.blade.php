<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Details - {{ $feedback->course->course_name }}</title>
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
        .logout-btn { margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem !important; color: #fecaca !important; }
        .logout-btn:hover { background: rgba(239, 68, 68, 0.1) !important; border-left-color: #ef4444 !important; }
        
        /* Main Content */
        .content { flex: 1; padding: 2.5rem; overflow-y: auto; max-width: 1400px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; }
        .page-header h1 { font-size: 1.875rem; font-weight: 700; color: #0f172a; letter-spacing: -0.02em; }

        /* Detail Cards from dashboard styles mostly */
        .section { background: white; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 2rem; }
        .section-header { padding: 1.5rem 1.75rem; border-bottom: 1px solid #f1f5f9; display: block; }
        .section-header h2 { font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem; }

        .details-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem; padding: 2rem; }
        .detail-item label { display: block; font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 0.5rem; }
        .detail-item div { font-size: 1.1rem; font-weight: 600; color: #0f172a; }

        .btn-primary { padding: 0.75rem 1.5rem; background: #059669; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.95rem; text-decoration: none; display: inline-flex; align-items: center; box-shadow: 0 4px 6px -1px rgba(5, 150, 105, 0.2); }
        .btn-back { background: #cbd5e1; color: #334155; }
        .btn-back:hover { background: #94a3b8; color: white; }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 1rem 1.75rem; background: #f8fafc; color: #64748b; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #f1f5f9; }
        td { padding: 1.125rem 1.75rem; color: #475569; font-size: 0.9rem; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
        tr:last-child td { border-bottom: none; }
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

            .details-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                padding: 1.5rem;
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
            <a href="{{ route('teacher.dashboard') }}" class="nav-item">Dashboard</a>
            <a href="{{ route('teacher.feedback.create') }}" class="nav-item">New Feedback</a>
            <a href="{{ route('logout') }}" class="nav-item logout-btn">Logout</a>
        </nav>
    </div>

    <div class="content">
        <button class="hamburger" id="hamburgerBtn">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="page-header">
            <h1>Feedback Details</h1>
            <a href="{{ route('teacher.dashboard') }}" class="btn-primary btn-back"> <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i> Back</a>
        </div>

        <div class="section">
            <div class="section-header">
                <h2>Session Info</h2>
            </div>
            <div class="details-grid">
                <div class="detail-item">
                    <label>Course</label>
                    <div>{{ $feedback->course->course_name }}</div>
                </div>
                <div class="detail-item">
                    <label>Code</label>
                    <div style="font-family: monospace; letter-spacing: 1px;">{{ $feedback->feedback_code }}</div>
                </div>
                <div class="detail-item">
                    <label>Participants</label>
                    <div>{{ $feedback->responses->count() }} Students</div>
                </div>
                <div class="detail-item">
                    <label>Status</label>
                    <div style="text-transform: capitalize; color: {{ $feedback->status == 'live' ? '#16a34a' : '#64748b' }}">{{ $feedback->status }}</div>
                </div>
            </div>
            
            <div style="padding: 0 2rem 2rem 2rem; border-top: 1px solid #f1f5f9; margin-top: 0;">
                <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 0.5rem; margin-top: 1.5rem;">Overall Analytics</label>
                @php 
                    $analytics = $feedback->analytics;
                    $pos = $analytics['positive']; 
                @endphp
                <div style="display: flex; gap: 2rem; align-items: center;">
                    <div style="flex: 1; height: 10px; background: #e2e8f0; border-radius: 99px; overflow: hidden;">
                        <div style="width: {{ $pos }}%; height: 100%; background: #22c55e;"></div>
                    </div>
                    <div style="font-weight: 700; color: #166534; width: 60px;">{{ $pos }}% <span style="font-weight: normal; font-size: 0.8rem; color: #64748b;">Positive</span></div>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="section-header">
                <h2>Student Responses</h2>
            </div>
            
            @if($feedback->responses->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th width="10%">ID</th>
                        <th width="70%">Comments / Answers</th>
                        <th width="20%">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($feedback->responses as $response)
                    <tr>
                        <td>#{{ $loop->iteration }}</td>
                        <td>
                            @if(is_array($response->answers))
                                @foreach($response->answers as $q => $a)
                                    <div style="margin-bottom: 12px;">
                                        <div style="font-size: 0.75rem; color: #64748b; font-weight: 600; margin-bottom: 2px;">{{ $q }}</div>
                                        <div style="color: #0f172a;">{{ is_array($a) ? implode(', ', $a) : $a }}</div>
                                    </div>
                                @endforeach
                            @elseif(is_string($response->answers))
                                {{-- Handle case where it might be stored as string --}}
                                <div>{{ $response->answers }}</div>
                            @else
                                <span style="color: #94a3b8; font-style: italic;">No detailed answers</span>
                            @endif
                        </td>
                        <td style="font-size: 0.85rem; color: #64748b;">
                            {{ $response->created_at->format('M d, Y h:i A') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <div style="padding: 4rem; text-align: center; color: #94a3b8;">
                    <i class="fa-regular fa-comment-dots" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                    No responses received yet.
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
