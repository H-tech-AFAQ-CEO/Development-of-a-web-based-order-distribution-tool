<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MediaAV — Auftragsportal</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/lucide.min.css">
<style>
  :root {
    --bg: #F0F4F8;
    --surface: #FFFFFF;
    --surface-2: #F7FAFC;
    --border: #E2E8F0;
    --border-light: #EDF2F7;
    --text-primary: #0F1923;
    --text-secondary: #4A5568;
    --text-muted: #A0AEC0;
    --accent: #1A6CF6;
    --accent-light: #EBF2FF;
    --accent-hover: #1558D6;
    --green: #0CAF72;
    --green-light: #E6FAF4;
    --yellow: #F5A623;
    --yellow-light: #FEF7E8;
    --red: #E53E3E;
    --red-light: #FFF5F5;
    --shadow-sm: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
    --shadow: 0 4px 16px rgba(0,0,0,0.07), 0 2px 6px rgba(0,0,0,0.04);
    --shadow-lg: 0 12px 40px rgba(0,0,0,0.10), 0 4px 12px rgba(0,0,0,0.05);
    --radius: 16px;
    --radius-sm: 10px;
    --radius-xs: 6px;
    --font: 'DM Sans', sans-serif;
    --font-mono: 'DM Mono', monospace;
    --transition: 0.18s cubic-bezier(0.4, 0, 0.2, 1);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  html { font-size: 16px; -webkit-font-smoothing: antialiased; }

  body {
    font-family: var(--font);
    background: var(--bg);
    color: var(--text-primary);
    min-height: 100vh;
    line-height: 1.5;
  }

  /* ---- UTILITY ---- */
  .hidden { display: none !important; }
  .flex { display: flex; }
  .items-center { align-items: center; }
  .gap-2 { gap: 8px; }
  .gap-3 { gap: 12px; }
  .gap-4 { gap: 16px; }

  /* ---- ICONS (SVG inline approach) ---- */
  .icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .icon svg { display: block; }

  /* ---- SCROLLBAR ---- */
  ::-webkit-scrollbar { width: 6px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }

  /* ========== LOGIN ========== */
  #login-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: linear-gradient(145deg, #E8F0FE 0%, #F0F4F8 50%, #E6EFFD 100%);
  }

  .login-card {
    background: var(--surface);
    border-radius: 24px;
    padding: 48px 40px;
    width: 100%;
    max-width: 420px;
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border-light);
    animation: fadeUp 0.4s ease;
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .login-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 40px;
  }

  .login-logo .logo-mark {
    width: 40px; height: 40px;
    background: var(--accent);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
  }

  .login-logo .logo-mark svg { color: white; }

  .login-logo-name {
    font-size: 20px;
    font-weight: 700;
    letter-spacing: -0.5px;
    color: var(--text-primary);
  }

  .login-title { font-size: 26px; font-weight: 700; letter-spacing: -0.5px; margin-bottom: 6px; }
  .login-subtitle { color: var(--text-secondary); font-size: 14px; margin-bottom: 32px; }

  .form-group { margin-bottom: 18px; }
  .form-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-secondary);
    margin-bottom: 7px;
    letter-spacing: 0.3px;
  }

  .input-wrap { position: relative; }
  .input-icon {
    position: absolute;
    left: 14px; top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
    pointer-events: none;
  }

  input[type="text"], input[type="password"], input[type="date"],
  input[type="number"], textarea, select {
    width: 100%;
    font-family: var(--font);
    font-size: 14px;
    color: var(--text-primary);
    background: var(--surface-2);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 11px 14px 11px 40px;
    outline: none;
    transition: border-color var(--transition), box-shadow var(--transition);
    -webkit-appearance: none;
  }

  input.no-icon, textarea.no-icon, select.no-icon {
    padding-left: 14px;
  }

  input:focus, textarea:focus, select:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(26,108,246,0.12);
    background: var(--surface);
  }

  textarea { resize: vertical; min-height: 120px; line-height: 1.6; }

  .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: var(--font);
    font-size: 14px;
    font-weight: 600;
    padding: 12px 22px;
    border-radius: 50px;
    border: none;
    cursor: pointer;
    transition: all var(--transition);
    text-decoration: none;
    white-space: nowrap;
    letter-spacing: 0.1px;
  }

  .btn-primary {
    background: var(--accent);
    color: white;
    box-shadow: 0 4px 14px rgba(26,108,246,0.35);
  }
  .btn-primary:hover { background: var(--accent-hover); box-shadow: 0 6px 18px rgba(26,108,246,0.4); transform: translateY(-1px); }
  .btn-primary:active { transform: translateY(0); }

  .btn-secondary {
    background: var(--surface);
    color: var(--text-primary);
    border: 1.5px solid var(--border);
    box-shadow: var(--shadow-sm);
  }
  .btn-secondary:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-light); }

  .btn-ghost {
    background: transparent;
    color: var(--text-secondary);
    padding: 8px 14px;
  }
  .btn-ghost:hover { background: var(--surface-2); color: var(--text-primary); }

  .btn-danger { background: var(--red); color: white; }
  .btn-danger:hover { background: #C53030; transform: translateY(-1px); }

  .btn-sm { font-size: 13px; padding: 8px 16px; }
  .btn-full { width: 100%; }

  .btn-green { background: var(--green); color: white; box-shadow: 0 4px 14px rgba(12,175,114,0.3); }
  .btn-green:hover { background: #0A9864; transform: translateY(-1px); }
  .btn-yellow { background: var(--yellow); color: white; box-shadow: 0 4px 14px rgba(245,166,35,0.3); }
  .btn-yellow:hover { background: #D9921F; transform: translateY(-1px); }
  .btn-red { background: var(--red); color: white; box-shadow: 0 4px 14px rgba(229,62,62,0.3); }
  .btn-red:hover { background: #C53030; transform: translateY(-1px); }

  .error-msg {
    font-size: 13px; color: var(--red);
    background: var(--red-light);
    padding: 10px 14px;
    border-radius: var(--radius-xs);
    margin-top: 12px;
    display: flex; align-items: center; gap: 8px;
    border: 1px solid rgba(229,62,62,0.2);
  }

  /* ========== APP SHELL ========== */
  #app { display: none; min-height: 100vh; flex-direction: column; }
  #app.active { display: flex; }

  .app-header {
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    padding: 0 24px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky; top: 0; z-index: 100;
    box-shadow: var(--shadow-sm);
  }

  .header-logo {
    display: flex; align-items: center; gap: 10px;
    text-decoration: none; color: var(--text-primary);
  }

  .header-logo .logo-mark {
    width: 34px; height: 34px;
    background: var(--accent);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
  }

  .header-logo .logo-name {
    font-size: 17px; font-weight: 700; letter-spacing: -0.4px;
  }

  .header-nav { display: flex; align-items: center; gap: 4px; }

  .nav-tab {
    display: flex; align-items: center; gap: 7px;
    font-size: 13.5px; font-weight: 500;
    padding: 7px 14px;
    border-radius: 50px;
    cursor: pointer;
    color: var(--text-secondary);
    border: none; background: transparent; font-family: var(--font);
    transition: all var(--transition);
  }
  .nav-tab:hover { background: var(--surface-2); color: var(--text-primary); }
  .nav-tab.active { background: var(--accent-light); color: var(--accent); font-weight: 600; }

  .header-right { display: flex; align-items: center; gap: 12px; }

  .user-badge {
    display: flex; align-items: center; gap: 9px;
    padding: 6px 14px 6px 8px;
    background: var(--surface-2);
    border-radius: 50px;
    border: 1px solid var(--border);
    font-size: 13px; font-weight: 500;
    color: var(--text-secondary);
  }

  .user-avatar {
    width: 30px; height: 30px;
    background: var(--accent);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; color: white;
  }

  /* ========== MAIN CONTENT ========== */
  .app-main {
    flex: 1;
    padding: 32px 24px;
    max-width: 960px;
    margin: 0 auto;
    width: 100%;
  }

  .page { display: none; animation: fadeIn 0.25s ease; }
  .page.active { display: block; }

  @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

  .page-header {
    margin-bottom: 28px;
    display: flex; align-items: flex-start; justify-content: space-between;
    gap: 16px; flex-wrap: wrap;
  }

  .page-title { font-size: 26px; font-weight: 700; letter-spacing: -0.5px; }
  .page-subtitle { font-size: 14px; color: var(--text-secondary); margin-top: 3px; }

  /* ========== CARDS ========== */
  .card {
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
  }

  .card-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--border-light);
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px;
  }

  .card-title { font-size: 15px; font-weight: 600; display: flex; align-items: center; gap: 9px; }
  .card-body { padding: 24px; }

  /* ========== ORDER CARD ========== */
  .order-card {
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    margin-bottom: 20px;
    overflow: hidden;
    transition: box-shadow var(--transition);
  }
  .order-card:hover { box-shadow: var(--shadow-lg); }

  .order-card-header {
    padding: 22px 24px 18px;
    border-bottom: 1px solid var(--border-light);
  }

  .order-title { font-size: 19px; font-weight: 700; letter-spacing: -0.3px; margin-bottom: 14px; }

  .order-meta { display: flex; flex-direction: column; gap: 8px; }

  .order-meta-row {
    display: flex; align-items: center; gap: 10px;
    font-size: 14px; color: var(--text-secondary);
  }

  .order-meta-row svg { color: var(--accent); flex-shrink: 0; }
  .order-meta-row strong { color: var(--text-primary); font-weight: 500; }

  .order-date-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--accent-light);
    color: var(--accent);
    font-size: 13px; font-weight: 600;
    padding: 7px 14px;
    border-radius: 50px;
    margin-top: 14px;
  }

  .order-card-costs {
    padding: 18px 24px;
    border-bottom: 1px solid var(--border-light);
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
  }

  .cost-item {
    background: var(--surface-2);
    border-radius: var(--radius-sm);
    padding: 12px 14px;
    border: 1px solid var(--border-light);
  }

  .cost-label { font-size: 11px; font-weight: 600; color: var(--text-muted); letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 4px; }
  .cost-value { font-size: 16px; font-weight: 700; color: var(--text-primary); }
  .cost-unit { font-size: 11px; color: var(--text-muted); font-weight: 400; }

  .order-card-actions {
    padding: 18px 24px;
    display: flex; gap: 10px; flex-wrap: wrap;
  }

  .response-btn {
    flex: 1; min-width: 90px;
    display: flex; flex-direction: column; align-items: center; gap: 10px;
    padding: 16px 12px;
    border-radius: var(--radius-sm);
    border: 2px solid transparent;
    cursor: pointer;
    font-family: var(--font);
    font-size: 13px; font-weight: 600;
    transition: all var(--transition);
    background: var(--surface-2);
    color: var(--text-secondary);
  }

  .response-btn .icon-circle {
    width: 48px; height: 48px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    transition: all var(--transition);
  }

  .response-btn.btn-yes .icon-circle { background: var(--green-light); }
  .response-btn.btn-yes:hover, .response-btn.btn-yes.selected {
    border-color: var(--green); background: var(--green-light); color: var(--green);
  }
  .response-btn.btn-yes:hover .icon-circle, .response-btn.btn-yes.selected .icon-circle {
    background: var(--green);
  }
  .response-btn.btn-yes:hover .icon-circle svg, .response-btn.btn-yes.selected .icon-circle svg { color: white; }

  .response-btn.btn-maybe .icon-circle { background: var(--yellow-light); }
  .response-btn.btn-maybe:hover, .response-btn.btn-maybe.selected {
    border-color: var(--yellow); background: var(--yellow-light); color: var(--yellow);
  }
  .response-btn.btn-maybe:hover .icon-circle, .response-btn.btn-maybe.selected .icon-circle {
    background: var(--yellow);
  }
  .response-btn.btn-maybe:hover .icon-circle svg, .response-btn.btn-maybe.selected .icon-circle svg { color: white; }

  .response-btn.btn-no .icon-circle { background: var(--red-light); }
  .response-btn.btn-no:hover, .response-btn.btn-no.selected {
    border-color: var(--red); background: var(--red-light); color: var(--red);
  }
  .response-btn.btn-no:hover .icon-circle, .response-btn.btn-no.selected .icon-circle {
    background: var(--red);
  }
  .response-btn.btn-no:hover .icon-circle svg, .response-btn.btn-no.selected .icon-circle svg { color: white; }

  /* default icon colors */
  .response-btn.btn-yes .icon-circle svg { color: var(--green); }
  .response-btn.btn-maybe .icon-circle svg { color: var(--yellow); }
  .response-btn.btn-no .icon-circle svg { color: var(--red); }

  /* ========== TABLE ========== */
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: 14px; }
  thead th {
    text-align: left; font-size: 11px; font-weight: 700;
    color: var(--text-muted); letter-spacing: 0.6px;
    text-transform: uppercase;
    padding: 12px 16px;
    border-bottom: 1.5px solid var(--border);
    background: var(--surface-2);
  }
  tbody tr { border-bottom: 1px solid var(--border-light); transition: background var(--transition); }
  tbody tr:hover { background: var(--surface-2); }
  tbody td { padding: 14px 16px; color: var(--text-secondary); }
  tbody td:first-child { color: var(--text-primary); font-weight: 500; }

  /* ========== STATUS BADGE ========== */
  .badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 12px; font-weight: 600;
    padding: 4px 10px;
    border-radius: 50px;
  }
  .badge-green { background: var(--green-light); color: var(--green); }
  .badge-yellow { background: var(--yellow-light); color: var(--yellow); }
  .badge-red { background: var(--red-light); color: var(--red); }
  .badge-blue { background: var(--accent-light); color: var(--accent); }
  .badge-gray { background: var(--border-light); color: var(--text-muted); }

  /* ========== MODAL ========== */
  .modal-overlay {
    position: fixed; inset: 0;
    background: rgba(15,25,35,0.55);
    z-index: 1000;
    display: flex; align-items: center; justify-content: center;
    padding: 20px;
    backdrop-filter: blur(4px);
    animation: fadeIn 0.2s ease;
  }

  .modal {
    background: var(--surface);
    border-radius: 20px;
    width: 100%; max-width: 560px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: var(--shadow-lg);
    animation: scaleIn 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
  }

  @keyframes scaleIn {
    from { opacity: 0; transform: scale(0.92); }
    to { opacity: 1; transform: scale(1); }
  }

  .modal-header {
    padding: 22px 24px;
    border-bottom: 1px solid var(--border-light);
    display: flex; align-items: center; justify-content: space-between;
    position: sticky; top: 0; background: var(--surface); z-index: 1;
    border-radius: 20px 20px 0 0;
  }

  .modal-title { font-size: 17px; font-weight: 700; letter-spacing: -0.3px; }
  .modal-body { padding: 24px; }
  .modal-footer {
    padding: 16px 24px;
    border-top: 1px solid var(--border-light);
    display: flex; gap: 10px; justify-content: flex-end;
  }

  .btn-icon {
    width: 34px; height: 34px;
    border-radius: 50%;
    border: none; background: var(--surface-2);
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    color: var(--text-secondary);
    transition: all var(--transition);
    flex-shrink: 0;
  }
  .btn-icon:hover { background: var(--border); color: var(--text-primary); }

  /* ========== FORM GRID ========== */
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .form-grid .full { grid-column: 1 / -1; }

  /* ========== STATS STRIP ========== */
  .stats-strip {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 14px; margin-bottom: 28px;
  }

  .stat-card {
    background: var(--surface);
    border-radius: var(--radius-sm);
    border: 1px solid var(--border);
    padding: 18px 20px;
    box-shadow: var(--shadow-sm);
  }

  .stat-label { font-size: 11px; font-weight: 700; color: var(--text-muted); letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 6px; }
  .stat-value { font-size: 28px; font-weight: 800; letter-spacing: -1px; color: var(--text-primary); }
  .stat-value.green { color: var(--green); }
  .stat-value.yellow { color: var(--yellow); }
  .stat-value.red { color: var(--red); }

  /* ========== EMPTY STATE ========== */
  .empty-state {
    text-align: center; padding: 60px 24px;
    color: var(--text-muted);
  }
  .empty-state .icon-wrap {
    width: 72px; height: 72px;
    background: var(--surface-2);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 18px;
    border: 1px solid var(--border);
  }
  .empty-state p { font-size: 15px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px; }
  .empty-state span { font-size: 13px; }

  /* ========== SECTION DIVIDER ========== */
  .section-label {
    font-size: 11px; font-weight: 700; color: var(--text-muted);
    letter-spacing: 0.8px; text-transform: uppercase;
    margin: 24px 0 12px;
  }

  /* ========== MOBILE ========== */
  .mobile-nav {
    display: none;
    position: fixed; bottom: 0; left: 0; right: 0;
    background: var(--surface);
    border-top: 1px solid var(--border);
    padding: 8px 4px calc(8px + env(safe-area-inset-bottom));
    z-index: 100;
    gap: 4px;
    box-shadow: 0 -4px 20px rgba(0,0,0,0.06);
  }

  .mobile-nav-btn {
    flex: 1; display: flex; flex-direction: column; align-items: center;
    gap: 4px; padding: 8px 6px;
    border-radius: var(--radius-sm);
    border: none; background: transparent; font-family: var(--font);
    font-size: 10px; font-weight: 600; color: var(--text-muted);
    cursor: pointer; transition: all var(--transition);
    letter-spacing: 0.3px;
  }
  .mobile-nav-btn:hover { color: var(--text-primary); }
  .mobile-nav-btn.active { color: var(--accent); }
  .mobile-nav-btn.active svg { color: var(--accent); }

  /* ========== SUCCESS TOAST ========== */
  .toast {
    position: fixed; bottom: 80px; left: 50%; transform: translateX(-50%) translateY(10px);
    background: var(--text-primary); color: white;
    padding: 12px 20px; border-radius: 50px;
    font-size: 13px; font-weight: 600;
    display: flex; align-items: center; gap: 8px;
    box-shadow: var(--shadow-lg);
    z-index: 9999;
    opacity: 0; transition: all 0.3s ease;
    white-space: nowrap;
  }
  .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

  /* Order text pre-wrap */
  .order-text {
    white-space: pre-wrap;
    font-size: 14.5px;
    line-height: 1.7;
    color: var(--text-secondary);
  }

  .divider { border: none; border-top: 1px solid var(--border-light); margin: 18px 0; }

  /* Action row */
  .action-row { display: flex; gap: 8px; align-items: center; }

  /* Confirm delete */
  .confirm-text { font-size: 14px; color: var(--text-secondary); margin-bottom: 20px; }
  .confirm-name { font-weight: 700; color: var(--text-primary); }

  /* Select order for responses */
  .select-wrap { position: relative; }
  .select-wrap svg {
    position: absolute; right: 12px; top: 50%;
    transform: translateY(-50%); pointer-events: none;
    color: var(--text-muted);
  }

  select { padding-right: 36px !important; }

  /* Response table badge icon */
  .resp-icon { width: 20px; height: 20px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }

  @media (max-width: 768px) {
    .app-header { padding: 0 16px; }
    .header-nav { display: none; }
    .app-main { padding: 20px 16px 90px; }
    .mobile-nav { display: flex; }
    .form-grid { grid-template-columns: 1fr; }
    .stats-strip { grid-template-columns: 1fr; gap: 10px; }
    .order-card-costs { grid-template-columns: 1fr 1fr; }
    .login-card { padding: 36px 24px; }
    .page-header { flex-direction: column; align-items: flex-start; }
    .header-right .user-badge { display: none; }
  }

  @media (max-width: 480px) {
    .order-card-costs { grid-template-columns: 1fr; }
    .response-btn { padding: 12px 8px; }
  }

  .text-muted { color: var(--text-muted); }
  .text-sm { font-size: 13px; }
  .mt-2 { margin-top: 8px; }
  .mb-3 { margin-bottom: 12px; }
  .mb-4 { margin-bottom: 16px; }

  /* order description full-width cost */
  .cost-full { grid-column: 1 / -1; }
