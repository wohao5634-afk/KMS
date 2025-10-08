<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research Evaluation - CED's Academic Resources Management</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <style>
        :root{
            --primary-blue:#001f5b;--secondary-blue:#0056b3;--accent-blue:#4a90e2;--success-green:#28a745;--warning-yellow:#ffc107;--danger-red:#dc3545;--light-gray:#f8f9fa;--dark-gray:#6c757d;--shadow:0 4px 6px rgba(0,0,0,.1);--border-radius:12px;--transition:all .3s cubic-bezier(.4,0,.2,1)
        }
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#f5f7fa 0%,#c3cfe2 100%);min-height:100vh;color:#333}

        /* NAV */
        .navbar{background:linear-gradient(135deg,var(--primary-blue) 0%,var(--secondary-blue) 100%);box-shadow:var(--shadow);padding:1rem 0;position:sticky;top:0;z-index:1000}
        .logo{display:flex;align-items:center;font-weight:700;font-size:1.2rem}
        .logo img{height:50px;width:50px;border-radius:8px;margin-right:12px}
        .nav-links{display:flex;gap:1.5rem;align-items:center}
        .nav-links a{color:#fff;text-decoration:none;font-weight:500;padding:8px 16px;border-radius:8px;transition:var(--transition);position:relative}
        .nav-links a:hover{background:rgba(255,255,255,.2);transform:translateY(-2px)}
        .nav-links a.active{background:rgba(255,255,255,.3)}
        .navbar-toggler{border:none;color:#fff;font-size:1.5rem;padding:8px;border-radius:8px;transition:var(--transition)}
        .navbar-toggler:hover{background:rgba(255,255,255,.2)}
        .profile-img{width:35px;height:35px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.3);transition:var(--transition)}
        .profile-img:hover{border-color:rgba(255,255,255,.7);transform:scale(1.1)}

        /* Profile with name under pic in top nav */
        .profile-section-nav {
            display: flex; flex-direction: column; align-items: center; gap: 4px;
            padding: 4px 12px; border-radius: 8px; transition: var(--transition); text-decoration: none;
        }
        .profile-section-nav:hover { background: rgba(255,255,255,0.2); }
        .profile-name-nav {
            color: white; font-size: 0.75rem; font-weight: 500; white-space: nowrap; max-width: 120px;
            overflow: hidden; text-overflow: ellipsis; text-align: center;
        }

        /* MOBILE SIDEBAR (consistent with dashboard/syllabus) */
        .mobile-sidebar{
            height:100vh; height:100dvh; width:0;
            position:fixed; top:0; left:0;
            background:linear-gradient(180deg,var(--primary-blue) 0%,var(--secondary-blue) 100%);
            overflow-x:hidden; overflow-y:auto; -webkit-overflow-scrolling:touch;
            overscroll-behavior:contain; touch-action:pan-y;
            transition:var(--transition); z-index:1050;
            padding-top:60px; padding-bottom:calc(24px + env(safe-area-inset-bottom));
        }
        .mobile-sidebar a{display:block;color:#fff;padding:15px 20px;text-decoration:none;font-weight:500;margin:5px 15px;border-radius:8px;transition:var(--transition)}
        .mobile-sidebar a:hover,.mobile-sidebar a.active{background:rgba(255,255,255,.2);transform:translateX(5px)}
        .mobile-sidebar .closebtn{position:absolute;top:15px;right:25px;font-size:30px;cursor:pointer;color:#fff;transition:var(--transition)}
        .mobile-sidebar .closebtn:hover{color:var(--warning-yellow)}
        .mobile-sidebar .profile-section{text-align:center;margin:20px 0;padding:0 20px;border-bottom:1px solid rgba(255,255,255,.2);padding-bottom:20px}
        .mobile-sidebar .profile-section img{width:80px;height:80px;border-radius:50%;object-fit:cover;margin-bottom:10px;border:3px solid rgba(255,255,255,.3)}
        .mobile-sidebar .profile-name-nav {
            color: white; font-size: 0.85rem; font-weight: 600; white-space: nowrap; max-width: 160px;
            overflow: hidden; text-overflow: ellipsis; display: block; margin: 4px auto 0;
        }
        .mobile-sidebar .role-badge{background:rgba(255,255,255,.2);color:#fff;padding:6px 16px;border-radius:20px;font-size:.85rem;font-weight:600;display:inline-block;margin-top:5px}
        .mobile-sidebar .logout-section{width:100%;padding:15px;margin-top:2rem;margin-bottom:env(safe-area-inset-bottom)}
        .mobile-sidebar .logout-btn{width:100%;background:var(--danger-red);color:#fff;border:none;padding:12px;border-radius:8px;font-weight:500;transition:var(--transition);display:flex;align-items:center;justify-content:center;gap:0.5rem}
        .mobile-sidebar .logout-btn:hover{background:#c82333;transform:translateY(-2px)}

        /* Open state width for mobile breakpoints */
        @media (max-width: 480px) {
            .mobile-sidebar.open { width: min(280px, 85vw); }
        }
        @media (min-width: 481px) and (max-width: 991.98px) {
            .mobile-sidebar.open { width: min(260px, 90vw); }
        }

        /* LOGOUT MODAL */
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
            background: white; border-radius: var(--border-radius); box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            max-width: 450px; width: 90%; overflow: hidden; animation: slideIn 0.3s ease; position: relative;
        }
        .logout-modal .modal-header {
            background: linear-gradient(135deg, var(--danger-red) 0%, #c82333 100%);
            color: white; padding: 1.5rem 2rem; display: flex; align-items: center; gap: 1rem;
        }
        .logout-modal .modal-header i { font-size: 2rem; }
        .modal-header-content h3 { margin: 0; font-size: 1.3rem; font-weight: 600; }
        .modal-header-content p { margin: 0.25rem 0 0 0; font-size: 0.9rem; opacity: 0.9; }
        .logout-modal .modal-body { padding: 2rem; text-align: center; }
        .logout-modal .modal-body p { font-size: 1.1rem; color: var(--dark-gray); margin: 0 0 1.5rem 0; line-height: 1.6; }
        .modal-actions { display: flex; gap: 1rem; justify-content: center; }
        .modal-btn {
            padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: var(--transition);
            border: none; display: inline-flex; align-items: center; gap: 0.5rem;
        }
        .modal-btn:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .modal-btn-cancel { background: var(--light-gray); color: var(--dark-gray); }
        .modal-btn-cancel:hover { background: #e2e6ea; }
        .modal-btn-confirm { background: linear-gradient(135deg, var(--danger-red) 0%, #c82333 100%); color: white; }
        .modal-btn-confirm:hover { box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4); }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideIn { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* MAIN */
        .main-container{padding:2rem 0}
        .page-header{text-align:center;margin-bottom:2rem;padding:0 1rem}
        .page-title{font-size:2.5rem;font-weight:700;color:var(--primary-blue);margin-bottom:.5rem;text-shadow:0 2px 4px rgba(0,0,0,.1)}
        .page-subtitle{font-size:1.1rem;color:var(--dark-gray);font-weight:400}

        /* ACTION BAR */
        .action-bar{background:#fff;border-radius:var(--border-radius);box-shadow:var(--shadow);padding:1.5rem;margin-bottom:2rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem}
        .toggle-buttons{display:flex;gap:.5rem;align-items:center}
        .toggle-btn{background:linear-gradient(135deg,var(--primary-blue) 0%,var(--secondary-blue) 100%);color:#fff;border:none;padding:12px 24px;border-radius:25px;font-size:1rem;font-weight:600;cursor:pointer;transition:var(--transition);display:flex;align-items:center;gap:.5rem;box-shadow:var(--shadow)}
        .toggle-btn.active{background:linear-gradient(135deg,var(--success-green) 0%,#20c997 100%)}
        .toggle-btn:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,31,91,.3)}
        .search-form{display:flex;align-items:center;gap:.5rem;flex-wrap:wrap}
        .search-input{padding:12px 20px;border:2px solid var(--primary-blue);border-radius:25px;width:350px;font-size:1rem;transition:var(--transition);outline:none}
        .search-input:focus{border-color:var(--accent-blue);box-shadow:0 0 0 3px rgba(74,144,226,.1)}
        .search-btn{background:linear-gradient(135deg,var(--primary-blue) 0%,var(--secondary-blue) 100%);color:#fff;border:none;padding:12px 20px;border-radius:8px;font-weight:500;cursor:pointer;transition:var(--transition)}
        .search-btn:hover{transform:translateY(-2px);box-shadow:var(--shadow)}
        .clear-btn{background:var(--dark-gray);color:#fff;border:none;padding:12px 20px;border-radius:8px;font-weight:500;cursor:pointer;transition:var(--transition)}
        .clear-btn:hover{background:#5a6268;transform:translateY(-2px)}

        /* TABLE */
        .table-container{background:#fff;border-radius:var(--border-radius);box-shadow:var(--shadow);overflow:hidden;margin-bottom:2rem}
        .table-header{background:linear-gradient(135deg,var(--primary-blue) 0%,var(--secondary-blue) 100%);color:#fff;padding:1rem 1.5rem;text-align:center}
        .table-header h3{margin:0;font-size:1.3rem;font-weight:600;display:flex;align-items:center;justify-content:center;gap:.5rem}
        .data-table{width:100%;border-collapse:collapse;font-size:.9rem}
        .data-table thead{background:var(--light-gray)}
        .data-table th,.data-table td{padding:15px 12px;text-align:left;border-bottom:1px solid rgba(0,0,0,.1)}
        .data-table th{font-weight:600;color:var(--primary-blue);letter-spacing:.3px;font-size:.85rem}
        .data-table tbody tr{transition:var(--transition)}
        .data-table tbody tr:hover{background:rgba(0,31,91,.03)}

        /* ABSTRACT PREVIEW */
        .abstract-preview{max-width:200px;cursor:pointer;color:var(--primary-blue);text-decoration:none;padding:8px 12px;border-radius:6px;background:var(--light-gray);transition:var(--transition);display:inline-block;border:1px solid transparent}
        .abstract-preview:hover{background:rgba(74,144,226,.1);border-color:var(--accent-blue);color:var(--primary-blue);text-decoration:none;transform:translateY(-1px);box-shadow:0 2px 8px rgba(74,144,226,.2)}
        .read-more-text{font-size:.8rem;color:var(--accent-blue);font-weight:500;margin-top:4px;display:block}

        /* BADGES / BUTTONS */
        .status-badge{display:inline-flex;align-items:center;gap:.3rem;padding:6px 12px;border-radius:20px;font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.5px}
        .status-badge.approved{background:linear-gradient(135deg,var(--success-green) 0%,#20c997 100%);color:#fff}
        .status-badge.pending{background:linear-gradient(135deg,var(--warning-yellow) 0%,#ffb800 100%);color:#856404}
        .status-badge.returned{background:linear-gradient(135deg,var(--danger-red) 0%,#c82333 100%);color:#fff}
        .action-links{display:flex;gap:.5rem;align-items:center;flex-wrap:wrap}
        .action-btn{padding:6px 12px;border-radius:6px;text-decoration:none;font-size:.8rem;font-weight:500;transition:var(--transition);border:none;cursor:pointer;display:inline-flex;align-items:center;gap:.3rem}
        .action-btn.view{background:var(--accent-blue);color:#fff}
        .action-btn.download{background:var(--success-green);color:#fff}
        .action-btn.delete{background:var(--danger-red);color:#fff}
        .action-btn:hover{transform:translateY(-2px);box-shadow:var(--shadow)}

        /* TWO-COLUMN COMMENT (consistent with syllabus) */
        .comment-section-two-column{display:flex;gap:20px;background:var(--light-gray);padding:20px;border-radius:12px;border-left:4px solid var(--accent-blue);min-height:200px;box-shadow:0 2px 8px rgba(0,0,0,.05)}
        .comment-column-left,.comment-column-right{flex:1;display:flex;flex-direction:column;min-height:160px}
        .column-header{font-size:.9rem;font-weight:600;color:var(--primary-blue);margin-bottom:12px;padding:6px 0;border-bottom:2px solid var(--accent-blue);display:flex;align-items:center;gap:6px}
        .existing-comment-display{background:#fff;padding:15px;border-radius:8px;border-left:4px solid var(--success-green);color:var(--dark-gray);font-size:.9rem;line-height:1.5;flex:1;overflow-y:auto;max-height:120px;box-shadow:inset 0 1px 3px rgba(0,0,0,.1)}
        .no-comment-placeholder{background:rgba(255,255,255,.7);padding:15px;border-radius:8px;border:2px dashed #ccc;color:var(--dark-gray);font-size:.85rem;font-style:italic;text-align:center;flex:1;display:flex;align-items:center;justify-content:center;min-height:120px}
        .comment-form-column{display:flex;flex-direction:column;height:100%;min-height:160px}
        .comment-form-column textarea{flex:1;min-height:120px;max-height:200px;resize:vertical;border:2px solid #ddd;border-radius:8px;padding:12px;font-size:.9rem;font-family:inherit;line-height:1.5;transition:var(--transition);margin-bottom:12px;box-shadow:inset 0 1px 3px rgba(0,0,0,.1)}
        .comment-form-column textarea:focus{border-color:var(--accent-blue);outline:none;box-shadow:0 0 0 3px rgba(74,144,226,.15), inset 0 1px 3px rgba(0,0,0,.1)}
        .comment-form-column textarea::placeholder{color:#999;font-style:italic}
        .form-buttons-column{display:flex;gap:8px;justify-content:flex-start;flex-shrink:0}
        .form-buttons-column .save-btn,.form-buttons-column .cancel-btn{padding:8px 16px;font-size:.8rem;font-weight:600;border-radius:6px;transition:var(--transition)}
        .save-btn{background:linear-gradient(135deg,var(--success-green) 0%,#20c997 100%);color:#fff;border:none}
        .save-btn:hover{transform:translateY(-1px);box-shadow:var(--shadow)}
        .cancel-btn{background:var(--dark-gray);color:#fff;border:none}
        .cancel-btn:hover{background:#5a6268;transform:translateY(-1px)}
        .read-only-comment{background:#fff;padding:15px;border-radius:8px;border-left:4px solid var(--accent-blue);color:var(--dark-gray);line-height:1.5;max-height:150px;overflow-y:auto;box-shadow:inset 0 1px 3px rgba(0,0,0,.1)}

        /* MISC */
        .datetime-info{font-size:.85rem;color:var(--dark-gray);line-height:1.3}
        .datetime-info .date{font-weight:600;color:var(--primary-blue)}
        .instructor-info{color:var(--primary-blue);font-weight:600}

        /* EMPTY */
        .empty-state{text-align:center;padding:3rem 2rem;color:var(--dark-gray)}
        .empty-state i{font-size:4rem;color:var(--primary-blue);margin-bottom:1rem;opacity:.6}
        .empty-state h4{margin-bottom:.5rem;color:var(--primary-blue)}

        /* FLASH / TOAST ALERTS */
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

        /* FORM SAVING INDICATOR */
        .saving-indicator {
            display: none;
            color: var(--primary-blue);
            font-weight: 600;
            margin-top: 8px;
            align-items: center;
            gap: .4rem;
        }

        /* RESPONSIVE */
        @media (max-width:1200px){.table-container{overflow-x:auto}.data-table{min-width:1200px}}
        @media (max-width:768px){
            .page-title{font-size:2rem}
            .action-bar{flex-direction:column;align-items:stretch}
            .search-input{width:100%}
            .data-table{font-size:.8rem}
            .data-table th,.data-table td{padding:10px 8px}
            .toggle-buttons{width:100%;justify-content:center}
            .comment-section-two-column{flex-direction:column;gap:15px;min-height:auto}
            .comment-column-left,.comment-column-right,.comment-form-column{min-height:auto}
            .comment-form-column textarea{min-height:100px}
            .flash-alert{ top:76px; left:12px; right:12px; max-width:none; }
        }
        @media (max-width:480px){
            .page-title{font-size:1.7rem}
            .action-bar{padding:1rem}
            .comment-section-two-column{padding:15px}
            .comment-form-column textarea{min-height:80px}
        }

        /* ABSTRACT MODAL (separate from logout modal) */
        .custom-modal {
            display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(0,0,0,.6); backdrop-filter:blur(5px); z-index:2000;
            justify-content:center; align-items:center; padding:1rem; overflow-y:auto;
        }
        .modal-content { background:white; border-radius:var(--border-radius); box-shadow:0 20px 60px rgba(0,0,0,.3); width:100%; max-width:800px; max-height:90vh; overflow:hidden; animation:modalSlideIn .3s ease-out; position:relative;}
        @keyframes modalSlideIn { from{ transform:translateY(-50px); opacity:0;} to{ transform:translateY(0); opacity:1;} }
        .modal-header { background:linear-gradient(135deg,var(--primary-blue) 0%,var(--secondary-blue) 100%); color:white; padding:1.5rem 2rem; border-bottom:none; position:relative;}
        .modal-title { font-size:1.4rem; font-weight:600; margin:0; display:flex; align-items:center; gap:.5rem;}
        .close-modal { position:absolute; top:15px; right:20px; background:none; border:none; color:white; font-size:24px; cursor:pointer; transition:var(--transition); width:35px; height:35px; display:flex; align-items:center; justify-content:center; border-radius:50%;}
        .close-modal:hover { background:rgba(255,255,255,.2); transform:rotate(90deg); }
        .modal-body { padding:2rem; max-height:60vh; overflow-y:auto;}
        .abstract-info { background:var(--light-gray); padding:1rem; border-radius:8px; margin-bottom:1.5rem; border-left:4px solid var(--accent-blue);}
        .abstract-info h5 { color:var(--primary-blue); margin-bottom:.5rem; font-weight:600;}
        .abstract-info p { margin:.25rem 0; color:var(--dark-gray); }
        .abstract-modal-content { line-height:1.6; font-size:1rem; color:#333; text-align:justify;}
        .modal-footer { padding:1.5rem 2rem; background:var(--light-gray); border-top:1px solid rgba(0,0,0,.1); display:flex; justify-content:flex-end; gap:1rem;}
        .modal-btn { padding:12px 24px; border-radius:8px; font-weight:500; cursor:pointer; transition:var(--transition); border:none; font-size:1rem;}
        .modal-btn.secondary { background:var(--dark-gray); color:white;}
        .modal-btn:hover { transform:translateY(-2px); box-shadow:var(--shadow);}
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <div class="logo">
            <img src="{{ asset('logo.png') }}" alt="CED Logo">
            <span style="color:white;">CED's Academic Resources Management</span>
        </div>

        <button class="navbar-toggler d-lg-none" type="button" onclick="openSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <div class="nav-links d-none d-lg-flex">
            <a href="{{ route('evaluator.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
            <a href="{{ route('evaluator.research') }}" class="active"><i class="fas fa-microscope me-2"></i>Research</a>
            <a href="{{ route('evaluator.syllabus') }}"><i class="fas fa-book me-2"></i>Syllabus</a>
            <a href="{{ route('evaluator.exam') }}"><i class="fas fa-clipboard-list me-2"></i>Exam Bank</a>
            <a href="{{ route('settings.evaluator') }}" class="profile-section-nav">
                @if(Auth::user()->profile_picture)
                    <img src="{{ asset('profile_pictures/' . Auth::user()->profile_picture) }}" 
                         alt="Profile Picture" class="profile-img">
                @else
                    <i class="fas fa-user-circle" style="font-size: 30px; color:white;"></i>
                @endif
                <span class="profile-name-nav">{{ Auth::user()->name }}</span>
            </a>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar -->
<div id="mobileSidebar" class="mobile-sidebar">
    <a href="javascript:void(0)" class="closebtn" onclick="closeSidebar()"><i class="fas fa-times"></i></a>
    
    <!-- Profile Section -->
    <div class="profile-section">
        @if(Auth::user()->profile_picture)
            <img src="{{ asset('profile_pictures/' . Auth::user()->profile_picture) }}" alt="Profile Picture">
        @else
            <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="Default User Icon">
        @endif
        <span class="profile-name-nav">{{ Auth::user()->name }}</span>
        <span class="role-badge">{{ strtoupper(Auth::user()->role) }}</span>
    </div>

    <!-- Navigation Links -->
    <a href="{{ route('evaluator.dashboard') }}" onclick="closeSidebar()"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
    <a href="{{ route('evaluator.research') }}" class="active" onclick="closeSidebar()"><i class="fas fa-microscope me-2"></i>Research</a>
    <a href="{{ route('evaluator.syllabus') }}" onclick="closeSidebar()"><i class="fas fa-book me-2"></i>Syllabus</a>
    <a href="{{ route('evaluator.exam') }}" onclick="closeSidebar()"><i class="fas fa-clipboard-list me-2"></i>Exam Bank</a>
    <a href="{{ route('settings.evaluator') }}" onclick="closeSidebar()"><i class="fas fa-user me-2"></i>Profile</a>
    <a href="{{ route('evaluator.settings.edit') }}" onclick="closeSidebar()"><i class="fas fa-user-edit me-2"></i>Edit Profile</a>

    <!-- Logout Section -->
    <div class="logout-section">
        <button type="button" class="logout-btn" onclick="showLogoutModal()">
            <i class="fas fa-sign-out-alt me-2"></i>Logout
        </button>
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
            <h1 class="page-title">Research Evaluation</h1>
            <p class="page-subtitle">Evaluate and provide comments on faculty research submissions</p>
        </div>

        <div class="action-bar">
            <div class="toggle-buttons">
                <button class="toggle-btn" id="pendingBtn" onclick="showPendingResearch()"><i class="fas fa-clock"></i>Pending Research</button>
                <button class="toggle-btn" id="approvedBtn" onclick="showApprovedResearch()"><i class="fas fa-check-circle"></i>Approved Research</button>
            </div>

            <form class="search-form" action="{{ route('evaluator.research') }}" method="GET">
                <input type="hidden" name="view" id="searchView" value="{{ request('view', 'pending') }}">
                <input type="text" name="search" class="search-input" placeholder="Search research papers..." value="{{ request('search') }}">
                <button type="submit" class="search-btn"><i class="fas fa-search me-1"></i>Search</button>
                <button type="button" class="clear-btn" onclick="clearSearch()"><i class="fas fa-times me-1"></i>Clear</button>
            </form>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h3 id="tableTitle"><i class="fas fa-clock me-2"></i>Pending Research Evaluations</h3>
            </div>
            
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i>ID</th>
                            <th><i class="fas fa-book me-1"></i>Title</th>
                            <th><i class="fas fa-user-check me-1"></i>Author</th>
                            <th><i class="fas fa-tag me-1"></i>Research Area</th>
                            <th><i class="fas fa-file-alt me-1"></i>Abstract</th>
                            <th><i class="fas fa-key me-1"></i>Keywords</th>
                            <th><i class="fas fa-user me-1"></i>Instructor</th>
                            <th><i class="fas fa-calendar-day me-1"></i>Submitted</th>
                            <th><i class="fas fa-file me-1"></i>File</th>
                            <th><i class="fas fa-info-circle me-1"></i>Status</th>
                            <th id="actionHeader"><i class="fas fa-comments me-1"></i>Evaluation Comments</th>
                        </tr>
                    </thead>
                    <tbody id="researchTableBody">
                        @forelse ($researches as $research)
                            <tr class="research-row" 
                                data-status="{{ $research->status }}"
                                data-search-text="{{ strtolower(($research->title ?? '') . ' ' . ($research->author ?? '') . ' ' . ($research->research_area ?? '') . ' ' . ($research->abstract ?? '') . ' ' . ($research->keyword ?? '') . ' ' . (($research->user->name ?? '') )) }}">
                                <td><strong>{{ $research->id }}</strong></td>
                                <td><strong>{{ $research->title }}</strong></td>
                                <td>{{ $research->author }}</td>
                                <td><span class="badge bg-primary">{{ $research->research_area }}</span></td>
                                <td>
                                    <a href="javascript:void(0)" class="abstract-preview"
                                       onclick="showAbstract('{{ addslashes($research->title ?? '') }}', '{{ addslashes($research->author ?? '') }}', '{{ addslashes($research->research_area ?? '') }}', '{{ addslashes($research->abstract ?? '') }}', '{{ addslashes($research->keyword ?? '') }}')">
                                        {{ \Illuminate\Support\Str::limit($research->abstract, 80) }}
                                        <small class="read-more-text"><i class="fas fa-eye me-1"></i>Click to read full abstract</small>
                                    </a>
                                </td>
                                <td>{{ $research->keyword }}</td>
                                <td><strong><div class="instructor-info">{{ $research->user->name ?? 'N/A' }}</div></strong></td>
                                <td>
                                    <div class="datetime-info">
                                        <div class="date">{{ $research->created_at->setTimezone('Asia/Manila')->format('M d, Y') }}</div>
                                        <div class="time">{{ $research->created_at->setTimezone('Asia/Manila')->format('h:i A') }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-links">
                                        @if ($research->status === 'Approved')
                                            <a href="{{ asset('storage/' . $research->file_path) }}" target="_blank" class="action-btn view">
                                                <i class="fas fa-eye"></i>View
                                            </a>
                                            <a href="{{ route('faculty.research.download', $research->id) }}" class="action-btn download">
                                                <i class="fas fa-download"></i>Download
                                            </a>
                                        @else
                                            <a href="{{ route('faculty.research.view', $research->id) }}" target="_blank" class="action-btn view">
                                                <i class="fas fa-eye"></i>View
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($research->status === 'Approved')
                                        <span class="status-badge approved"><i class="fas fa-check-circle"></i>Approved</span>
                                    @elseif ($research->status === 'Returned')
                                        <span class="status-badge returned"><i class="fas fa-exclamation-triangle"></i>Returned</span>
                                    @else
                                        <span class="status-badge pending"><i class="fas fa-clock"></i>Pending</span>
                                    @endif
                                </td>
                                <td class="action-cell">
                                    @if ($research->status === 'Approved')
                                        <div style="text-align:center;color:var(--dark-gray);font-style:italic;">
                                            @if($research->evaluator_comment)
                                                <div class="read-only-comment">
                                                    <strong><i class="fas fa-comment me-1"></i>Evaluator Comment:</strong><br>
                                                    {{ $research->evaluator_comment }}
                                                </div>
                                            @else
                                                <i class="fas fa-check-circle me-1"></i>Evaluation Complete
                                            @endif
                                        </div>
                                    @else
                                        <div class="comment-section-two-column">
                                            <div class="comment-column-left">
                                                <div class="column-header"><i class="fas fa-comment"></i>Current Comment:</div>
                                                @if($research->evaluator_comment)
                                                    <div class="existing-comment-display">{{ $research->evaluator_comment }}</div>
                                                @else
                                                    <div class="no-comment-placeholder"><i class="fas fa-comment-slash me-1"></i>No comment yet</div>
                                                @endif
                                            </div>
                                            <div class="comment-column-right">
                                                <div class="column-header"><i class="fas fa-edit"></i>Add your evaluation comment here:</div>
                                                <form action="{{ route('evaluator.research.comment', $research->id) }}" method="POST" class="comment-form-column">
                                                    @csrf
                                                    @method('PUT')
                                                    <textarea name="evaluator_comment"
                                                              placeholder="Enter your detailed evaluation comment here. Consider significance, methodology, clarity, ethical compliance, and overall quality..."
                                                              required>{{ old('evaluator_comment', $research->evaluator_comment ?? '') }}</textarea>
                                                    <div class="form-buttons-column">
                                                        <button type="submit" class="save-btn"><i class="fas fa-save me-1"></i>Save Comment</button>
                                                        <button type="reset" class="cancel-btn"><i class="fas fa-times me-1"></i>Clear</button>
                                                    </div>
                                                    <div class="saving-indicator" aria-live="polite" role="status">
                                                        <i class="fas fa-spinner fa-spin"></i>
                                                        Saving your comment...
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyRow">
                                <td colspan="11">
                                    <div class="empty-state">
                                        <i class="fas fa-microscope"></i>
                                        <h4 id="emptyTitle">No Research Submissions Found</h4>
                                        <p id="emptyMessage">There are no research submissions to evaluate at this time.</p>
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

<!-- Abstract View Modal -->
<div id="abstractModal" class="custom-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-file-alt"></i>Research Abstract
            </h3>
            <button class="close-modal" onclick="closeAbstractModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-body">
            <div class="abstract-info">
                <h5 id="abstractTitle">Research Title</h5>
                <p><strong>Author:</strong> <span id="abstractAuthor">Author Name</span></p>
                <p><strong>Research Area:</strong> <span id="abstractArea">Research Area</span></p>
                <p><strong>Keywords:</strong> <span id="abstractKeywords">Keywords</span></p>
            </div>
            
            <div class="abstract-modal-content">
                <h5 style="color: var(--primary-blue); margin-bottom: 1rem; border-bottom: 2px solid var(--accent-blue); padding-bottom: 0.5rem;">
                    <i class="fas fa-align-left me-2"></i>Abstract
                </h5>
                <div id="abstractContent"></div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="modal-btn secondary" onclick="closeAbstractModal()">
                <i class="fas fa-times me-1"></i>Close
            </button>
        </div>
    </div>
</div>

<script>
let currentView='{{ request("view","pending") }}';

function openSidebar(){
    const sidebar = document.getElementById("mobileSidebar");
    const vw = window.innerWidth || document.documentElement.clientWidth;
    const targetWidth = vw <= 480 ? Math.min(280, Math.floor(vw * 0.85)) : Math.min(260, Math.floor(vw * 0.90));
    sidebar.style.width = targetWidth + "px";
    sidebar.classList.add('open');
    document.body.style.overflow='hidden';
}
function closeSidebar(){
    const sidebar = document.getElementById("mobileSidebar");
    sidebar.classList.remove('open');
    sidebar.style.width="0";
    document.body.style.overflow='auto';
}
function clearSearch(){const v=document.getElementById('searchView').value;window.location.href="{{ route('evaluator.research') }}?view="+v}

/* FLASH ALERT HELPERS (consistent) */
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

/* LOGOUT MODAL */
function showLogoutModal(){
    const modal = document.getElementById('logoutModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeLogoutModal(){
    const modal = document.getElementById('logoutModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}
function closeModalOnOverlay(event){
    if(event.target.id === 'logoutModal') closeLogoutModal();
}
function confirmLogout(){ document.getElementById('logoutForm').submit(); }

/* Abstract modal */
function showAbstract(title, author, area, abstract, keywords){
    document.getElementById("abstractTitle").textContent = title || '';
    document.getElementById("abstractAuthor").textContent = author || '';
    document.getElementById("abstractArea").textContent = area || '';
    document.getElementById("abstractKeywords").textContent = keywords || '';
    document.getElementById("abstractContent").textContent = abstract || '';
    document.getElementById("abstractModal").style.display = "flex";
    document.body.style.overflow='hidden';
}
function closeAbstractModal(){
    document.getElementById("abstractModal").style.display = "none";
    document.body.style.overflow='auto';
}

function showPendingResearch(){
    currentView='pending';
    document.getElementById('searchView').value='pending';
    document.getElementById('pendingBtn').classList.add('active');
    document.getElementById('approvedBtn').classList.remove('active');
    document.getElementById('tableTitle').innerHTML='<i class="fas fa-clock me-2"></i>Pending Research Evaluations';
    document.getElementById('actionHeader').innerHTML='<i class="fas fa-comments me-1"></i>Evaluation Comments';
    filterResearchByStatus(['Pending','Returned']); updateEmptyState('pending');
}
function showApprovedResearch(){
    currentView='approved';
    document.getElementById('searchView').value='approved';
    document.getElementById('approvedBtn').classList.add('active');
    document.getElementById('pendingBtn').classList.remove('active');
    document.getElementById('tableTitle').innerHTML='<i class="fas fa-check-circle me-2"></i>Approved Research Papers';
    document.getElementById('actionHeader').innerHTML='<i class="fas fa-eye me-1"></i>View Comments';
    filterResearchByStatus(['Approved']); updateEmptyState('approved');
}
function filterResearchByStatus(allowed){
    const rows=document.querySelectorAll('.research-row'); let visible=0;
    rows.forEach(r=>{const s=r.getAttribute('data-status'); if(allowed.includes(s)){r.style.display='';visible++}else{r.style.display='none'}});
    const emptyRow=document.getElementById('emptyRow'); if(emptyRow){emptyRow.style.display=visible===0?'':'none'}
}
function updateEmptyState(view){
    const t=document.getElementById('emptyTitle'); const m=document.getElementById('emptyMessage');
    if(!t||!m) return;
    if(view==='approved'){t.textContent='No Approved Research Found'; m.textContent='There are no approved research submissions to display at this time.';}
    else {t.textContent='No Pending Research Found'; m.textContent='There are no pending research submissions to evaluate at this time.';}
}

/* Auto-resize (consistent) */
function autoResizeTextarea(textarea){
    textarea.style.height='auto';
    textarea.style.height=Math.min(textarea.scrollHeight,200)+'px';
}

/* Client-side search (consistent) */
function performClientSideSearch(){
    const term=(document.querySelector('.search-input')?.value||'').toLowerCase();
    const rows=document.querySelectorAll('.research-row'); let visible=0;
    rows.forEach(row=>{
        const text=row.getAttribute('data-search-text'); const status=row.getAttribute('data-status');
        let show=false;
        if(currentView==='approved'&&status==='Approved'){show=term===''||text.includes(term)}
        else if(currentView==='pending'&&(status==='Pending'||status==='Returned')){show=term===''||text.includes(term)}
        row.style.display=show?'':'none'; if(show) visible++;
    });
    const emptyRow=document.getElementById('emptyRow'); if(emptyRow){emptyRow.style.display=visible===0?'':'none'}
}

document.addEventListener('DOMContentLoaded',function(){
    // Init view from URL
    const urlParams=new URLSearchParams(window.location.search); const view=urlParams.get('view')||'pending';
    if(view==='approved'){showApprovedResearch()} else {showPendingResearch()}

    // Abstract modal overlay click
    const abstractModal=document.getElementById('abstractModal');
    if(abstractModal){
        abstractModal.addEventListener('click',function(e){ if(e.target===this){ closeAbstractModal(); } });
    }

    // Auto-resize and paste handling
    document.querySelectorAll('.comment-form-column textarea').forEach(ta=>{
        autoResizeTextarea(ta);
        ta.addEventListener('input',function(){autoResizeTextarea(this)});
        ta.addEventListener('paste',function(){setTimeout(()=>autoResizeTextarea(this),0)});
    });

    // Submit handling with spinner & saving indicator
    document.querySelectorAll('.comment-form-column').forEach(form=>{
        form.addEventListener('submit',function(e){
            const textarea=this.querySelector('textarea[name="evaluator_comment"]');
            const comment=(textarea?.value||'').trim();
            if(!comment){
                e.preventDefault();
                alert('Please enter a comment before submitting.');
                return false;
            }
            const saveBtn=this.querySelector('.save-btn');
            const cancelBtn=this.querySelector('.cancel-btn');
            const savingIndicator=this.querySelector('.saving-indicator');
            if(saveBtn){
                saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
                saveBtn.disabled = true;
            }
            if(cancelBtn){ cancelBtn.disabled = true; }
            if(textarea){ textarea.readOnly = true; }
            if(savingIndicator){ savingIndicator.style.display = 'inline-flex'; }
            this.setAttribute('aria-busy','true');
        });
    });

    // Esc closes
    document.addEventListener('keydown',function(e){
        if(e.key==='Escape'){
            closeSidebar();
            closeLogoutModal();
            closeAbstractModal();
            ['flashSuccess','flashError'].forEach(id=>{
                const el=document.getElementById(id);
                if(el){ el.classList.remove('show'); setTimeout(()=>{ if(el.parentNode){ el.parentNode.removeChild(el); } },200); }
            });
        }
    });

    // Close sidebar on desktop resize
    let resizeTimeout;
    window.addEventListener('resize',function(){
        clearTimeout(resizeTimeout);
        resizeTimeout=setTimeout(function(){ if(window.innerWidth>=992){ closeSidebar(); } },250);
    });

    // Live search
    const searchInput=document.querySelector('.search-input');
    if(searchInput){
        let t=null;
        searchInput.addEventListener('input',function(){ clearTimeout(t); t=setTimeout(performClientSideSearch,300); });
    }

    // Flash alerts auto-hide
    initFlashAutoHide('flashSuccess', 2500);
    initFlashAutoHide('flashError', 3500);
});
</script>

<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>