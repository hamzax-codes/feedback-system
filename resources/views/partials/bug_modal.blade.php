<div id="bugModal" class="modal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.5);">
    <div style="background:white; margin:10% auto; padding:2rem; border-radius:12px; width:90%; max-width:500px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
            <h3 style="margin:0; font-size:1.25rem; color:#1e293b;">Report Issue / Suggestion</h3>
            <span onclick="closeBugModal()" style="font-size:1.5rem; cursor:pointer; color:#64748b;">&times;</span>
        </div>
        <form action="{{ route('bug.report') }}" method="POST">
            @csrf
            <input type="hidden" name="role" value="{{ session('role') ?? 'Student' }}">
            <input type="hidden" name="module_name" value="{{ Request::path() }}">
            <input type="hidden" name="feedback_code" value="{{ $feedback_code ?? '' }}">
            
            <div style="margin-bottom:1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; color:#475569;">Description</label>
                <p style="font-size:0.85rem; color:#64748b; margin-bottom:0.5rem; margin-top:-0.25rem;">Describe the bug you encountered or share any improvement suggestions.</p>
                <textarea name="description" required style="width:100%; height:120px; border:1px solid #cbd5e1; border-radius:8px; padding:10px; font-family:inherit; resize:vertical;"></textarea>
            </div>
            
            <div style="display:flex; gap:1rem; justify-content:flex-end;">
                <button type="button" onclick="closeBugModal()" style="background:#f1f5f9; border:none; color:#475569; padding:0.75rem 1.5rem; border-radius:8px; cursor:pointer; font-weight:600;">Cancel</button>
                <button type="submit" style="background:#ef4444; color:white; border:none; padding:0.75rem 1.5rem; border-radius:8px; cursor:pointer; font-weight:600; box-shadow:0 4px 6px -1px rgba(239, 68, 68, 0.2);">Submit Report</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openBugModal() { document.getElementById('bugModal').style.display = 'block'; }
    function closeBugModal() { document.getElementById('bugModal').style.display = 'none'; }
    
    // Close on click outside
    window.onclick = function(event) {
        const modal = document.getElementById('bugModal');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>

@if(session('bug_success'))
    <script>alert("{{ session('bug_success') }}");</script>
@endif