</style>
</head>
<body>

<!-- ===== LOGIN PAGE ===== -->
<div id="login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="logo-mark">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
      </div>
      <span class="login-logo-name">MEDIA<span style="color:var(--accent)">AV</span></span>
    </div>
    <h1 class="login-title">Willkommen</h1>
    <p class="login-subtitle">Melden Sie sich an, um fortzufahren.</p>
    <form id="login-form" onsubmit="handleLogin(event)">
      <div class="form-group">
        <label class="form-label">Benutzername</label>
        <div class="input-wrap">
          <span class="input-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </span>
          <input type="text" id="login-username" placeholder="Benutzername eingeben" required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Passwort</label>
        <div class="input-wrap">
          <span class="input-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          </span>
          <input type="password" id="login-password" placeholder="Passwort eingeben" required>
        </div>
      </div>
      <div id="login-error" class="error-msg hidden">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <span>Ungültige Anmeldedaten. Bitte erneut versuchen.</span>
      </div>
      <button type="submit" class="btn btn-primary btn-full" style="margin-top:24px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
        Anmelden
      </button>
    </form>
  </div>
</div>

<!-- ===== APP ===== -->
<div id="app">
  <header class="app-header">
    <a class="header-logo" href="#" onclick="return false">
      <div class="logo-mark">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
      </div>
      <span class="logo-name">MEDIA<span style="color:var(--accent)">AV</span></span>
    </a>

    <nav class="header-nav" id="desktop-nav">
      <!-- tabs injected by JS -->
    </nav>

    <div class="header-right">
      <div class="user-badge" id="user-badge">
        <div class="user-avatar" id="user-avatar-initials">A</div>
        <span id="user-badge-name">Admin</span>
      </div>
      <button class="btn btn-ghost btn-sm" onclick="logout()" title="Abmelden">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      </button>
    </div>
  </header>

  <main class="app-main">
    <!-- ---- AUFTRÄGE (Employee view) ---- -->
    <div class="page" id="page-auftraege">
      <div class="page-header">
        <div>
          <h1 class="page-title">Aufträge</h1>
          <p class="page-subtitle">Aktuelle Aufträge und Einsätze</p>
        </div>
      </div>
      
      <!-- Employee Statistics -->
      <div class="stats-strip" id="employee-stats"></div>
      
      <div id="orders-list"></div>
    </div>

    <!-- ---- ADMIN: AUFTRÄGE VERWALTEN ---- -->
    <div class="page" id="page-admin-orders">
      <div class="page-header">
        <div>
          <h1 class="page-title">Aufträge verwalten</h1>
          <p class="page-subtitle">Alle Aufträge erstellen und bearbeiten</p>
        </div>
        <button class="btn btn-primary" onclick="openOrderModal()">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Neuer Auftrag
        </button>
      </div>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Titel</th>
                <th>Datum</th>
                <th>Status</th>
                <th>Aktionen</th>
              </tr>
            </thead>
            <tbody id="admin-orders-table"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ---- ADMIN: ANTWORTEN ---- -->
    <div class="page" id="page-admin-responses">
      <div class="page-header">
        <div>
          <h1 class="page-title">Mitarbeiter-Antworten</h1>
          <p class="page-subtitle">Übersicht aller Rückmeldungen</p>
        </div>
        <button class="btn btn-secondary btn-sm" onclick="exportCSV()">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          CSV Export
        </button>
      </div>

      <div class="stats-strip" id="responses-stats"></div>

      <div class="form-group mb-4" style="max-width:320px;">
        <label class="form-label">Auftrag filtern</label>
        <div class="select-wrap">
          <select id="response-filter" class="no-icon" onchange="renderResponsesTable()">
            <option value="">Alle Aufträge</option>
          </select>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
      </div>

      <div class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Mitarbeiter</th>
                <th>Auftrag</th>
                <th>Antwort</th>
                <th>Datum</th>
              </tr>
            </thead>
            <tbody id="responses-table"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ---- ADMIN: BENUTZER ---- -->
    <div class="page" id="page-admin-users">
      <div class="page-header">
        <div>
          <h1 class="page-title">Benutzerverwaltung</h1>
          <p class="page-subtitle">Mitarbeiter-Zugänge verwalten</p>
        </div>
        <button class="btn btn-primary" onclick="openUserModal()">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Neuer Benutzer
        </button>
      </div>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Benutzername</th>
                <th>Rolle</th>
                <th>Aktionen</th>
              </tr>
            </thead>
            <tbody id="users-table"></tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

  <!-- Mobile nav -->
  <nav class="mobile-nav" id="mobile-nav"></nav>
