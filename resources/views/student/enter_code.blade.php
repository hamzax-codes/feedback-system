<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Access Code - Student Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #0f172a;
            background-image: 
                radial-gradient(rgba(148, 163, 184, 0.15) 1.5px, transparent 1.5px),
                radial-gradient(circle at 0% 0%, rgba(59, 130, 246, 0.15), transparent 40%),
                radial-gradient(circle at 100% 100%, rgba(139, 92, 246, 0.15), transparent 40%);
            background-size: 24px 24px, 100% 100%, 100% 100%;
            min-height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            overflow-y: auto;
            flex-direction: column;
            padding: 2rem 1rem;
        }
        
        .login-card { 
            background: rgba(30, 41, 59, 0.7); 
            backdrop-filter: blur(12px);
            padding: 3rem 2.5rem; 
            border-radius: 24px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); 
            text-align: center; 
            width: 100%; 
            max-width: 440px; 
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo-box {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-radius: 20px;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
            font-weight: 800;
        }

        h1 { font-size: 1.75rem; font-weight: 700; color: white; margin-bottom: 0.75rem; letter-spacing: -0.02em; }
        p.subtitle { color: #94a3b8; font-size: 0.95rem; margin-bottom: 2.5rem; }

        .otp-container { 
            display: flex; 
            gap: 12px; 
            justify-content: center; 
            margin-bottom: 2rem; 
        }
        
        .otp-input { 
            width: 40px; 
            height: 50px; 
            background: transparent; 
            border: none; 
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            color: white; 
            border-radius: 0;
            font-size: 1.5rem; 
            text-align: center; 
            font-weight: 700;
            transition: all 0.2s;
            caret-color: #3b82f6;
            padding: 0;
            margin: 0 4px;
        }
        
        .otp-input:focus { 
            background: transparent;
            border-color: #3b82f6; 
            outline: none; 
            box-shadow: 0 4px 6px -2px rgba(59, 130, 246, 0.3);
            transform: translateY(-2px);
        }
        
        /* Hide default placeholder since we use border-bottom as the line */
        .otp-input::placeholder { color: transparent; }

        .btn-submit { 
            background: linear-gradient(to right, #3b82f6, #2563eb); 
            color: white; 
            padding: 1.125rem; 
            border: none; 
            border-radius: 12px; 
            width: 100%; 
            font-size: 1.1rem; 
            font-weight: 700; 
            cursor: pointer; 
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-submit:hover { 
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.4);
        }
        .btn-submit:active { transform: translateY(0); }

        .error-message { 
            background: rgba(239, 68, 68, 0.1);
            color: #f87171; 
            padding: 0.75rem;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-top: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .footer-note { margin-top: 2rem; color: #64748b; font-size: 0.85rem; }

        @media (max-width: 480px) {
            .login-card {
                padding: 2rem 1.5rem;
                width: 90%;
            }

            h1 {
                font-size: 1.5rem;
            }

            .otp-container {
                gap: 6px;
                margin-bottom: 1.5rem;
            }

            .otp-input {
                width: 32px;
                height: 40px;
                font-size: 1.25rem;
                margin: 0 2px;
            }
        }
        
        .developer-credit { margin-top: 2.5rem; color: rgba(148, 163, 184, 0.6); font-size: 0.85rem; font-weight: 500; letter-spacing: 0.5px; }
        .developer-credit span { 
            background: linear-gradient(90deg, #60a5fa, #a78bfa, #f472b6, #60a5fa);
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            font-weight: 700;
            animation: shine 4s linear infinite;
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Enter Session Code</h1>
        <p class="subtitle">Enter the 6-digit access code provided to join the feedback session.</p>
        
        <form action="{{ route('feedback.access') }}" method="POST">
            @csrf
            <div class="otp-container">
                <input type="text" class="otp-input" maxlength="1" pattern="\d*" placeholder="_" required>
                <input type="text" class="otp-input" maxlength="1" pattern="\d*" placeholder="_" required>
                <input type="text" class="otp-input" maxlength="1" pattern="\d*" placeholder="_" required>
                <input type="text" class="otp-input" maxlength="1" pattern="\d*" placeholder="_" required>
                <input type="text" class="otp-input" maxlength="1" pattern="\d*" placeholder="_" required>
                <input type="text" class="otp-input" maxlength="1" pattern="\d*" placeholder="_" required>
            </div>
            <input type="hidden" name="code" id="full_code">
            <button type="submit" class="btn-submit">Join Session</button>
        </form>

        @if($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <p class="footer-note">Anonymous and secure feedback environment.</p>
    </div>
    <div class="developer-credit">Developed by <span>Muhammad Hamza</span></div>

    <script>
        const inputs = document.querySelectorAll('.otp-input');
        const hiddenInput = document.getElementById('full_code');

        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                if(e.inputType === "insertText" && !/^\d$/.test(e.data)) {
                    input.value = ""; // Only allow digits
                    return;
                }
                
                if (input.value.length === 1) {
                    if (index < inputs.length - 1) inputs[index + 1].focus();
                }
                updateHiddenInput();
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && input.value.length === 0 && index > 0) {
                    inputs[index - 1].focus();
                }
            });
            
            // Handle Paste
            input.addEventListener('paste', (e) => {
                const paste = (e.clipboardData || window.clipboardData).getData('text');
                const digits = paste.replace(/\D/g, '').split('').slice(0, 6);
                
                inputs.forEach((inp, i) => {
                    if (digits[i]) inp.value = digits[i];
                });
                
                updateHiddenInput();
                if (digits.length > 0) {
                    const focusIndex = Math.min(digits.length, 5);
                    inputs[focusIndex].focus();
                }
                e.preventDefault();
            });
        });

        function updateHiddenInput() {
            let code = '';
            inputs.forEach(input => code += input.value);
            hiddenInput.value = code;
        }
    </script>
</body>
</html>
