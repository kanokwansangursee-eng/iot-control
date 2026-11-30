<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>

<style>
    /* ตั้งค่าตัวแปรสีสลับโหมดอัตโนมัติ (Light / Dark Mode ตามเครื่อง) */
    :root {
        --bg-panel: #ffffff;
        --text-main: #1e293b;
        --btn-bg: #e2e8f0;
        --btn-border: #cbd5e1;
    }

    @media (prefers-color-scheme: dark) {
        :root {
            --bg-panel: #0f172a;
            --text-main: #f8fafc;
            --btn-bg: #1e293b;
            --btn-border: #ffffff22;
        }
    }

    /* ส่วน CSS: เพิ่มประสิทธิภาพการสัมผัส */
    .robot-box {
        text-align: center;
        color: var(--text-main);
        background-color: var(--bg-panel);
        padding: 20px;
        border-radius: 20px;
        font-family: sans-serif;
        touch-action: none; 
        -webkit-user-select: none;
        -webkit-touch-callout: none;
        user-select: none;
        transition: background-color 0.3s, color 0.3s;
    }

    .joystick-wrap {
        display: flex;
        justify-content: center;
        gap: 60px;
        margin-bottom: 30px;
    }

    .joystick-layout {
        display: grid;
        grid-template-columns: 75px 75px 75px;
        grid-template-rows: 75px 75px 75px;
        gap: 10px;
        align-items: center;
        justify-items: center;
    }

    .btn-normal, .btn-side-part, .btn-stop-red, .extra-btn {
        touch-action: none;
        -webkit-tap-highlight-color: transparent;
        cursor: pointer;
    }

    .btn-normal {
        width: 70px;
        height: 70px;
        background: var(--btn-bg);
        border: 2px solid var(--btn-border);
        color: var(--text-main);
        font-size: 24px;
        border-radius: 12px;
        transition: 0.1s;
    }

    .btn-side-wrapper {
        width: 60px;
        height: 160px;
        grid-row: 2 / 4;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .btn-side-part {
        width: 100%;
        height: 50%;
        background: var(--btn-bg);
        border: 2px solid var(--btn-border);
        color: var(--text-main);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-side-part.top { clip-path: polygon(50% 0%, 100% 100%, 0% 100%); padding-top: 15px; }
    .btn-side-part.bottom { clip-path: polygon(0% 0%, 100% 0%, 50% 100%); padding-bottom: 15px; }

    /* สถานะเมื่อปุ่มโดนกด (ใช้ Class แทน :active เพื่อความแม่นยำใน Multi-touch) */
    .btn-active {
        background: #0ea5e9 !important;
        border-color: #0ea5e9 !important;
        color: white !important;
        transform: scale(0.92);
    }

    .btn-stop-red {
        width: 65px;
        height: 65px;
        background: #ef4444;
        border: 4px solid #7f1d1d;
        border-radius: 50%;
        color: white;
        z-index: 5;
    }
    .btn-stop-red.btn-active { background: #dc2626 !important; transform: scale(0.85); }

    .empty { background: transparent; }
    .throttle { margin: 30px 0; }
    input[type=range] { width: 250px; }
    .extra-grid { display: flex; justify-content: center; gap: 15px; margin-top: 25px; }
    .extra-btn { width: 70px; height: 45px; border-radius: 10px; border: none; background: var(--btn-bg); border: 1px solid var(--btn-border); color: var(--text-main); font-weight: 600; }
    .extra-btn.active { background: #22c55e; color: black; border-color: #22c55e; }
</style>

<div class="robot-box" id="joystick-panel">
    <h3>🤖 Robot Controller</h3>
    <p>สถานะ MQTT: <span id="mqtt-status" style="color: #ef4444; font-weight: bold;">กำลังเชื่อมต่อ...</span></p>

    <div class="joystick-wrap">
        <div>
            <p>Left Control</p>
            <div class="joystick-layout">
                <div class="empty"></div>
                <button class="btn-normal" onpointerdown="startPress(this, 'UP')" onpointerup="endPress(this)" onpointerleave="endPress(this)">↑</button>
                <div class="empty"></div>

                <div class="btn-side-wrapper" style="grid-column: 1;">
                    <button class="btn-side-part top" onpointerdown="startPress(this, 'L_TOP')" onpointerup="endPress(this)" onpointerleave="endPress(this)">▲</button>
                    <button class="btn-side-part bottom" onpointerdown="startPress(this, 'L_BOTTOM')" onpointerup="endPress(this)" onpointerleave="endPress(this)">▼</button>
                </div>

                <button class="btn-stop-red" style="grid-row: 2; grid-column: 2;" onpointerdown="startPress(this, 'STOP')" onpointerup="endPress(this)">STOP</button>

                <div class="btn-side-wrapper" style="grid-column: 3;">
                    <button class="btn-side-part top" onpointerdown="startPress(this, 'R_TOP')" onpointerup="endPress(this)" onpointerleave="endPress(this)">▲</button>
                    <button class="btn-side-part bottom" onpointerdown="startPress(this, 'R_BOTTOM')" onpointerup="endPress(this)" onpointerleave="endPress(this)">▼</button>
                </div>

                <button class="btn-normal" style="grid-row: 3; grid-column: 2;" onpointerdown="startPress(this, 'DOWN')" onpointerup="endPress(this)" onpointerleave="endPress(this)">↓</button>
            </div>
        </div>

        <div>
            <p>Right Control</p>
            <div class="joystick-layout">
                <div class="empty"></div>
                <button class="btn-normal" onpointerdown="startPress(this, 'R2_UP')" onpointerup="endPress(this)" onpointerleave="endPress(this)">↑</button>
                <div class="empty"></div>
                <button class="btn-normal" onpointerdown="startPress(this, 'R2_LEFT')" onpointerup="endPress(this)" onpointerleave="endPress(this)">←</button>
                <div class="empty"></div>
                <button class="btn-normal" onpointerdown="startPress(this, 'R2_RIGHT')" onpointerup="endPress(this)" onpointerleave="endPress(this)">→</button>
                <div class="empty"></div>
                <button class="btn-normal" onpointerdown="startPress(this, 'R2_DOWN')" onpointerup="endPress(this)" onpointerleave="endPress(this)">↓</button>
                <div class="empty"></div>
            </div>
        </div>
    </div>

    <div class="throttle">
        <p>Throttle: <span id="val">0</span>%</p>
        <input type="range" min="0" max="100" value="0" oninput="updateThrottle(this.value)">
    </div>

    <div class="extra-grid">
        <button class="extra-btn" onpointerdown="startPress(this, 'M1')" onpointerup="endPress(this)" onpointerleave="endPress(this)">M1</button>
        <button class="extra-btn" onpointerdown="startPress(this, 'M2')" onpointerup="endPress(this)" onpointerleave="endPress(this)">M2</button>
        <button class="extra-btn" onclick="toggleSwitch(this, 'T1')">T1</button>
        <button class="extra-btn" onclick="toggleSwitch(this, 'T2')">T2</button>
    </div>
</div>

<script>
    // ลบ mqtt library และ client ออกทั้งหมด
    // ใช้ fetch ไปหา Laravel แทน

    const SLUG     = "{{ $station->slug }}";
    const CSRF     = "{{ csrf_token() }}";
    const BASE_URL = "/api/robot";

    // แสดงสถานะ
    document.getElementById('mqtt-status').innerText = "พร้อมใช้งาน 🟢";
    document.getElementById('mqtt-status').style.color = "#22c55e";

    // ฟังก์ชันส่งคำสั่งไป Laravel
    async function sendCommand(action) {
        try {
            const res = await fetch(`${BASE_URL}/control`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    station_slug: SLUG,
                    action: action,
                }),
            });
            const data = await res.json();
            if (!data.success) console.error('Command failed:', data);
        } catch (err) {
            console.error('Fetch error:', err);
        }
    }

    function startPress(btn, cmd) {
        btn.classList.add('btn-active');
        sendCommand(cmd);
    }

    function endPress(btn) {
        if (!btn.classList.contains('btn-active')) return;
        btn.classList.remove('btn-active');
        sendCommand('STOP');
    }

    function updateThrottle(val) {
        document.getElementById('val').innerText = val;
        fetch(`${BASE_URL}/throttle`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                station_slug: SLUG,
                value: parseInt(val),
            }),
        });
    }

    // Toggle T1, T2
    const toggleState = {};
    function toggleSwitch(btn, id) {
        toggleState[id] = !toggleState[id];
        const isActive = toggleState[id];
        btn.classList.toggle('active', isActive);

        fetch(`${BASE_URL}/toggle`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                station_slug: SLUG,
                button_id: id,
                status: isActive ? 'ON' : 'OFF',
            }),
        });
    }

    // ป้องกัน zoom บน iPad
    window.onload = function () {
        const panel = document.getElementById('joystick-panel');
        panel.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('touchstart', function (e) {
            if (e.touches.length > 1) e.preventDefault();
        }, { passive: false });
    };
</script>