</div>

<!-- ===== MODALS ===== -->

<!-- Order Modal -->
<div class="modal-overlay hidden" id="order-modal-overlay" onclick="closeOrderModal(event)">
  <div class="modal">
    <div class="modal-header">
      <h2 class="modal-title" id="order-modal-title">Neuer Auftrag</h2>
      <button class="btn-icon" onclick="closeOrderModal()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="modal-body">
      <form id="order-form" onsubmit="saveOrder(event)">
        <div class="form-group">
          <label class="form-label">Auftragsbeschreibung</label>
          <textarea id="f-desc" class="no-icon" placeholder="z.B. Montage LED Wall&#10;Material wird gestellt&#10;2 Monteure benötigt" required></textarea>
        </div>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Startdatum</label>
            <div class="input-wrap">
              <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
              <input type="date" id="f-start" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Enddatum</label>
            <div class="input-wrap">
              <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
              <input type="date" id="f-end" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Stundensatz (€)</label>
            <div class="input-wrap">
              <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
              <input type="number" id="f-hourly" placeholder="z.B. 20" step="0.01" min="0">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Fahrtkosten (€/km)</label>
            <div class="input-wrap">
              <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></span>
              <input type="number" id="f-travel" placeholder="z.B. 0.30" step="0.01" min="0">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Verpflegung (€)</label>
            <div class="input-wrap">
              <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg></span>
              <input type="number" id="f-meal" placeholder="z.B. 25" step="0.01" min="0">
            </div>
          </div>
        </div>
        <hr class="divider">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Freitext-Label 1</label>
            <input type="text" id="f-free1-label" class="no-icon" placeholder="z.B. Unterkunft">
          </div>
          <div class="form-group">
            <label class="form-label">Freitext-Wert 1</label>
            <input type="text" id="f-free1-val" class="no-icon" placeholder="z.B. Hotel gebucht">
          </div>
          <div class="form-group">
            <label class="form-label">Freitext-Label 2</label>
            <input type="text" id="f-free2-label" class="no-icon" placeholder="z.B. Werkzeug">
          </div>
          <div class="form-group">
            <label class="form-label">Freitext-Wert 2</label>
            <input type="text" id="f-free2-val" class="no-icon" placeholder="z.B. wird mitgebracht">
          </div>
        </div>
        <input type="hidden" id="f-order-id">
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeOrderModal()">Abbrechen</button>
      <button class="btn btn-primary" onclick="document.getElementById('order-form').dispatchEvent(new Event('submit'))">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
        Speichern
      </button>
    </div>
  </div>
