<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>RobotOS — Network Hub</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=JetBrains+Mono:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }

:root {
    /* Core palette — Indigo + Violet + Coral */
    --indigo:      #4F46E5;
    --indigo-mid:  #6366F1;
    --indigo-soft: #818CF8;
    --indigo-pale: #EEF2FF;
    --indigo-dim:  #3730A3;

    --violet:      #7C3AED;
    --violet-soft: #A78BFA;
    --violet-pale: #F5F3FF;

    --coral:       #F43F5E;
    --coral-soft:  #FB7185;
    --coral-pale:  #FFF1F2;

    --emerald:     #10B981;
    --emerald-pale:#ECFDF5;

    --amber:       #F59E0B;
    --amber-pale:  #FFFBEB;

    /* Neutrals */
    --bg:          #F8F8FC;
    --bg-2:        #F1F1F8;
    --surface:     #FFFFFF;
    --surface-2:   #F5F5FB;
    --surface-3:   #EBEBF5;

    --border:      rgba(99,102,241,0.08);
    --border-mid:  rgba(99,102,241,0.15);
    --border-hi:   rgba(99,102,241,0.25);

    --text:        #1E1B4B;
    --text-sec:    #3730A3;
    --text-dim:    #6366F1;
    --text-muted:  #A5B4FC;

    --sidebar-w: 256px;
    --top-h:     60px;
    --mono: 'JetBrains Mono', 'SF Mono', monospace;
    --body: 'Plus Jakarta Sans', -apple-system, 'SF Pro Display', sans-serif;
    --r:    16px;
    --r-sm: 12px;
    --r-xs: 8px;
    --r-lg: 20px;
    --r-xl: 24px;
}

body {
    font-family: var(--body);
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    line-height: 1.55;
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
        radial-gradient(ellipse at 10% 0%, rgba(99,102,241,0.06) 0%, transparent 50%),
        radial-gradient(ellipse at 90% 100%, rgba(124,58,237,0.05) 0%, transparent 50%);
    pointer-events: none;
    z-index: 0;
}

.layout {
    display: grid;
    grid-template-columns: var(--sidebar-w) 1fr;
    grid-template-rows: var(--top-h) 1fr;
    min-height: 100vh;
    position: relative;
    z-index: 1;
}

/* ─── SIDEBAR ─── */
.sidebar {
    grid-row: 1 / 3;
    background: linear-gradient(180deg, #312E81 0%, #1E1B4B 100%);
    padding: 0 0 24px;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow: hidden;
}

.logo-area {
    padding: 24px 18px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.07);
    margin-bottom: 10px;
}

.logo-row { display: flex; align-items: center; gap: 13px; }

.logo-icon {
    width: 42px; height: 42px;
    background: linear-gradient(135deg, rgba(99,102,241,0.5), rgba(124,58,237,0.5));
    border-radius: 14px;
    border: 1px solid rgba(255,255,255,0.15);
    display: flex; align-items: center; justify-content: center;
    font-size: 21px;
    flex-shrink: 0;
    box-shadow: 0 4px 16px rgba(79,70,229,0.3);
}

.logo-text {
    font-family: var(--body);
    font-weight: 700;
    font-size: 17px;
    letter-spacing: -0.03em;
    color: #FFFFFF;
}
.logo-text em { font-style: normal; color: var(--violet-soft); }
.logo-ver {
    font-family: var(--mono);
    font-size: 9px;
    color: rgba(255,255,255,0.28);
    letter-spacing: 0.08em;
    margin-top: 3px;
}

.nav-section {
    font-family: var(--mono);
    font-size: 8px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.18em;
    color: rgba(255,255,255,0.25);
    padding: 14px 20px 5px;
}

.nav-btn {
    display: flex; align-items: center; gap: 10px;
    margin: 2px 10px; padding: 10px 12px;
    border-radius: var(--r-sm); cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
    color: rgba(255,255,255,0.5);
    font-weight: 500;
    font-size: 14px;
    border: none;
    background: transparent;
    width: calc(100% - 20px);
    text-align: left;
    letter-spacing: -0.01em;
}
.nav-btn:hover { color: rgba(255,255,255,0.85); background: rgba(255,255,255,0.07); }
.nav-btn.active {
    background: rgba(99,102,241,0.25);
    color: #FFFFFF;
    font-weight: 600;
    border: 1px solid rgba(99,102,241,0.35);
}

