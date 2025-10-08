<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Bank - CED's Academic Resources Management</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <style>
        :root {
            --primary-blue: #001f5b;
            --secondary-blue: #0056b3;
            --accent-blue: #4a90e2;
            --success-green: #28a745;
            --warning-yellow: #ffc107;
            --danger-red: #dc3545;
            --light-gray: #f8f9fa;
            --dark-gray: #6c757d;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: #333;
        }

        /* ===== NAVIGATION ===== */
        .navbar {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            box-shadow: var(--shadow);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .logo { display: flex; align-items: center; font-weight: 700; font-size: 1.2rem; }
        .logo img { height: 50px; width: 50px; border-radius: 8px; margin-right: 12px; }
        .nav-links { display: flex; gap: 1.5rem; align-items: center; }
        .nav-links a { color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border-radius: 8px; transition: var(--transition); position: relative; }
        .nav-links a:hover { background: rgba(255, 255, 255, 0.2); transform: translateY(-2px); }
        .nav-links a.active { background: rgba(255, 255, 255, 0.3); }
        .navbar-toggler { border: none; color: white; font-size: 1.5rem; padding: 8px; border-radius: 8px; transition: var(--transition); }
        .navbar-toggler:hover { background: rgba(255, 255, 255, 0.2); }

        /* Profile section with name (desktop) */
        .profile-section-nav {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            border-radius: 8px;
            transition: var(--transition);
            text-decoration: none;
        }
        .profile-section-nav:hover { background: rgba(255,255,255,0.2); }
        .profile-img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.3);
            transition: var(--transition);
        }
        .profile-section-nav:hover .profile-img {
            border-color: rgba(255,255,255,0.7);
            transform: scale(1.1);
        }
        .profile-name-nav {
            color: white;
            font-size: 0.75rem;
            font-weight: 500;
            white-space: nowrap;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: center;
        }

        /* ===== MOBILE SIDEBAR (consistent with dashboard) ===== */
        .mobile-sidebar {
            height: 100vh;
            height: 100dvh;
            width: 0;
            position: fixed; top: 0; left: 0;
            background: linear-gradient(180deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            overflow-x: hidden;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior: contain;
            touch-action: pan-y;
            transition: var(--transition); z-index: 1050; padding-top: 60px;
            padding-bottom: calc(24px + env(safe-area-inset-bottom));
        }
        .mobile-sidebar a { display: block; color: white; padding: 15px 20px; text-decoration: none; font-weight: 500; margin: 5px 15px; border-radius: 8px; transition: var(--transition); }
        .mobile-sidebar a:hover, .mobile-sidebar a.active { background: rgba(255, 255, 255, 0.2); transform: translateX(5px); }
        .mobile-sidebar .closebtn { position: absolute; top: 15px; right: 25px; font-size: 30px; cursor: pointer; color: white; transition: var(--transition); }
        .mobile-sidebar .closebtn:hover { color: var(--warning-yellow); }
        .mobile-sidebar .profile-section { text-align: center; margin: 20px 0; padding: 0 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.2); padding-bottom: 20px; }
        .mobile-sidebar .profile-section img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; border: 3px solid rgba(255, 255, 255, 0.3); }
        .mobile-sidebar .profile-name-nav {
            color: white; font-size: 0.85rem; font-weight: 600; white-space: nowrap;
            max-width: 160px; overflow: hidden; text-overflow: ellipsis; display: block; margin: 4px auto 0;
        }
        .mobile-sidebar .role-badge { background: rgba(255, 255, 255, 0.2); color: white; padding: 6px 16px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; display: inline-block; margin-top: 5px; }
        .mobile-sidebar .logout-section { width: 100%; padding: 15px; margin-top: 2rem; margin-bottom: env(safe-area-inset-bottom); }
        .mobile-sidebar .logout-btn { width: 100%; background: var(--danger-red); color: white; border: none; padding: 12px; border-radius: 8px; font-weight: 500; transition: var(--transition); display: flex; align-items: center; justify-content: center; gap: 0.5rem; }
        .mobile-sidebar .logout-btn:hover { background: #c82333; transform: translateY(-2px); }

        /* Open state width for mobile breakpoints */
        @media (max-width: 480px) {
            .mobile-sidebar.open { width: min(280px, 85vw); }
        }
        @media (min-width: 481px) and (max-width: 991.98px) {
            .mobile-sidebar.open { width: min(260px, 90vw); }
        }

        /* ===== LOGOUT MODAL ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }
        .modal-overlay.active { display: flex; }

        .logout-modal {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            width: 90%;
            overflow: hidden;
            animation: slideIn 0.3s ease;
            position: relative;
        }
        .logout-modal .modal-header {
            background: linear-gradient(135deg, var(--danger-red) 0%, #c82333 100%);
            color: white;
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .logout-modal .modal-header i { font-size: 2rem; }
        .modal-header-content h3 { margin: 0; font-size: 1.3rem; font-weight: 600; }
        .modal-header-content p { margin: 0.25rem 0 0 0; font-size: 0.9rem; opacity: 0.9; }
        .logout-modal .modal-body { padding: 2rem; text-align: center; }
        .logout-modal .modal-body p { font-size: 1.1rem; color: var(--dark-gray); margin: 0 0 1.5rem 0; line-height: 1.6; }
        .modal-actions { display: flex; gap: 1rem; justify-content: center; }
        .modal-btn {
            padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 1rem;
            cursor: pointer; transition: var(--transition); border: none; display: inline-flex; align-items: center; gap: 0.5rem;
        }
        .modal-btn:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .modal-btn-cancel { background: var(--light-gray); color: var(--dark-gray); }
        .modal-btn-cancel:hover { background: #e2e6ea; }
        .modal-btn-confirm { background: linear-gradient(135deg, var(--danger-red) 0%, #c82333 100%); color: white; }
        .modal-btn-confirm:hover { box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4); }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideIn { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* ===== MAIN CONTENT ===== */
        .main-container { padding: 2rem 0; }
        .page-header { text-align: center; margin-bottom: 2rem; padding: 0 1rem; }
        .page-title { font-size: 2.5rem; font-weight: 700; color: var(--primary-blue); margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        .page-subtitle { font-size: 1.1rem; color: var(--dark-gray); font-weight: 400; }

        /* ===== ACTION BAR ===== */
        .action-bar {
            background: white; border-radius: var(--border-radius); box-shadow: var(--shadow);
            padding: 1.5rem; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;
        }
        .submit-buttons { display: flex; gap: 1rem; flex-wrap: wrap; }
        .submit-btn {
            background: linear-gradient(135deg, var(--success-green) 0%, #20c997 100%);
            color: white; border: none; padding: 12px 24px; border-radius: 25px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: var(--transition);
            display: flex; align-items: center; gap: 0.5rem; box-shadow: var(--shadow);
        }
        .submit-btn.tos { background: linear-gradient(135deg, var(--accent-blue) 0%, var(--secondary-blue) 100%); }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3); }
        .submit-btn.tos:hover { box-shadow: 0 6px 20px rgba(74, 144, 226, 0.3); }

        .search-form { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
        .search-input {
            padding: 12px 20px; border: 2px solid var(--primary-blue); border-radius: 25px; width: 350px; font-size: 1rem; transition: var(--transition); outline: none;
        }
        .search-input:focus { border-color: var(--accent-blue); box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1); }
        .search-btn {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 500; cursor: pointer; transition: var(--transition);
        }
        .search-btn:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .clear-btn { background: var(--dark-gray); color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 500; cursor: pointer; transition: var(--transition); }
        .clear-btn:hover { background: #5a6268; transform: translateY(-2px); }

        /* ===== TABLE CONTAINER ===== */
        .table-container { background: white; border-radius: var(--border-radius); box-shadow: var(--shadow); overflow: hidden; margin-bottom: 2rem; }
        .table-header { background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white; padding: 1rem 1.5rem; text-align: center; }
        .table-header h3 { margin: 0; font-size: 1.3rem; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 0.5rem; }
        .data-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        .data-table thead { background: var(--light-gray); }
        .data-table th, .data-table td { padding: 15px 12px; text-align: left; border-bottom: 1px solid rgba(0, 0, 0, 0.1); }
        .data-table th { font-weight: 600; color: var(--primary-blue); letter-spacing: 0.3px; font-size: 0.85rem; }
        .data-table tbody tr { transition: var(--transition); }
        .data-table tbody tr:hover { background: rgba(0, 31, 91, 0.03); }

        /* ===== STATUS BADGES ===== */
        .status-badge { display: inline-flex; align-items: center; gap: 0.3rem; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .status-badge.approved { background: linear-gradient(135deg, var(--success-green) 0%, #20c997 100%); color: white; }
        .status-badge.pending { background: linear-gradient(135deg, var(--warning-yellow) 0%, #ffb800 100%); color: #856404; }
        .status-badge.returned { background: linear-gradient(135deg, var(--danger-red) 0%, #c82333 100%); color: white; }

        /* ===== ACTION BUTTONS ===== */
        .action-links { display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap; }
        .action-btn { padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 0.8rem; font-weight: 500; transition: var(--transition); border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 0.3rem; }
        .action-btn.view { background: var(--accent-blue); color: white; }
        .action-btn.download { background: var(--success-green); color: white; }
        .action-btn.edit { background: var(--warning-yellow); color: #856404; }
        .action-btn.delete { background: var(--danger-red); color: white; }
        .action-btn:hover { transform: translateY(-2px); box-shadow: var(--shadow); }

        /* ===== COMMENT BUTTON ===== */
        .comment-btn {
            background: var(--accent-blue); color: white; border: none; padding: 6px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 500;
            cursor: pointer; transition: var(--transition); display: inline-flex; align-items: center; gap: 0.3rem; min-width: 80px; justify-content: center;
        }
        .comment-btn:hover { transform: translateY(-2px); box-shadow: var(--shadow); background: var(--secondary-blue); }
        .comment-btn.no-comment { background: var(--dark-gray); cursor: not-allowed; }
        .comment-btn.no-comment:hover { transform: none; background: var(--dark-gray); }

        /* ===== MODAL STYLES ===== */
        .custom-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(5px); z-index: 1060; justify-content: center; align-items: center; padding: 1rem; overflow-y: auto; }
        .modal-content { background: white; border-radius: var(--border-radius); box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); width: 100%; max-width: 800px; max-height: 90vh; overflow: hidden; animation: modalSlideIn 0.3s ease-out; position: relative; }
        .modal-content.small { max-width: 450px; }
        @keyframes modalSlideIn { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .modal-header { background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white; padding: 1.5rem 2rem; border-bottom: none; position: relative; }
        .modal-header.tos { background: linear-gradient(135deg, var(--accent-blue) 0%, var(--secondary-blue) 100%); }
        .modal-header.danger { background: linear-gradient(135deg, var(--danger-red) 0%, #c82333 100%); }
        .modal-title { font-size: 1.4rem; font-weight: 600; margin: 0; display: flex; align-items: center; gap: 0.5rem; }
        .close-modal { position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer; transition: var(--transition); width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%; }
        .close-modal:hover { background: rgba(255, 255, 255, 0.2); transform: rotate(90deg); }
        .modal-body { padding: 2rem; max-height: 60vh; overflow-y: auto; }
        .modal-footer { padding: 1.5rem 2rem; background: var(--light-gray); border-top: 1px solid rgba(0, 0, 0, 0.1); display: flex; justify-content: flex-end; gap: 1rem; }
        .modal-btn { padding: 12px 24px; border-radius: 8px; font-weight: 500; cursor: pointer; transition: var(--transition); border: none; font-size: 1rem; }
        .modal-btn.primary { background: linear-gradient(135deg, var(--success-green) 0%, #20c997 100%); color: white; }
        .modal-btn.primary.tos { background: linear-gradient(135deg, var(--accent-blue) 0%, var(--secondary-blue) 100%); }
        .modal-btn.secondary { background: var(--dark-gray); color: white; }
        .modal-btn.danger { background: linear-gradient(135deg, var(--danger-red) 0%, #c82333 100%); color: white; }
        .modal-btn:hover { transform: translateY(-2px); box-shadow: var(--shadow); }

        /* ===== DELETE MODAL STYLES ===== */
        .delete-confirmation-text { text-align: center; color: #333; font-size: 1.1rem; line-height: 1.6; margin: 1rem 0; }
        .delete-confirmation-text .exam-info {
            font-weight: 700; color: var(--danger-red);
            display: block; margin: 1rem 0; padding: 1rem; background: rgba(220, 53, 69, 0.1);
            border-radius: 8px; border-left: 4px solid var(--danger-red);
        }
        .delete-warning {
            background: #fff3cd; border: 2px solid #ffc107; border-radius: 8px; padding: 1rem; margin-top: 1rem; display: flex; align-items: center; gap: 0.75rem;
        }
        .delete-warning i { font-size: 1.5rem; color: #856404; }
        .delete-warning p { margin: 0; color: #856404; font-weight: 500; font-size: 0.95rem; }

        /* ===== COMMENT MODAL ===== */
        .comment-modal-content { max-width: 600px; }
        .comment-text {
            background: var(--light-gray); padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--accent-blue);
            font-size: 1rem; line-height: 1.6; color: #333; white-space: pre-wrap; word-wrap: break-word; margin: 0;
        }
        .no-comment-text { color: var(--dark-gray); font-style: italic; text-align: center; }

        /* ===== EMPTY STATE ===== */
        .empty-state { text-align: center; padding: 3rem 2rem; color: var(--dark-gray); }
        .empty-state i { font-size: 4rem; color: var(--primary-blue); margin-bottom: 1rem; opacity: 0.6; }
        .empty-state h4 { margin-bottom: 0.5rem; color: var(--primary-blue); }

        /* ===== DATE/TIME STYLING ===== */
        .datetime-info { font-size: 0.85rem; color: var(--dark-gray); line-height: 1.3; }
        .datetime-info .date { font-weight: 600; color: var(--primary-blue); }
        .datetime-info .time { color: var(--dark-gray); }

        /* ===== INSTRUCTOR INFO ===== */
        .instructor-info { color: var(--primary-blue); font-weight: 600; }

        /* ===== FLASH / TOAST ALERTS ===== */
        .flash-alert{
            position:fixed; top:90px; right:20px; display:flex; align-items:center; gap:.6rem;
            padding:12px 16px; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,.15);
            z-index:2001; opacity:0; transform:translateY(-10px);
            transition:opacity .25s ease, transform var(--transition), box-shadow var(--transition), background-color var(--transition);
            max-width:460px;
        }
        .flash-alert.show{ opacity:1; transform:translateY(0); }
        .flash-alert i{ font-size:1.1rem; }
        .flash-alert .message{ flex:1; }
        .flash-alert .close{
            background:transparent; border:0; color:inherit; cursor:pointer; width:32px; height:32px; border-radius:50%;
            display:grid; place-items:center; font-size:18px; transition:var(--transition);
        }
        .flash-alert .close:hover{ background:rgba(255,255,255,.2); transform:rotate(90deg); }
        .flash-alert.success{ background:linear-gradient(135deg, var(--success-green) 0%, #20c997 100%); color:#fff; }
        .flash-alert.danger{ background:linear-gradient(135deg, var(--danger-red) 0%, #c82333 100%); color:#fff; }

        /* ===== REALTIME VALIDATION ===== */
        .field-error { color: var(--danger-red); font-size: 0.9rem; margin-top: 6px; display: none; }
        .field-hint { color: var(--dark-gray); font-size: 0.85rem; margin-top: 6px; }
        .input-invalid { border-color: var(--danger-red) !important; box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.08) !important; }
        .input-valid { border-color: var(--success-green) !important; box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.08) !important; }
        .file-upload-label.error { border-color: var(--danger-red); color: var(--danger-red); background: rgba(220, 53, 69, 0.05); }
        .file-upload-label.success { border-color: var(--success-green); color: var(--success-green); background: rgba(40, 167, 69, 0.05); }
        .modal-btn.primary:disabled,
        .modal-btn.primary.tos:disabled { opacity: 0.6; cursor: not-allowed; filter: grayscale(20%); }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .page-title { font-size: 2rem; }
            .action-bar { flex-direction: column; align-items: stretch; }
            .submit-buttons { justify-content: center; }
            .search-form { justify-content: stretch; }
            .search-input { width: 100%; min-width: auto; }
            .data-table { font-size: 0.8rem; }
            .data-table th, .data-table td { padding: 10px 8px; }
            .modal-content { margin: 1rem; max-width: calc(100% - 2rem); }
            .modal-body { padding: 1.5rem; }
            .action-links { flex-direction: column; align-items: flex-start; }
            .flash-alert{ top:76px; left:12px; right:12px; max-width:none; }
        }

        @media (max-width: 480px) {
            .page-title { font-size: 1.7rem; }
            .action-bar { padding: 1rem; }
            .modal-body { padding: 1rem; }
            .modal-footer { padding: 1rem; flex-direction: column; }
            .modal-btn { width: 100%; }
            .submit-buttons { flex-direction: column; }
        }

        @media (max-width: 1200px) {
            .table-container { overflow-x: auto; }
            .data-table { min-width: 1200px; }
        }

        /* ===== FORM (shared) ===== */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--primary-blue); }
        .form-control { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; transition: var(--transition); outline: none; }
        .form-control:focus { border-color: var(--accent-blue); box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1); }
        .form-select { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e"); background-position: right 12px center; background-repeat: no-repeat; background-size: 16px; appearance: none; }
        .file-upload-label { display: block; border: 2px dashed #e0e0e0; padding: 20px; border-radius: 8px; text-align: center; cursor: pointer; transition: var(--transition); background: #f9f9f9; }
        .file-upload-label:hover { border-color: var(--accent-blue); background: rgba(74, 144, 226, 0.05); }
        .file-upload-label.has-file { border-color: var(--success-green); background: rgba(40, 167, 69, 0.05); color: var(--success-green); }
        .file-upload-input { display: none; }
        .file-upload-icon { font-size: 2rem; color: var(--accent-blue); margin-bottom: 0.5rem; display: block; }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <div class="logo">
            <img src="{{ asset('logo.png') }}" alt="CED Logo">
            <span style="color: white;">CED's Academic Resources Management</span>
        </div>

        <button class="navbar-toggler d-lg-none" type="button" onclick="openSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <div class="nav-links d-none d-lg-flex">
            <a href="{{ route('faculty.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
            <a href="{{ route('faculty.research') }}"><i class="fas fa-microscope me-2"></i>Research</a>
            <a href="{{ route('faculty.syllabus') }}"><i class="fas fa-book me-2"></i>Syllabus</a>
            <a href="{{ route('faculty.exam') }}" class="active"><i class="fas fa-clipboard-list me-2"></i>Exam Bank</a>
            <a href="{{ route('settings.faculty') }}" class="profile-section-nav">
                @if(Auth::user()->profile_picture)
                    <img src="{{ asset('profile_pictures/' . Auth::user()->profile_picture) }}" 
                         alt="Profile Picture" 
                         class="profile-img">
                @else
                    <i class="fas fa-user-circle" style="font-size: 30px; color: white;"></i>
                @endif
                <span class="profile-name-nav">{{ Auth::user()->name }}</span>
            </a>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar -->
<div id="mobileSidebar" class="mobile-sidebar">
    <a href="javascript:void(0)" class="closebtn" onclick="closeSidebar()"><i class="fas fa-times"></i></a>
    <div class="profile-section">
        @if(Auth::user()->profile_picture)
            <img src="{{ asset('profile_pictures/' . Auth::user()->profile_picture) }}" alt="Profile Picture">
        @else
            <img src="{{ asset('images/default-user.png') }}" alt="Default User Icon">
        @endif
        <span class="profile-name-nav">{{ Auth::user()->name }}</span>
        <span class="role-badge">{{ strtoupper(Auth::user()->role) }}</span>
    </div>

    <a href="{{ route('faculty.dashboard') }}" onclick="closeSidebar()"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
    <a href="{{ route('faculty.research') }}" onclick="closeSidebar()"><i class="fas fa-microscope me-2"></i>Research</a>
    <a href="{{ route('faculty.syllabus') }}" onclick="closeSidebar()"><i class="fas fa-book me-2"></i>Syllabus</a>
    <a href="{{ route('faculty.exam') }}" class="active" onclick="closeSidebar()"><i class="fas fa-clipboard-list me-2"></i>Exam Bank</a>
    <a href="{{ route('settings.faculty') }}" onclick="closeSidebar()"><i class="fas fa-user me-2"></i>Profile</a>
    <a href="{{ route('faculty.settings.edit') }}" onclick="closeSidebar()"><i class="fas fa-user-edit me-2"></i>Edit Profile</a>

    <div class="logout-section">
        <button type="button" class="logout-btn" onclick="showLogoutModal()"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
    </div>
</div>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="modal-overlay" onclick="closeModalOnOverlay(event)">
    <div class="logout-modal">
        <div class="modal-header">
            <i class="fas fa-exclamation-triangle"></i>
            <div class="modal-header-content">
                <h3>Confirm Logout</h3>
                <p>Are you sure you want to leave?</p>
            </div>
        </div>
        <div class="modal-body">
            <p>You will be signed out of your account and redirected to the login page.</p>
            <div class="modal-actions">
                <button type="button" class="modal-btn modal-btn-cancel" onclick="closeLogoutModal()">
                    <i class="fas fa-times"></i>
                    Cancel
                </button>
                <button type="button" class="modal-btn modal-btn-confirm" onclick="confirmLogout()">
                    <i class="fas fa-sign-out-alt"></i>
                    Yes, Logout
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Logout Form -->
<form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display: none;">
    @csrf
</form>

<!-- Main Content -->
<div class="main-container">
    <div class="container">

        @if(session('success'))
            <div id="flashSuccess" class="flash-alert success" role="alert" aria-live="polite">
                <i class="fas fa-check-circle"></i>
                <span class="message">{{ session('success') }}</span>
                <button type="button" class="close" data-close aria-label="Dismiss">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div id="flashError" class="flash-alert danger" role="alert" aria-live="assertive">
                <i class="fas fa-exclamation-triangle"></i>
                <span class="message">{{ session('error') }}</span>
                <button type="button" class="close" data-close aria-label="Dismiss">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        <div class="page-header">
            <h1 class="page-title">Exam Bank</h1>
            <p class="page-subtitle">Manage and submit your exam documents</p>
        </div>

        <div class="action-bar">
            <div class="submit-buttons">
                <button class="submit-btn" onclick="openTestQuestionModal()">
                    <i class="fas fa-plus"></i>Submit Test Questions
                </button>
                <button class="submit-btn tos" onclick="openTOSModal()">
                    <i class="fas fa-table"></i>Submit Table of Specification
                </button>
            </div>

            <form class="search-form" action="{{ route('faculty.exam') }}" method="GET">
                <input type="text" name="search" class="search-input" placeholder="Search exam documents..." value="{{ request('search') }}">
                <button type="submit" class="search-btn"><i class="fas fa-search me-1"></i>Search</button>
                <button type="button" class="clear-btn" onclick="clearSearch()"><i class="fas fa-times me-1"></i>Clear</button>
            </form>
        </div>

        <!-- Exam Table -->
        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-clipboard-list me-2"></i>Your Exam Submissions</h3>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i>ID</th>
                            <th><i class="fas fa-file-alt me-1"></i>Exam Type</th>
                            <th><i class="fas fa-journal-whills me-1"></i>Course Code</th>
                            <th><i class="fas fa-book me-1"></i>Course Title</th>
                            <th><i class="fas fa-calendar-week me-1"></i>Semester</th>
                            <th><i class="fas fa-calendar me-1"></i>Academic Year</th>
                            <th><i class="fas fa-university me-1"></i>Campus</th>
                            <th><i class="fas fa-building me-1"></i>College</th>
                            <th><i class="fas fa-user me-1"></i>Instructor</th>
                            <th><i class="fas fa-calendar-day me-1"></i>Submitted</th>
                            <th><i class="fas fa-comment me-1"></i>Dean's Comment</th>
                            <th><i class="fas fa-info-circle me-1"></i>Status</th>
                            <th><i class="fas fa-cog me-1"></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($exams as $exam)
                            <tr>
                                <td><strong>{{ $exam->exam_id }}</strong></td>
                                <td><span class="badge bg-info text-dark"><strong>{{ $exam->exam_type }}</strong></span></td>
                                <td><span class="badge bg-primary"><strong>{{ $exam->course_code }}</strong></span></td>
                                <td>{{ $exam->course_title }}</td>
                                <td>{{ $exam->semester }}</td>
                                <td>{{ $exam->academic_year }}</td>
                                <td>{{ $exam->campus }}</td>
                                <td>{{ $exam->college }}</td>
                                <td><div class="instructor-info">{{ $exam->instructor }}</div></td>
                                <td>
                                    <div class="datetime-info">
                                        <div class="date">{{ $exam->created_at->setTimezone('Asia/Manila')->format('M d, Y') }}</div>
                                        <div class="time">{{ $exam->created_at->setTimezone('Asia/Manila')->format('h:i A') }}</div>
                                    </div>
                                </td>
                                <td>
                                    @php $comment = $exam->dean_comment ?? $exam->comment; @endphp
                                    @if(is_string($comment) && trim($comment) !== '')
                                        <button class="comment-btn" onclick='openCommentModal(@json($comment))'>
                                            <i class="fas fa-eye"></i>View Comment
                                        </button>
                                    @else
                                        <button class="comment-btn no-comment" disabled>
                                            <i class="fas fa-minus"></i>None
                                        </button>
                                    @endif
                                </td>
                                <td>
                                    @if ($exam->status === 'Approved')
                                        <span class="status-badge approved"><i class="fas fa-check-circle"></i>Approved</span>
                                    @elseif ($exam->status === 'Returned')
                                        <span class="status-badge returned"><i class="fas fa-exclamation-triangle"></i>Returned</span>
                                    @else
                                        <span class="status-badge pending"><i class="fas fa-clock"></i>Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-links">
                                        @if ($exam->status === 'Approved')
                                            <a href="{{ route('faculty.exam.view', $exam->exam_id) }}" target="_blank" class="action-btn view">
                                                <i class="fas fa-eye"></i>View
                                            </a>
                                            <a href="{{ route('faculty.exam.download', $exam->exam_id) }}" class="action-btn download">
                                                <i class="fas fa-download"></i>Download
                                            </a>
                                        @elseif ($exam->status === 'Returned')
                                            <button class="action-btn edit" onclick="openEditModal({{ $exam->exam_id }}, '{{ addslashes($exam->exam_type) }}', '{{ addslashes($exam->course_code) }}', '{{ addslashes($exam->course_title) }}', '{{ $exam->semester }}', '{{ $exam->academic_year }}', '{{ $exam->campus }}', '{{ addslashes($exam->college) }}')">
                                                <i class="fas fa-edit"></i>Edit
                                            </button>
                                            <a href="{{ route('faculty.exam.view', $exam->exam_id) }}" target="_blank" class="action-btn view">
                                                <i class="fas fa-eye"></i>View
                                            </a>
                                        @else
                                            <a href="{{ route('faculty.exam.view', $exam->exam_id) }}" target="_blank" class="action-btn view">
                                                <i class="fas fa-eye"></i>View
                                            </a>
                                        @endif

                                        @if ($exam->status !== 'Approved')
                                            <button type="button" class="action-btn delete" onclick="openDeleteModal({{ $exam->exam_id }}, '{{ addslashes($exam->exam_type) }}', '{{ addslashes($exam->course_code) }}', '{{ addslashes($exam->course_title) }}')">
                                                <i class="fas fa-trash"></i>Delete
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13">
                                    <div class="empty-state">
                                        <i class="fas fa-clipboard-list"></i>
                                        <h4>No Exam Submitted</h4>
                                        <p>You haven't submitted any exam documents yet. Click "Submit Test Questions" or "Submit Table of Specification" to get started.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Submit Test Questions Modal -->
<div id="testQuestionModal" class="custom-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-plus-circle"></i>Submit Test Questions</h3>
            <button class="close-modal" onclick="closeTestQuestionModal()"><i class="fas fa-times"></i></button>
        </div>

        <form id="testQuestionForm" method="POST" action="{{ route('faculty.exam.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            <input type="hidden" name="submission_type" value="test_questions">
            <div class="modal-body">
                <div class="form-grid">
                    <div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-file-alt me-1"></i>Test Question Type *</label>
                            <select id="test_exam_type" name="exam_type" class="form-control form-select" required>
                                <option value="" disabled {{ old('submission_type')==='test_questions' && old('exam_type') ? '' : 'selected' }}>Select Test Question Type</option>
                                <option value="TQM" {{ old('submission_type')==='test_questions' && old('exam_type')==='TQM' ? 'selected' : '' }}>TQM (Test Question Midterm)</option>
                                <option value="TQF" {{ old('submission_type')==='test_questions' && old('exam_type')==='TQF' ? 'selected' : '' }}>TQF (Test Question Final)</option>
                            </select>
                            <div id="error_test_exam_type" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-journal-whills me-1"></i>Course Code *</label>
                            <input type="text" id="test_course_code" name="course_code" class="form-control" required placeholder="e.g., CS 101" value="{{ old('submission_type')==='test_questions' ? old('course_code') : '' }}">
                            <div id="error_test_course_code" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-calendar-alt me-1"></i>Semester *</label>
                            <select id="test_semester" name="semester" class="form-control form-select" required>
                                <option value="" disabled {{ old('submission_type')==='test_questions' && old('semester') ? '' : 'selected' }}>Select Semester</option>
                                <option value="1st Semester" {{ old('submission_type')==='test_questions' && old('semester')==='1st Semester' ? 'selected' : '' }}>1st Semester</option>
                                <option value="2nd Semester" {{ old('submission_type')==='test_questions' && old('semester')==='2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
                                <option value="Mid Semester" {{ old('submission_type')==='test_questions' && old('semester')==='Mid Semester' ? 'selected' : '' }}>Mid Semester</option>
                            </select>
                            <div id="error_test_semester" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-university me-1"></i>Campus *</label>
                            <select id="testCampus" name="campus" class="form-control form-select" required>
                                <option value="" disabled {{ old('submission_type')==='test_questions' && old('campus') ? '' : 'selected' }}>Select Campus</option>
                                <option value="Caramoan" {{ old('submission_type')==='test_questions' && old('campus')==='Caramoan' ? 'selected' : '' }}>Caramoan</option>
                                <option value="Goa" {{ old('submission_type')==='test_questions' && old('campus')==='Goa' ? 'selected' : '' }}>Goa</option>
                                <option value="Lagonoy" {{ old('submission_type')==='test_questions' && old('campus')==='Lagonoy' ? 'selected' : '' }}>Lagonoy</option>
                                <option value="Sagnay" {{ old('submission_type')==='test_questions' && old('campus')==='Sagnay' ? 'selected' : '' }}>Sagnay</option>
                                <option value="Salogon" {{ old('submission_type')==='test_questions' && old('campus')==='Salogon' ? 'selected' : '' }}>Salogon</option>
                                <option value="San Jose" {{ old('submission_type')==='test_questions' && old('campus')==='San Jose' ? 'selected' : '' }}>San Jose</option>
                                <option value="Tinambac" {{ old('submission_type')==='test_questions' && old('campus')==='Tinambac' ? 'selected' : '' }}>Tinambac</option>
                            </select>
                            <div id="error_test_campus" class="field-error"></div>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-book me-1"></i>Course Title *</label>
                            <input type="text" id="test_course_title" name="course_title" class="form-control" required placeholder="Enter course title" value="{{ old('submission_type')==='test_questions' ? old('course_title') : '' }}">
                            <div id="error_test_course_title" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-graduation-cap me-1"></i>Academic Year *</label>
                            <input type="text" id="test_academic_year" name="academic_year" class="form-control" required placeholder="e.g., 2023-2024" value="{{ old('submission_type')==='test_questions' ? old('academic_year') : '' }}">
                            <div id="error_test_academic_year" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-building me-1"></i>College *</label>
                            <select id="testCollege" name="college" class="form-control form-select" required>
                                <option value="" disabled {{ old('submission_type')==='test_questions' && old('college') ? '' : 'selected' }}>Select College</option>
                            </select>
                            <div id="error_test_college" class="field-error"></div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label"><i class="fas fa-paperclip me-1"></i>Test Questions File *</label>
                    <input type="file" name="file" id="testFileUpload" class="file-upload-input" required accept=".pdf,.doc,.docx">
                    <label for="testFileUpload" id="testFileLabel" class="file-upload-label">
                        <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                        <div id="testFileText">
                            <strong>Click to upload your test questions file</strong><br>
                            <small>Supported formats: PDF, DOC, DOCX (Max: 10MB)</small>
                        </div>
                    </label>
                    <div id="error_test_file" class="field-error"></div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="modal-btn secondary" onclick="closeTestQuestionModal()"><i class="fas fa-times me-1"></i>Cancel</button>
                <button type="submit" id="testSubmitBtn" class="modal-btn primary" disabled><i class="fas fa-paper-plane me-1"></i>Submit Test Questions</button>
            </div>
        </form>
    </div>
</div>

<!-- Submit Table of Specification Modal -->
<div id="tosModal" class="custom-modal">
    <div class="modal-content">
        <div class="modal-header tos">
            <h3 class="modal-title"><i class="fas fa-table"></i>Submit Table of Specification</h3>
            <button class="close-modal" onclick="closeTOSModal()"><i class="fas fa-times"></i></button>
        </div>

        <form id="tosForm" method="POST" action="{{ route('faculty.exam.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            <input type="hidden" name="submission_type" value="tos">
            <div class="modal-body">
                <div class="form-grid">
                    <div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-table me-1"></i>TOS Type *</label>
                            <select id="tos_exam_type" name="exam_type" class="form-control form-select" required>
                                <option value="" disabled {{ old('submission_type')==='tos' && old('exam_type') ? '' : 'selected' }}>Select TOS Type</option>
                                <option value="TOSM" {{ old('submission_type')==='tos' && old('exam_type')==='TOSM' ? 'selected' : '' }}>TOSM (Table of Specification Midterm)</option>
                                <option value="TOSF" {{ old('submission_type')==='tos' && old('exam_type')==='TOSF' ? 'selected' : '' }}>TOSF (Table of Specification Final)</option>
                            </select>
                            <div id="error_tos_exam_type" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-journal-whills me-1"></i>Course Code *</label>
                            <input type="text" id="tos_course_code" name="course_code" class="form-control" required placeholder="e.g., CS 101" value="{{ old('submission_type')==='tos' ? old('course_code') : '' }}">
                            <div id="error_tos_course_code" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-calendar-alt me-1"></i>Semester *</label>
                            <select id="tos_semester" name="semester" class="form-control form-select" required>
                                <option value="" disabled {{ old('submission_type')==='tos' && old('semester') ? '' : 'selected' }}>Select Semester</option>
                                <option value="1st Semester" {{ old('submission_type')==='tos' && old('semester')==='1st Semester' ? 'selected' : '' }}>1st Semester</option>
                                <option value="2nd Semester" {{ old('submission_type')==='tos' && old('semester')==='2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
                                <option value="Mid Semester" {{ old('submission_type')==='tos' && old('semester')==='Mid Semester' ? 'selected' : '' }}>Mid Semester</option>
                            </select>
                            <div id="error_tos_semester" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-university me-1"></i>Campus *</label>
                            <select id="tosCampus" name="campus" class="form-control form-select" required>
                                <option value="" disabled {{ old('submission_type')==='tos' && old('campus') ? '' : 'selected' }}>Select Campus</option>
                                <option value="Caramoan" {{ old('submission_type')==='tos' && old('campus')==='Caramoan' ? 'selected' : '' }}>Caramoan</option>
                                <option value="Goa" {{ old('submission_type')==='tos' && old('campus')==='Goa' ? 'selected' : '' }}>Goa</option>
                                <option value="Lagonoy" {{ old('submission_type')==='tos' && old('campus')==='Lagonoy' ? 'selected' : '' }}>Lagonoy</option>
                                <option value="Sagnay" {{ old('submission_type')==='tos' && old('campus')==='Sagnay' ? 'selected' : '' }}>Sagnay</option>
                                <option value="Salogon" {{ old('submission_type')==='tos' && old('campus')==='Salogon' ? 'selected' : '' }}>Salogon</option>
                                <option value="San Jose" {{ old('submission_type')==='tos' && old('campus')==='San Jose' ? 'selected' : '' }}>San Jose</option>
                                <option value="Tinambac" {{ old('submission_type')==='tos' && old('campus')==='Tinambac' ? 'selected' : '' }}>Tinambac</option>
                            </select>
                            <div id="error_tos_campus" class="field-error"></div>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-book me-1"></i>Course Title *</label>
                            <input type="text" id="tos_course_title" name="course_title" class="form-control" required placeholder="Enter course title" value="{{ old('submission_type')==='tos' ? old('course_title') : '' }}">
                            <div id="error_tos_course_title" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-graduation-cap me-1"></i>Academic Year *</label>
                            <input type="text" id="tos_academic_year" name="academic_year" class="form-control" required placeholder="e.g., 2023-2024" value="{{ old('submission_type')==='tos' ? old('academic_year') : '' }}">
                            <div id="error_tos_academic_year" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-building me-1"></i>College *</label>
                            <select id="tosCollege" name="college" class="form-control form-select" required>
                                <option value="" disabled {{ old('submission_type')==='tos' && old('college') ? '' : 'selected' }}>Select College</option>
                            </select>
                            <div id="error_tos_college" class="field-error"></div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label"><i class="fas fa-paperclip me-1"></i>Table of Specification File *</label>
                    <input type="file" name="file" id="tosFileUpload" class="file-upload-input" required accept=".pdf,.doc,.docx">
                    <label for="tosFileUpload" id="tosFileLabel" class="file-upload-label">
                        <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                        <div id="tosFileText">
                            <strong>Click to upload your table of specification file</strong><br>
                            <small>Supported formats: PDF, DOC, DOCX (Max: 10MB)</small>
                        </div>
                    </label>
                    <div id="error_tos_file" class="field-error"></div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="modal-btn secondary" onclick="closeTOSModal()"><i class="fas fa-times me-1"></i>Cancel</button>
                <button type="submit" id="tosSubmitBtn" class="modal-btn primary tos" disabled><i class="fas fa-paper-plane me-1"></i>Submit Table of Specification</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Exam Modal -->
<div id="editModal" class="custom-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-edit"></i>Edit Exam Submission</h3>
            <button class="close-modal" onclick="closeEditModal()"><i class="fas fa-times"></i></button>
        </div>
        
        <form id="editExamForm" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            <div class="modal-body">
                <input type="hidden" id="edit_exam_id" name="exam_id" value="{{ old('exam_id', session('open_edit_id')) }}">
                <div class="form-grid">
                    <div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-file-alt me-1"></i>Exam Type *</label>
                            <select id="edit_exam_type" name="exam_type" class="form-control form-select" required>
                                <option value="" disabled>Select Exam Type</option>
                                <option value="TQM" {{ old('exam_type')==='TQM' ? 'selected' : '' }}>TQM (Test Question Midterm)</option>
                                <option value="TQF" {{ old('exam_type')==='TQF' ? 'selected' : '' }}>TQF (Test Question Final)</option>
                                <option value="TOSM" {{ old('exam_type')==='TOSM' ? 'selected' : '' }}>TOSM (TOS Midterm)</option>
                                <option value="TOSF" {{ old('exam_type')==='TOSF' ? 'selected' : '' }}>TOSF (TOS Final)</option>
                            </select>
                            <div id="error_edit_exam_type" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-journal-whills me-1"></i>Course Code *</label>
                            <input type="text" id="edit_course_code" name="course_code" class="form-control" required placeholder="e.g., CS 101" value="{{ old('course_code') }}">
                            <div id="error_edit_course_code" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-calendar-alt me-1"></i>Semester *</label>
                            <select id="edit_semester" name="semester" class="form-control form-select" required>
                                <option value="" disabled>Select Semester</option>
                                <option value="1st Semester" {{ old('semester')==='1st Semester' ? 'selected' : '' }}>1st Semester</option>
                                <option value="2nd Semester" {{ old('semester')==='2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
                                <option value="Mid Semester" {{ old('semester')==='Mid Semester' ? 'selected' : '' }}>Mid Semester</option>
                            </select>
                            <div id="error_edit_semester" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-university me-1"></i>Campus *</label>
                            <select id="edit_campus" name="campus" class="form-control form-select" required>
                                <option value="" disabled>Select Campus</option>
                                <option value="Caramoan" {{ old('campus')==='Caramoan' ? 'selected' : '' }}>Caramoan</option>
                                <option value="Goa" {{ old('campus')==='Goa' ? 'selected' : '' }}>Goa</option>
                                <option value="Lagonoy" {{ old('campus')==='Lagonoy' ? 'selected' : '' }}>Lagonoy</option>
                                <option value="Sagnay" {{ old('campus')==='Sagnay' ? 'selected' : '' }}>Sagnay</option>
                                <option value="Salogon" {{ old('campus')==='Salogon' ? 'selected' : '' }}>Salogon</option>
                                <option value="San Jose" {{ old('campus')==='San Jose' ? 'selected' : '' }}>San Jose</option>
                                <option value="Tinambac" {{ old('campus')==='Tinambac' ? 'selected' : '' }}>Tinambac</option>
                            </select>
                            <div id="error_edit_campus" class="field-error"></div>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-book me-1"></i>Course Title *</label>
                            <input type="text" id="edit_course_title" name="course_title" class="form-control" required placeholder="Enter course title" value="{{ old('course_title') }}">
                            <div id="error_edit_course_title" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-graduation-cap me-1"></i>Academic Year *</label>
                            <input type="text" id="edit_academic_year" name="academic_year" class="form-control" required placeholder="e.g., 2023-2024" value="{{ old('academic_year') }}">
                            <div id="error_edit_academic_year" class="field-error"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-building me-1"></i>College *</label>
                            <select id="edit_college" name="college" class="form-control form-select" required>
                                <option value="" disabled>Select College</option>
                            </select>
                            <div id="error_edit_college" class="field-error"></div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label"><i class="fas fa-paperclip me-1"></i>Exam File (Optional - Leave empty to keep current)</label>
                    <input type="file" name="file" id="editFileUpload" class="file-upload-input" accept=".pdf,.doc,.docx">
                    <label for="editFileUpload" id="editFileLabel" class="file-upload-label">
                        <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                        <div id="editFileText">
                            <strong>Click to upload new file (optional)</strong><br>
                            <small>Leave empty to keep existing file. Supported: PDF, DOC, DOCX (Max: 10MB)</small>
                        </div>
                    </label>
                    <div id="error_edit_file" class="field-error"></div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="modal-btn secondary" onclick="closeEditModal()"><i class="fas fa-times me-1"></i>Cancel</button>
                <button type="submit" id="editSubmitBtn" class="modal-btn primary" disabled><i class="fas fa-save me-1"></i>Update Exam</button>
            </div>
        </form>
    </div>
</div>

<!-- Comment Modal -->
<div id="commentModal" class="custom-modal">
    <div class="modal-content comment-modal-content">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-comment"></i>Dean's Comment</h3>
            <button class="close-modal" onclick="closeCommentModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <p id="commentText" class="comment-text"></p>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-btn secondary" onclick="closeCommentModal()"><i class="fas fa-times me-1"></i>Close</button>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="custom-modal">
    <div class="modal-content small">
        <div class="modal-header danger">
            <h3 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion</h3>
            <button class="close-modal" onclick="closeDeleteModal()"><i class="fas fa-times"></i></button>
        </div>
        
        <div class="modal-body">
            <div class="delete-confirmation-text">
                <p>Are you sure you want to delete this exam?</p>
                <span class="exam-info" id="deleteExamInfo">
                    <div id="deleteExamType"></div>
                    <div id="deleteCourseCode"></div>
                    <div id="deleteCourseTitle"></div>
                </span>
            </div>
            
            <div class="delete-warning">
                <i class="fas fa-exclamation-circle"></i>
                <p>This action cannot be undone. All data associated with this exam will be permanently deleted.</p>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="modal-btn secondary" onclick="closeDeleteModal()"><i class="fas fa-times me-1"></i>Cancel</button>
            <form id="deleteExamForm" method="POST" style="display:inline; margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="modal-btn danger"><i class="fas fa-trash me-1"></i>Delete Exam</button>
            </form>
        </div>
    </div>
</div>

<script>
// Global variable to store delete form data
let deleteExamId = null;

/* ===== SIDEBAR (consistent with dashboard) ===== */
function openSidebar(){
    const sidebar = document.getElementById("mobileSidebar");
    const vw = window.innerWidth || document.documentElement.clientWidth;
    const targetWidth = vw <= 480 ? Math.min(280, Math.floor(vw * 0.85)) : Math.min(260, Math.floor(vw * 0.90));
    sidebar.style.width = targetWidth + "px";
    sidebar.classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeSidebar(){
    const sidebar = document.getElementById("mobileSidebar");
    sidebar.classList.remove('open');
    sidebar.style.width = "0";
    document.body.style.overflow = 'auto';
}

/* ===== FLASH ALERT HELPERS ===== */
function initFlashAutoHide(id, delayMs){
    const el = document.getElementById(id);
    if(!el) return;
    requestAnimationFrame(()=> el.classList.add('show'));
    const remove = () => {
        el.classList.remove('show');
        setTimeout(()=> { if(el && el.parentNode){ el.parentNode.removeChild(el); } }, 250);
    };
    const closeBtn = el.querySelector('[data-close]');
    if(closeBtn){ closeBtn.addEventListener('click', remove); }
    setTimeout(remove, delayMs || 2500);
}

/* ===== LOGOUT MODAL ===== */
function showLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}
function closeModalOnOverlay(event) {
    if (event.target.id === 'logoutModal') closeLogoutModal();
}
function confirmLogout() { document.getElementById('logoutForm').submit(); }

/* ===== SUBMIT MODALS ===== */
function openTestQuestionModal(){ document.getElementById("testQuestionModal").style.display = "flex"; document.body.style.overflow = 'hidden'; }
function closeTestQuestionModal(){ document.getElementById("testQuestionModal").style.display = "none"; document.body.style.overflow = 'auto'; resetTestQuestionForm(); }
function openTOSModal(){ document.getElementById("tosModal").style.display = "flex"; document.body.style.overflow = 'hidden'; }
function closeTOSModal(){ document.getElementById("tosModal").style.display = "none"; document.body.style.overflow = 'auto'; resetTOSForm(); }

/* ===== EDIT MODAL ===== */
function openEditModal(id, examType, courseCode, courseTitle, semester, academicYear, campus, college) {
    document.getElementById('edit_exam_id').value = id;
    document.getElementById('edit_exam_type').value = examType || '';
    document.getElementById('edit_course_code').value = courseCode || '';
    document.getElementById('edit_course_title').value = courseTitle || '';
    document.getElementById('edit_semester').value = semester || '';
    document.getElementById('edit_academic_year').value = academicYear || '';
    document.getElementById('edit_campus').value = campus || '';
    populateEditCollegeDropdown(campus, college || '');
    document.getElementById('editExamForm').action = "{{ url('/faculty/exam/update') }}/" + id;
    validateEditForm(false);
    updateEditSubmitState();
    document.getElementById('editModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
    document.body.style.overflow = 'auto';
    document.getElementById('editExamForm').reset();
    document.getElementById('editFileText').innerHTML = '<strong>Click to upload new file (optional)</strong><br><small>Leave empty to keep existing file. Supported: PDF, DOC, DOCX (Max: 10MB)</small>';
    document.getElementById('editFileLabel').classList.remove('has-file','error','success');
    document.getElementById('edit_college').innerHTML = '<option value="" disabled selected>Select College</option>';
    clearEditErrors();
    updateEditSubmitState();
}

/* ===== DELETE MODAL ===== */
function openDeleteModal(examId, examType, courseCode, courseTitle) {
    deleteExamId = examId;
    document.getElementById("deleteExamType").innerHTML = '<strong>Exam Type:</strong> ' + examType;
    document.getElementById("deleteCourseCode").innerHTML = '<strong>Course Code:</strong> ' + courseCode;
    document.getElementById("deleteCourseTitle").innerHTML = '<strong>Course Title:</strong> ' + courseTitle;
    document.getElementById("deleteExamForm").action = "{{ url('/faculty/exam/delete') }}/" + examId;
    document.getElementById("deleteModal").style.display = "flex";
    document.body.style.overflow = 'hidden';
}
function closeDeleteModal() {
    document.getElementById("deleteModal").style.display = "none";
    document.body.style.overflow = 'auto';
    deleteExamId = null;
}

/* ===== SEARCH ===== */
function clearSearch(){ window.location.href = "{{ route('faculty.exam') }}"; }

/* ===== FORM RESET ===== */
function resetTestQuestionForm(){
    document.querySelector('#testQuestionModal form').reset();
    document.getElementById("testFileText").innerHTML = '<strong>Click to upload your test questions file</strong><br><small>Supported formats: PDF, DOC, DOCX (Max: 10MB)</small>';
    document.getElementById("testFileLabel").classList.remove('has-file','error','success');
    document.getElementById("testCollege").innerHTML = '<option value="" disabled selected>Select College</option>';
    clearCreateErrors('test');
    updateTestSubmitState();
}
function resetTOSForm(){
    document.querySelector('#tosModal form').reset();
    document.getElementById("tosFileText").innerHTML = '<strong>Click to upload your table of specification file</strong><br><small>Supported formats: PDF, DOC, DOCX (Max: 10MB)</small>';
    document.getElementById("tosFileLabel").classList.remove('has-file','error','success');
    document.getElementById("tosCollege").innerHTML = '<option value="" disabled selected>Select College</option>';
    clearCreateErrors('tos');
    updateTosSubmitState();
}

/* ===== CAMPUS → COLLEGE MAPPING ===== */
const colleges = {
    "Caramoan": ["College of Sustainable Communities and Ecosystems (CSCE)"],
    "Goa": [
        "College of Arts and Humanities (CAH)",
        "College of Business and Management (CBM)",
        "College of Education (CED)",
        "College of Engineering and Computational Science (CEC)",
        "College of Sciences (COS)"
    ],
    "Lagonoy": ["College of Public Safety and Community Health (CPSCH)"],
    "Sagnay": ["College of Fisheries and Marine Science (CFMS)"],
    "Salogon": ["College of Agribusiness and Community Development (CACD)"],
    "San Jose": ["College of Hospitality and Tourism Management (CHTM)"],
    "Tinambac": ["College of Environmental Science and Design (CESD)"]
};

document.getElementById("testCampus").addEventListener("change", function() {
    const campus = this.value;
    const collegeDropdown = document.getElementById("testCollege");
    collegeDropdown.innerHTML = '<option value="" disabled selected>Select College</option>';
    if (campus && colleges[campus]) {
        colleges[campus].forEach(function(college) {
            let option = document.createElement("option");
            option.value = college;
            option.textContent = college;
            if (college === @json(old('submission_type')==='test_questions' ? old('college') : null)) option.selected = true;
            collegeDropdown.appendChild(option);
        });
    }
    validateCreateCampus('test'); validateCreateCollege('test');
    updateTestSubmitState();
});

document.getElementById("tosCampus").addEventListener("change", function() {
    const campus = this.value;
    const collegeDropdown = document.getElementById("tosCollege");
    collegeDropdown.innerHTML = '<option value="" disabled selected>Select College</option>';
    if (campus && colleges[campus]) {
        colleges[campus].forEach(function(college) {
            let option = document.createElement("option");
            option.value = college;
            option.textContent = college;
            if (college === @json(old('submission_type')==='tos' ? old('college') : null)) option.selected = true;
            collegeDropdown.appendChild(option);
        });
    }
    validateCreateCampus('tos'); validateCreateCollege('tos');
    updateTosSubmitState();
});

// Edit modal: campus -> college population
document.getElementById("edit_campus").addEventListener("change", function() {
    const campus = this.value;
    const collegeDropdown = document.getElementById("edit_college");
    collegeDropdown.innerHTML = '<option value="" disabled selected>Select College</option>';
    if (campus && colleges[campus]) {
        colleges[campus].forEach(function(college) {
            let option = document.createElement("option");
            option.value = college;
            option.textContent = college;
            collegeDropdown.appendChild(option);
        });
    }
    validateEditCampus(); validateEditCollege();
    updateEditSubmitState();
});
function populateEditCollegeDropdown(campus, selectedCollege) {
    const collegeDropdown = document.getElementById("edit_college");
    collegeDropdown.innerHTML = '<option value="" disabled>Select College</option>';
    if (campus && colleges[campus]) {
        colleges[campus].forEach(function(college) {
            const option = document.createElement("option");
            option.value = college;
            option.textContent = college;
            if (college === selectedCollege) option.selected = true;
            collegeDropdown.appendChild(option);
        });
    }
}

/* ===== FILE UPLOAD DISPLAY ===== */
document.getElementById("testFileUpload").addEventListener("change", function() {
    const file = this.files[0];
    const fileText = document.getElementById("testFileText");
    const fileLabel = document.getElementById("testFileLabel");
    if (file) {
        let name = file.name;
        if (name.length > 40) name = name.substring(0, 37) + "...";
        fileText.innerHTML = `<strong>${name}</strong><br><small>File selected successfully</small>`;
        fileLabel.classList.add('has-file');
    } else {
        fileText.innerHTML = '<strong>Click to upload your test questions file</strong><br><small>Supported formats: PDF, DOC, DOCX (Max: 10MB)</small>';
        fileLabel.classList.remove('has-file','error','success');
    }
    validateCreateFile('test'); updateTestSubmitState();
});
document.getElementById("tosFileUpload").addEventListener("change", function() {
    const file = this.files[0];
    const fileText = document.getElementById("tosFileText");
    const fileLabel = document.getElementById("tosFileLabel");
    if (file) {
        let name = file.name;
        if (name.length > 40) name = name.substring(0, 37) + "...";
        fileText.innerHTML = `<strong>${name}</strong><br><small>File selected successfully</small>`;
        fileLabel.classList.add('has-file');
    } else {
        fileText.innerHTML = '<strong>Click to upload your table of specification file</strong><br><small>Supported formats: PDF, DOC, DOCX (Max: 10MB)</small>';
        fileLabel.classList.remove('has-file','error','success');
    }
    validateCreateFile('tos'); updateTosSubmitState();
});
document.getElementById("editFileUpload").addEventListener("change", function() {
    const file = this.files[0];
    const fileText = document.getElementById("editFileText");
    const fileLabel = document.getElementById("editFileLabel");
    if (file) {
        let name = file.name;
        if (name.length > 40) name = name.substring(0, 37) + "...";
        fileText.innerHTML = `<strong>${name}</strong><br><small>New file selected</small>`;
        fileLabel.classList.add('has-file');
    } else {
        fileText.innerHTML = '<strong>Click to upload new file (optional)</strong><br><small>Leave empty to keep existing file. Supported: PDF, DOC, DOCX (Max: 10MB)</small>';
        fileLabel.classList.remove('has-file','error','success');
    }
    validateEditFile(); updateEditSubmitState();
});

/* ===== REALTIME VALIDATION (shared) ===== */
const MAX_FILE_BYTES = 10 * 1024 * 1024;
const ALLOWED_EXTS = ['pdf','doc','docx'];
const CODE_REGEX = /^[A-Za-z]{2,10}(?:[ -]?\d{1,4})(?:[A-Za-z0-9-]{0,4})?$/;

function getExt(name){ const parts = (name || '').toLowerCase().split('.'); return parts.length > 1 ? parts.pop() : ''; }
function showError(el, errorId, message){
    if (el) { el.classList.remove('input-valid'); el.classList.add('input-invalid'); el.setAttribute('aria-invalid', 'true'); }
    const err = document.getElementById(errorId); if (err) { err.textContent = message; err.style.display = 'block'; }
}
function clearError(el, errorId){
    if (el) { el.classList.remove('input-invalid'); el.classList.add('input-valid'); el.setAttribute('aria-invalid', 'false'); }
    const err = document.getElementById(errorId); if (err) { err.textContent = ''; err.style.display = 'none'; }
}
function neutral(el, errorId){
    if (el) { el.classList.remove('input-invalid','input-valid'); el.removeAttribute('aria-invalid'); }
    const err = document.getElementById(errorId); if (err) { err.textContent = ''; err.style.display = 'none'; }
}
function hasVeryLongLettersToken(text){ return /[A-Za-z]{30,}/.test(text || ''); }

function validateCourseCode(elId, errorId, show=true){
    const el = document.getElementById(elId);
    const val = (el.value || '').trim();
    if (!val) { if(show) showError(el, errorId, 'Please enter the course code.'); return false; }
    if (!/[A-Za-z]/.test(val) || !/\d/.test(val)) { if(show) showError(el, errorId, 'Course code must include letters and numbers.'); return false; }
    if (!CODE_REGEX.test(val)) { if(show) showError(el, errorId, 'Use a code like ABC 123 or ABC-123.'); return false; }
    if (show) clearError(el, errorId); else neutral(el, errorId);
    return true;
}
function validateCourseTitle(elId, errorId, show=true){
    const el = document.getElementById(elId);
    const val = (el.value || '').trim();
    if (!val) { if(show) showError(el, errorId, 'Please enter the course title.'); return false; }
    if (!/[A-Za-z]/.test(val)) { if(show) showError(el, errorId, 'Course title must contain letters.'); return false; }
    if (!/\S+\s+\S+/.test(val)) { if(show) showError(el, errorId, 'Use words (at least two), not one continuous string.'); return false; }
    if (hasVeryLongLettersToken(val)) { if(show) showError(el, errorId, 'Avoid very long unbroken letter sequences.'); return false; }
    if (show) clearError(el, errorId); else neutral(el, errorId);
    return true;
}
function validateSemester(elId, errorId, show=true){
    const el = document.getElementById(elId);
    const val = el.value;
    if (!val) { if(show) showError(el, errorId, 'Please select a semester.'); return false; }
    if (show) clearError(el, errorId); else neutral(el, errorId);
    return true;
}
function validateAYFormat(ay){ return /^\d{4}-\d{4}$/.test(ay); }
function validateAYConsecutive(ay){
    if (!validateAYFormat(ay)) return false;
    const [y1,y2] = ay.split('-').map(Number);
    return y2 === y1 + 1;
}
function validateAcademicYear(elId, errorId, show=true){
    const el = document.getElementById(elId);
    const val = (el.value || '').trim();
    if (!val) { if(show) showError(el, errorId, 'Please enter the academic year.'); return false; }
    if (!validateAYFormat(val)) { if(show) showError(el, errorId, 'Format must be YYYY-YYYY (numbers only).'); return false; }
    if (!validateAYConsecutive(val)) { if(show) showError(el, errorId, 'Academic years must be consecutive (e.g., 2023-2024).'); return false; }
    if (show) clearError(el, errorId); else neutral(el, errorId);
    return true;
}
function validateCampus(elId, errorId, show=true){
    const el = document.getElementById(elId);
    const val = el.value;
    if (!val) { if(show) showError(el, errorId, 'Please select a campus.'); return false; }
    if (!colleges[val]) { if(show) showError(el, errorId, 'Please select a valid campus.'); return false; }
    if (show) clearError(el, errorId); else neutral(el, errorId);
    return true;
}
function validateCollege(campusElId, collegeElId, errorId, show=true){
    const campusEl = document.getElementById(campusElId);
    const colEl = document.getElementById(collegeElId);
    const campus = campusEl.value;
    const val = colEl.value;
    if (!val) { if(show) showError(colEl, errorId, 'Please select a college.'); return false; }
    if (!colleges[campus] || !colleges[campus].includes(val)) {
        if(show) showError(colEl, errorId, 'Please select a valid college for the campus.');
        return false;
    }
    if (show) clearError(colEl, errorId); else neutral(colEl, errorId);
    return true;
}
function validateFile(inputId, labelId, errorId, required=true, show=true){
    const input = document.getElementById(inputId);
    const label = document.getElementById(labelId);
    if (label) label.classList.remove('error','success');
    const file = input.files && input.files[0];
    if (!file) {
        if (required && show) { showError(null, errorId, 'Please upload your file.'); if(label) label.classList.add('error'); }
        return !required;
    }
    const ext = getExt(file.name);
    if (!ALLOWED_EXTS.includes(ext)) { if(show) { showError(null, errorId, 'File must be a PDF, DOC, or DOCX.'); if(label) label.classList.add('error'); } return false; }
    if (file.size > MAX_FILE_BYTES) { if(show) { showError(null, errorId, 'File size must not exceed 10MB.'); if(label) label.classList.add('error'); } return false; }
    if (show) { clearError(null, errorId); if(label) label.classList.add('success'); } else { const e = document.getElementById(errorId); if(e){ e.style.display='none'; e.textContent=''; } }
    return true;
}
function validateExamType(elId, errorId, allowed, show=true){
    const el = document.getElementById(elId);
    const val = el.value;
    if (!val) { if(show) showError(el, errorId, 'Please select the type.'); return false; }
    if (!allowed.includes(val)) { if(show) showError(el, errorId, 'Invalid type selected.'); return false; }
    if (show) clearError(el, errorId); else neutral(el, errorId);
    return true;
}

/* ===== CREATE FORMS (TEST/TOS) VALIDATION BINDINGS ===== */
function isTestFormValid(){
    return validateExamType('test_exam_type','error_test_exam_type',['TQM','TQF'],false) &&
           validateCourseCode('test_course_code','error_test_course_code',false) &&
           validateCourseTitle('test_course_title','error_test_course_title',false) &&
           validateSemester('test_semester','error_test_semester',false) &&
           validateAcademicYear('test_academic_year','error_test_academic_year',false) &&
           validateCampus('testCampus','error_test_campus',false) &&
           validateCollege('testCampus','testCollege','error_test_college',false) &&
           validateFile('testFileUpload','testFileLabel','error_test_file',true,false);
}
function updateTestSubmitState(){ const btn = document.getElementById('testSubmitBtn'); if (btn) btn.disabled = !isTestFormValid(); }
function isTosFormValid(){
    return validateExamType('tos_exam_type','error_tos_exam_type',['TOSM','TOSF'],false) &&
           validateCourseCode('tos_course_code','error_tos_course_code',false) &&
           validateCourseTitle('tos_course_title','error_tos_course_title',false) &&
           validateSemester('tos_semester','error_tos_semester',false) &&
           validateAcademicYear('tos_academic_year','error_tos_academic_year',false) &&
           validateCampus('tosCampus','error_tos_campus',false) &&
           validateCollege('tosCampus','tosCollege','error_tos_college',false) &&
           validateFile('tosFileUpload','tosFileLabel','error_tos_file',true,false);
}
function updateTosSubmitState(){ const btn = document.getElementById('tosSubmitBtn'); if (btn) btn.disabled = !isTosFormValid(); }

function clearCreateErrors(prefix){
    ['exam_type','course_code','course_title','semester','academic_year','campus','college','file'].forEach(suffix=>{
        const err = document.getElementById(`error_${prefix}_${suffix}`);
        if(err){ err.textContent=''; err.style.display='none'; }
    });
    const ids = prefix==='test'
        ? ['test_exam_type','test_course_code','test_course_title','test_semester','test_academic_year','testCampus','testCollege']
        : ['tos_exam_type','tos_course_code','tos_course_title','tos_semester','tos_academic_year','tosCampus','tosCollege'];
    ids.forEach(id=>{ const el = document.getElementById(id); if(el){ el.classList.remove('input-invalid','input-valid'); el.removeAttribute('aria-invalid'); }});
}

/* ===== EDIT FORM VALIDATION ===== */
function validateEditExamType(show=true){ return validateExamType('edit_exam_type','error_edit_exam_type',['TQM','TQF','TOSM','TOSF'],show); }
function validateEditCourseCode(show=true){ return validateCourseCode('edit_course_code','error_edit_course_code',show); }
function validateEditCourseTitle(show=true){ return validateCourseTitle('edit_course_title','error_edit_course_title',show); }
function validateEditSemester(show=true){ return validateSemester('edit_semester','error_edit_semester',show); }
function validateEditAcademicYear(show=true){ return validateAcademicYear('edit_academic_year','error_edit_academic_year',show); }
function validateEditCampus(show=true){ return validateCampus('edit_campus','error_edit_campus',show); }
function validateEditCollege(show=true){ return validateCollege('edit_campus','edit_college','error_edit_college',show); }
function validateEditFile(show=true){ return validateFile('editFileUpload','editFileLabel','error_edit_file',false,show); }

function isEditFormValid(){
    return validateEditExamType(false) && validateEditCourseCode(false) && validateEditCourseTitle(false) &&
           validateEditSemester(false) && validateEditAcademicYear(false) && validateEditCampus(false) &&
           validateEditCollege(false) && validateEditFile(false);
}
function updateEditSubmitState(){ const btn = document.getElementById('editSubmitBtn'); if (btn) btn.disabled = !isEditFormValid(); }
function clearEditErrors(){
    ['exam_type','course_code','course_title','semester','academic_year','campus','college','file'].forEach(suffix=>{
        const err = document.getElementById(`error_edit_${suffix}`);
        if(err){ err.textContent=''; err.style.display='none'; }
    });
    ['edit_exam_type','edit_course_code','edit_course_title','edit_semester','edit_academic_year','edit_campus','edit_college'].forEach(id=>{
        const el = document.getElementById(id); if(el){ el.classList.remove('input-invalid','input-valid'); el.removeAttribute('aria-invalid'); }
    });
}
function validateEditForm(show=true){
    validateEditExamType(show);
    validateEditCourseCode(show);
    validateEditCourseTitle(show);
    validateEditSemester(show);
    validateEditAcademicYear(show);
    validateEditCampus(show);
    validateEditCollege(show);
    validateEditFile(show);
}

/* ===== GLOBAL LISTENERS ===== */
document.addEventListener('DOMContentLoaded', function() {
    // Flash alerts auto-hide
    initFlashAutoHide('flashSuccess', 2500);
    initFlashAutoHide('flashError', 3500);

    // Close modals when clicking outside
    ['testQuestionModal','tosModal','editModal','commentModal','deleteModal'].forEach(id=>{
        const el = document.getElementById(id);
        if (el) el.addEventListener('click', function(event){ if (event.target === this) { if (id==='testQuestionModal') closeTestQuestionModal(); if (id==='tosModal') closeTOSModal(); if (id==='editModal') closeEditModal(); if (id==='commentModal') closeCommentModal(); if (id==='deleteModal') closeDeleteModal(); } });
    });

    // Close modals and sidebar with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeTestQuestionModal();
            closeTOSModal();
            closeEditModal();
            closeCommentModal();
            closeDeleteModal();
            closeSidebar();
            closeLogoutModal();
            ['flashSuccess','flashError'].forEach(id=>{
                const el=document.getElementById(id);
                if(el){ el.classList.remove('show'); setTimeout(()=>{ if(el.parentNode){ el.parentNode.removeChild(el); } },200); }
            });
        }
    });

    // Handle window resize (close sidebar on desktop)
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            if (window.innerWidth >= 992) { closeSidebar(); }
        }, 250);
    });

    // Delete spinner
    const deleteForm = document.getElementById('deleteExamForm');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Deleting...';
                submitBtn.disabled = true;
            }
        });
    }

    /* Bind realtime validation for Test Questions form */
    const tqForm = document.getElementById('testQuestionForm');
    if (tqForm) {
        const ids = {
            type: 'test_exam_type',
            code: 'test_course_code',
            title: 'test_course_title',
            sem: 'test_semester',
            ay: 'test_academic_year',
            campus: 'testCampus',
            college: 'testCollege',
            file: 'testFileUpload'
        };
        ['input','blur'].forEach(evt => {
            document.getElementById(ids.code).addEventListener(evt, ()=> { validateCourseCode(ids.code,'error_test_course_code'); updateTestSubmitState(); });
            document.getElementById(ids.title).addEventListener(evt, ()=> { validateCourseTitle(ids.title,'error_test_course_title'); updateTestSubmitState(); });
            document.getElementById(ids.ay).addEventListener(evt, ()=> { validateAcademicYear(ids.ay,'error_test_academic_year'); updateTestSubmitState(); });
        });
        document.getElementById(ids.type).addEventListener('change', ()=> { validateExamType(ids.type,'error_test_exam_type',['TQM','TQF']); updateTestSubmitState(); });
        document.getElementById(ids.sem).addEventListener('change', ()=> { validateSemester(ids.sem,'error_test_semester'); updateTestSubmitState(); });
        document.getElementById(ids.campus).addEventListener('change', ()=> { validateCampus(ids.campus,'error_test_campus'); validateCollege(ids.campus,ids.college,'error_test_college'); updateTestSubmitState(); });
        document.getElementById(ids.college).addEventListener('change', ()=> { validateCollege(ids.campus,ids.college,'error_test_college'); updateTestSubmitState(); });
        document.getElementById(ids.file).addEventListener('change', ()=> { validateCreateFile('test'); updateTestSubmitState(); });

        tqForm.addEventListener('submit', function(e){
            const ok = validateExamType(ids.type,'error_test_exam_type',['TQM','TQF']) &
                       validateCourseCode(ids.code,'error_test_course_code') &
                       validateCourseTitle(ids.title,'error_test_course_title') &
                       validateSemester(ids.sem,'error_test_semester') &
                       validateAcademicYear(ids.ay,'error_test_academic_year') &
                       validateCampus(ids.campus,'error_test_campus') &
                       validateCollege(ids.campus,ids.college,'error_test_college') &
                       validateCreateFile('test');
            if (!ok) {
                e.preventDefault();
                const btn = document.getElementById('testSubmitBtn'); if (btn) btn.disabled = true;
                const firstErr = document.querySelector('#testQuestionModal .field-error[style*="block"]'); if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            const submitBtn = document.getElementById('testSubmitBtn');
            if (submitBtn) { submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting...'; submitBtn.disabled = true; }
            return true;
        });

        function validateCreateFile(prefix){ return validateFile(ids.file, prefix==='test' ? 'testFileLabel':'', `error_${prefix}_file`, true, true); }
    }

    /* Bind realtime validation for TOS form */
    const tosForm = document.getElementById('tosForm');
    if (tosForm) {
        const ids = {
            type: 'tos_exam_type',
            code: 'tos_course_code',
            title: 'tos_course_title',
            sem: 'tos_semester',
            ay: 'tos_academic_year',
            campus: 'tosCampus',
            college: 'tosCollege',
            file: 'tosFileUpload'
        };
        ['input','blur'].forEach(evt => {
            document.getElementById(ids.code).addEventListener(evt, ()=> { validateCourseCode(ids.code,'error_tos_course_code'); updateTosSubmitState(); });
            document.getElementById(ids.title).addEventListener(evt, ()=> { validateCourseTitle(ids.title,'error_tos_course_title'); updateTosSubmitState(); });
            document.getElementById(ids.ay).addEventListener(evt, ()=> { validateAcademicYear(ids.ay,'error_tos_academic_year'); updateTosSubmitState(); });
        });
        document.getElementById(ids.type).addEventListener('change', ()=> { validateExamType(ids.type,'error_tos_exam_type',['TOSM','TOSF']); updateTosSubmitState(); });
        document.getElementById(ids.sem).addEventListener('change', ()=> { validateSemester(ids.sem,'error_tos_semester'); updateTosSubmitState(); });
        document.getElementById(ids.campus).addEventListener('change', ()=> { validateCampus(ids.campus,'error_tos_campus'); validateCollege(ids.campus,ids.college,'error_tos_college'); updateTosSubmitState(); });
        document.getElementById(ids.college).addEventListener('change', ()=> { validateCollege(ids.campus,ids.college,'error_tos_college'); updateTosSubmitState(); });
        document.getElementById(ids.file).addEventListener('change', ()=> { validateFile(ids.file,'tosFileLabel','error_tos_file',true,true); updateTosSubmitState(); });

        tosForm.addEventListener('submit', function(e){
            const ok = validateExamType(ids.type,'error_tos_exam_type',['TOSM','TOSF']) &
                       validateCourseCode(ids.code,'error_tos_course_code') &
                       validateCourseTitle(ids.title,'error_tos_course_title') &
                       validateSemester(ids.sem,'error_tos_semester') &
                       validateAcademicYear(ids.ay,'error_tos_academic_year') &
                       validateCampus(ids.campus,'error_tos_campus') &
                       validateCollege(ids.campus,ids.college,'error_tos_college') &
                       validateFile(ids.file,'tosFileLabel','error_tos_file',true,true);
            if (!ok) {
                e.preventDefault();
                const btn = document.getElementById('tosSubmitBtn'); if (btn) btn.disabled = true;
                const firstErr = document.querySelector('#tosModal .field-error[style*="block"]'); if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            const submitBtn = document.getElementById('tosSubmitBtn');
            if (submitBtn) { submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting...'; submitBtn.disabled = true; }
            return true;
        });
    }

    /* Bind realtime validation for Edit form */
    const editForm = document.getElementById('editExamForm');
    if (editForm) {
        ['input','blur'].forEach(evt => {
            document.getElementById('edit_course_code').addEventListener(evt, ()=> { validateEditCourseCode(); updateEditSubmitState(); });
            document.getElementById('edit_course_title').addEventListener(evt, ()=> { validateEditCourseTitle(); updateEditSubmitState(); });
            document.getElementById('edit_academic_year').addEventListener(evt, ()=> { validateEditAcademicYear(); updateEditSubmitState(); });
        });
        document.getElementById('edit_exam_type').addEventListener('change', ()=> { validateEditExamType(); updateEditSubmitState(); });
        document.getElementById('edit_semester').addEventListener('change', ()=> { validateEditSemester(); updateEditSubmitState(); });
        document.getElementById('edit_college').addEventListener('change', ()=> { validateEditCollege(); updateEditSubmitState(); });
        document.getElementById('editFileUpload').addEventListener('change', ()=> { validateEditFile(); updateEditSubmitState(); });

        editForm.addEventListener('submit', function(e){
            const ok = validateEditExamType() & validateEditCourseCode() & validateEditCourseTitle() &
                       validateEditSemester() & validateEditAcademicYear() & validateEditCampus() &
                       validateEditCollege() & validateEditFile();
            if (!ok) {
                e.preventDefault();
                const btn = document.getElementById('editSubmitBtn'); if (btn) btn.disabled = true;
                const firstErr = document.querySelector('#editModal .field-error[style*="block"]'); if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            const submitBtn = document.getElementById('editSubmitBtn');
            if (submitBtn) { submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Updating...'; submitBtn.disabled = true; }
            return true;
        });
    }

    // Hydrate and auto-open modals after server validation
    const activeForm = @json(session('active_form'));
    const openEditId = @json(session('open_edit_id'));
    if (activeForm === 'test_questions') {
        openTestQuestionModal();
        const oldCampus = @json(old('submission_type')==='test_questions' ? old('campus') : null);
        const oldCollege = @json(old('submission_type')==='test_questions' ? old('college') : null);
        if (oldCampus) {
            const el = document.getElementById('testCampus');
            el.value = oldCampus;
            el.dispatchEvent(new Event('change'));
            if (oldCollege) document.getElementById('testCollege').value = oldCollege;
        }
        validateExamType('test_exam_type','error_test_exam_type',['TQM','TQF']);
        validateCourseCode('test_course_code','error_test_course_code');
        validateCourseTitle('test_course_title','error_test_course_title');
        validateSemester('test_semester','error_test_semester');
        validateAcademicYear('test_academic_year','error_test_academic_year');
        validateCampus('testCampus','error_test_campus');
        validateCollege('testCampus','testCollege','error_test_college');
        validateFile('testFileUpload','testFileLabel','error_test_file',true,true);
        updateTestSubmitState();
    } else if (activeForm === 'tos') {
        openTOSModal();
        const oldCampus = @json(old('submission_type')==='tos' ? old('campus') : null);
        const oldCollege = @json(old('submission_type')==='tos' ? old('college') : null);
        if (oldCampus) {
            const el = document.getElementById('tosCampus');
            el.value = oldCampus;
            el.dispatchEvent(new Event('change'));
            if (oldCollege) document.getElementById('tosCollege').value = oldCollege;
        }
        validateExamType('tos_exam_type','error_tos_exam_type',['TOSM','TOSF']);
        validateCourseCode('tos_course_code','error_tos_course_code');
        validateCourseTitle('tos_course_title','error_tos_course_title');
        validateSemester('tos_semester','error_tos_semester');
        validateAcademicYear('tos_academic_year','error_tos_academic_year');
        validateCampus('tosCampus','error_tos_campus');
        validateCollege('tosCampus','tosCollege','error_tos_college');
        validateFile('tosFileUpload','tosFileLabel','error_tos_file',true,true);
        updateTosSubmitState();
    } else if (activeForm === 'edit') {
        if (openEditId) {
            document.getElementById('editExamForm').action = "{{ url('/faculty/exam/update') }}/" + openEditId;
            document.getElementById('edit_exam_id').value = openEditId;
            document.getElementById('edit_exam_type').value = @json(old('exam_type'));
            document.getElementById('edit_course_code').value = @json(old('course_code'));
            document.getElementById('edit_course_title').value = @json(old('course_title'));
            document.getElementById('edit_semester').value = @json(old('semester'));
            document.getElementById('edit_academic_year').value = @json(old('academic_year'));
            const oldEditCampus = @json(old('campus'));
            const oldEditCollege = @json(old('college'));
            if (oldEditCampus) {
                document.getElementById('edit_campus').value = oldEditCampus;
                populateEditCollegeDropdown(oldEditCampus, oldEditCollege || '');
            }
            validateEditForm(true);
            updateEditSubmitState();
            document.getElementById('editModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }
});
</script>

<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>