</div>

<!-- User Modal -->
<div class="modal-overlay hidden" id="user-modal-overlay" onclick="closeUserModal(event)">
  <div class="modal">
    <div class="modal-header">
      <h2 class="modal-title" id="user-modal-title">Neuer Benutzer</h2>
      <button class="btn-icon" onclick="closeUserModal()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="modal-body">
      <form id="user-form" onsubmit="saveUser(event)">
        <div class="form-group">
          <label class="form-label">Anzeigename</label>
          <div class="input-wrap">
            <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
            <input type="text" id="u-name" placeholder="z.B. Alexander Müller" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Benutzername</label>
          <div class="input-wrap">
            <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"/></svg></span>
            <input type="text" id="u-username" placeholder="z.B. alexander" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Passwort</label>
          <div class="input-wrap">
            <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
            <input type="password" id="u-password" placeholder="Passwort festlegen">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Rolle</label>
          <div class="select-wrap">
            <select id="u-role" class="no-icon">
              <option value="user">Mitarbeiter</option>
              <option value="admin">Administrator</option>
            </select>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
          </div>
        </div>
        <input type="hidden" id="u-id">
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeUserModal()">Abbrechen</button>
      <button class="btn btn-primary" onclick="document.getElementById('user-form').dispatchEvent(new Event('submit'))">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
        Speichern
      </button>
    </div>
  </div>
