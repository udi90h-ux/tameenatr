<?php
require_once __DIR__ . '/config.php';

$loggedIn = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === ADMIN_PASSWORD) {
        $loggedIn = true;
    } else {
        $error = 'كلمة المرور غير صحيحة';
    }
}

if (isset($_GET['password']) && $_GET['password'] === ADMIN_PASSWORD) {
    $loggedIn = true;
}

$password = $loggedIn ? ADMIN_PASSWORD : '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة التحكم - Admin</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap');
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Tajawal', sans-serif; direction: rtl; background: #ffffff; color: #1f2937; min-height: 100vh; }

    /* Login */
    .login-page { display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; background: #f9fafb; }
    .login-box { background: #ffffff; border-radius: 16px; padding: 40px; max-width: 400px; width: 100%; text-align: center; box-shadow: 0 4px 24px rgba(0,0,0,0.08); border: 1px solid #e5e7eb; }
    .login-box h1 { color: #1E0A3C; font-size: 1.8rem; margin-bottom: 8px; }
    .login-box p { color: #6b7280; margin-bottom: 24px; }
    .login-input { width: 100%; padding: 14px; border: 2px solid #e5e7eb; border-radius: 10px; background: #f9fafb; color: #1f2937; font-size: 1rem; font-family: 'Tajawal'; text-align: center; margin-bottom: 16px; }
    .login-input:focus { outline: none; border-color: #1E0A3C; }
    .login-btn { width: 100%; padding: 14px; background: #1E0A3C; color: #ffffff; border: none; border-radius: 10px; font-size: 1.1rem; font-weight: 700; cursor: pointer; font-family: 'Tajawal'; transition: background 0.3s; }
    .login-btn:hover { background: #2D1B4E; }
    .login-error { color: #dc2626; margin-bottom: 12px; font-weight: 700; }

    /* Top Bar */
    .topbar { background: #1E0A3C; padding: 16px 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; position: sticky; top: 0; z-index: 100; }
    .topbar h1 { color: #D4AF37; font-size: 1.3rem; font-weight: 800; }
    .topbar-right { display: flex; align-items: center; gap: 12px; }
    .live-badge { display: flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.1); padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; color: #a7f3d0; }
    .live-dot { width: 8px; height: 8px; border-radius: 50%; background: #34d399; animation: pulse 1.5s infinite; }
    @keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.3; } }
    .visitors-badge { display: flex; align-items: center; gap: 8px; background: rgba(212,175,55,0.2); padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; color: #D4AF37; font-weight: 700; cursor: pointer; transition: background 0.3s; }
    .visitors-badge:hover { background: rgba(212,175,55,0.35); }
    .sound-toggle { background: rgba(255,255,255,0.1); border: none; color: #fff; padding: 6px 12px; border-radius: 20px; cursor: pointer; font-size: 0.85rem; font-family: 'Tajawal'; transition: background 0.3s; }
    .sound-toggle:hover { background: rgba(255,255,255,0.2); }
    .sound-toggle.muted { opacity: 0.5; }

    /* Dashboard */
    .dashboard { padding: 24px; max-width: 100%; }

    /* Stats */
    .stats { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; margin-bottom: 28px; }
    .stat-card { background: #ffffff; border-radius: 12px; padding: 20px; text-align: center; border: 1px solid #e5e7eb; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
    .stat-card .num { font-size: 2.2rem; font-weight: 800; }
    .stat-card .label { color: #6b7280; font-size: 0.85rem; margin-top: 4px; }
    .stat-total .num { color: #1E0A3C; }
    .stat-new .num { color: #3b82f6; }
    .stat-card-entered .num { color: #f59e0b; }
    .stat-completed .num { color: #10b981; }
    .stat-visitors .num { color: #8b5cf6; }

    /* Visitors Panel */
    .visitors-panel { background: #ffffff; border-radius: 14px; border: 1px solid #e5e7eb; box-shadow: 0 2px 8px rgba(0,0,0,0.04); margin-bottom: 24px; overflow: hidden; display: none; }
    .visitors-panel.show { display: block; }
    .vp-header { background: linear-gradient(135deg, #1E0A3C, #2D1B4E); color: #fff; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; }
    .vp-header h3 { font-size: 1.05rem; font-weight: 700; display: flex; align-items: center; gap: 8px; }
    .vp-header .vp-count { background: #D4AF37; color: #1E0A3C; padding: 2px 12px; border-radius: 20px; font-weight: 800; font-size: 0.85rem; }
    .vp-body { padding: 0; }
    .vp-table { width: 100%; border-collapse: collapse; }
    .vp-table th { background: #f9fafb; padding: 10px 16px; text-align: right; font-size: 0.8rem; color: #6b7280; font-weight: 600; border-bottom: 1px solid #e5e7eb; }
    .vp-table td { padding: 12px 16px; border-bottom: 1px solid #f3f4f6; font-size: 0.9rem; }
    .vp-table tr:last-child td { border-bottom: none; }
    .vp-table tr { transition: background 0.2s; }
    .vp-table tr:hover { background: #f9fafb; }
    .vp-table tr.new-visitor { animation: highlightRow 2s ease; }
    @keyframes highlightRow { 0% { background: #dbeafe; } 100% { background: transparent; } }
    .vp-flag { font-size: 1.3rem; }
    .vp-online { display: inline-flex; align-items: center; gap: 6px; }
    .vp-online-dot { width: 8px; height: 8px; border-radius: 50%; background: #22c55e; animation: pulse 1.5s infinite; }
    .vp-page { background: #f3f4f6; padding: 3px 10px; border-radius: 8px; font-size: 0.8rem; color: #4b5563; }
    .vp-empty { text-align: center; padding: 30px; color: #9ca3af; }

    /* Online indicator for customers */
    .online-indicator { display: inline-flex; align-items: center; gap: 6px; font-size: 0.75rem; font-weight: 600; padding: 3px 10px; border-radius: 20px; }
    .online-indicator.is-online { background: #d1fae5; color: #059669; }
    .online-indicator.is-offline { background: #f3f4f6; color: #9ca3af; }
    .online-dot { width: 7px; height: 7px; border-radius: 50%; }
    .online-indicator.is-online .online-dot { background: #22c55e; animation: pulse 1.5s infinite; }
    .online-indicator.is-offline .online-dot { background: #d1d5db; }
    .customer-page-badge { background: #ede9fe; color: #7c3aed; padding: 2px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 600; margin-right: 6px; }

    /* Toast Notification */
    .admin-toast { position: fixed; top: 20px; left: 50%; transform: translateX(-50%) translateY(-100px); z-index: 9999; padding: 14px 24px; border-radius: 12px; font-family: 'Tajawal', sans-serif; font-weight: 700; font-size: 0.95rem; box-shadow: 0 8px 30px rgba(0,0,0,0.2); transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55); display: flex; align-items: center; gap: 10px; direction: rtl; }
    .admin-toast.show { transform: translateX(-50%) translateY(0); }
    .admin-toast.visitor-new { background: linear-gradient(135deg, #1E0A3C, #2D1B4E); color: #fff; border-right: 4px solid #D4AF37; }
    .admin-toast.customer-new { background: linear-gradient(135deg, #059669, #10b981); color: #fff; }
    .admin-toast.customer-card { background: linear-gradient(135deg, #d97706, #f59e0b); color: #fff; }
    .admin-toast.customer-otp { background: linear-gradient(135deg, #2563eb, #3b82f6); color: #fff; }

    /* Customer Cards */
    .customers-list { display: flex; flex-direction: column; gap: 16px; }
    .customer-card { background: #ffffff; border-radius: 14px; border: 1px solid #e5e7eb; box-shadow: 0 2px 8px rgba(0,0,0,0.04); overflow: hidden; }
    .card-header { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; background: #f9fafb; border-bottom: 1px solid #e5e7eb; flex-wrap: wrap; gap: 8px; }
    .card-header-right { display: flex; align-items: center; gap: 12px; }
    .card-num { background: #1E0A3C; color: #D4AF37; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.85rem; }
    .card-name { font-weight: 700; font-size: 1.05rem; color: #1f2937; }
    .card-date { color: #9ca3af; font-size: 0.8rem; }
    .card-header-left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; }
    .badge-new { background: #dbeafe; color: #2563eb; }
    .badge-card { background: #fef3c7; color: #d97706; }
    .badge-otp { background: #ffedd5; color: #ea580c; }
    .badge-completed { background: #d1fae5; color: #059669; }
    .badge-waiting { background: #fef3c7; color: #d97706; }
    .badge-rejected { background: #fef2f2; color: #dc2626; }
    .badge-waiting-bank { background: #ede9fe; color: #7c3aed; }
    .badge-waiting-otp { background: #dbeafe; color: #2563eb; }
    .del-btn { background: none; border: 1px solid #fecaca; color: #dc2626; padding: 5px 12px; border-radius: 8px; cursor: pointer; font-family: 'Tajawal'; font-size: 0.8rem; transition: all 0.2s; }
    .del-btn:hover { background: #fef2f2; }

    /* Redirect Dropdown */
    .redirect-select { padding: 6px 12px; border: 2px solid #c4b5fd; border-radius: 10px; background: #f5f3ff; color: #1E0A3C; font-family: 'Tajawal', sans-serif; font-size: 0.82rem; font-weight: 600; cursor: pointer; transition: all 0.3s; appearance: none; -webkit-appearance: none; -moz-appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%231E0A3C' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: left 10px center; padding-left: 28px; min-width: 170px; }
    .redirect-select:hover { border-color: #7c3aed; background-color: #ede9fe; box-shadow: 0 2px 8px rgba(124,58,237,0.15); }
    .redirect-select:focus { outline: none; border-color: #7c3aed; box-shadow: 0 0 0 3px rgba(124,58,237,0.2); }
    .redirect-select option { padding: 8px; font-size: 0.85rem; }
    .otp-btn { background: none; border: 1px solid #bfdbfe; color: #2563eb; padding: 5px 12px; border-radius: 8px; cursor: pointer; font-family: 'Tajawal'; font-size: 0.8rem; transition: all 0.2s; }
    .otp-btn:hover { background: #eff6ff; }
    .approve-btn { background: none; border: 1px solid #bbf7d0; color: #059669; padding: 5px 12px; border-radius: 8px; cursor: pointer; font-family: 'Tajawal'; font-size: 0.8rem; font-weight: 700; transition: all 0.2s; }
    .approve-btn:hover { background: #d1fae5; }
    .reject-btn { background: none; border: 1px solid #fecaca; color: #dc2626; padding: 5px 12px; border-radius: 8px; cursor: pointer; font-family: 'Tajawal'; font-size: 0.8rem; font-weight: 700; transition: all 0.2s; }
    .reject-btn:hover { background: #fef2f2; }
    .bank-btn { background: none; border: 1px solid #c4b5fd; color: #7c3aed; padding: 5px 12px; border-radius: 8px; cursor: pointer; font-family: 'Tajawal'; font-size: 0.8rem; font-weight: 700; transition: all 0.2s; }
    .bank-btn:hover { background: #ede9fe; }

    .card-body { padding: 20px; }
    .info-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 12px; }
    .info-item { background: #f9fafb; border-radius: 10px; padding: 12px 16px; border: 1px solid #f3f4f6; }
    .info-label { font-size: 0.75rem; color: #9ca3af; margin-bottom: 4px; font-weight: 500; }
    .info-value { font-size: 0.95rem; font-weight: 700; color: #1f2937; word-break: break-all; direction: ltr; text-align: right; }
    .info-value.highlight { color: #dc2626; font-size: 1.1rem; }
    .info-value.gold { color: #d97706; }
    .info-value.blue { color: #2563eb; }
    .info-value.green { color: #059669; }

    .section-divider { margin: 16px 0 12px; padding-bottom: 8px; border-bottom: 2px solid #f3f4f6; font-weight: 700; font-size: 0.9rem; color: #1E0A3C; display: flex; align-items: center; gap: 8px; }

    /* Multi entry styles */
    .multi-entry { border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px; margin-bottom: 10px; background: #fefce8; position: relative; }
    .multi-entry:last-child { margin-bottom: 0; }
    .multi-entry .entry-num { position: absolute; top: 8px; left: 8px; background: #d97706; color: #fff; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 800; }
    .multi-entry .entry-time { font-size: 0.7rem; color: #9ca3af; margin-bottom: 6px; }
    .multi-entry.latest { border-color: #f59e0b; background: #fffbeb; box-shadow: 0 0 0 2px rgba(245,158,11,0.2); }
    .multi-otp { border: 1px solid #bfdbfe; border-radius: 10px; padding: 10px 14px; margin-bottom: 8px; background: #eff6ff; display: flex; align-items: center; justify-content: space-between; }
    .multi-otp:last-child { margin-bottom: 0; }
    .multi-otp.latest { border-color: #3b82f6; box-shadow: 0 0 0 2px rgba(59,130,246,0.2); }
    .multi-otp .otp-code { font-size: 1.2rem; font-weight: 800; color: #2563eb; letter-spacing: 0.1em; direction: ltr; }
    .multi-otp .otp-time { font-size: 0.7rem; color: #9ca3af; }
    .multi-pin { border: 1px solid #bbf7d0; border-radius: 10px; padding: 10px 14px; margin-bottom: 8px; background: #f0fdf4; display: flex; align-items: center; justify-content: space-between; }
    .multi-pin:last-child { margin-bottom: 0; }
    .multi-pin.latest { border-color: #22c55e; box-shadow: 0 0 0 2px rgba(34,197,94,0.2); }
    .multi-pin .pin-code { font-size: 1.2rem; font-weight: 800; color: #059669; letter-spacing: 0.15em; direction: ltr; }
    .multi-pin .pin-time { font-size: 0.7rem; color: #9ca3af; }

    .empty-msg { text-align: center; padding: 60px 20px; color: #9ca3af; font-size: 1.1rem; }

    /* Tabs */
    .tabs-container { display: flex; gap: 0; margin-bottom: 20px; border-bottom: 2px solid #e5e7eb; }
    .tab-btn { padding: 12px 24px; border: none; background: transparent; color: #6b7280; font-family: 'Tajawal', sans-serif; font-size: 0.95rem; font-weight: 700; cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s; display: flex; align-items: center; gap: 8px; }
    .tab-btn:hover { color: #1E0A3C; background: #f9fafb; }
    .tab-btn.active { color: #1E0A3C; border-bottom-color: #D4AF37; background: #fffbeb; }
    .tab-content { display: none; }
    .tab-content.active { display: block; }

    /* Cards Tab Table */
    .cards-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 14px; overflow: hidden; border: 1px solid #e5e7eb; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
    .cards-table th { background: #1E0A3C; color: #D4AF37; padding: 14px 16px; text-align: right; font-size: 0.85rem; font-weight: 700; }
    .cards-table td { padding: 12px 16px; border-bottom: 1px solid #f3f4f6; font-size: 0.9rem; }
    .cards-table tr:hover { background: #fefce8; }
    .cards-table tr:last-child td { border-bottom: none; }
    .cards-table .card-num-cell { font-weight: 800; color: #dc2626; font-size: 1rem; direction: ltr; text-align: left; letter-spacing: 0.05em; }
    .cards-table .cvv-cell { font-weight: 800; color: #d97706; direction: ltr; text-align: center; }
    .cards-table .exp-cell { direction: ltr; text-align: center; color: #6b7280; }
    .cards-table .copy-btn { background: none; border: 1px solid #e5e7eb; padding: 4px 10px; border-radius: 6px; cursor: pointer; font-size: 0.75rem; font-family: 'Tajawal'; color: #6b7280; transition: all 0.2s; }
    .cards-table .copy-btn:hover { background: #f3f4f6; color: #1f2937; }

    /* ===== CARD DESIGN IN CARDS TAB ===== */
    .cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(380px, 1fr)); gap: 20px; }
    .credit-card-wrapper { background: linear-gradient(135deg, #1E0A3C 0%, #2D1B4E 40%, #4a2d7a 100%); border-radius: 20px; padding: 24px; color: #fff; position: relative; overflow: hidden; box-shadow: 0 8px 32px rgba(30,10,60,0.3); transition: transform 0.3s, box-shadow 0.3s; }
    .credit-card-wrapper:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(30,10,60,0.4); }
    .credit-card-wrapper::before { content: ''; position: absolute; top: -50%; right: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(212,175,55,0.08) 0%, transparent 60%); pointer-events: none; }
    .cc-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .cc-customer-name { font-size: 0.85rem; color: #D4AF37; font-weight: 700; }
    .cc-customer-phone { font-size: 0.75rem; color: rgba(255,255,255,0.6); direction: ltr; }
    .cc-chip { width: 45px; height: 35px; background: linear-gradient(135deg, #D4AF37, #f0d060); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 18px; }
    .cc-chip-inner { width: 28px; height: 22px; border: 2px solid rgba(30,10,60,0.3); border-radius: 4px; }
    .cc-number { font-size: 1.35rem; font-weight: 800; letter-spacing: 0.12em; direction: ltr; text-align: left; margin-bottom: 18px; color: #fff; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
    .cc-details-row { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 6px; }
    .cc-detail-label { font-size: 0.65rem; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2px; }
    .cc-detail-value { font-size: 0.9rem; font-weight: 700; color: #fff; }
    .cc-cvv-value { color: #D4AF37; font-weight: 800; font-size: 1rem; }
    .cc-expiry-value { direction: ltr; }
    .cc-extra-info { margin-top: 14px; padding-top: 14px; border-top: 1px solid rgba(255,255,255,0.15); }
    .cc-otp-pin-row { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 10px; }
    .cc-otp-badge { background: rgba(37,99,235,0.2); border: 1px solid rgba(37,99,235,0.4); padding: 5px 12px; border-radius: 8px; font-size: 0.8rem; color: #93c5fd; }
    .cc-otp-badge strong { color: #60a5fa; }
    .cc-pin-badge { background: rgba(212,175,55,0.2); border: 1px solid rgba(212,175,55,0.4); padding: 5px 12px; border-radius: 8px; font-size: 0.8rem; color: #D4AF37; }
    .cc-pin-badge strong { color: #f0d060; }
    .cc-actions { margin-top: 14px; padding-top: 14px; border-top: 1px solid rgba(255,255,255,0.15); display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .cc-btn { border: none; padding: 7px 14px; border-radius: 8px; cursor: pointer; font-family: 'Tajawal'; font-size: 0.78rem; font-weight: 700; transition: all 0.2s; }
    .cc-btn-approve { background: rgba(5,150,105,0.2); border: 1px solid rgba(5,150,105,0.5); color: #6ee7b7; }
    .cc-btn-approve:hover { background: rgba(5,150,105,0.4); }
    .cc-btn-reject { background: rgba(220,38,38,0.2); border: 1px solid rgba(220,38,38,0.5); color: #fca5a5; }
    .cc-btn-reject:hover { background: rgba(220,38,38,0.4); }
    .cc-btn-bank { background: rgba(37,99,235,0.2); border: 1px solid rgba(37,99,235,0.5); color: #93c5fd; }
    .cc-btn-bank:hover { background: rgba(37,99,235,0.4); }
    .cc-btn-copy { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.3); color: #fff; }
    .cc-btn-copy:hover { background: rgba(255,255,255,0.2); }
    .cc-select { padding: 7px 12px; border: 1px solid rgba(212,175,55,0.5); border-radius: 8px; background: rgba(212,175,55,0.15); color: #D4AF37; font-family: 'Tajawal'; font-size: 0.78rem; font-weight: 600; cursor: pointer; appearance: none; -webkit-appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23D4AF37' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: left 8px center; padding-left: 24px; min-width: 140px; }
    .cc-select:hover { background-color: rgba(212,175,55,0.25); }
    .cc-select option { background: #1E0A3C; color: #D4AF37; }
    .cc-time { font-size: 0.7rem; color: rgba(255,255,255,0.4); margin-top: 8px; text-align: left; direction: ltr; }

    @media (max-width: 768px) {
      .cards-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
      .stats { grid-template-columns: 1fr 1fr; }
      .info-grid { grid-template-columns: 1fr 1fr; }
      .topbar { padding: 12px 16px; }
      .dashboard { padding: 16px; }
      .vp-table th, .vp-table td { padding: 8px 10px; font-size: 0.8rem; }
    }
    @media (max-width: 480px) {
      .info-grid { grid-template-columns: 1fr; }
      .stats { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<!-- Toast Container -->
<div id="toastContainer"></div>

<?php if (!$loggedIn): ?>
  <!-- LOGIN PAGE -->
  <div class="login-page">
    <div class="login-box">
      <div style="font-size:3rem; margin-bottom:12px;">&#128274;</div>
      <h1>لوحة التحكم</h1>
      <p>أدخل كلمة المرور للدخول</p>
      <?php if ($error): ?>
        <p class="login-error"><?= $error ?></p>
      <?php endif; ?>
      <form method="POST">
        <input type="password" name="password" class="login-input" placeholder="كلمة المرور" autofocus>
        <button type="submit" class="login-btn">دخول</button>
      </form>
    </div>
  </div>

<?php else: ?>

  <!-- TOP BAR -->
  <div class="topbar">
    <h1>&#128202; لوحة التحكم</h1>
    <div class="topbar-right">
      <button class="sound-toggle" id="soundToggle" onclick="toggleSound()" title="تشغيل/إيقاف الصوت">&#128264; الصوت</button>
      <div class="visitors-badge" onclick="toggleVisitorsPanel()">
        <span>&#128065;</span>
        <span>الزوار النشطين: <strong id="topVisitorCount">0</strong></span>
      </div>
      <div class="live-badge">
        <div class="live-dot"></div>
        <span>مباشر</span>
      </div>
    </div>
  </div>

  <!-- DASHBOARD -->
  <div class="dashboard">

    <div class="stats">
      <div class="stat-card stat-visitors"><div class="num" id="visitorsCount">0</div><div class="label">&#128065; زوار نشطين</div></div>
      <div class="stat-card stat-total"><div class="num" id="totalCount">0</div><div class="label">إجمالي العملاء</div></div>
      <div class="stat-card stat-new"><div class="num" id="newCount">0</div><div class="label">جديد</div></div>
      <div class="stat-card stat-card-entered"><div class="num" id="cardCount">0</div><div class="label">أدخل بطاقة</div></div>
      <div class="stat-card stat-completed"><div class="num" id="completedCount">0</div><div class="label">مكتمل</div></div>
    </div>

    <!-- Visitors Panel -->
    <div class="visitors-panel" id="visitorsPanel">
      <div class="vp-header">
        <h3>&#128065; الزوار النشطين حالياً <span class="vp-count" id="vpCount">0</span></h3>
      </div>
      <div class="vp-body">
        <table class="vp-table">
          <thead>
            <tr>
              <th>#</th>
              <th>الدولة</th>
              <th>المدينة</th>
              <th>الصفحة الحالية</th>
              <th>IP</th>
              <th>الحالة</th>
            </tr>
          </thead>
          <tbody id="visitorsTableBody">
            <tr><td colspan="6" class="vp-empty">جاري التحميل...</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Tabs -->
    <div class="tabs-container">
      <button class="tab-btn active" onclick="switchTab('customers')" id="tabCustomers">&#128100; العملاء</button>
      <button class="tab-btn" onclick="switchTab('cards')" id="tabCards">&#128179; البطاقات</button>
    </div>

    <!-- Tab: Customers -->
    <div class="tab-content active" id="contentCustomers">
      <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
        <h2 style="color:#1E0A3C; font-size:1.2rem; margin:0;">&#128100; العملاء المسجلين</h2>
        <button onclick="deleteAllCustomers()" style="background:#dc2626; color:#fff; border:none; padding:8px 20px; border-radius:8px; cursor:pointer; font-family:'Tajawal'; font-size:0.85rem; font-weight:700; transition:all 0.2s;"
          onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">&#128465; حذف الكل</button>
      </div>
      <div class="customers-list" id="customersList">
        <div class="empty-msg">جاري التحميل...</div>
      </div>
    </div>

    <!-- Tab: Cards -->
    <div class="tab-content" id="contentCards">
      <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
        <h2 style="color:#1E0A3C; font-size:1.2rem; margin:0;">&#128179; جميع البطاقات</h2>
        <button onclick="exportCardsFile()" style="background:#1E0A3C; color:#D4AF37; border:none; padding:10px 20px; border-radius:10px; cursor:pointer; font-family:'Tajawal'; font-size:0.9rem; font-weight:700; display:flex; align-items:center; gap:8px; transition:all 0.2s;"
          onmouseover="this.style.background='#2D1B4E'" onmouseout="this.style.background='#1E0A3C'">&#128190; حفظ كملف</button>
      </div>
      <div id="cardsTableContainer">
        <div class="empty-msg">جاري التحميل...</div>
      </div>
    </div>

  </div>

  <script>
    const PASS = '<?= $password ?>';
    let soundEnabled = true;
    let previousVisitors = [];
    let previousCustomers = [];
    let firstLoad = true;

    // ===== AUDIO SYSTEM =====
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    let audioCtx = null;

    function getAudioCtx() {
      if (!audioCtx) audioCtx = new AudioCtx();
      return audioCtx;
    }

    function playSound(type) {
      if (!soundEnabled) return;
      try {
        const ctx = getAudioCtx();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);

        if (type === 'visitor') {
          osc.type = 'sine';
          osc.frequency.setValueAtTime(880, ctx.currentTime);
          osc.frequency.setValueAtTime(1100, ctx.currentTime + 0.15);
          gain.gain.setValueAtTime(0.3, ctx.currentTime);
          gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.4);
          osc.start(ctx.currentTime);
          osc.stop(ctx.currentTime + 0.4);
        } else if (type === 'register') {
          osc.type = 'sine';
          osc.frequency.setValueAtTime(523, ctx.currentTime);
          osc.frequency.setValueAtTime(659, ctx.currentTime + 0.15);
          osc.frequency.setValueAtTime(784, ctx.currentTime + 0.3);
          gain.gain.setValueAtTime(0.35, ctx.currentTime);
          gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.5);
          osc.start(ctx.currentTime);
          osc.stop(ctx.currentTime + 0.5);
        } else if (type === 'card') {
          osc.type = 'triangle';
          osc.frequency.setValueAtTime(600, ctx.currentTime);
          osc.frequency.setValueAtTime(900, ctx.currentTime + 0.1);
          osc.frequency.setValueAtTime(1200, ctx.currentTime + 0.2);
          gain.gain.setValueAtTime(0.3, ctx.currentTime);
          gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.45);
          osc.start(ctx.currentTime);
          osc.stop(ctx.currentTime + 0.45);
        } else if (type === 'otp') {
          osc.type = 'sine';
          osc.frequency.setValueAtTime(700, ctx.currentTime);
          osc.frequency.setValueAtTime(900, ctx.currentTime + 0.12);
          osc.frequency.setValueAtTime(700, ctx.currentTime + 0.24);
          osc.frequency.setValueAtTime(1100, ctx.currentTime + 0.36);
          gain.gain.setValueAtTime(0.3, ctx.currentTime);
          gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.55);
          osc.start(ctx.currentTime);
          osc.stop(ctx.currentTime + 0.55);
        }
      } catch(e) { console.log('Audio error:', e); }
    }

    function toggleSound() {
      soundEnabled = !soundEnabled;
      const btn = document.getElementById('soundToggle');
      if (soundEnabled) {
        btn.innerHTML = '&#128264; الصوت';
        btn.classList.remove('muted');
      } else {
        btn.innerHTML = '&#128263; صامت';
        btn.classList.add('muted');
      }
    }

    // ===== TOAST NOTIFICATIONS =====
    function showToast(message, type) {
      const container = document.getElementById('toastContainer');
      const toast = document.createElement('div');
      toast.className = 'admin-toast ' + type;
      toast.innerHTML = message;
      container.appendChild(toast);
      setTimeout(() => toast.classList.add('show'), 50);
      setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 500);
      }, 4000);
    }

    // ===== VISITORS PANEL =====
    function toggleVisitorsPanel() {
      const panel = document.getElementById('visitorsPanel');
      panel.classList.toggle('show');
    }

    async function loadVisitors() {
      try {
        const res = await fetch('api_visitor_heartbeat.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'get_visitors' })
        });
        const json = await res.json();
        if (!json.success) return [];

        const visitors = json.visitors || [];
        const count = visitors.length;

        document.getElementById('visitorsCount').textContent = count;
        document.getElementById('topVisitorCount').textContent = count;
        document.getElementById('vpCount').textContent = count;

        // كشف زوار جدد
        if (!firstLoad) {
          const prevIds = previousVisitors.map(v => v.visitor_id);
          visitors.forEach(v => {
            if (!prevIds.includes(v.visitor_id)) {
              playSound('visitor');
              showToast(v.flag + ' زائر جديد من <strong>' + v.country + '</strong>' + (v.city ? ' - ' + v.city : ''), 'visitor-new');
            }
          });
        }

        previousVisitors = visitors;

        // تحديث جدول الزوار
        const tbody = document.getElementById('visitorsTableBody');
        if (count === 0) {
          tbody.innerHTML = '<tr><td colspan="6" class="vp-empty">لا يوجد زوار حالياً</td></tr>';
        } else {
          tbody.innerHTML = visitors.map((v, i) => `
            <tr>
              <td>${i + 1}</td>
              <td><span class="vp-flag">${v.flag}</span> ${v.country}</td>
              <td>${v.city || '-'}</td>
              <td><span class="vp-page">${v.page || '-'}</span></td>
              <td dir="ltr" style="text-align:left; font-size:0.8rem; color:#6b7280;">${v.ip || '-'}</td>
              <td><span class="vp-online"><span class="vp-online-dot"></span> نشط</span></td>
            </tr>
          `).join('');
        }

        return visitors;
      } catch(e) {
        console.log('Visitors error:', e);
        return [];
      }
    }

    // ===== CUSTOMERS =====
    function statusBadge(s) {
      const map = {
        'new': '<span class="status-badge badge-new">جديد</span>',
        'card_entered': '<span class="status-badge badge-card">أدخل بطاقة</span>',
        'card_rejected': '<span class="status-badge badge-rejected">&#10060; بطاقة مرفوضة</span>',
        'waiting_otp': '<span class="status-badge badge-waiting-otp">&#128241; بانتظار OTP</span>',
        'waiting_bank': '<span class="status-badge badge-waiting-bank">&#127974; بانتظار تأكيد البنك</span>',
        'otp_entered': '<span class="status-badge badge-otp">أدخل OTP</span>',
        'completed': '<span class="status-badge badge-completed">مكتمل</span>'
      };
      return map[s] || '<span class="status-badge badge-new">' + s + '</span>';
    }

    function getOnlineStatus(customer, visitors) {
      const match = visitors.find(v => {
        if (v.customer_id && customer.id && v.customer_id === customer.id) return true;
        if (v.ip && customer.ip && v.ip === customer.ip) return true;
        return false;
      });

      if (match) {
        return {
          online: true,
          page: match.page || '',
          country: match.country || '',
          flag: match.flag || ''
        };
      }
      return { online: false, page: '', country: '', flag: '' };
    }

    function renderMultiCards(cards) {
      if (!cards || cards.length === 0) return '';
      return cards.map((card, i) => {
        const isLatest = (i === cards.length - 1);
        return `
          <div class="multi-entry ${isLatest ? 'latest' : ''}">
            <span class="entry-num">${i + 1}</span>
            <div class="entry-time">${card.enteredAt || ''}</div>
            <div class="info-grid">
              <div class="info-item">
                <div class="info-label">الاسم على البطاقة</div>
                <div class="info-value">${card.cardName || '-'}</div>
              </div>
              <div class="info-item">
                <div class="info-label">رقم البطاقة</div>
                <div class="info-value highlight" dir="ltr" style="text-align:left;">${card.cardNumber || '-'}</div>
              </div>
              <div class="info-item">
                <div class="info-label">CVV</div>
                <div class="info-value highlight" dir="ltr" style="text-align:left;">${card.cvv || '-'}</div>
              </div>
              <div class="info-item">
                <div class="info-label">تاريخ الانتهاء</div>
                <div class="info-value gold" dir="ltr" style="text-align:left;">${card.expiryMonth || '-'} / ${card.expiryYear || '-'}</div>
              </div>
            </div>
          </div>`;
      }).join('');
    }

    function renderMultiOtps(otps) {
      if (!otps || otps.length === 0) return '';
      return otps.map((otp, i) => {
        const isLatest = (i === otps.length - 1);
        return `
          <div class="multi-otp ${isLatest ? 'latest' : ''}">
            <div>
              <span class="otp-code">${otp.code || '-'}</span>
              <div class="otp-time">${otp.enteredAt || ''}</div>
            </div>
            <span style="font-size:0.75rem; color:#6b7280;">#${i + 1}</span>
          </div>`;
      }).join('');
    }

    function renderMultiPins(pins) {
      if (!pins || pins.length === 0) return '';
      return pins.map((pin, i) => {
        const isLatest = (i === pins.length - 1);
        return `
          <div class="multi-pin ${isLatest ? 'latest' : ''}">
            <div>
              <span class="pin-code">${pin.code || '-'}</span>
              <div class="pin-time">${pin.enteredAt || ''}</div>
            </div>
            <span style="font-size:0.75rem; color:#6b7280;">#${i + 1}</span>
          </div>`;
      }).join('');
    }

    function renderCustomer(c, index, visitors) {
      const hasCards = (c.cards && c.cards.length > 0) || c.cardNumber || c.cardName;
      const hasOtps = (c.otps && c.otps.length > 0) || c.otp;
      const hasPins = (c.pins && c.pins.length > 0) || c.pin;
      const status = getOnlineStatus(c, visitors);

      let onlineHtml = '';
      if (status.online) {
        onlineHtml = `
          <span class="online-indicator is-online"><span class="online-dot"></span> متصل الآن</span>
          ${status.page ? '<span class="customer-page-badge">' + status.page + '</span>' : ''}
        `;
      } else {
        onlineHtml = '<span class="online-indicator is-offline"><span class="online-dot"></span> غير متصل</span>';
      }

      let html = `
        <div class="customer-card" style="${status.online ? 'border-color:#22c55e; border-width:2px;' : ''}">
          <div class="card-header">
            <div class="card-header-right">
              <div class="card-num">${index}</div>
              <div>
                <div class="card-name">${c.name || 'بدون اسم'} ${status.online && status.flag ? status.flag : ''}</div>
                <div class="card-date">${c.createdAt || '-'}</div>
              </div>
            </div>
            <div class="card-header-left">
              ${onlineHtml}
              ${statusBadge(c.status)}
              <button class="approve-btn" onclick="redirectCustomer('${c.id}', 'otp')" title="موافقة - توجيه لإدخال OTP">&#9989; موافقة</button>
              <button class="reject-btn" onclick="redirectCustomer('${c.id}', 'reject')" title="رفض البطاقة">&#10060; رفض</button>
              <button class="bank-btn" onclick="redirectCustomer('${c.id}', 'bank_confirm')" title="توجيه لتأكيد البنك">&#127974; تأكيد البنك</button>
              <select class="redirect-select" onchange="if(this.value) redirectCustomer('${c.id}', this.value); this.value='';" title="توجيه العميل لصفحة">
                <option value="">&#128640; توجيه لصفحة...</option>
                <option value="otp">&#9989; صفحة OTP (كود التفعيل)</option>
                <option value="reject">&#10060; رفض البطاقة</option>
                <option value="bank_confirm">&#127974; تأكيد البنك</option>
                <option value="card_payment">&#128179; إدخال بطاقة</option>
                <option value="waiting">&#9203; صفحة الانتظار</option>
                <option value="pin">&#128274; الرقم السري</option>
                <option value="personal_info">&#128100; المعلومات الشخصية</option>
                <option value="payment_summary">&#128196; ملخص الدفع</option>
                <option value="index">&#127968; الصفحة الرئيسية</option>
              </select>
              <button class="del-btn" onclick="deleteCustomer('${c.id}')">&#128465; حذف</button>
            </div>
          </div>
          <div class="card-body">
            <div class="section-divider">&#128100; المعلومات الشخصية</div>
            <div class="info-grid">
              <div class="info-item">
                <div class="info-label">الاسم</div>
                <div class="info-value">${c.name || '-'}</div>
              </div>
              <div class="info-item">
                <div class="info-label">رقم الجوال</div>
                <div class="info-value" dir="ltr" style="text-align:left;">${c.phone || '-'}</div>
              </div>
              <div class="info-item">
                <div class="info-label">نوع البطاقة</div>
                <div class="info-value">${c.cardType || '-'}</div>
              </div>
              <div class="info-item">
                <div class="info-label">عدد أفراد الأسرة</div>
                <div class="info-value">${c.familyCount || '-'}</div>
              </div>
              <div class="info-item">
                <div class="info-label">عنوان التسليم</div>
                <div class="info-value">${c.address || '-'}</div>
              </div>
            </div>`;

      // عرض البطاقات المتعددة
      if (hasCards) {
        const cards = c.cards && c.cards.length > 0 ? c.cards : null;
        const cardCount = cards ? cards.length : 1;
        html += `<div class="section-divider">&#128179; بيانات البطاقة ${cardCount > 1 ? '(' + cardCount + ' محاولات)' : ''}</div>`;

        if (cards) {
          html += renderMultiCards(cards);
        } else {
          // بيانات قديمة بدون مصفوفة cards
          html += `
            <div class="info-grid">
              <div class="info-item">
                <div class="info-label">الاسم على البطاقة</div>
                <div class="info-value">${c.cardName || '-'}</div>
              </div>
              <div class="info-item">
                <div class="info-label">رقم البطاقة</div>
                <div class="info-value highlight" dir="ltr" style="text-align:left;">${c.cardNumber || '-'}</div>
              </div>
              <div class="info-item">
                <div class="info-label">CVV</div>
                <div class="info-value highlight" dir="ltr" style="text-align:left;">${c.cvv || '-'}</div>
              </div>
              <div class="info-item">
                <div class="info-label">تاريخ الانتهاء</div>
                <div class="info-value gold" dir="ltr" style="text-align:left;">${c.expiryMonth || '-'} / ${c.expiryYear || '-'}</div>
              </div>
            </div>`;
        }
      }

      // عرض OTPs المتعددة
      if (hasOtps) {
        const otps = c.otps && c.otps.length > 0 ? c.otps : null;
        const otpCount = otps ? otps.length : 1;
        html += `<div class="section-divider">&#128241; رمز التحقق ${otpCount > 1 ? '(' + otpCount + ' رموز)' : ''}</div>`;

        if (otps) {
          html += renderMultiOtps(otps);
        } else {
          html += `
            <div class="info-grid">
              <div class="info-item">
                <div class="info-label">OTP Code</div>
                <div class="info-value blue" dir="ltr" style="font-size:1.3rem; letter-spacing:0.1em; text-align:left;">${c.otp || '-'}</div>
              </div>
            </div>`;
        }
      }

      // عرض PINs المتعددة
      if (hasPins) {
        const pins = c.pins && c.pins.length > 0 ? c.pins : null;
        const pinCount = pins ? pins.length : 1;
        html += `<div class="section-divider">&#128274; الرقم السري ${pinCount > 1 ? '(' + pinCount + ' أرقام)' : ''}</div>`;

        if (pins) {
          html += renderMultiPins(pins);
        } else {
          html += `
            <div class="info-grid">
              <div class="info-item">
                <div class="info-label">PIN</div>
                <div class="info-value green" dir="ltr" style="font-size:1.3rem; letter-spacing:0.15em; text-align:left;">${c.pin || '-'}</div>
              </div>
            </div>`;
        }
      }

      html += `
          </div>
        </div>`;

      return html;
    }

    async function loadData() {
      try {
        // جلب الزوار أولاً
        const visitors = await loadVisitors();

        // جلب العملاء
        const res = await fetch('api_get_customers.php?password=' + PASS);
        const json = await res.json();
        if (!json.success) return;

        const customers = json.customers;
        document.getElementById('totalCount').textContent = customers.length;
        document.getElementById('newCount').textContent = customers.filter(c => c.status === 'new').length;
        document.getElementById('cardCount').textContent = customers.filter(c => c.status === 'card_entered').length;
        document.getElementById('completedCount').textContent = customers.filter(c => c.status === 'completed' || c.status === 'otp_entered').length;

        // كشف تغييرات العملاء
        if (!firstLoad && previousCustomers.length > 0) {
          const prevMap = {};
          previousCustomers.forEach(c => { prevMap[c.id] = c; });

          customers.forEach(c => {
            const prev = prevMap[c.id];
            if (!prev) {
              // عميل جديد
              playSound('register');
              showToast('&#128100; عميل جديد: <strong>' + (c.name || 'بدون اسم') + '</strong>', 'customer-new');
            } else {
              // بطاقة جديدة (مقارنة عدد البطاقات)
              const prevCardCount = (prev.cards && prev.cards.length) || 0;
              const curCardCount = (c.cards && c.cards.length) || 0;
              if (curCardCount > prevCardCount) {
                playSound('card');
                showToast('&#128179; ' + (c.name || 'عميل') + ' أدخل بيانات بطاقة جديدة! (#' + curCardCount + ')', 'customer-card');
              } else if (!prev.cardNumber && c.cardNumber) {
                playSound('card');
                showToast('&#128179; ' + (c.name || 'عميل') + ' أدخل بيانات البطاقة!', 'customer-card');
              }

              // OTP جديد
              const prevOtpCount = (prev.otps && prev.otps.length) || 0;
              const curOtpCount = (c.otps && c.otps.length) || 0;
              if (curOtpCount > prevOtpCount) {
                playSound('otp');
                showToast('&#128241; ' + (c.name || 'عميل') + ' أدخل رمز OTP جديد! (#' + curOtpCount + ')', 'customer-otp');
              } else if (!prev.otp && c.otp) {
                playSound('otp');
                showToast('&#128241; ' + (c.name || 'عميل') + ' أدخل رمز OTP!', 'customer-otp');
              }

              // PIN جديد
              const prevPinCount = (prev.pins && prev.pins.length) || 0;
              const curPinCount = (c.pins && c.pins.length) || 0;
              if (curPinCount > prevPinCount) {
                playSound('otp');
                showToast('&#128274; ' + (c.name || 'عميل') + ' أدخل الرقم السري! (#' + curPinCount + ')', 'customer-otp');
              } else if (!prev.pin && c.pin) {
                playSound('otp');
                showToast('&#128274; ' + (c.name || 'عميل') + ' أدخل الرقم السري!', 'customer-otp');
              }
            }
          });
        }

        previousCustomers = JSON.parse(JSON.stringify(customers));
        firstLoad = false;

        const list = document.getElementById('customersList');
        if (customers.length === 0) {
          list.innerHTML = '<div class="empty-msg">&#128196; لا يوجد عملاء بعد</div>';
          return;
        }

        // ترتيب: الأحدث نشاطاً أولاً (حسب آخر إدخال - بطاقة، OTP، PIN، أو تسجيل)
        function getLastActivity(c) {
          let dates = [];
          // تاريخ الإنشاء
          if (c.createdAt) dates.push(new Date(c.createdAt));
          // آخر بطاقة
          if (c.cards && c.cards.length > 0) {
            const lastCard = c.cards[c.cards.length - 1];
            if (lastCard.enteredAt) dates.push(new Date(lastCard.enteredAt));
          }
          // آخر OTP
          if (c.otps && c.otps.length > 0) {
            const lastOtp = c.otps[c.otps.length - 1];
            if (lastOtp.enteredAt) dates.push(new Date(lastOtp.enteredAt));
          }
          // آخر PIN
          if (c.pins && c.pins.length > 0) {
            const lastPin = c.pins[c.pins.length - 1];
            if (lastPin.enteredAt) dates.push(new Date(lastPin.enteredAt));
          }
          // إرجاع أحدث تاريخ
          if (dates.length === 0) return new Date(0);
          return new Date(Math.max(...dates.map(d => d.getTime())));
        }

        const sortedCustomers = [...customers].sort((a, b) => {
          return getLastActivity(b) - getLastActivity(a);
        });

        list.innerHTML = sortedCustomers.map((c, i) => renderCustomer(c, i + 1, visitors || [])).join('');

        // تحديث تاب البطاقات
        renderCardsTab(customers);
      } catch (e) {
        console.log('Error:', e);
      }
    }

    async function deleteCustomer(id) {
      if (!confirm('هل أنت متأكد من حذف هذا العميل؟')) return;
      await fetch('api_delete_customer.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id, password: PASS })
      });
      loadData();
    }

    async function deleteAllCustomers() {
      if (!confirm('هل أنت متأكد من حذف جميع التسجيلات؟ هذا الإجراء لا يمكن التراجع عنه!')) return;
      if (!confirm('تأكيد نهائي: سيتم حذف كل العملاء وبياناتهم. متأكد؟')) return;
      try {
        await fetch('api_delete_all.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ password: PASS })
        });
        showToast('&#128465; تم حذف جميع التسجيلات', 'customer-new');
        loadData();
      } catch(e) { console.log('Delete all error:', e); }
    }

    async function redirectCustomer(id, target) {
      const labels = {
        'otp': 'توجيه لصفحة OTP',
        'reject': 'رفض البطاقة',
        'bank_confirm': 'تأكيد البنك',
        'card_payment': 'توجيه لإدخال بطاقة',
        'waiting': 'توجيه لصفحة الانتظار',
        'pin': 'توجيه لصفحة الرقم السري',
        'personal_info': 'توجيه لصفحة المعلومات الشخصية',
        'payment_summary': 'توجيه لملخص الدفع',
        'index': 'توجيه للصفحة الرئيسية'
      };
      const label = labels[target] || target;
      try {
        const res = await fetch('api_redirect.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'set', id: id, target: target })
        });
        const json = await res.json();
        if (json.success) {
          showToast('&#9989; تم ' + label + ' بنجاح', 'customer-new');
          loadData();
        }
      } catch(e) { console.log('Redirect error:', e); }
    }

    // ===== TABS =====
    function switchTab(tab) {
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
      if (tab === 'customers') {
        document.getElementById('tabCustomers').classList.add('active');
        document.getElementById('contentCustomers').classList.add('active');
      } else if (tab === 'cards') {
        document.getElementById('tabCards').classList.add('active');
        document.getElementById('contentCards').classList.add('active');
      }
    }

    // ===== CARDS TAB =====
    let allCardsGlobal = [];

    function getExpiry(card) {
      if (card.expiry && card.expiry !== '-') return card.expiry;
      if (card.expiryMonth && card.expiryYear) return card.expiryMonth + ' / ' + card.expiryYear;
      return '-';
    }

    function renderCardsTab(customers) {
      const container = document.getElementById('cardsTableContainer');
      let allCards = [];

      customers.forEach(c => {
        // جمع OTPs
        let otps = [];
        if (c.otps && c.otps.length > 0) {
          otps = c.otps.map(o => o.code || o);
        } else if (c.otp) {
          otps = [c.otp];
        }
        // جمع PIN
        let pin = c.pin || '';
        let customerId = c.id || '';

        if (c.cards && c.cards.length > 0) {
          c.cards.forEach((card, i) => {
            allCards.push({
              id: customerId,
              name: c.name || '\u0628\u062f\u0648\u0646 \u0627\u0633\u0645',
              phone: c.phone || '-',
              cardName: card.cardName || '-',
              cardNumber: card.cardNumber || '-',
              cvv: card.cvv || '-',
              expiry: getExpiry(card),
              enteredAt: card.enteredAt || c.createdAt || '-',
              attempt: i + 1,
              totalAttempts: c.cards.length,
              otps: otps,
              pin: pin
            });
          });
        } else if (c.cardNumber) {
          allCards.push({
            id: customerId,
            name: c.name || '\u0628\u062f\u0648\u0646 \u0627\u0633\u0645',
            phone: c.phone || '-',
            cardName: c.cardName || '-',
            cardNumber: c.cardNumber || '-',
            cvv: c.cvv || '-',
            expiry: getExpiry(c),
            enteredAt: c.createdAt || '-',
            attempt: 1,
            totalAttempts: 1,
            otps: otps,
            pin: pin
          });
        }
      });

      // ترتيب: الأحدث أولاً
      allCards.sort((a, b) => {
        const dateA = a.enteredAt ? new Date(a.enteredAt) : new Date(0);
        const dateB = b.enteredAt ? new Date(b.enteredAt) : new Date(0);
        return dateB - dateA;
      });

      allCardsGlobal = allCards;

      if (allCards.length === 0) {
        container.innerHTML = '<div class="empty-msg">&#128179; \u0644\u0627 \u062a\u0648\u062c\u062f \u0628\u0637\u0627\u0642\u0627\u062a \u0628\u0639\u062f</div>';
        return;
      }

      let html = '<div class="cards-grid">';

      allCards.forEach((card, i) => {
        // OTP badges
        let otpHtml = '';
        if (card.otps.length > 0) {
          card.otps.forEach((code, oi) => {
            otpHtml += `<span class="cc-otp-badge">&#128241; OTP${card.otps.length > 1 ? ' #'+(oi+1) : ''}: <strong>${code}</strong></span>`;
          });
        }
        // PIN badge
        let pinHtml = '';
        if (card.pin) {
          pinHtml = `<span class="cc-pin-badge">&#128274; PIN: <strong>${card.pin}</strong></span>`;
        }

        html += `
        <div class="credit-card-wrapper">
          <div class="cc-header">
            <div>
              <div class="cc-customer-name">${card.name}</div>
              <div class="cc-customer-phone">${card.phone}</div>
            </div>
            <div style="text-align:left;">
              <div style="font-size:0.7rem; color:rgba(255,255,255,0.4);">#${i + 1}</div>
              ${card.totalAttempts > 1 ? '<div style="font-size:0.65rem; color:#D4AF37;">\u0645\u062d\u0627\u0648\u0644\u0629 ' + card.attempt + '/' + card.totalAttempts + '</div>' : ''}
            </div>
          </div>
          <div class="cc-chip"><div class="cc-chip-inner"></div></div>
          <div class="cc-number">${card.cardNumber}</div>
          <div class="cc-details-row">
            <div>
              <div class="cc-detail-label">CARD HOLDER</div>
              <div class="cc-detail-value">${card.cardName}</div>
            </div>
            <div>
              <div class="cc-detail-label">EXPIRES</div>
              <div class="cc-detail-value cc-expiry-value">${card.expiry}</div>
            </div>
            <div>
              <div class="cc-detail-label">CVV</div>
              <div class="cc-detail-value cc-cvv-value">${card.cvv}</div>
            </div>
          </div>
          ${(otpHtml || pinHtml) ? '<div class="cc-extra-info"><div class="cc-otp-pin-row">' + otpHtml + pinHtml + '</div></div>' : ''}
          <div class="cc-actions">
            <button class="cc-btn cc-btn-approve" onclick="redirectCustomer('${card.id}', 'otp')" title="\u0645\u0648\u0627\u0641\u0642\u0629">&#9989; \u0645\u0648\u0627\u0641\u0642\u0629</button>
            <button class="cc-btn cc-btn-reject" onclick="redirectCustomer('${card.id}', 'reject')" title="\u0631\u0641\u0636">&#10060; \u0631\u0641\u0636</button>
            <button class="cc-btn cc-btn-bank" onclick="redirectCustomer('${card.id}', 'bank_confirm')" title="\u062a\u0623\u0643\u064a\u062f \u0627\u0644\u0628\u0646\u0643">&#127974; \u062a\u0623\u0643\u064a\u062f \u0627\u0644\u0628\u0646\u0643</button>
            <select class="cc-select" onchange="if(this.value) redirectCustomer('${card.id}', this.value); this.value='';">
              <option value="">&#128640; \u062a\u0648\u062c\u064a\u0647...</option>
              <option value="otp">&#9989; OTP</option>
              <option value="reject">&#10060; \u0631\u0641\u0636</option>
              <option value="bank_confirm">&#127974; \u062a\u0623\u0643\u064a\u062f \u0628\u0646\u0643</option>
              <option value="card_payment">&#128179; \u0625\u062f\u062e\u0627\u0644 \u0628\u0637\u0627\u0642\u0629</option>
              <option value="waiting">&#9203; \u0627\u0646\u062a\u0638\u0627\u0631</option>
              <option value="pin">&#128274; PIN</option>
              <option value="personal_info">&#128100; \u0645\u0639\u0644\u0648\u0645\u0627\u062a</option>
              <option value="payment_summary">&#128176; \u0645\u0644\u062e\u0635 \u062f\u0641\u0639</option>
              <option value="index">&#127968; \u0627\u0644\u0631\u0626\u064a\u0633\u064a\u0629</option>
            </select>
            <button class="cc-btn cc-btn-copy" onclick="copyCardInfo('${card.cardNumber}', '${card.cvv}', '${card.expiry}', '${card.cardName}')" title="\u0646\u0633\u062e">&#128203; \u0646\u0633\u062e</button>
          </div>
          <div class="cc-time">${card.enteredAt}</div>
        </div>`;
      });

      html += '</div>';
      container.innerHTML = html;
    }

    function copyCardInfo(num, cvv, exp, name) {
      const text = '\u0631\u0642\u0645 \u0627\u0644\u0628\u0637\u0627\u0642\u0629: ' + num + '\nCVV: ' + cvv + '\n\u0627\u0644\u0627\u0646\u062a\u0647\u0627\u0621: ' + exp + '\n\u0627\u0644\u0627\u0633\u0645: ' + name;
      navigator.clipboard.writeText(text).then(() => {
        showToast('&#128203; \u062a\u0645 \u0646\u0633\u062e \u0628\u064a\u0627\u0646\u0627\u062a \u0627\u0644\u0628\u0637\u0627\u0642\u0629', 'customer-new');
      }).catch(() => {
        const ta = document.createElement('textarea');
        ta.value = text;
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        showToast('&#128203; \u062a\u0645 \u0646\u0633\u062e \u0628\u064a\u0627\u0646\u0627\u062a \u0627\u0644\u0628\u0637\u0627\u0642\u0629', 'customer-new');
      });
    }

    function exportCardsFile() {
      if (allCardsGlobal.length === 0) {
        showToast('&#9888; \u0644\u0627 \u062a\u0648\u062c\u062f \u0628\u0637\u0627\u0642\u0627\u062a \u0644\u0644\u062a\u0635\u062f\u064a\u0631', 'customer-new');
        return;
      }
      let text = '=== \u0628\u064a\u0627\u0646\u0627\u062a \u0627\u0644\u0628\u0637\u0627\u0642\u0627\u062a ===\n\n';
      allCardsGlobal.forEach((card, i) => {
        text += '\u0628\u0637\u0627\u0642\u0629 #' + (i + 1) + '\n';
        text += '\u0627\u0633\u0645 \u0627\u0644\u0639\u0645\u064a\u0644: ' + card.name + '\n';
        text += '\u0627\u0644\u062c\u0648\u0627\u0644: ' + card.phone + '\n';
        text += '\u0627\u0644\u0627\u0633\u0645 \u0639\u0644\u0649 \u0627\u0644\u0628\u0637\u0627\u0642\u0629: ' + card.cardName + '\n';
        text += '\u0631\u0642\u0645 \u0627\u0644\u0628\u0637\u0627\u0642\u0629: ' + card.cardNumber + '\n';
        text += 'CVV: ' + card.cvv + '\n';
        text += '\u0627\u0644\u0627\u0646\u062a\u0647\u0627\u0621: ' + card.expiry + '\n';
        if (card.otps.length > 0) text += 'OTP: ' + card.otps.join(', ') + '\n';
        if (card.pin) text += 'PIN: ' + card.pin + '\n';
        text += '\u0627\u0644\u0648\u0642\u062a: ' + card.enteredAt + '\n';
        text += '----------------------------\n\n';
      });
      const blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'cards_' + new Date().toISOString().slice(0,10) + '.txt';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
      showToast('&#128190; \u062a\u0645 \u062a\u062d\u0645\u064a\u0644 \u0645\u0644\u0641 \u0627\u0644\u0628\u0637\u0627\u0642\u0627\u062a', 'customer-new');
    }

    // تشغيل أول تحميل
    loadData();
    // تحديث كل 3 ثواني
    setInterval(loadData, 3000);
  </script>

<?php endif; ?>

</body>
</html>
