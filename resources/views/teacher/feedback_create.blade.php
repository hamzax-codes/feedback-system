<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Feedback - Teacher</title>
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
        
        .btn-primary { padding: 0.75rem 1.5rem; background: #059669; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.95rem; text-decoration: none; display: inline-flex; align-items: center; box-shadow: 0 4px 6px -1px rgba(5, 150, 105, 0.2); transition: background 0.2s, transform 0.2s; }
        .btn-primary:hover { background: #047857; transform: translateY(-1px); }
        
        .btn-danger { padding: 0.75rem 1.5rem; background: #ef4444; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.95rem; text-decoration: none; display: inline-flex; align-items: center; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2); transition: background 0.2s, transform 0.2s; }
        .btn-danger:hover { background: #dc2626; transform: translateY(-1px); }

        /* Table Section */
        .section { background: white; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .section-header { padding: 1.5rem 1.75rem; border-bottom: 1px solid #f1f5f9; display: block; }
        .section-header h2 { font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem; }
        
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 1rem 1.75rem; background: #f8fafc; color: #64748b; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #f1f5f9; }
        td { padding: 1.125rem 1.75rem; color: #475569; font-size: 0.9rem; border-bottom: 1px solid #f1f5f9; }
        
        .filters-bar { background: white; padding: 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 1.5rem; display: flex; gap: 1rem; align-items: flex-end; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .filter-group { flex: 1; }
        .filter-group label { display: block; font-size: 0.75rem; font-weight: 700; color: #64748b; margin-bottom: 0.5rem; text-transform: uppercase; }
        .filter-group select { width: 100%; padding: 0.6rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9rem; color: #1e293b; }

        .live-indicator { width: 10px; height: 10px; background: #22c55e; border-radius: 50%; box-shadow: 0 0 8px #22c55e; animation: pulse 2s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.4; } 100% { opacity: 1; } }
        
        .badge { padding: 0.25rem 0.6rem; border-radius: 6px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .badge-live { background: #dcfce7; color: #15803d; }
        .badge-draft { background: #fef3c7; color: #92400e; }
        .badge-closed { background: #f1f5f9; color: #475569; }
        
        /* Modal Window */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; overflow-y: auto; }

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
            
            .filters-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .section {
                overflow-x: auto;
            }
            
            table {
                min-width: 600px;
            }
        }
        .modal-container { background: white; width: 95%; max-width: 650px; margin: 2rem auto; border-radius: 20px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); overflow: hidden; animation: slideUp 0.3s ease-out; }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        .modal-header { padding: 1.5rem 2rem; background: #f8fafc; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
        .modal-header h2 { font-size: 1.25rem; color: #1e293b; font-weight: 700; }
        .close-modal { cursor: pointer; font-size: 1.5rem; color: #94a3b8; }

        .modal-body { padding: 2rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.6rem; font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; }
        .form-group select, .form-group input { width: 100%; padding: 0.8rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; transition: all 0.2s; }
        .form-group select:focus, .form-group input:focus { border-color: #059669; outline: none; box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.1); }

        .question-selector { background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; padding: 1.25rem; max-height: 200px; overflow-y: auto; }
        .q-item { display: flex; align-items: center; gap: 10px; margin-bottom: 0.8rem; font-size: 0.9rem; color: #475569; }
        .q-item input[type="checkbox"] { width: 18px; height: 18px; accent-color: #059669; }

        .custom-questions { margin-top: 2rem; border-top: 1px solid #f1f5f9; padding-top: 1.5rem; }
        .custom-q-row { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1rem; margin-bottom: 1rem; }
        
        .modal-footer { padding: 1.5rem 2rem; background: #f8fafc; border-top: 1px solid #f1f5f9; display: flex; gap: 1rem; justify-content: flex-end; }
        .btn-launch { background: #059669; color: white; padding: 0.8rem 2rem; border-radius: 10px; border: none; font-weight: 700; cursor: pointer; transition: all 0.2s; }
        .btn-save { background: #f1f5f9; color: #475569; padding: 0.8rem 2rem; border-radius: 10px; border: none; font-weight: 700; cursor: pointer; }
        .btn-launch:hover { background: #047857; transform: translateY(-1px); }

        .radio-range-hint { font-size: 0.75rem; color: #94a3b8; font-weight: 500; margin-top: 0.4rem; }
    </style>
</head>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>Teacher Portal</h2>
            <p>Feedback System</p>
        </div>
        <nav>
            <a href="{{ route('teacher.dashboard') }}" class="nav-item">Dashboard</a>
            <a href="{{ route('teacher.feedback.create') }}" class="nav-item active">New Feedback</a>
            <a href="{{ route('logout') }}" class="nav-item logout-btn">Logout</a>
        </nav>
    </div>

    <div class="content">
        <button class="hamburger" id="hamburgerBtn">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="page-header">
            <h1>Feedback Management</h1>
            <div style="display: flex; gap: 1rem;">
                <button class="btn-danger" onclick="openBugModal()">Report Issue</button>
                <button class="btn-primary" onclick="openCreateModal()">+ Create Feedback</button>
            </div>
        </div>

        <div class="filters-bar">
            <div class="filter-group">
                <label>Filter by Subject</label>
                <select id="filter-subject" onchange="filterTable()">
                    <option value="">All Subjects</option>
                    @foreach($feedbacks->unique('course_id') as $feedback)
                        <option value="{{ $feedback->course->course_name }}">{{ $feedback->course->course_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>Filter by Semester</label>
                <select id="filter-semester" onchange="filterTable()">
                    <option value="">All Semesters</option>
                    @foreach($feedbacks->pluck('semester')->unique()->sort() as $sem)
                        @if($sem)
                            <option value="S{{ $sem }}">Semester {{ $sem }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>Filter by Section</label>
                <select id="filter-section" onchange="filterTable()">
                    <option value="">All Sections</option>
                    @foreach($feedbacks->pluck('section')->unique()->sort() as $sec)
                        @if($sec)
                            <option value="Sec {{ $sec }}">Section {{ $sec }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <button class="btn-primary" style="background: #f1f5f9; color: #475569; padding: 0.6rem 1rem;" onclick="resetFilters()">Reset</button>
        </div>

        <div class="section">
            <div class="section-header">
                <h2>All Sessions</h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-top: 0.25rem;">View and manage all your feedback sessions</p>
            </div>
            <table id="feedback-table">
                <thead>
                    <tr>
                        <th style="width: 12%;">Code</th>
                        <th style="width: 23%;">Course</th>
                        <th style="width: 12%; text-align: center;">Semester</th>
                        <th style="width: 10%; text-align: center;">Section</th>
                        <th style="width: 18%;">Status</th>
                        <th style="width: 25%; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($feedbacks as $feedback)
                    <tr class="feedback-row" data-subject="{{ $feedback->course->course_name }}" data-semester="S{{ $feedback->semester }}" data-section="Sec {{ $feedback->section }}">
                        <td><code>{{ $feedback->feedback_code }}</code></td>
                        <td><strong>{{ $feedback->course->course_name }}</strong></td>
                        <td style="text-align: center;">S{{ $feedback->semester }}</td>
                        <td style="text-align: center;">{{ $feedback->section }}</td>
                        <td>
                            @if($feedback->status == 'live')
                                @if($feedback->end_time && \Carbon\Carbon::now()->isAfter($feedback->end_time))
                                    <span class="badge">Expired</span>
                                    <div style="font-size: 0.75rem; color: #f87171; margin-top: 5px; font-weight: 500;">
                                        Session ended
                                    </div>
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
                                <span class="badge">Closed</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                @if($feedback->status == 'draft')
                                    <form action="{{ route('teacher.feedback.launch', $feedback->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Launch</button>
                                    </form>
                                    <button type="button" class="btn-primary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; background: #f1f5f9; color: #475569; text-decoration: none;" title="Edit Draft" onclick="editFeedback({{ $feedback->id }})">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                @elseif($feedback->status == 'live')
                                    @if(!($feedback->end_time && \Carbon\Carbon::now()->isAfter($feedback->end_time)))
                                        <form action="{{ route('teacher.feedback.stop', $feedback->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: #ef4444; color: white;" onclick="return confirm('End this feedback session?')">Stop</button>
                                        </form>
                                        <div class="live-indicator" title="Live Now"></div>
                                    @else
                                        <a href="{{ route('teacher.feedback.show', $feedback->id) }}" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: #f1f5f9; color: #475569;">View</a>
                                    @endif
                                @else
                                    <a href="{{ route('teacher.feedback.show', $feedback->id) }}" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: #f1f5f9; color: #475569;">View</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="modal">
        <div class="modal-container">
            <div class="modal-header">
                <h2>Configure New Feedback</h2>
                <span class="close-modal" onclick="closeModal()">&times;</span>
            </div>
            <form action="{{ route('teacher.feedback.store') }}" method="POST">
                @csrf
                <input type="hidden" name="status" id="form_status" value="live">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Subject / Course</label>
                        <select name="course_id" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Semester</label>
                            <select name="semester" required>
                                @for($i=1; $i<=8; $i++)
                                    <option value="{{ $i }}">Semester {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Section</label>
                            <select name="section" required>
                                @foreach(['A','B','C','D','E'] as $sec)
                                    <option value="{{ $sec }}">Section {{ $sec }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Timer (Minutes)</label>
                            <input type="number" name="duration" min="5" value="60" required placeholder="e.g. 60">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Select Predefined Questions</label>
                        <div class="question-selector">
                            @foreach($questions as $q)
                                <label class="q-item">
                                    <input type="checkbox" name="questions[]" value="{{ $q->id }}" checked>
                                    <span>{{ $q->question_text }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="custom-questions" id="custom-questions-area">
                        <label style="display: block; margin-bottom: 1rem; font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Custom Questions</label>
                        <div id="custom-q-list"></div>
                        <button type="button" class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.8rem; background: #f8fafc; color: #059669; border: 1px dashed #059669;" onclick="addCustomQuestion()">
                            + Add Custom Question
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-save" onclick="submitForm('draft')">Save Draft</button>
                    <button type="button" class="btn-launch" onclick="submitForm('live')">Launch Session</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const storeRoute = "{{ route('teacher.feedback.store') }}";
        const updateRouteBase = "{{ route('teacher.feedback.update', ':id') }}";
        
        let allFeedbacks = [];
        try {
            allFeedbacks = @json($feedbacks);
        } catch (e) {
            console.error("Failed to parse feedbacks JSON", e);
        }

        function openCreateModal() {
            const form = document.querySelector('#createModal form');
            if(!form) return;
            
            form.reset();
            form.action = storeRoute;
            
            const titleEl = document.getElementById('modal-title');
            if(titleEl) titleEl.innerText = 'Configure New Feedback';
            
            // Remove hidden PUT method if exists
            const existingMethod = document.querySelector('input[name="_method"]');
            if(existingMethod) existingMethod.remove();

            // Clear custom questions
            const listObj = document.getElementById('custom-q-list');
            if(listObj) listObj.innerHTML = '';
            
            qCount = 0;

            const modal = document.getElementById('createModal');
            if(modal) modal.style.display = 'block';
        }

        function closeModal() { 
            const modal = document.getElementById('createModal');
            if(modal) modal.style.display = 'none';
        }
        
        function submitForm(status) {
            const statusInput = document.getElementById('form_status');
            if(statusInput) statusInput.value = status;
            
            const form = document.querySelector('#createModal form');
            if(form) form.submit();
        }

        function editFeedback(id) {
            try {
                // Use loose equality (==) to handle string/number mismatch
                const feedback = allFeedbacks.find(f => f.id == id);
                if (!feedback) {
                    console.error("Feedback not found for ID:", id);
                    return;
                }

                openCreateModal(); // Reset form first
                
                // Set update action
                const form = document.querySelector('#createModal form');
                form.action = updateRouteBase.replace(':id', feedback.id);
                
                const titleEl = document.getElementById('modal-title');
                if(titleEl) titleEl.innerText = 'Edit Feedback Session';

                // Add PUT method
                let methodInput = document.querySelector('input[name="_method"]');
                if (!methodInput) {
                    methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'PUT';
                    form.appendChild(methodInput);
                }

                // Populate fields
                if(form.course_id) form.course_id.value = feedback.course_id;
                if(form.semester) form.semester.value = feedback.semester;
                if(form.section) form.section.value = feedback.section;

                // Populate Questions
                let qData = feedback.questions_data; 
                if (typeof qData === 'string') {
                    try { qData = JSON.parse(qData); } catch(e) {}
                }

                if (qData) {
                    // Populate Duration
                    if(form.duration) {
                        form.duration.value = qData.duration || 60;
                    }

                    // Predefined
                    const checkboxes = document.querySelectorAll('input[name="questions[]"]');
                    checkboxes.forEach(cb => {
                        if (qData.predefined_ids) {
                            // Ensure both are strings for comparison
                            const pIds = Array.isArray(qData.predefined_ids) ? qData.predefined_ids : Object.values(qData.predefined_ids);
                            cb.checked = pIds.map(String).includes(String(cb.value));
                        }
                    });

                    // Custom
                    if (qData.custom_questions) {
                        const customs = Array.isArray(qData.custom_questions) ? qData.custom_questions : Object.values(qData.custom_questions);
                        customs.forEach(q => {
                            if(q) {
                                addCustomQuestion(); // This increments qCount and adds row
                                const idx = qCount - 1;
                                const textInput = document.querySelector(`input[name="custom_questions[${idx}][text]"]`);
                                const typeSelect = document.querySelector(`select[name="custom_questions[${idx}][type]"]`);
                                if(textInput) textInput.value = q.text || '';
                                if(typeSelect) typeSelect.value = q.type || 'text';
                            }
                        });
                    }
                }
            } catch (error) {
                console.error("Error in editFeedback:", error);
                alert("An error occurred while editing. Please see console.");
            }
        }

        // Filtering Logic
        function filterTable() {
            const subjectEl = document.getElementById('filter-subject');
            const semesterEl = document.getElementById('filter-semester');
            const sectionEl = document.getElementById('filter-section');

            const subject = subjectEl ? subjectEl.value : '';
            const semester = semesterEl ? semesterEl.value : '';
            const section = sectionEl ? sectionEl.value : '';
            
            const rows = document.querySelectorAll('.feedback-row');

            rows.forEach(row => {
                const matchSubject = !subject || row.getAttribute('data-subject') === subject;
                const matchSemester = !semester || row.getAttribute('data-semester') === semester;
                const matchSection = !section || row.getAttribute('data-section') === section;

                if (matchSubject && matchSemester && matchSection) {
                    row.style.display = 'table-row';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function resetFilters() {
            const subjectEl = document.getElementById('filter-subject');
            const semesterEl = document.getElementById('filter-semester');
            const sectionEl = document.getElementById('filter-section');
            
            if(subjectEl) subjectEl.value = '';
            if(semesterEl) semesterEl.value = '';
            if(sectionEl) sectionEl.value = '';
            filterTable();
        }

        let qCount = 0;
        function addCustomQuestion() {
            const list = document.getElementById('custom-q-list');
            if(!list) return;

            const div = document.createElement('div');
            div.className = 'custom-q-row';
            div.innerHTML = `
                <div class="form-group">
                    <input type="text" name="custom_questions[${qCount}][text]" placeholder="Enter your question label..." required>
                </div>
                <div class="form-row" style="margin-bottom: 0;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Input Type</label>
                        <select name="custom_questions[${qCount}][type]">
                            <option value="text">Input Text</option>
                            <option value="radio">Radio Button Scale</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Scale Range</label>
                        <div class="radio-range-hint">Radio: Good, Neutral, Bad</div>
                    </div>
                </div>
            `;
            list.appendChild(div);
            qCount++;
        }

        window.addEventListener('load', () => {
            setTimeout(() => {
                const urlParams = new URLSearchParams(window.location.search);
                const editId = urlParams.get('edit');
                if(editId) {
                    console.log("Auto-opening edit for ID:", editId);
                    editFeedback(editId);
                    // Optional: remove query param after opening
                    // window.history.replaceState({}, document.title, window.location.pathname);
                }
            }, 300); // Small delay to ensure everything is initialized
        });
    </script>

    @include('partials.bug_modal')

    <script>
        // ... existing modal scripts ...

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