.nav-icon {
    font-size: 15px;
    width: 32px; height: 32px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(255,255,255,0.06);
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.06);
    flex-shrink: 0;
    transition: all 0.2s;
}
.nav-btn.active .nav-icon {
    background: rgba(99,102,241,0.35);
    border-color: rgba(99,102,241,0.4);
}
.nav-txt { flex: 1; }
.nav-badge {
    font-family: var(--mono);
    font-size: 7.5px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 6px;
    background: rgba(244,63,94,0.2);
    color: #FDA4AF;
    border: 1px solid rgba(244,63,94,0.3);
    letter-spacing: 0.1em;
}
.nav-divider { height: 1px; background: rgba(255,255,255,0.07); margin: 8px 10px; }
.sidebar-foot { margin-top: auto; padding: 14px 10px 0; }

.mqtt-card {
    background: rgba(0,0,0,0.2);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: var(--r-sm);
    padding: 12px 14px;
}
.mqtt-head { display: flex; align-items: center; gap: 8px; margin-bottom: 4px; }
.mqtt-dot {
    width: 7px; height: 7px;
    background: #34D399;
    border-radius: 50%;
    animation: ping-green 2.4s ease-in-out infinite;
}
@keyframes ping-green {
    0%,100% { box-shadow: 0 0 0 0 rgba(52,211,153,0.5); }
    60%      { box-shadow: 0 0 0 5px rgba(52,211,153,0); }
}
.mqtt-label { font-family: var(--mono); font-size: 9px; font-weight: 600; color: #34D399; letter-spacing: 0.12em; }
.mqtt-url   { font-family: var(--mono); font-size: 9.5px; color: rgba(255,255,255,0.28); }

/* ─── TOPBAR ─── */
.topbar {
    background: rgba(248,248,252,0.92);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border-bottom: 1px solid var(--border);
    padding: 0 26px;
    display: flex; align-items: center; justify-content: space-between;
    position: sticky; top: 0; z-index: 50;
}
.topbar-title {
    font-family: var(--body);
    font-weight: 600;
    font-size: 15px;
    color: var(--text);
    letter-spacing: -0.02em;
}
.topbar-right { display: flex; align-items: center; gap: 8px; }

.tb-chip {
    font-family: var(--mono);
    font-size: 10px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 20px;
    display: flex; align-items: center; gap: 5px;
    letter-spacing: 0.04em;
    border: 1px solid;
}
.chip-online {
    background: var(--emerald-pale);
    color: #059669;
    border-color: rgba(16,185,129,0.25);
}
.chip-online::before {
    content: '';
    width: 5px; height: 5px;
    background: var(--emerald);
    border-radius: 50%;
    animation: ping-emerald 2.4s ease-in-out infinite;
}
@keyframes ping-emerald {
    0%,100% { box-shadow: 0 0 0 0 rgba(16,185,129,0.5); }
    60%      { box-shadow: 0 0 0 4px rgba(16,185,129,0); }
}
.chip-stations {
    background: var(--indigo-pale);
    color: var(--indigo);
    border-color: rgba(79,70,229,0.2);
}
.chip-clock {
    font-family: var(--mono);
    font-size: 11px;
    color: var(--text);
    background: var(--surface);
    border: 1px solid var(--border-mid);
    padding: 5px 13px;
    border-radius: 20px;
    letter-spacing: 0.04em;
    font-weight: 500;
}

/* ─── MAIN ─── */
.main { padding: 24px; background: var(--bg); overflow-y: auto; }
.page-section { display: none; }
.page-section.active { display: block; animation: fadeUp 0.25s cubic-bezier(0.4,0,0.2,1); }
@keyframes fadeUp { from { opacity:0; transform:translateY(6px); } to { opacity:1; transform:translateY(0); } }

.alert {
    padding: 13px 17px; border-radius: var(--r-sm);
    font-size: 13px; font-weight: 500; margin-bottom: 18px;
    display: flex; align-items: center; gap: 10px; border: 1px solid;
}
.alert-success { background: var(--emerald-pale); border-color: rgba(16,185,129,0.25); color: #065F46; }
.alert-error   { background: var(--coral-pale); border-color: rgba(244,63,94,0.2); color: #9F1239; }

/* ─── STAT CARDS ─── */
.stats-row { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 26px; }

.stat-card {
    background: var(--surface);
    border-radius: var(--r-xl);
    padding: 22px 22px 20px;
    position: relative;
    overflow: hidden;
    transition: transform 0.25s cubic-bezier(0.4,0,0.2,1), box-shadow 0.25s ease;
    border: 1px solid var(--border);
}
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(79,70,229,0.1); }

.stat-stripe {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    opacity: 0.04;
    pointer-events: none;
    border-radius: var(--r-xl);
}
.stat-card:nth-child(1) .stat-stripe { background: radial-gradient(circle at 80% 20%, var(--indigo) 0%, transparent 60%); }
.stat-card:nth-child(2) .stat-stripe { background: radial-gradient(circle at 80% 20%, var(--amber) 0%, transparent 60%); }
.stat-card:nth-child(3) .stat-stripe { background: radial-gradient(circle at 80% 20%, var(--violet) 0%, transparent 60%); }

.stat-corner {
    position: absolute;
    top: -10px; right: -10px;
    width: 80px; height: 80px;
    border-radius: 50%;
    opacity: 0.08;
}
.stat-card:nth-child(1) .stat-corner { background: var(--indigo); }
.stat-card:nth-child(2) .stat-corner { background: var(--amber); }
.stat-card:nth-child(3) .stat-corner { background: var(--violet); }

.stat-row-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; }
.stat-icon-wrap {
    width: 40px; height: 40px; border-radius: var(--r-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
}
.stat-card:nth-child(1) .stat-icon-wrap { background: var(--indigo-pale); border: 1px solid rgba(79,70,229,0.15); }
.stat-card:nth-child(2) .stat-icon-wrap { background: var(--amber-pale); border: 1px solid rgba(245,158,11,0.2); }
.stat-card:nth-child(3) .stat-icon-wrap { background: var(--violet-pale); border: 1px solid rgba(124,58,237,0.15); }

.stat-badge {
    font-family: var(--mono);
    font-size: 8px; font-weight: 600;
    padding: 3px 9px; border-radius: 8px;
    letter-spacing: 0.1em; border: 1px solid;
}
.stat-card:nth-child(1) .stat-badge { background: var(--indigo-pale); color: var(--indigo); border-color: rgba(79,70,229,0.2); }
.stat-card:nth-child(2) .stat-badge { background: var(--amber-pale); color: #92400E; border-color: rgba(245,158,11,0.25); }
.stat-card:nth-child(3) .stat-badge { background: var(--violet-pale); color: var(--violet); border-color: rgba(124,58,237,0.2); }

.stat-num { font-family: var(--body); font-weight: 700; font-size: 48px; line-height: 1; letter-spacing: -0.05em; color: var(--text); margin-bottom: 4px; }
.stat-num sup { font-size: 16px; color: var(--text-muted); font-weight: 400; vertical-align: super; letter-spacing: 0; }
.stat-lbl { font-family: var(--mono); font-size: 9px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.14em; color: var(--text-muted); margin-top: 4px; }
.stat-datetime { font-family: var(--mono); font-size: 30px; font-weight: 500; letter-spacing: -0.01em; color: var(--text); line-height: 1; }
.stat-date { font-family: var(--mono); font-size: 11px; color: var(--text-muted); margin-top: 6px; margin-bottom: 2px; }

/* ─── SECTION BAR ─── */
.section-bar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
.section-heading { display: flex; align-items: baseline; gap: 10px; }
.section-heading h2 { font-family: var(--body); font-weight: 700; font-size: 20px; letter-spacing: -0.03em; color: var(--text); }
.section-count {
    font-family: var(--mono); font-size: 10px;
    background: var(--indigo-pale); border: 1px solid rgba(79,70,229,0.15);
    color: var(--indigo); padding: 2px 10px; border-radius: 20px; font-weight: 600;
}

.btn-add {
    display: inline-flex; align-items: center; gap: 7px;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    color: #fff; border: none; border-radius: var(--r-sm);
    padding: 10px 20px; font-weight: 600; font-size: 13.5px;
    cursor: pointer; transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
    font-family: var(--body); letter-spacing: -0.01em;
    box-shadow: 0 4px 14px rgba(79,70,229,0.3);
}
.btn-add:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(79,70,229,0.4); filter: brightness(1.05); }
.btn-add:active { transform: scale(0.97); }

/* ─── FORM BOX ─── */
.form-box {
    background: var(--surface);
    border: 1px solid var(--border-mid);
    border-radius: var(--r-xl);
    padding: 24px; margin-bottom: 20px;
    display: none; animation: fadeUp 0.22s ease;
    box-shadow: 0 4px 24px rgba(79,70,229,0.07);
}
.form-title {
    font-family: var(--body);
    font-weight: 700; font-size: 15px; color: var(--text);
    margin-bottom: 18px;
    display: flex; align-items: center; gap: 9px;
    letter-spacing: -0.02em;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border);
}
.form-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(170px,1fr)); gap: 13px; margin-bottom: 16px; }
.form-field { display: flex; flex-direction: column; gap: 5px; }
.form-label { font-family: var(--mono); font-size: 9px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text-muted); }

