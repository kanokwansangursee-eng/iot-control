<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Initialize Node - RobotOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Sarabun:wght@400;600&family=JetBrains+Mono&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Sarabun', sans-serif;
            background: radial-gradient(circle at top right, #f1f5f9, #e2e8f0);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center; padding: 2rem;
            color: #1e293b;
        }

        .form-card {
            width: 100%; max-width: 500px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-radius: 2.5rem;
            padding: 3rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .header-accent {
            width: 40px; height: 4px;
            background: linear-gradient(90deg, #4F46E5, #0EA5E9);
            margin: 1.25rem 0; border-radius: 10px;
        }

        .back-link {
            display: inline-flex; align-items: center; gap: 6px;
            color: #94a3b8; text-decoration: none;
            font-size: 0.75rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1px;
            margin-bottom: 2rem; transition: all 0.2s;
        }
        .back-link:hover { color: #4F46E5; transform: translateX(-3px); }

        .form-label {
            display: block; font-size: 0.7rem; font-weight: 800;
            color: #475569; text-transform: uppercase;
            letter-spacing: 1.2px; margin-bottom: 0.6rem; margin-left: 0.4rem;
        }

        /* Type Cards */
        .type-card {
            cursor: pointer;
            border: 2px solid #f1f5f9;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
        }
        
        .type-radio:checked + .type-card {
            border-color: #4F46E5;
            background: #f5f3ff;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.1);
        }

        .type-radio:checked + .type-card .icon-box {
            background: #4F46E5;
            color: white;
        }

        .icon-box {
            transition: all 0.3s ease;
            background: #f8fafc;
            color: #64748b;
        }

        .form-input {
            background: #f8fafc; color: #0f172a;
            border-radius: 1rem; padding: 1rem 1.25rem;
            width: 100%; outline: none;
            border: 2px solid #f1f5f9;
            transition: all 0.2s ease; font-weight: 500;
        }

        .form-input:focus {
            background: #ffffff;
            border-color: #818cf8;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .mono { font-family: 'JetBrains Mono', monospace; font-size: 0.85rem; color: #4338ca; }

        .btn-execute {
            background: #1e293b; color: white;
            padding: 1.25rem; border-radius: 1.25rem;
            width: 100%; font-weight: 700; font-size: 0.95rem;
            letter-spacing: 0.5px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none; cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            margin-top: 1rem;
        }

        .btn-execute:hover {
            background: #4F46E5;
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(79, 70, 229, 0.4);
        }

        .helper-text { font-size: 0.75rem; color: #94a3b8; margin-top: 0.5rem; margin-left: 0.4rem; }
        .footer-line { height: 1px; width: 100%; background: linear-gradient(90deg, transparent, #e2e8f0, transparent); margin: 2rem 0 1.5rem; }
    </style>
</head>
<body>

<div class="form-card">
    <a href="{{ route('stations.index') }}" class="back-link">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
            <path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Back to Dashboard
    </a>

    <header class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800 tracking-tight">
            Initialize <span class="text-indigo-600">New Node</span>
        </h2>
        <div class="header-accent"></div>
        <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">IoT Network Provisioning</p>
    </header>

    <form method="POST" action="{{ route('stations.store') }}" class="space-y-6" id="nodeForm">
        @csrf
        
        <div>
            <label class="form-label">Protocol Architecture</label>
            <div class="grid grid-cols-2 gap-4">
                <label class="relative block">
                    <input type="radio" name="node_type" value="switch" class="peer sr-only type-radio" checked>
                    <div class="type-card p-4 rounded-2xl flex flex-col items-center gap-3">
                        <div class="icon-box p-3 rounded-xl">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path d="M18.36 6.64a9 9 0 11-12.73 0M12 2v10" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold tracking-widest uppercase">Switch Control</span>
                    </div>
                </label>

                <label class="relative block">
                    <input type="radio" name="node_type" value="joystick" class="peer sr-only type-radio">
                    <div class="type-card p-4 rounded-2xl flex flex-col items-center gap-3">
                        <div class="icon-box p-3 rounded-xl">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path d="M12 6v6m0 0v6m0-6h6m-6 0H6" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="12" r="9"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold tracking-widest uppercase">Joystick Console</span>
                    </div>
                </label>
            </div>
            <p class="helper-text italic mt-3 text-center">** เลือกแบบ "Switch" สำหรับระบบเปิด-ปิดไฟ หรือ "Joystick" สำหรับการควบคุมทิศทาง</p>
        </div>

        <div class="space-y-4 pt-2">
            <div>
                <label class="form-label">Station Name</label>
                <input type="text" name="name" id="nameInput" class="form-input" 
                       placeholder="เช่น Smart Pump Control" required autofocus>
            </div>
            @error('name')
    <div style="color:#ef4444; font-size:12px; margin-top:6px; margin-left:4px;">
        {{ $message }}
    </div>
@enderror

            <div>
                <label class="form-label">System ID (Slug)</label>
                <input type="text" name="slug" id="slugInput" class="form-input mono" 
                       placeholder="smart-pump-01" required>
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="btn-execute" id="submitBtn">
                Register & Initialize
            </button>
        </div>
    </form>

    <footer class="text-center">
        <div class="footer-line"></div>
        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-[4px]">
            RobotOS Terminal v3.1 • 2026
        </p>
    </footer>
</div>

<script>
    const nameInput = document.getElementById('nameInput');
    const slugInput = document.getElementById('slugInput');
    const form = document.getElementById('nodeForm');
    const btn = document.getElementById('submitBtn');

    // Auto-Slug Logic
    nameInput.addEventListener('input', () => {
        let slug = nameInput.value.toLowerCase()
            .replace(/[^\w\s-]/g, '') 
            .replace(/\s+/g, '-')    
            .replace(/-+/g, '-');    
        slugInput.value = slug;
    });

    // Submit Animation
    form.addEventListener('submit', () => {
        btn.disabled = true;
        btn.innerHTML = '<span class="flex items-center justify-center gap-2">Establishing Protocol <span class="animate-pulse">...</span></span>';
        btn.style.opacity = '0.7';
        btn.style.cursor = 'not-allowed';
    });
</script>

</body>
</html>