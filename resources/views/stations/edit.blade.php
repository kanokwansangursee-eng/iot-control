<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Station - RobotOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --bg-dark: #070B14; 
            --card-dark: #0F172A; 
            --accent-green: #10B981; 
            --electric-blue: #3B82F6; 
            --border-color: #1E293B; 
        }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-dark); 
            background-image: radial-gradient(circle at 50% -20%, #1e293b 0%, #070b14 80%);
            color: #E2E8F0; 
            min-height: 100vh;
        }
        .form-card { 
            background: rgba(15, 23, 42, 0.8); 
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color); 
            border-radius: 24px; 
            padding: 2.5rem; 
            max-width: 550px; 
            margin: 4rem auto; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .input-group { position: relative; margin-bottom: 1.5rem; }
        label { 
            display: block;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 0.5rem;
            margin-left: 0.5rem;
        }
        input, select { 
            background: #070B14; 
            border: 1px solid var(--border-color); 
            color: white; 
            padding: 12px 16px; 
            border-radius: 14px; 
            width: 100%; 
            outline: none; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        input:focus { 
            border-color: var(--accent-green); 
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); 
            background: #0f172a;
        }
        /* Custom Toggle Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
        }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute; cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #334155;
            transition: .4s; border-radius: 34px;
        }
        .slider:before {
            position: absolute; content: "";
            height: 18px; width: 18px; left: 4px; bottom: 4px;
            background-color: white; transition: .4s; border-radius: 50%;
        }
        input:checked + .slider { background-color: var(--accent-green); }
        input:checked + .slider:before { transform: translateX(24px); }
    </style>
</head>
<body>
    <div class="form-card">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight flex items-center gap-3">
                    <span class="p-2 bg-emerald-500/10 rounded-lg text-emerald-500 text-lg">⚙️</span> 
                    ตั้งค่าสถานี
                </h1>
                <p class="text-slate-500 text-sm mt-1">แก้ไขข้อมูลและตารางเวลาของ {{ $station->name }}</p>
            </div>
        </div>

        <form action="{{ route('stations.update', $station->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- ชื่อสถานี -->
            <div class="input-group">
                <label>Station Name</label>
                <input type="text" name="name" value="{{ old('name', $station->name) }}" placeholder="เช่น Station A" required>
            </div>

            <!-- Slug -->
            <div class="input-group">
                <label>Slug (ใช้สำหรับ MQTT Topic)</label>
                <input type="text" name="slug" value="{{ old('slug', $station->slug) }}" placeholder="station-a" required>
            </div>

            <hr class="border-slate-800 my-8">

            <!-- ส่วนการตั้งเวลา -->
            <div class="bg-slate-900/50 p-6 rounded-2xl border border-slate-800 mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-bold text-emerald-400">ระบบทำงานอัตโนมัติ</h3>
                        <p class="text-xs text-slate-500">เปิดโหมดนี้เพื่อให้ Scheduler ทำงานตามเวลา</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="is_auto" value="1" {{ $station->is_auto ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="input-group mb-0">
                        <label>เวลาเปิด (Start Time)</label>
                        <input type="time" name="start_time" value="{{ old('start_time', $station->start_time) }}">
                    </div>
                    <div class="input-group mb-0">
                        <label>เวลาปิด (Stop Time)</label>
                        <input type="time" name="end_time" value="{{ old('end_time', $station->end_time) }}">
                    </div>
                </div>
            </div>

            <!-- ปุ่มกด -->
            <div class="flex flex-col gap-3">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-emerald-900/20 flex items-center justify-center gap-2">
                    <span>💾</span> บันทึกการตั้งค่า
                </button>
                <a href="{{ route('stations.index') }}" class="w-full bg-transparent border border-slate-700 hover:bg-slate-800 text-slate-400 text-center py-3 rounded-xl transition-all text-sm font-medium">
                    ยกเลิก
                </a>
            </div>
        </form>
    </div>
</body>
</html>