input[type=text], input[type=number], input[type=time], select {
    padding: 10px 14px;
    border-radius: var(--r-sm);
    border: 1.5px solid var(--border-mid);
    background: var(--bg);
    font-family: var(--body);
    font-size: 14px;
    color: var(--text);
    outline: none;
    transition: all 0.18s;
    -webkit-appearance: none;
    font-weight: 500;
}
input:focus, select:focus {
    border-color: var(--indigo-mid);
    background: var(--surface);
    box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
}
input::placeholder { color: var(--text-muted); font-weight: 400; }
select option { background: var(--surface); color: var(--text); }

.btn-save {
    background: var(--bg); color: var(--indigo);
    border: 1.5px solid var(--border-hi);
    padding: 10px 24px; border-radius: var(--r-sm);
    font-weight: 600; font-size: 13.5px;
    cursor: pointer; transition: all 0.18s ease;
    font-family: var(--body);
}
.btn-save:hover { background: var(--indigo); color: #fff; border-color: var(--indigo); box-shadow: 0 4px 14px rgba(79,70,229,0.3); }

/* ─── STATION CARDS ─── */
.stations-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap: 18px; }

.station-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    overflow: hidden;
    transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
    display: flex; flex-direction: column;
    position: relative;
}
.station-card:hover {
    border-color: var(--border-hi);
    transform: translateY(-3px);
    box-shadow: 0 12px 36px rgba(79,70,229,0.1);
}

