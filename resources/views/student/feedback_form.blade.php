<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form - {{ $feedback->course->course_name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: #f8fafc; 
            color: #1e293b; 
            padding: 1.5rem 0.75rem; 
            line-height: 1.5; 
            min-height: 100vh;
        }
        
        .container { max-width: 800px; margin: 0 auto; }
        
        .header-card { 
            background: linear-gradient(135deg, #1e293b, #0f172a); 
            color: white; 
            padding: 2.5rem; 
            border-radius: 20px; 
            margin-bottom: 2rem; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        .header-card::after {
            content: ''; position: absolute; top: -50%; right: -20%; width: 300px; height: 300px;
            background: rgba(59, 130, 246, 0.1); border-radius: 50%;
        }

        .header-card h2 { font-size: 1.75rem; font-weight: 700; margin-bottom: 0.5rem; }
        .header-card p { opacity: 0.8; font-size: 1rem; display: flex; align-items: center; gap: 15px; }

        .form-card { background: white; padding: 3rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; }
        
        .question-block { margin-bottom: 3rem; }
        .question-text { font-size: 1.1rem; font-weight: 600; color: #0f172a; margin-bottom: 1.5rem; display: flex; gap: 12px; }
        .question-num { background: #eff6ff; color: #3b82f6; width: 28px; height: 28px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; flex-shrink: 0; }

        /* Custom Radio Scale Styling */
        .scale-group { display: flex; justify-content: space-between; gap: 10px; max-width: 500px; margin-top: 1rem; }
        .scale-item { flex: 1; }
        .scale-item input { display: none; }
        .scale-label { 
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 1rem; border: 2px solid #e2e8f0; border-radius: 12px; cursor: pointer;
            transition: all 0.2s; font-weight: 700; color: #64748b;
        }
        .scale-item input:checked + .scale-label { 
            background: #3b82f6; border-color: #3b82f6; color: white; transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(59, 130, 246, 0.3);
        }
        .scale-label:hover { border-color: #3b82f6; color: #3b82f6; background: #eff6ff; }
        
        .scale-desc { display: flex; justify-content: space-between; max-width: 500px; margin-top: 0.75rem; font-size: 0.75rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }

        /* Textarea Styling */
        textarea { 
            width: 100%; border: 2px solid #e2e8f0; border-radius: 12px; padding: 1.25rem;
            font-family: inherit; font-size: 1rem; color: #1e293b; transition: all 0.2s; resize: vertical; min-height: 120px;
        }
        textarea:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }

        .submit-section { margin-top: 4rem; border-top: 1px solid #f1f5f9; padding-top: 2rem; display: flex; justify-content: flex-end; }
        .btn-submit { 
            background: #3b82f6; color: white; padding: 1.125rem 2.5rem; border: none; border-radius: 12px;
            font-size: 1.1rem; font-weight: 700; cursor: pointer; transition: all 0.2s;
            display: flex; align-items: center;
        }
        .btn-submit:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.4); }
        .btn-submit:active { transform: translateY(0); }

        @media (max-width: 640px) {
            .form-card { 
                padding: 2rem 1.25rem; 
                border-radius: 12px;
            }
            .header-card { 
                padding: 1.75rem 1.25rem; 
                border-radius: 16px;
                margin-bottom: 1.5rem;
            }
            .header-card h2 {
                font-size: 1.5rem;
            }
            .scale-label { 
                padding: 0.85rem 0.5rem; 
                font-size: 0.85rem; 
                border-radius: 10px;
            }
            .question-text {
                font-size: 1rem;
                margin-bottom: 1.25rem;
            }
            .submit-section {
                margin-top: 2.5rem;
            }
            .btn-submit {
                width: 100%;
                justify-content: center;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-card">
            <h2>{{ $feedback->course->course_name }}</h2>
            <p>
                <span title="Semester"><i class="fa-solid fa-layer-group"></i> S{{ $feedback->semester }}</span>
                <span title="Section"><i class="fa-solid fa-users"></i> Section {{ $feedback->section }}</span>
                <span id="timer" style="margin-left: auto; background: rgba(239, 68, 68, 0.2); color: #fecaca; padding: 6px 14px; border-radius: 20px; font-weight: 700; font-size: 0.85rem; display: flex; align-items: center;">
                    <i class="fa-regular fa-clock" style="margin-right: 6px;"></i> <span id="time-left">--:--</span>
                </span>
            </p>
        </div>
        
        <div class="form-card">
            <form action="{{ route('feedback.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="feedback_id" value="{{ $feedback->id }}">
                
                @foreach($questions as $index => $q)
                    <div class="question-block">
                        <div class="question-text">
                            <span class="question-num">{{ $index + 1 }}</span>
                            <p>{{ $q->question_text }}</p>
                        </div>
                        
                        @if($q->question_type == 'radio')
                            @if(isset($q->is_predefined) && $q->is_predefined)
                                <div class="scale-group">
                                    @for($i=1; $i<=5; $i++)
                                        <div class="scale-item">
                                            <input type="radio" name="answers[{{ $q->id }}]" value="{{ $i }}" id="q{{ $q->id }}_{{ $i }}" required>
                                            <label for="q{{ $q->id }}_{{ $i }}" class="scale-label">{{ $i }}</label>
                                        </div>
                                    @endfor
                                </div>
                                <div class="scale-desc">
                                    <span>Strongly Disagree</span>
                                    <span>Strongly Agree</span>
                                </div>
                            @else
                                <div class="scale-group" style="justify-content: space-around;">
                                    @foreach(['Bad' => 1, 'Neutral' => 2, 'Good' => 3] as $label => $val)
                                        <div class="scale-item" style="width: auto; flex: 1; max-width: 120px;">
                                            <input type="radio" name="answers[{{ $q->id }}]" value="{{ $val }}" id="q{{ $q->id }}_{{ $val }}" required>
                                            <label for="q{{ $q->id }}_{{ $val }}" class="scale-label" style="font-size: 0.8rem; padding: 0.8rem 0.5rem;">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <textarea name="answers[{{ $q->id }}]" placeholder="Your honest comments help us improve..." rows="4"></textarea>
                        @endif
                    </div>
                @endforeach

                <div class="submit-section">
                    <button type="submit" class="btn-submit">Submit Feedback</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        const endTimeStr = "{{ $feedback->end_time->toIso8601String() }}";
        const endTime = new Date(endTimeStr).getTime();
        
        function updateTimer() {
            const now = new Date().getTime();
            const distance = endTime - now;
            
            const timeLeftEl = document.getElementById("time-left");
            if (!timeLeftEl) return;

            if (distance < 0) {
                timeLeftEl.innerHTML = "EXPIRED";
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
                return;
            }
            
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            timeLeftEl.innerHTML = 
                (minutes < 10 ? "0" : "") + minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
            
            if (distance < 60000) { // Last minute red pulse
                document.getElementById("timer").style.animation = "pulse 1s infinite";
            }
        }
        
        setInterval(updateTimer, 1000);
        updateTimer();
    </script>
    <style>
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
    </style>
</body>
</html>