</div>

<!-- Confirm Delete Modal -->
<div class="modal-overlay hidden" id="confirm-modal-overlay">
  <div class="modal" style="max-width:420px;">
    <div class="modal-header">
      <h2 class="modal-title">Löschen bestätigen</h2>
      <button class="btn-icon" onclick="closeConfirmModal()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="modal-body">
      <p class="confirm-text" id="confirm-text">Soll dieser Eintrag wirklich gelöscht werden?</p>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeConfirmModal()">Abbrechen</button>
      <button class="btn btn-danger" id="confirm-action-btn">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
        Endgültig löschen
      </button>
    </div>
  </div>
</div>

<!-- Toast -->
<div class="toast" id="toast"></div>

<script>
// ============================================================
//  API CLIENT (PHP Backend)
// ============================================================
const API = {
  request: async function(action, data = null, method = 'POST') {
    try {
      const response = await fetch('api.php?action=' + action, {
        method: method,
        headers: {
          'Content-Type': 'application/json',
        },
        body: data ? JSON.stringify(data) : null
      });
      
      const result = await response.json();
      
      if (!response.ok) {
        throw new Error(result.error || 'Request failed');
      }
      
      return result;
    } catch (error) {
      console.error('API Error:', error);
      throw error;
    }
  },
  
  login: async (username, password) => {
    return await API.request('login', { username, password });
  },
  
  logout: async () => {
    return await API.request('logout');
  },
  
  checkSession: async () => {
    return await API.request('check_session');
  },
  
  getUsers: async () => {
    return await API.request('get_users');
  },
  
  saveUser: async (userData) => {
    return await API.request('save_user', userData);
  },
  
  deleteUser: async (id) => {
    return await API.request('delete_user', { id });
  },
  
  getOrders: async () => {
    return await API.request('get_orders');
  },
  
  saveOrder: async (orderData) => {
    return await API.request('save_order', orderData);
  },
  
  deleteOrder: async (id) => {
    return await API.request('delete_order', { id });
  },
  
  getResponses: async () => {
    return await API.request('get_responses');
  },
  
  saveResponse: async (orderId, response) => {
    return await API.request('save_response', { order_id: orderId, response });
  }
};

// ============================================================
//  AUTH
// ============================================================
let currentUser = null;

async function handleLogin(e) {
  e.preventDefault();
  const username = document.getElementById('login-username').value.trim();
  const password = document.getElementById('login-password').value;
  
  try {
    const result = await API.login(username, password);
    if (result.success) {
      currentUser = result.user;
      showApp();
    }
  } catch (error) {
    document.getElementById('login-error').classList.remove('hidden');
  }
}

async function logout() {
  try {
    await API.logout();
  } catch (error) {
    console.error('Logout error:', error);
  }
  
  currentUser = null;
  document.getElementById('app').classList.remove('active');
  document.getElementById('login-page').style.display = 'flex';
  document.getElementById('login-username').value = '';
  document.getElementById('login-password').value = '';
  document.getElementById('login-error').classList.add('hidden');
}

async function restoreSession() {
  try {
    const result = await API.checkSession();
    if (result.success) {
      currentUser = result.user;
      return true;
    }
  } catch (error) {
    console.error('Session check failed:', error);
  }
  return false;
}

// ============================================================
//  APP SHELL
// ============================================================
async function showApp() {
  document.getElementById('login-page').style.display = 'none';
  document.getElementById('app').classList.add('active');
  buildNav();
  const initials = currentUser.name.split(' ').map(w => w[0]).join('').toUpperCase().slice(0,2);
  document.getElementById('user-avatar-initials').textContent = initials;
  document.getElementById('user-badge-name').textContent = currentUser.name;
  if (currentUser.role === 'admin') {
    showPage('admin-orders');
  } else {
    showPage('auftraege');
  }
}

