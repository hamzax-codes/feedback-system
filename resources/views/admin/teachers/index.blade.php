<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teachers Management - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; min-height: 100vh; display: flex; }
        .sidebar { width: 260px; background: #1e293b; color: white; height: 100vh; position: sticky; top: 0; box-shadow: 2px 0 8px rgba(0,0,0,0.1); }
        .sidebar-header { padding: 2rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { font-size: 1.25rem; font-weight: 600; color: #f8fafc; letter-spacing: -0.5px; }
        .sidebar-header p { font-size: 0.75rem; color: #94a3b8; margin-top: 0.25rem; }
        .sidebar nav { padding: 1.5rem 0; }
        .nav-item { padding: 0.75rem 1.5rem; display: block; color: #cbd5e1; text-decoration: none; transition: all 0.2s ease; border-left: 3px solid transparent; font-weight: 500; font-size: 0.9rem; }
        .nav-item:hover { background: #334155; color: #f8fafc; border-left-color: #3b82f6; }
        .nav-item.active { background: #334155; color: #3b82f6; border-left-color: #3b82f6; }
        .logout-btn { margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem !important; color: #f87171 !important; }
        .logout-btn:hover { background: rgba(248, 113, 113, 0.1) !important; border-left-color: #ef4444 !important; }
        .content { flex: 1; padding: 2rem; overflow-y: auto; max-width: 1400px; }
        .page-header { margin-bottom: 2rem; }
        .page-header h1 { font-size: 1.875rem; font-weight: 600; color: #0f172a; margin-bottom: 0.5rem; }
        .page-header p { color: #64748b; font-size: 0.95rem; }
        .section { background: white; padding: 0; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; margin-bottom: 2rem; }
        .section-header { padding: 1.5rem; border-bottom: 1px solid #e2e8f0; }
        .section-header h2 { font-size: 1.25rem; font-weight: 600; color: #0f172a; }
        .form-card { padding: 1.5rem; border-bottom: 1px solid #e2e8f0; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.3px; }
        .form-group input, .form-group select { padding: 0.625rem 0.875rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; color: #0f172a; transition: all 0.2s; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        .btn { padding: 0.625rem 1.25rem; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 0.9rem; transition: all 0.2s; }
        .btn:hover { background: #2563eb; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { padding: 1.25rem 1.5rem; text-align: left; border-bottom: 1px solid #f1f5f9; }
        th { font-weight: 700; color: #1e293b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; background: #f8fafc; }
        td { color: #475569; font-size: 0.9rem; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f8fafc; }
        .btn-action { padding: 0.5rem 0.75rem; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; border: none; cursor: pointer; transition: all 0.2s; text-decoration: none; font-size: 0.85rem; font-weight: 600; }
        .btn-edit { background: #dcfce7; color: #15803d; margin-right: 0.5rem; }
        .btn-edit:hover { background: #bbf7d0; color: #166534; transform: translateY(-2px); }
        .btn-delete { background: #fee2e2; color: #b91c1c; }
        .btn-delete:hover { background: #fecaca; color: #991b1b; transform: translateY(-2px); }
        .empty-state { text-align: center; padding: 3rem; color: #94a3b8; }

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
            color: #1e293b;
            font-size: 1.25rem;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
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

            .form-row {
                grid-template-columns: 1fr;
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
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 10% auto; padding: 2rem; border-radius: 8px; width: 500px; max-width: 90%; position: relative; }
        .close-modal { position: absolute; right: 1.5rem; top: 1rem; font-size: 1.5rem; cursor: pointer; color: #64748b; }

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
            <a href="{{ route('admin.dashboard') }}" class="nav-item">Dashboard</a>
            <a href="{{ route('admin.teachers.index') }}" class="nav-item active">Teachers</a>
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
            <h1>Teachers Management</h1>
            <p>Add and manage teacher accounts</p>
        </div>

        <div class="section">
            <div class="section-header">
                <h2>Add New Teacher</h2>
            </div>
            <div class="form-card">
                <form action="{{ route('admin.teachers.store') }}" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label>Teacher ID (4 digits)</label>
                            <input type="number" name="id" required placeholder="1234" min="1000" max="9999">
                        </div>
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" required placeholder="John Doe">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" required placeholder="teacher@example.com">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" required placeholder="********">
                        </div>
                    </div>
                    <button type="submit" class="btn">Add Teacher</button>
                </form>
            </div>
        </div>

        <div class="section">
            <div class="section-header">
                <h2>All Teachers</h2>
            </div>
            @if($teachers->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th style="width: 10%;">ID</th>
                            <th style="width: 15%;">Name</th>
                            <th style="width: 20%;">Email</th>
                            <th style="width: 10%;">Registered</th>
                            <th style="width: 10%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $teacher)
                        <tr>
                            <td><strong>{{ $teacher->id }}</strong></td>
                            <td>{{ $teacher->name }}</td>
                            <td>{{ $teacher->email }}</td>
                            <td>{{ \Carbon\Carbon::parse($teacher->created_at)->format('M d, Y') }}</td>
                            <td>
                                <div style="display: flex; gap: 0.5rem; align-items: center;">
                                    <button class="btn-action btn-edit" onclick="openEditModal('{{ $teacher->id }}', '{{ $teacher->name }}', '{{ $teacher->email }}')"><i class="fa-solid fa-pen"></i></button>
                                    <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this teacher?')" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <p><strong>No teachers added yet</strong></p>
                    <p>Add your first teacher using the form above</p>
                </div>
            @endif
        </div>
    </div>
    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeEditModal()">&times;</span>
            <h2 style="margin-bottom: 1.5rem; color: #1e293b;">Update Teacher</h2>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label>Full Name</label>
                    <input type="text" name="name" id="edit_name" required style="width: 100%; padding: 0.625rem; border: 1px solid #cbd5e1; border-radius: 6px;">
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label>Email Address</label>
                    <input type="email" name="email" id="edit_email" required style="width: 100%; padding: 0.625rem; border: 1px solid #cbd5e1; border-radius: 6px;">
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label>New Password (leave blank to keep current)</label>
                    <input type="password" name="password" style="width: 100%; padding: 0.625rem; border: 1px solid #cbd5e1; border-radius: 6px;">
                </div>
                <button type="submit" class="btn" style="width: 100%;">Save Changes</button>
            </form>
        </div>
    </div>

    <script>
        // Modal Logic
        function openEditModal(id, name, email) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');
            form.action = "{{ route('admin.teachers.index') }}/" + id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            modal.style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        // Sidebar Logic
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
