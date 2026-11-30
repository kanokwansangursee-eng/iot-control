<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $station->name }} - RobotOS</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&family=DM+Mono:wght@300;400;500&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:        #F8F9FA;
            --surface:   #FFFFFF;
            --surface-2: #F2F4F2;
            --surface-3: #E8EDE9;

            --border:    rgba(45,74,67,0.10);
            --border-mid:rgba(45,74,67,0.16);
            --border-hi: rgba(45,74,67,0.26);

            --text:      #212529;
            --text-sec:  #3D4F4C;
            --text-dim:  #6B7F7B;
            --text-muted:#8EA89D;

            --pine:      #2D4A43;
            --pine-dim:  #1E3630;
            --pine-light:#3D6156;
            --pine-glow: rgba(45,74,67,0.12);

            --sage:      #8EA89D;
            --sage-light:#B8CFC9;
            --sage-bg:   rgba(142,168,157,0.12);

            --sand:      #D4A373;
            --sand-dim:  #B8855A;
            --sand-light:#E8C4A0;
            --sand-glow: rgba(212,163,115,0.18);

            --mono: 'DM Mono', 'SF Mono', monospace;
            --display: 'Lora', Georgia, serif;
            --body: 'Outfit', -apple-system, sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--body);
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: -10%;
            right: -5%;
            width: 480px;
            height: 480px;
            background: radial-gradient(circle, rgba(45,74,67,0.05) 0%, transparent 60%);
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -8%;
            left: -5%;
            width: 380px;
            height: 380px;
            background: radial-gradient(circle, rgba(212,163,115,0.07) 0%, transparent 60%);
            pointer-events: none;
        }

        .wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 500px;
        }

        /* Back link */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-family: var(--mono);
            font-size: 10.5px;
            font-weight: 400;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-muted);
            text-decoration: none;
            margin-bottom: 18px;
            padding: 7px 14px;
            border-radius: 8px;
            background: var(--surface);
            border: 1px solid var(--border);
            transition: all 0.22s;
        }
        .back-link:hover {
            color: var(--pine);
            border-color: var(--border-mid);
            background: var(--surface);
            transform: translateX(-3px);
        }

        /* Main card */
        .console-card {
            background: var(--surface);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 24px rgba(45,74,67,0.08), 0 1px 0 rgba(255,255,255,0.9) inset;
            padding: 32px 28px;
            position: relative;
            overflow: hidden;
        }

        .console-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--pine), var(--sage), var(--sand));
            border-radius: 20px 20px 0 0;
        }

        /* Mac-style dots */
        .deco-dots {
            position: absolute;
            top: 16px; left: 20px;
            display: flex; gap: 6px;
        }
        .deco-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
        }
        .deco-dot:nth-child(1) { background: #F5A623; }
        .deco-dot:nth-child(2) { background: #7ED321; }
        .deco-dot:nth-child(3) { background: #4A90E2; }

        /* Header */
        .console-header {
            text-align: center;
            margin-bottom: 26px;
            padding-top: 6px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(45,74,67,0.06);
            border: 1px solid rgba(45,74,67,0.15);
            border-radius: 20px;
            padding: 5px 13px 5px 10px;
            margin-bottom: 14px;
        }
        .status-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--pine);
            animation: pulse-dot 2.2s infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { box-shadow: 0 0 0 2px rgba(45,74,67,0.15); }
            50%       { box-shadow: 0 0 0 5px rgba(45,74,67,0.06); }
        }
        .status-text {
            font-family: var(--mono);
            font-size: 9.5px;
            color: var(--pine);
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .console-title {
            font-family: var(--display);
            font-size: 24px;
            font-weight: 600;
            color: var(--text);
            letter-spacing: -0.03em;
            line-height: 1.15;
        }
        .console-title span { color: var(--pine); }
        .console-slug {
            font-family: var(--mono);
            font-size: 10px;
            color: var(--text-muted);
            letter-spacing: 0.18em;
            text-transform: uppercase;
            margin-top: 7px;
        }

        /* D-PAD */
        .controls-area {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin: 24px 0;
        }

        .dpad-wrap {
            display: grid;
            grid-template-areas:
                ". up ."
                "left center right"
                ". down .";
            grid-template-columns: 1fr 1fr 1fr;
            grid-template-rows: 1fr 1fr 1fr;
            gap: 8px;
            flex-shrink: 0;
        }

        .ctrl-btn {
            width: 78px; height: 78px;
            border-radius: 14px;
            background: var(--surface);
            border: 1px solid var(--border-mid);
            box-shadow: 0 3px 0 var(--border-hi);
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            transition: all 0.12s ease;
            position: relative;
            overflow: hidden;
        }
        .ctrl-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--pine-glow);
            opacity: 0;
            transition: opacity 0.2s;
        }
        .ctrl-btn:hover { border-color: var(--pine); }
        .ctrl-btn:hover::before { opacity: 1; }
        .ctrl-btn:active { transform: translateY(3px); box-shadow: none; }
        .ctrl-btn.running {
            background: var(--pine);
            border-color: var(--pine-dim);
            box-shadow: 0 3px 0 var(--pine-dim);
        }
        .ctrl-btn .btn-icon {
            font-size: 20px;
            color: var(--text-dim);
            line-height: 1;
        }
        .ctrl-btn.running .btn-icon { color: rgba(255,255,255,0.9); }
        .ctrl-btn .btn-label {
            font-family: var(--mono);
            font-size: 8.5px;
            font-weight: 400;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--text-muted);
            text-align: center;
            max-width: 66px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .ctrl-btn.running .btn-label { color: rgba(255,255,255,0.6); }

        .btn-up    { grid-area: up; }
        .btn-left  { grid-area: left; }
        .btn-right { grid-area: right; }
        .btn-down  { grid-area: down; }

        /* Center placeholder */
        .dpad-center {
            grid-area: center;
            display: flex; align-items: center; justify-content: center;
        }
        .dpad-center-dot {
            width: 18px; height: 18px;
            border-radius: 50%;
            background: var(--surface-2);
            border: 1px solid var(--border-mid);
        }

        /* Throttle */
        .throttle-panel {
            flex: 1;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        .throttle-value {
            font-family: var(--mono);
            font-weight: 500;
            font-size: 18px;
            color: var(--pine);
            line-height: 1;
        }
        .throttle-track {
            position: relative;
            height: 178px;
            width: 30px;
            background: var(--surface);
            border-radius: 999px;
            border: 1px solid var(--border-mid);
            overflow: hidden;
        }
        .throttle-fill {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            background: linear-gradient(0deg, var(--pine), var(--sage));
            border-radius: 999px;
            transition: height 0.15s ease;
        }
        input[type=range].v-slider {
            -webkit-appearance: slider-vertical;
            writing-mode: vertical-lr;
            direction: rtl;
            width: 30px;
            height: 178px;
            accent-color: var(--pine);
            cursor: pointer;
        }
        .throttle-label {
            font-family: var(--mono);
            font-size: 8.5px;
            font-weight: 400;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        /* System buttons */
        .sys-row {
            display: flex;
            justify-content: center;
            gap: 22px;
            margin-top: 6px;
        }
        .sys-btn-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }
        .sys-btn {
            width: 54px; height: 20px;
            background: var(--surface);
            border-radius: 999px;
            border: 1px solid var(--border-mid);
            box-shadow: 0 2px 0 var(--border-hi);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.14s;
        }
        .sys-btn-groove {
            width: 28px; height: 3px;
            background: var(--border-hi);
            border-radius: 999px;
        }
        .sys-btn:hover { border-color: var(--pine); background: var(--surface-2); }
        .sys-btn:active { transform: translateY(2px); box-shadow: none; }
        .sys-label {
            font-family: var(--mono);
            font-size: 8px; font-weight: 400;
            letter-spacing: 0.18em; text-transform: uppercase;
            color: var(--text-muted);
        }

        /* Settings Panel */
        .settings-panel {
            overflow: hidden;
            max-height: 0;
            opacity: 0;
            margin-top: 0;
            transition: max-height 0.45s cubic-bezier(0.4,0,0.2,1), opacity 0.3s ease, margin 0.3s ease;
        }
        .settings-panel.open { max-height: 800px; opacity: 1; margin-top: 20px; }

        .settings-inner {
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
        }
        .settings-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 14px;
        }
        .settings-title {
            font-family: var(--mono);
            font-size: 10px; font-weight: 500;
            letter-spacing: 0.14em; text-transform: uppercase;
            color: var(--pine);
        }
        .add-btn {
            font-family: var(--mono);
            font-size: 10px; font-weight: 400;
            letter-spacing: 0.06em;
            color: var(--pine);
            background: var(--surface);
            border: 1px solid var(--border-mid);
            border-radius: 7px;
            padding: 5px 13px;
            cursor: pointer;
            transition: all 0.18s;
        }
        .add-btn:hover { background: var(--pine); color: #fff; border-color: var(--pine); }

        /* Device list */
        .device-list { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
        .device-row {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 14px;
            display: flex; align-items: center; justify-content: space-between;
            transition: all 0.18s;
            cursor: pointer;
        }
        .device-row:hover { border-color: var(--pine); transform: translateX(2px); }
        .device-info { flex: 1; min-width: 0; }
        .device-name { font-family: var(--display); font-weight: 500; font-size: 13.5px; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .device-meta { font-family: var(--mono); font-size: 9px; color: var(--text-muted); letter-spacing: 0.08em; margin-top: 2px; }
        .device-badge {
            font-family: var(--mono);
            font-size: 8.5px; font-weight: 400;
            letter-spacing: 0.06em; text-transform: uppercase;
            padding: 3px 10px; border-radius: 6px; border: 1px solid;
        }
        .badge-toggle    { background: rgba(45,74,67,0.07); color: var(--pine); border-color: rgba(45,74,67,0.2); }
        .badge-momentary { background: rgba(212,163,115,0.1); color: var(--sand-dim); border-color: rgba(212,163,115,0.3); }
        .manage-arrow { font-size: 13px; color: var(--text-muted); margin-left: 10px; transition: transform 0.18s; }
        .device-row:hover .manage-arrow { color: var(--pine); transform: translateX(2px); }

        /* Form */
        .form-container {
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.4s ease, opacity 0.3s ease;
            opacity: 0;
        }
        .form-container.open { max-height: 600px; opacity: 1; }

        .form-divider { border: none; border-top: 1px solid var(--border); margin: 14px 0; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 12px;
        }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-label {
            font-family: var(--mono);
            font-size: 9px; font-weight: 400;
            letter-spacing: 0.14em; text-transform: uppercase;
            color: var(--text-muted);
        }
        .form-input, .form-select {
            background: var(--surface) !important;
            border: 1px solid var(--border-mid) !important;
            color: var(--text) !important;
            border-radius: 9px !important;
            padding: 9px 12px !important;
            font-size: 13.5px !important;
            font-family: var(--body) !important;
            transition: border-color 0.18s, box-shadow 0.18s;
            width: 100%; outline: none;
        }
        .form-input:focus, .form-select:focus {
            border-color: var(--pine) !important;
            box-shadow: 0 0 0 3px var(--pine-glow) !important;
        }
        .form-input.mono { font-family: var(--mono) !important; }
        .form-actions { display: flex; gap: 8px; }
        .btn-submit {
            flex: 1;
            background: var(--pine);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px;
            font-family: var(--body);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.18s;
        }
        .btn-submit:hover { background: var(--pine-light); transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(1px); }
        .btn-cancel {
            padding: 11px 16px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 9px;
            font-family: var(--body);
            font-size: 13px;
            font-weight: 400;
            color: var(--text-dim);
            cursor: pointer;
            transition: all 0.18s;
        }
        .btn-cancel:hover { background: var(--surface); border-color: var(--border-mid); }

        /* Ripple */
        @keyframes ripple {
            0% { transform: scale(0); opacity: 0.4; }
            100% { transform: scale(3); opacity: 0; }
        }
        .ctrl-btn .ripple {
            position: absolute;
            border-radius: 50%;
            width: 40px; height: 40px;
            background: rgba(45,74,67,0.25);
            animation: ripple 0.55s ease-out forwards;
            pointer-events: none;
        }
        .ctrl-btn.running .ripple { background: rgba(255,255,255,0.25); }
    </style>
</head>
<body>

<div class="wrapper">
    <a href="{{ route('stations.index') }}" class="back-link">← Network Hub</a>

    <div class="console-card">

        <div class="deco-dots">
            <div class="deco-dot"></div>
            <div class="deco-dot"></div>
            <div class="deco-dot"></div>
        </div>

        <!-- Header -->
        <header class="console-header">
            <div class="status-pill">
                <div class="status-dot"></div>
                <span class="status-text">System Online</span>
            </div>
            <h1 class="console-title">
                <span>{{ $station->name }}</span> Console
            </h1>
            <p class="console-slug">{{ $station->slug }} · ready</p>
        </header>

        <!-- Controls -->
        <div class="controls-area">
            <div class="dpad-wrap">
                @php
                    $positions = ['btn-up', 'btn-left', 'btn-right', 'btn-down'];
                    $arrows    = ['▲', '◀', '▶', '▼'];
                @endphp

                @foreach($devices->take(4) as $index => $device)
                <button
                    id="btn-{{ $device->uid }}"
                    class="ctrl-btn {{ $positions[$index] }} {{ $device->status ? 'running' : '' }}"
                    data-uid="{{ $device->uid }}"
                    data-type="{{ $device->type }}"
                    data-duration="{{ $device->duration }}"
                    data-status="{{ $device->status ? 1 : 0 }}"
                >
                    <span class="btn-icon">{{ $arrows[$index] }}</span>
                    <span class="btn-label">{{ $device->name }}</span>
                </button>
                @endforeach

                <div class="dpad-center">
                    <div class="dpad-center-dot"></div>
                </div>
            </div>

            <!-- Throttle -->
            <div class="throttle-panel">
                <div class="throttle-value" id="throttle-display">0%</div>
                <div class="throttle-track" id="throttle-track">
                    <div class="throttle-fill" id="throttle-fill" style="height:0%;"></div>
                </div>
                <input type="range" class="v-slider" id="throttleInput"
                    min="0" max="100" value="0" step="1"
                    oninput="updateThrottle(this.value)"
                    onchange="sendThrottle(this.value)">
                <span class="throttle-label">Power</span>
            </div>
        </div>

        <!-- System Buttons -->
        <div class="sys-row">
            <div class="sys-btn-wrap">
                <button class="sys-btn" onclick="toggleSettings()">
                    <div class="sys-btn-groove"></div>
                </button>
                <span class="sys-label">Config</span>
            </div>
            <div class="sys-btn-wrap">
                <button class="sys-btn" onclick="location.reload()">
                    <div class="sys-btn-groove"></div>
                </button>
                <span class="sys-label">Sync</span>
            </div>
        </div>

        <!-- Settings Panel -->
        <div id="settingPanel" class="settings-panel">
            <div class="settings-inner">
                <div class="settings-header">
                    <span class="settings-title">Peripheral Manager</span>
                    <button class="add-btn" onclick="openAddForm()">+ New Device</button>
                </div>

                <div class="device-list">
                    @foreach($devices as $device)
                    <div class="device-row" onclick='editDevice(@json($device))'>
                        <div class="device-info">
                            <div class="device-name">{{ $device->name }}</div>
                            <div class="device-meta">{{ $device->uid }} · {{ $device->type }}</div>
                        </div>
                        <span class="device-badge {{ $device->type === 'toggle' ? 'badge-toggle' : 'badge-momentary' }}">
                            {{ $device->type }}
                        </span>
                        <span class="manage-arrow">›</span>
                    </div>
                    @endforeach
                </div>

                <div id="formContainer" class="form-container">
                    <hr class="form-divider">
                    <form id="device-form" method="POST" action="{{ route('devices.store') }}">
                        @csrf
                        <div id="method-field"></div>
                        <input type="hidden" name="station_id" value="{{ $station->id }}">
                        <div class="form-grid">
                            <div class="form-group full">
                                <label class="form-label">Name Designation</label>
                                <input type="text" name="name" id="input-name" class="form-input" placeholder="Motor A" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Serial ID</label>
                                <input type="text" name="uid" id="input-uid" class="form-input mono" placeholder="DEV-001" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Logic Mode</label>
                                <select name="type" id="input-type" class="form-select">
                                    <option value="momentary">Momentary</option>
                                    <option value="toggle">Toggle</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn-submit">Save Changes</button>
                            <button type="button" class="btn-cancel" onclick="hideForm()">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function toggleSettings() {
        document.getElementById('settingPanel').classList.toggle('open');
    }
    function openAddForm() {
        const fc = document.getElementById('formContainer');
        fc.classList.add('open');
        document.getElementById('device-form').reset();
        document.getElementById('device-form').action = '{{ route("devices.store") }}';
        document.getElementById('method-field').innerHTML = '';
    }
    function hideForm() {
        document.getElementById('formContainer').classList.remove('open');
    }
    function editDevice(device) {
        const fc = document.getElementById('formContainer');
        fc.classList.add('open');
        document.getElementById('input-name').value = device.name;
        document.getElementById('input-uid').value  = device.uid;
        document.getElementById('input-type').value = device.type;
        document.getElementById('device-form').action = `/devices/${device.id}`;
        document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        fc.scrollIntoView({ behavior:'smooth', block:'nearest' });
    }
    function updateThrottle(val) {
        document.getElementById('throttle-display').textContent = val + '%';
        document.getElementById('throttle-fill').style.height = val + '%';
    }
    function sendThrottle(val) {
        const stationSlug = '{{ $station->slug }}';
        fetch('/api/throttle', {
            method: 'POST',
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
            body: JSON.stringify({ uid: stationSlug, value: val })
        }).catch(e => console.warn('Throttle error', e));
    }
    function sendCmd(uid, val, btn) {
        btn.dataset.status = val;
        val ? btn.classList.add('running') : btn.classList.remove('running');
        const stationSlug = '{{ $station->slug }}';
        fetch('/api/command', {
            method: 'POST',
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
            body: JSON.stringify({ station: stationSlug, uid, value: val })
        }).catch(e => console.warn('CMD error', e));
    }
    function addRipple(btn, e) {
        const r = document.createElement('span');
        r.classList.add('ripple');
        const rect = btn.getBoundingClientRect();
        r.style.left = (e.clientX - rect.left - 20) + 'px';
        r.style.top  = (e.clientY - rect.top  - 20) + 'px';
        btn.appendChild(r);
        setTimeout(() => r.remove(), 550);
    }
    document.querySelectorAll('.ctrl-btn').forEach(btn => {
        const uid  = btn.dataset.uid;
        const type = btn.dataset.type;
        if (type === 'momentary') {
            const press = s => e => {
                e.preventDefault();
                if (s) addRipple(btn, e);
                sendCmd(uid, s ? 1 : 0, btn);
            };
            btn.addEventListener('mousedown',  press(true));
            btn.addEventListener('mouseup',    press(false));
            btn.addEventListener('touchstart', press(true),  { passive:false });
            btn.addEventListener('touchend',   press(false));
        } else {
            btn.addEventListener('click', e => {
                addRipple(btn, e);
                const next = btn.dataset.status == '1' ? 0 : 1;
                sendCmd(uid, next, btn);
            });
        }
    });
</script>
</body>
</html>