const ADMIN_TABS = [
  { id: 'admin-orders', label: 'Aufträge', icon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>` },
  { id: 'admin-responses', label: 'Antworten', icon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>` },
  { id: 'admin-users', label: 'Benutzer', icon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>` },
];

const USER_TABS = [
  { id: 'auftraege', label: 'Aufträge', icon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>` },
];

function buildNav() {
  const tabs = currentUser.role === 'admin' ? ADMIN_TABS : USER_TABS;
  const desktopNav = document.getElementById('desktop-nav');
  const mobileNav = document.getElementById('mobile-nav');
  desktopNav.innerHTML = '';
  mobileNav.innerHTML = '';

  tabs.forEach(tab => {
    // desktop
    const btn = document.createElement('button');
    btn.className = 'nav-tab';
    btn.id = 'nav-' + tab.id;
    btn.innerHTML = tab.icon + tab.label;
    btn.onclick = () => showPage(tab.id);
    desktopNav.appendChild(btn);

    // mobile
    const mbtn = document.createElement('button');
    mbtn.className = 'mobile-nav-btn';
    mbtn.id = 'mnav-' + tab.id;
    mbtn.innerHTML = tab.icon + `<span>${tab.label}</span>`;
    mbtn.onclick = () => showPage(tab.id);
    mobileNav.appendChild(mbtn);
  });
}

async function showPage(id) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-tab, .mobile-nav-btn').forEach(b => b.classList.remove('active'));

  const page = document.getElementById('page-' + id);
  if (page) page.classList.add('active');
  const navBtn = document.getElementById('nav-' + id);
  if (navBtn) navBtn.classList.add('active');
  const mnavBtn = document.getElementById('mnav-' + id);
  if (mnavBtn) mnavBtn.classList.add('active');

  if (id === 'auftraege') await renderOrders();
  if (id === 'admin-orders') await renderAdminOrders();
  if (id === 'admin-responses') await renderResponses();
  if (id === 'admin-users') await renderUsers();
}

// ============================================================
//  HELPERS
// ============================================================
function uid() { return 'id_' + Math.random().toString(36).slice(2,10); }

function fmtDate(str) {
  if (!str) return '';
  const [y, m, d] = str.split('-');
  return `${d}.${m}.${y}`;
}

function showToast(msg, isError = false) {
  const t = document.getElementById('toast');
  t.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">${isError ? '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>' : '<polyline points="20 6 9 17 4 12"/>'}</svg> ${msg}`;
  t.style.background = isError ? 'var(--red)' : 'var(--text-primary)';
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2800);
}

// ============================================================
//  EMPLOYEE ORDER VIEW
// ============================================================
async function renderOrders() {
  try {
    const [ordersResult, responsesResult] = await Promise.all([
      API.getOrders(),
      API.getResponses()
    ]);
    
    const orders = ordersResult;
    const responses = responsesResult;
    const container = document.getElementById('orders-list');

    if (!orders.length) {
      container.innerHTML = `<div class="empty-state">
        <div class="icon-wrap"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--text-muted)"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <p>Keine Aufträge vorhanden</p>
        <span>Neue Aufträge werden hier angezeigt.</span>
      </div>`;
      document.getElementById('employee-stats').innerHTML = '';
      return;
    }

    container.innerHTML = orders.map(order => {
      const myResp = responses.find(r => r.user_id === currentUser.id && r.order_id === order.id);
      return buildOrderCard(order, myResp);
    }).join('');
    
    // Render employee statistics
    renderEmployeeStats(orders, responses);
  } catch (error) {
    showToast('Fehler beim Laden der Aufträge', true);
  }
}

function renderEmployeeStats(orders, responses) {
  const myResponses = responses.filter(r => r.user_id === currentUser.id);
  const yes = myResponses.filter(r => r.response === 'yes').length;
  const maybe = myResponses.filter(r => r.response === 'maybe').length;
  const no = myResponses.filter(r => r.response === 'no').length;
  const total = myResponses.length;
  const pending = orders.length - total;
  
  document.getElementById('employee-stats').innerHTML = `
    <div class="stat-card">
      <div class="stat-label">Gesamt Aufträge</div>
      <div class="stat-value">${orders.length}</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Ja, dabei</div>
      <div class="stat-value green">${yes}</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Eventuell</div>
      <div class="stat-value yellow">${maybe}</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Nein, raus</div>
      <div class="stat-value red">${no}</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Ausstehend</div>
      <div class="stat-value">${pending}</div>
    </div>
  `;
}

function buildOrderCard(order, myResp) {
  const costs = [];
  if (order.hourly) costs.push(`<div class="cost-item"><div class="cost-label">Stundensatz</div><div class="cost-value">${order.hourly} €<span class="cost-unit"> / Std.</span></div></div>`);
  if (order.travel) costs.push(`<div class="cost-item"><div class="cost-label">Fahrtkosten</div><div class="cost-value">${order.travel} €<span class="cost-unit"> / km</span></div></div>`);
  if (order.meal) costs.push(`<div class="cost-item"><div class="cost-label">Verpflegung</div><div class="cost-value">${order.meal} €</div></div>`);
  if (order.free1_label && order.free1_val) costs.push(`<div class="cost-item"><div class="cost-label">${order.free1_label}</div><div class="cost-value" style="font-size:14px">${order.free1_val}</div></div>`);
  if (order.free2_label && order.free2_val) costs.push(`<div class="cost-item"><div class="cost-label">${order.free2_label}</div><div class="cost-value" style="font-size:14px">${order.free2_val}</div></div>`);

  // selected states
  const selYes = myResp && myResp.response === 'yes' ? 'selected' : '';
  const selMaybe = myResp && myResp.response === 'maybe' ? 'selected' : '';
  const selNo = myResp && myResp.response === 'no' ? 'selected' : '';

  return `
  <div class="order-card">
    <div class="order-card-header">
      <div class="order-title">${order.title || 'Auftrag'}</div>
      <div class="order-text">${escHtml(order.description)}</div>
      <div class="order-date-badge">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        ${fmtDate(order.start_date)} — ${fmtDate(order.end_date)}
      </div>
    </div>
    ${costs.length ? `<div class="order-card-costs">${costs.join('')}</div>` : ''}
    <div class="order-card-actions">
      <button class="response-btn btn-yes ${selYes}" onclick="respondOrder('${order.id}','yes',this)">
        <div class="icon-circle">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        Ja, bin dabei
      </button>
      <button class="response-btn btn-maybe ${selMaybe}" onclick="respondOrder('${order.id}','maybe',this)">
        <div class="icon-circle">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        Eventuell
      </button>
      <button class="response-btn btn-no ${selNo}" onclick="respondOrder('${order.id}','no',this)">
        <div class="icon-circle">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </div>
        Nein, bin raus
      </button>
    </div>
  </div>`;
}