.card-topbar {
    height: 56px;
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 18px;
    border-bottom: 1px solid var(--border);
    position: relative;
    overflow: hidden;
}
.card-topbar-online {
    background: linear-gradient(135deg, rgba(79,70,229,0.07) 0%, rgba(124,58,237,0.05) 100%);
}
.card-topbar-offline {
    background: var(--surface-2);
}

.card-name { font-family: var(--body); font-weight: 700; font-size: 15px; letter-spacing: -0.02em; color: var(--text); }
.card-slug { font-family: var(--mono); font-size: 9.5px; color: var(--text-muted); margin-top: 1px; }

.status-badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-family: var(--mono); font-size: 9px; font-weight: 600;
    padding: 4px 11px; border-radius: 10px;
    letter-spacing: 0.08em; border: 1px solid;
    white-space: nowrap; text-transform: uppercase;
}
.status-online { background: var(--emerald-pale); color: #065F46; border-color: rgba(16,185,129,0.25); }
.status-online::before { content: ''; width: 5px; height: 5px; background: var(--emerald); border-radius: 50%; animation: ping-emerald 2.4s infinite; }
.status-offline { background: var(--surface-2); color: var(--text-muted); border-color: var(--border); }
.status-offline::before { content: ''; width: 5px; height: 5px; background: #CBD5E1; border-radius: 50%; }

.card-body { padding: 16px 18px 0; flex: 1; display: flex; flex-direction: column; }

.card-divider { height: 1px; background: var(--border); margin: 0; }

.schedule-section { display: flex; justify-content: space-around; align-items: center; padding: 14px 0; gap: 8px; }
.schedule-item { display: flex; flex-direction: column; align-items: center; gap: 5px; flex: 1; }
.schedule-item label { font-family: var(--mono); font-size: 8px; font-weight: 600; color: var(--text-muted); letter-spacing: 0.14em; text-transform: uppercase; }
.time-picker {
    background: var(--indigo-pale);
    border: 1.5px solid rgba(79,70,229,0.15);
    border-radius: 10px;
    color: var(--indigo); font-weight: 700;
    font-size: 15px; font-family: var(--mono);
    padding: 7px 10px;
    cursor: pointer; text-align: center;
    letter-spacing: 0.02em;
    transition: all 0.18s;
}
.time-picker:focus { outline: none; border-color: var(--indigo-mid); box-shadow: 0 0 0 3px rgba(99,102,241,0.12); }
.schedule-sep { color: var(--indigo-soft); font-size: 16px; font-weight: 400; padding-top: 18px; opacity: 0.5; }

.card-footer-toolbar { display: flex; justify-content: space-between; align-items: center; padding: 12px 18px 16px; margin-top: auto; }
.system-actions { display: flex; gap: 8px; }

.btn-sys {
    width: 36px; height: 36px;
    display: flex; align-items: center; justify-content: center;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: var(--text-muted);
    font-size: 13px;
    cursor: pointer; transition: all 0.18s ease;
    text-decoration: none;
}
.btn-sys-edit:hover { color: #D97706; border-color: rgba(245,158,11,0.35); background: var(--amber-pale); }
.btn-sys-del:hover  { color: var(--coral); border-color: rgba(244,63,94,0.3); background: var(--coral-pale); }

.btn-power {
    display: inline-flex; align-items: center; gap: 8px;
    height: 38px; min-width: 92px; padding: 0 18px;
    border-radius: 12px; border: 1px solid transparent;
    font-weight: 700; font-size: 13px;
    font-family: var(--body);
    letter-spacing: 0.02em;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
    position: relative; overflow: hidden;
}
.btn-power i { font-size: 13px; transition: transform 0.22s ease; }
.btn-power:active { transform: scale(0.94); }

.btn-power.state-on {
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    color: #fff;
    border-color: transparent;
    box-shadow: 0 4px 14px rgba(79,70,229,0.3);
}
.btn-power.state-on:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(79,70,229,0.4); }

.btn-power.state-off {
    background: var(--surface-2);
    color: var(--text-muted);
    border-color: var(--border);
}
.btn-power.state-off:hover { background: var(--coral-pale); color: var(--coral); border-color: rgba(244,63,94,0.25); }

.btn-power.loading { pointer-events: none; opacity: 0.65; }
.btn-power.loading i { animation: spin 0.7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

/* ─── EMPTY STATE ─── */
.empty-state { text-align: center; padding: 80px 40px; }
.empty-icon { font-size: 50px; display: block; margin-bottom: 16px; animation: float 3.5s ease-in-out infinite; opacity: 0.55; }
@keyframes float { 0%,100%{transform:translateY(0);} 50%{transform:translateY(-8px);} }
.empty-state h3 { font-family: var(--body); font-weight: 600; font-size: 18px; color: var(--text-dim); margin-bottom: 5px; letter-spacing: -0.02em; }
.empty-state p { font-size: 14px; color: var(--text-muted); }

/* ─── ROBOT / DATA / SETTINGS PAGES ─── */
.robot-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    padding: 28px;
}
.robot-card h3 { font-family: var(--body); font-weight: 700; font-size: 17px; color: var(--text); margin-bottom: 18px; letter-spacing: -0.02em; }
.include-placeholder {
    background: var(--bg);
    border: 1.5px dashed var(--border-mid);
    border-radius: var(--r);
    padding: 48px 40px;
    text-align: center;
    font-family: var(--mono); font-size: 11.5px; color: var(--text-muted);
}

.data-placeholder {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    padding: 100px 40px;
    text-align: center;
}
.data-placeholder h3 { font-family: var(--body); font-weight: 700; font-size: 20px; color: var(--text-sec); margin: 14px 0 6px; letter-spacing: -0.02em; }
.data-placeholder p { font-size: 14px; color: var(--text-muted); }

/* ─── SETTINGS ─── */
.settings-section-label {
    font-family: var(--mono); font-size: 8.5px; font-weight: 600;
    text-transform: uppercase; letter-spacing: 0.2em; color: var(--text-muted);
    padding: 0 2px; margin: 24px 0 8px;
}
.settings-section-label:first-child { margin-top: 0; }
.settings-group {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    overflow: hidden;
}
.settings-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 18px;
    border-bottom: 1px solid var(--border);
    font-size: 14px; font-weight: 500;
    cursor: pointer; transition: all 0.16s ease;
    color: var(--text); letter-spacing: -0.01em;
}
.settings-item:last-child { border-bottom: none; }
.settings-item:hover { background: var(--indigo-pale); padding-left: 22px; }
.si-left { display: flex; align-items: center; gap: 12px; }
.si-icon {
    width: 32px; height: 32px;
    background: var(--surface-2); border: 1px solid var(--border);
    border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 15px;
}
.si-arrow { color: var(--text-muted); font-size: 15px; }
.si-danger { color: var(--coral) !important; }
.si-danger .si-icon { background: var(--coral-pale); border-color: rgba(244,63,94,0.15); }

/* ─── SCROLLBAR ─── */
::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--border-hi); border-radius: 4px; }
</style>
</head>
<body>
<div class="layout">

    <aside class="sidebar">
        <div class="logo-area">
            <div class="logo-row">
                <div class="logo-icon">🤖</div>
                <div>
                    <div class="logo-text">Robot<em>OS</em></div>
                    <div class="logo-ver">v2.4.1 · network hub</div>
                </div>
            </div>
        </div>

        <div class="nav-section">Main</div>
        <button class="nav-btn active" onclick="switchPage('hub-page','📡 Network Hub',this)">
            <span class="nav-icon">📡</span><span class="nav-txt">Hub</span><span class="nav-badge">LIVE</span>
        </button>
        <button class="nav-btn" onclick="switchPage('robot-page','🤖 Robot Control',this)">
            <span class="nav-icon">🤖</span><span class="nav-txt">Robot</span>
        </button>
        <button class="nav-btn" onclick="switchPage('data-page','📊 Analytics',this)">
            <span class="nav-icon">📊</span><span class="nav-txt">Data</span>
        </button>

        <div class="nav-divider"></div>
        <div class="nav-section">System</div>
        <button class="nav-btn" onclick="switchPage('settings-page','⚙️ Settings',this)">
            <span class="nav-icon">⚙️</span><span class="nav-txt">Settings</span>
        </button>

        <div class="sidebar-foot">
            <div class="mqtt-card">
                <div class="mqtt-head">
                    <div class="mqtt-dot"></div>
                    <span class="mqtt-label">CONNECTED</span>
                </div>
                <div class="mqtt-url">mqtt://localhost:1883</div>
            </div>
        </div>
    </aside>

    <header class="topbar">
        <div class="topbar-title" id="topbar-title">📡 Network Hub</div>
        <div class="topbar-right">
            <span class="tb-chip chip-online">ONLINE</span>
            <span class="tb-chip chip-stations" id="chip-stations">{{ $stations->count() }} Stations</span>
            <span class="tb-chip chip-clock" id="topbar-clock">00:00</span>
        </div>
    </header>

    <main class="main">

        <!-- HUB PAGE -->
        <section id="hub-page" class="page-section active">

            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">❌ {{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)<div>⚠️ {{ $error }}</div>@endforeach
                </div>
            @endif

            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-stripe"></div>
                    <div class="stat-corner"></div>
                    <div class="stat-row-top">
                        <div class="stat-icon-wrap">🤖</div>
                        <div class="stat-badge">LIVE</div>
                    </div>
                    <div class="stat-num" id="online-count">{{ $stations->where('status','ONLINE')->count() ?? 0 }}</div>
                    <div class="stat-lbl">Robots Online</div>
                </div>

                <div class="stat-card">
                    <div class="stat-stripe"></div>
                    <div class="stat-corner"></div>
                    <div class="stat-row-top">
                        <div class="stat-icon-wrap">🌡️</div>
                        <div class="stat-badge">AVG</div>
                    </div>
                    <div class="stat-num">{{ $avgTemp ?? 28 }}<sup>°C</sup></div>
                    <div class="stat-lbl">Temperature</div>
                </div>

                <div class="stat-card">
                    <div class="stat-stripe"></div>
                    <div class="stat-corner"></div>
                    <div class="stat-row-top">
                        <div class="stat-icon-wrap">🕐</div>
                        <div class="stat-badge">LIVE</div>
                    </div>
                    <div class="stat-datetime" id="live-time">--:--:--</div>
                    <div class="stat-date" id="live-date">--- -- -----</div>
                    <div class="stat-lbl">Date &amp; Time</div>
                </div>
            </div>

            <div class="section-bar">
                <div class="section-heading">
                    <h2>All Stations</h2>
                    <span class="section-count">{{ ($stations ?? collect())->count() }} total</span>
                </div>
                <button class="btn-add" onclick="toggleForm()">+ เพิ่มอุปกรณ์</button>
            </div>

            <div id="deviceForm" class="form-box">
                <div class="form-title">➕ เพิ่มสถานีใหม่</div>
                <form action="{{ route('stations.store') }}" method="POST">
                    @csrf
                    <div class="form-grid">
                        <div class="form-field">
                            <label class="form-label">ชื่อสถานี</label>
                            <input type="text" name="name" placeholder="เช่น TEST-002" required autocomplete="off">
                        </div>
                        <div class="form-field">
                            <label class="form-label">คำอธิบาย</label>
                            <input type="text" name="description" placeholder="รายละเอียดสถานี" autocomplete="off">
                        </div>
                        <div class="form-field">
                            <label class="form-label">โหมดการควบคุม</label>
                            <select name="control_type" id="deviceType" onchange="toggleTimer(this.value)">
                                <option value="toggle">เปิด-ปิด (Toggle)</option>
                                <option value="momentary">กดติด-ปล่อยดับ (Momentary)</option>
                            </select>
                        </div>
                        <div class="form-field" id="timerBox" style="display:none;">
                            <label class="form-label">ระยะเวลา (วินาที)</label>
                            <input type="number" name="duration" id="durationInput" placeholder="0">
                        </div>
                    </div>
                    <button type="submit" class="btn-save">➕ เพิ่มสถานีใหม่</button>
                </form>
            </div>

            @if(isset($stations) && $stations->count() > 0)
            <div class="stations-grid">
                @foreach($stations as $station)
                @php $isOnline = ($station->status ?? 'OFFLINE') === 'ONLINE'; @endphp
                <div class="station-card">
                    <div class="card-topbar {{ $isOnline ? 'card-topbar-online' : 'card-topbar-offline' }}">
                        <div>
                            <div class="card-name">{{ $station->name ?? 'No Name' }}</div>
                            <div class="card-slug">{{ $station->slug ?? '-' }}</div>
                        </div>
                        <span class="status-badge {{ $isOnline ? 'status-online' : 'status-offline' }}">
                            {{ $station->status ?? 'OFFLINE' }}
                        </span>
                    </div>

                    <div class="card-body">
                        <div class="schedule-section">
                            <div class="schedule-item">
                                <label>Auto Start</label>
                                <input type="time" name="start_time" value="{{ $station->start_time ?? '08:00' }}" class="time-picker">
                            </div>
                            <div class="schedule-sep">→</div>
                            <div class="schedule-item">
                                <label>Auto Stop</label>
                                <input type="time" name="end_time" value="{{ $station->end_time ?? '17:00' }}" class="time-picker">
                            </div>
                        </div>
                    </div>

                    <div class="card-divider"></div>

                    <div class="card-footer-toolbar">
                        <div class="system-actions">
                            <a href="{{ route('stations.edit', $station->id) }}" class="btn-sys btn-sys-edit" title="แก้ไข">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('stations.destroy', $station->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('ลบจริงไหม?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-sys btn-sys-del" title="ลบ">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>

                        <button type="button"
                                class="btn-power {{ $isOnline ? 'state-on' : 'state-off' }}"
                                data-route="{{ route('stations.toggle', $station->id) }}"
                                onclick="toggleDevice(this)">
                            <i class="fa-solid fa-power-off"></i>
                            <span>{{ $isOnline ? 'ON' : 'OFF' }}</span>
                        </button>
                    </div>

                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state">
                <span class="empty-icon">🛰️</span>
                <h3>ยังไม่มีสถานี</h3>
                <p>กดปุ่ม <strong>เพิ่มอุปกรณ์</strong> เพื่อเริ่มต้น</p>
            </div>
            @endif
        </section>

        <!-- ROBOT PAGE -->
        <section id="robot-page" class="page-section">
            <div class="robot-card">
                <h3>🤖 Robot Controller — Manual Mode</h3>
                <div class="include-placeholder">@include('stations.control')</div>
            </div>
        </section>

        <!-- DATA PAGE -->
        <section id="data-page" class="page-section">
            <div class="data-placeholder">
                <div class="empty-icon">📊</div>
                <h3>Analytics</h3>
                <p>ระบบกำลังประมวลผลข้อมูล...</p>
            </div>
        </section>

        <!-- SETTINGS PAGE -->
        <section id="settings-page" class="page-section">
            <div class="settings-section-label">บัญชีและโปรไฟล์</div>
            <div class="settings-group">
                <div class="settings-item"><div class="si-left"><div class="si-icon">👤</div> Profile Settings</div><span class="si-arrow">›</span></div>
                <div class="settings-item"><div class="si-left"><div class="si-icon">🔐</div> Authentication</div><span class="si-arrow">›</span></div>
            </div>

            <div class="settings-section-label">การเชื่อมต่อ</div>
            <div class="settings-group">
                <div class="settings-item"><div class="si-left"><div class="si-icon">📡</div> MQTT Config</div><span class="si-arrow">›</span></div>
                <div class="settings-item"><div class="si-left"><div class="si-icon">🌐</div> Network</div><span class="si-arrow">›</span></div>
                <div class="settings-item"><div class="si-left"><div class="si-icon">🔌</div> Device Defaults</div><span class="si-arrow">›</span></div>
            </div>

            <div class="settings-section-label">อื่นๆ</div>
            <div class="settings-group">
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="settings-item si-danger" style="width:100%;border:none;background:none;text-align:left;cursor:pointer;">
                        <div class="si-left"><div class="si-icon">🚪</div> Logout</div>
                        <span class="si-arrow">›</span>
                    </button>
                </form>
            </div>
        </section>

    </main>
</div>

<script>
(function tick() {
    const n = new Date();
    document.getElementById('topbar-clock').textContent =
        String(n.getHours()).padStart(2,'0') + ':' + String(n.getMinutes()).padStart(2,'0');
    setTimeout(tick, 1000);
})();

function updateClock() {
    const now = new Date();
    document.getElementById('live-time').textContent =
        String(now.getHours()).padStart(2,'0') + ':' +
        String(now.getMinutes()).padStart(2,'0') + ':' +
        String(now.getSeconds()).padStart(2,'0');
    document.getElementById('live-date').textContent =
        now.toLocaleDateString('th-TH', { day:'numeric', month:'long', year:'numeric' });
}
setInterval(updateClock, 1000);
updateClock();

function switchPage(id, title, btn) {
    document.querySelectorAll('.page-section').forEach(p => p.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    document.querySelectorAll('.nav-btn').forEach(n => n.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('topbar-title').textContent = title;
}

function toggleForm() {
    const f = document.getElementById('deviceForm');
    const open = f.style.display === 'block';
    f.style.display = open ? 'none' : 'block';
    if (!open) f.scrollIntoView({ behavior:'smooth', block:'nearest' });
}

function toggleTimer(val) {
    const box = document.getElementById('timerBox');
    const inp = document.getElementById('durationInput');
    if (val === 'timer') { box.style.display = 'block'; inp.required = true; }
    else { box.style.display = 'none'; inp.required = false; inp.value = ''; }
}

function toggleDevice(btn) {
    const card   = btn.closest('.station-card');
    const badge  = card.querySelector('.status-badge');
    const topbar = card.querySelector('.card-topbar');
    const label  = btn.querySelector('span');
    const icon   = btn.querySelector('i');
    const route  = btn.dataset.route;

    if (!route) { alert('❌ ไม่พบ route — กรุณารีเฟรชหน้า'); return; }

    btn.classList.add('loading');
    icon.className = 'fa-solid fa-circle-notch';

    fetch(route, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
    })
    .then(res => { if (!res.ok) throw new Error('HTTP ' + res.status); return res.json(); })
    .then(data => {
        if (!data.success) throw new Error('Toggle failed');
        const on = data.status === 'ONLINE';

        btn.classList.remove('loading', 'state-on', 'state-off');
        btn.classList.add(on ? 'state-on' : 'state-off');
        label.textContent = on ? 'ON' : 'OFF';
        badge.textContent = on ? 'ONLINE' : 'OFFLINE';
        badge.className   = 'status-badge ' + (on ? 'status-online' : 'status-offline');
        topbar.className  = 'card-topbar ' + (on ? 'card-topbar-online' : 'card-topbar-offline');
        icon.className    = 'fa-solid fa-power-off';

        const onlineCount = document.querySelectorAll('.btn-power.state-on').length;
        const el = document.getElementById('online-count');
        if (el) el.textContent = onlineCount;
    })
    .catch(err => {
        console.error('Toggle error:', err);
        btn.classList.remove('loading');
        icon.className = 'fa-solid fa-power-off';
        alert('❌ สั่งงานไม่สำเร็จ: ' + err.message);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('deviceType');
    if (sel) toggleTimer(sel.value);

    document.querySelectorAll('.stat-num').forEach(el => {
        const sup = el.querySelector('sup');
        const target = parseFloat(el.textContent);
        if (isNaN(target) || target === 0) return;
        let start = null;
        const step = ts => {
            if (!start) start = ts;
            const p = Math.min((ts - start) / 900, 1);
            const ease = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(ease * target);
            if (sup) el.appendChild(sup);
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });

    function saveStationSettings(id) {
        const startTime = document.getElementById(`start-${id}`).value;
        const endTime = document.getElementById(`end-${id}`).value;
        fetch('/stations/update-settings', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ id, start_time: startTime, end_time: endTime, is_auto: 1 })
        })
        .then(r => r.json())
        .then(d => console.log('Saved:', d))
        .catch(e => console.error('Error:', e));
    }
});
</script>
</body>
</html>