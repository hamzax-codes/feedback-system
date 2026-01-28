<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Successful - Student Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #0f172a;
            background-image: 
                radial-gradient(rgba(148, 163, 184, 0.1) 1px, transparent 1px),
                radial-gradient(circle at bottom left, #1e293b, #0f172a);
            background-size: 24px 24px, 100% 100%;
            min-height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            overflow-x: hidden;
            color: white;
            padding: 1.5rem;
        }
        
        .success-card { 
            background: rgba(30, 41, 59, 0.7); 
            backdrop-filter: blur(12px);
            padding: 4rem 3rem; 
            border-radius: 32px; 
            box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.6); 
            text-align: center; 
            width: 90%; 
            max-width: 480px; 
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: cardAppear 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            margin: 1rem;
        }

        @keyframes cardAppear {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .check-icon {
            width: 80px;
            height: 80px;
            background: rgba(34, 197, 94, 0.1);
            border: 2px solid rgba(34, 197, 94, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            color: #22c55e;
            font-size: 2rem;
            box-shadow: 0 10px 20px rgba(34, 197, 94, 0.1);
        }

        .status-header {
            font-size: 0.9rem;
            font-weight: 700;
            color: #22c55e;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            margin-bottom: 1.5rem;
            display: block;
        }

        h1 { font-size: 2.25rem; font-weight: 800; margin-bottom: 1rem; letter-spacing: -0.03em; }
        p { color: #94a3b8; font-size: 1.1rem; line-height: 1.6; margin-bottom: 3rem; }

        .btn-home { 
            background: rgba(255, 255, 255, 0.05); 
            color: white; 
            padding: 1.125rem 2rem; 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            border-radius: 16px; 
            text-decoration: none;
            font-size: 1rem; 
            font-weight: 600; 
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
        }
        .btn-home:hover { 
            background: white;
            color: #0f172a;
            transform: translateY(-2px);
        }

        @media (max-width: 480px) {
            .success-card {
                padding: 3rem 1.75rem;
                width: 95%;
                margin: 0.75rem;
            }
            h1 {
                font-size: 1.85rem;
                margin-bottom: 0.75rem;
            }
            p {
                font-size: 0.95rem;
                line-height: 1.5;
                margin-bottom: 2.5rem;
            }
            .btn-home {
                width: 100%;
                justify-content: center;
                padding: 1rem;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="check-icon">
            <i class="fa-solid fa-check"></i>
        </div>
        <span class="status-header">Success</span>
        <h1>All Set!</h1>
        <p>Your anonymous feedback has been safely submitted. Thank you for helping us improve our learning experience.</p>
        
        <a href="{{ route('student.entry') }}" class="btn-home">
            <i class="fa-solid fa-house" style="margin-right: 10px; font-size: 0.9rem; opacity: 0.8;"></i>
            Return to Home
        </a>
    </div>
</body>
</html>