async function respondOrder(orderId, response, btn) {
  // Show confirmation dialog
  const labels = { yes: 'Ja, bin dabei', maybe: 'Eventuell', no: 'Nein, bin raus' };
  const confirmMessage = `Sind Sie sicher, dass Sie auf diesen Auftrag mit "${labels[response]}" antworten möchten?`;
  
  if (!confirm(confirmMessage)) {
    return; // User cancelled
  }
  
  try {
    await API.saveResponse(orderId, response);
    
    // update UI buttons
    const card = btn.closest('.order-card');
    card.querySelectorAll('.response-btn').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    
    showToast('Antwort gespeichert: ' + labels[response]);
    
    // Refresh the orders to show updated statistics
    await renderOrders();
  } catch (error) {
    showToast('Fehler beim Speichern der Antwort', true);
  }
}

function escHtml(str) {
  return (str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\n/g,'<br>');
}

// ============================================================
//  ADMIN: ORDERS
// ============================================================
async function renderAdminOrders() {
  try {
    const orders = await API.getOrders();
    const tbody = document.getElementById('admin-orders-table');
    if (!orders.length) {
      tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;padding:40px;color:var(--text-muted)">Noch keine Aufträge vorhanden.</td></tr>`;
      return;
    }
    tbody.innerHTML = orders.map(o => `
      <tr>
        <td>${o.title || '—'}</td>
        <td style="color:var(--text-muted);font-size:13px">${fmtDate(o.start_date)} – ${fmtDate(o.end_date)}</td>
        <td><span class="badge badge-blue">Aktiv</span></td>
        <td>
          <div class="action-row">
            <button class="btn btn-secondary btn-sm" onclick="openOrderModal('${o.id}')">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              Bearbeiten
            </button>
            <button class="btn-icon" onclick="confirmDeleteOrder('${o.id}','${escHtml(o.title || 'Auftrag')}')">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
            </button>
          </div>
        </td>
      </tr>
    `).join('');
  } catch (error) {
    showToast('Fehler beim Laden der Aufträge', true);
  }
}

let editingOrderId = null;

function openOrderModal(orderId) {
  editingOrderId = orderId || null;
  const modal = document.getElementById('order-modal-overlay');
  const titleEl = document.getElementById('order-modal-title');

  if (orderId) {
    // Load order data for editing
    API.getOrders().then(orders => {
      const o = orders.find(x => x.id === orderId);
      if (!o) return;
      titleEl.textContent = 'Auftrag bearbeiten';
      document.getElementById('f-desc').value = o.description || '';
      document.getElementById('f-start').value = o.start_date || '';
      document.getElementById('f-end').value = o.end_date || '';
      document.getElementById('f-hourly').value = o.hourly || '';
      document.getElementById('f-travel').value = o.travel || '';
      document.getElementById('f-meal').value = o.meal || '';
      document.getElementById('f-free1-label').value = o.free1_label || '';
      document.getElementById('f-free1-val').value = o.free1_val || '';
      document.getElementById('f-free2-label').value = o.free2_label || '';
      document.getElementById('f-free2-val').value = o.free2_val || '';
      document.getElementById('f-order-id').value = orderId;
    });
  } else {
    titleEl.textContent = 'Neuer Auftrag';
    document.getElementById('order-form').reset();
    document.getElementById('f-order-id').value = '';
  }
  modal.classList.remove('hidden');
}

function closeOrderModal(e) {
  if (e && e.target !== document.getElementById('order-modal-overlay')) return;
  document.getElementById('order-modal-overlay').classList.add('hidden');
}

async function saveOrder(e) {
  e.preventDefault();
  const desc = document.getElementById('f-desc').value.trim();
  const startDate = document.getElementById('f-start').value;
  const endDate = document.getElementById('f-end').value;
  // Extract title from first line of desc
  const title = desc.split('\n')[0].slice(0, 60);

  const orderData = {
    id: document.getElementById('f-order-id').value,
    desc, startDate, endDate, title,
    hourly: document.getElementById('f-hourly').value,
    travel: document.getElementById('f-travel').value,
    meal: document.getElementById('f-meal').value,
    free1Label: document.getElementById('f-free1-label').value,
    free1Val: document.getElementById('f-free1-val').value,
    free2Label: document.getElementById('f-free2-label').value,
    free2Val: document.getElementById('f-free2-val').value,
  };

  try {
    await API.saveOrder(orderData);
    document.getElementById('order-modal-overlay').classList.add('hidden');
    await renderAdminOrders();
    showToast(orderData.id ? 'Auftrag aktualisiert' : 'Auftrag erstellt');
  } catch (error) {
    showToast('Fehler beim Speichern des Auftrags', true);
  }
}

let pendingDeleteFn = null;

function confirmDeleteOrder(id, name) {
  document.getElementById('confirm-text').innerHTML = `Auftrag <span class="confirm-name">"${name}"</span> wirklich löschen? Alle Antworten werden ebenfalls gelöscht.`;
  pendingDeleteFn = async () => {
    try {
      await API.deleteOrder(id);
      closeConfirmModal();
      await renderAdminOrders();
      showToast('Auftrag gelöscht');
    } catch (error) {
      showToast('Fehler beim Löschen des Auftrags', true);
    }
  };
  document.getElementById('confirm-action-btn').onclick = pendingDeleteFn;
  document.getElementById('confirm-modal-overlay').classList.remove('hidden');
}

function closeConfirmModal() {
  document.getElementById('confirm-modal-overlay').classList.add('hidden');
  pendingDeleteFn = null;
}

// ============================================================
//  ADMIN: RESPONSES
// ============================================================
async function renderResponses() {
  try {
    const [responses, orders] = await Promise.all([
      API.getResponses(),
      API.getOrders()
    ]);
    
    // populate filter
    const filter = document.getElementById('response-filter');
    filter.innerHTML = '<option value="">Alle Aufträge</option>' +
      orders.map(o => `<option value="${o.id}">${o.title || o.id}</option>`).join('');
    renderResponsesTable();
    renderResponseStats();
  } catch (error) {
    showToast('Fehler beim Laden der Antworten', true);
  }
}

async function renderResponseStats() {
  try {
    const responses = await API.getResponses();
    const yes = responses.filter(r => r.response === 'yes').length;
    const maybe = responses.filter(r => r.response === 'maybe').length;
    const no = responses.filter(r => r.response === 'no').length;
    document.getElementById('responses-stats').innerHTML = `
      <div class="stat-card"><div class="stat-label">Ja, dabei</div><div class="stat-value green">${yes}</div></div>
      <div class="stat-card"><div class="stat-label">Eventuell</div><div class="stat-value yellow">${maybe}</div></div>
      <div class="stat-card"><div class="stat-label">Nein, raus</div><div class="stat-value red">${no}</div></div>
    `;
  } catch (error) {
    console.error('Error loading stats:', error);
  }
}

async function renderResponsesTable() {
  try {
    const responses = await API.getResponses();
    const filterVal = document.getElementById('response-filter').value;

    let filtered = responses;
    if (filterVal) filtered = filtered.filter(r => r.order_id === filterVal);

    const tbody = document.getElementById('responses-table');
    if (!filtered.length) {
      tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;padding:40px;color:var(--text-muted)">Keine Antworten vorhanden.</td></tr>`;
      return;
    }

    const respConfig = {
      yes:   { label: 'Ja, dabei',   cls: 'badge-green', icon: `<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>` },
      maybe: { label: 'Eventuell',   cls: 'badge-yellow', icon: `<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>` },
      no:    { label: 'Nein, raus',  cls: 'badge-red', icon: `<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>` },
    };

    tbody.innerHTML = filtered.map(r => {
      const cfg = respConfig[r.response] || { label: r.response, cls: 'badge-gray', icon: '' };
      return `<tr>
        <td>${r.user_name || r.user_id}</td>
        <td style="color:var(--text-muted)">${r.order_title || '—'}</td>
        <td><span class="badge ${cfg.cls}" style="gap:5px">${cfg.icon} ${cfg.label}</span></td>
        <td style="color:var(--text-muted);font-size:13px">${fmtDate(r.date)}</td>
      </tr>`;
    }).join('');
  } catch (error) {
    showToast('Fehler beim Laden der Antwort-Tabelle', true);
  }
}

async function exportCSV() {
  try {
    const responses = await API.getResponses();
    const labels = { yes: 'Ja, dabei', maybe: 'Eventuell', no: 'Nein, raus' };
    const rows = [['Mitarbeiter', 'Auftrag', 'Antwort', 'Datum']];
    responses.forEach(r => {
      rows.push([
        r.user_name || r.user_id,
        r.order_title || r.order_id,
        labels[r.response] || r.response,
        r.date
      ]);
    });
    const csv = rows.map(r => r.map(c => `"${String(c).replace(/"/g,'""')}"`).join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv' });
    const a = document.createElement('a'); a.href = URL.createObjectURL(blob);
    a.download = 'mediaav-antworten.csv'; a.click();
    showToast('CSV exportiert');
  } catch (error) {
    showToast('Fehler beim Exportieren', true);
  }
}

// ============================================================
//  ADMIN: USERS
// ============================================================
async function renderUsers() {
  try {
    const users = await API.getUsers();
    const tbody = document.getElementById('users-table');
    tbody.innerHTML = users.map(u => `
      <tr>
        <td>${u.name}</td>
        <td style="color:var(--text-muted);font-family:var(--font-mono);font-size:13px">${u.username}</td>
        <td><span class="badge ${u.role === 'admin' ? 'badge-blue' : 'badge-gray'}">${u.role === 'admin' ? 'Administrator' : 'Mitarbeiter'}</span></td>
        <td>
          <div class="action-row">
            <button class="btn btn-secondary btn-sm" onclick="openUserModal('${u.id}')">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              Bearbeiten
            </button>
            ${u.id !== currentUser.id ? `<button class="btn-icon" onclick="confirmDeleteUser('${u.id}','${escHtml(u.name)}')">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
            </button>` : ''}
          </div>
        </td>
      </tr>
    `).join('');
  } catch (error) {
    showToast('Fehler beim Laden der Benutzer', true);
  }
}

function openUserModal(userId) {
  const modal = document.getElementById('user-modal-overlay');
  const titleEl = document.getElementById('user-modal-title');
  if (userId) {
    API.getUsers().then(users => {
      const u = users.find(x => x.id === userId);
      if (!u) return;
      titleEl.textContent = 'Benutzer bearbeiten';
      document.getElementById('u-name').value = u.name;
      document.getElementById('u-username').value = u.username;
      document.getElementById('u-password').value = '';
      document.getElementById('u-role').value = u.role;
      document.getElementById('u-id').value = userId;
    });
  } else {
    titleEl.textContent = 'Neuer Benutzer';
    document.getElementById('user-form').reset();
    document.getElementById('u-id').value = '';
  }
  modal.classList.remove('hidden');
}

function closeUserModal(e) {
  if (e && e.target !== document.getElementById('user-modal-overlay')) return;
  document.getElementById('user-modal-overlay').classList.add('hidden');
}

async function saveUser(e) {
  e.preventDefault();
  const name = document.getElementById('u-name').value.trim();
  const username = document.getElementById('u-username').value.trim();
  const password = document.getElementById('u-password').value;
  const role = document.getElementById('u-role').value;
  const existingId = document.getElementById('u-id').value;

  try {
    await API.saveUser({
      id: existingId,
      name,
      username,
      password,
      role
    });
    document.getElementById('user-modal-overlay').classList.add('hidden');
    await renderUsers();
    showToast(existingId ? 'Benutzer aktualisiert' : 'Benutzer angelegt');
  } catch (error) {
    showToast(error.message || 'Fehler beim Speichern des Benutzers', true);
  }
}

function confirmDeleteUser(id, name) {
  document.getElementById('confirm-text').innerHTML = `Benutzer <span class="confirm-name">"${name}"</span> wirklich löschen?`;
  pendingDeleteFn = async () => {
    try {
      await API.deleteUser(id);
      closeConfirmModal();
      await renderUsers();
      showToast('Benutzer gelöscht');
    } catch (error) {
      showToast(error.message || 'Fehler beim Löschen des Benutzers', true);
    }
  };
  document.getElementById('confirm-action-btn').onclick = pendingDeleteFn;
  document.getElementById('confirm-modal-overlay').classList.remove('hidden');
}

// ============================================================
//  INIT
// ============================================================
window.addEventListener('DOMContentLoaded', async () => {
  if (await restoreSession()) {
    await showApp();
  }
});
</script>
</body>
</html>
