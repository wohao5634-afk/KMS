<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Review - CED's Academic Resources Management</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <style>
        :root{--primary-blue:#001f5b;--secondary-blue:#0056b3;--accent-blue:#4a90e2;--success-green:#28a745;--warning-yellow:#ffc107;--danger-red:#dc3545;--light-gray:#f8f9fa;--dark-gray:#6c757d;--shadow:0 4px 6px rgba(0,0,0,.1);--border-radius:12px;--transition:.3s cubic-bezier(.4,0,.2,1)}
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#f5f7fa 0%,#c3cfe2 100%);min-height:100vh;color:#333}

        /* ===== NAVBAR ===== */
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

        /* Desktop profile block (avatar + name under) */
        .profile-section-nav{display:flex;flex-direction:column;align-items:center;gap:4px;padding:4px 12px;border-radius:8px;text-decoration:none;transition:var(--transition)}
        .profile-section-nav:hover{background:rgba(255,255,255,.2)}
        .profile-name-nav{color:#fff;font-size:.75rem;font-weight:500;white-space:nowrap;max-width:120px;overflow:hidden;text-overflow:ellipsis;text-align:center;line-height:1.1}

        /* ===== MOBILE SIDEBAR ===== */
        .mobile-sidebar{
            height:100vh;              /* fallback */
            height:100dvh;             /* modern viewport */
            width:0;position:fixed;top:0;left:0;
            background:linear-gradient(180deg,var(--primary-blue) 0%,var(--secondary-blue) 100%);
            overflow-x:hidden;
            overflow-y:auto;           /* enable scroll */
            -webkit-overflow-scrolling:touch; /* momentum scrolling */
            overscroll-behavior:contain;      /* prevent body scroll chaining */
            touch-action:pan-y;               /* ensure vertical scroll */
            transition:var(--transition);z-index:1050;padding-top:60px;
            padding-bottom:24px;
            padding-bottom:calc(24px + env(safe-area-inset-bottom)); /* safe-area support */
        }
        .mobile-sidebar a{display:block;color:#fff;padding:15px 20px;text-decoration:none;font-weight:500;margin:5px 15px;border-radius:8px;transition:var(--transition)}
        .mobile-sidebar a:hover,.mobile-sidebar a.active{background:rgba(255,255,255,.2);transform:translateX(5px)}
        .mobile-sidebar .closebtn{position:absolute;top:15px;right:25px;font-size:30px;cursor:pointer;color:#fff;transition:var(--transition)}
        .mobile-sidebar .closebtn:hover{color:var(--warning-yellow)}
        .mobile-sidebar .profile-section{text-align:center;margin:20px 0;padding:0 20px;border-bottom:1px solid rgba(255,255,255,.2);padding-bottom:20px}
        .mobile-sidebar .profile-section img{width:80px;height:80px;border-radius:50%;object-fit:cover;margin-bottom:10px;border:3px solid rgba(255,255,255,.3)}
        .mobile-sidebar .role-badge{background:rgba(255,255,255,.2);color:#fff;padding:6px 16px;border-radius:20px;font-size:.85rem;font-weight:600;display:inline-block;margin-top:5px}
        /* Logout section scrollable + safe-area padding (not absolute) */
        .mobile-sidebar .logout-section{width:100%;padding:15px;margin-top:2rem;margin-bottom:env(safe-area-inset-bottom)}
        .mobile-sidebar .logout-btn{width:100%;background:var(--danger-red);color:#fff;border:none;padding:12px;border-radius:8px;font-weight:500;transition:var(--transition)}
        .mobile-sidebar .logout-btn:hover{background:#c82333;transform:translateY(-2px)}

        /* Mobile sidebar open widths */
        @media (max-width:991px){.mobile-sidebar{width:0}.mobile-sidebar.open{width:min(280px,85vw)}}
        @media (max-width:480px){.mobile-sidebar.open{width:min(260px,90vw)}}

        /* ===== LOGOUT MODAL (consistent) ===== */
        .modal-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);z-index:2000;align-items:center;justify-content:center;animation:fadeIn .3s ease}
        .modal-overlay.active{display:flex}
        .logout-modal{background:#fff;border-radius:var(--border-radius);box-shadow:0 10px 40px rgba(0,0,0,.3);max-width:450px;width:90%;overflow:hidden;animation:slideIn .3s ease;position:relative}
        .modal-headers{background:linear-gradient(135deg,var(--danger-red) 0%,#c82333 100%);color:#fff;padding:1.5rem 2rem;display:flex;align-items:center;gap:1rem}
        .modal-headers i{font-size:2rem}
        .modal-headers-content h3{margin:0;font-size:1.3rem;font-weight:600}
        .modal-headers-content p{margin:.25rem 0 0 0;font-size:.9rem;opacity:.9}
        .logout-modal .modal-body{padding:2rem;text-align:center}
        .logout-modal .modal-body p{font-size:1.1rem;color:var(--dark-gray);margin:0 0 1.5rem 0;line-height:1.6}
        .modal-actions{display:flex;gap:1rem;justify-content:center}
        .modal-btn{padding:12px 24px;border:none;border-radius:8px;font-weight:600;font-size:1rem;cursor:pointer;transition:var(--transition);display:inline-flex;align-items:center;gap:.5rem}
        .modal-btn-cancel{background:var(--light-gray);color:var(--dark-gray)}
        .modal-btn-cancel:hover{background:#e2e6ea;transform:translateY(-2px)}
        .modal-btn-confirm{background:linear-gradient(135deg,var(--danger-red) 0%,#c82333 100%);color:#fff}
        .modal-btn-confirm:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(220,53,69,.4)}
        @keyframes fadeIn{from{opacity:0}to{opacity:1}}
        @keyframes slideIn{from{transform:translateY(-50px);opacity:0}to{transform:translateY(0);opacity:1}}

        /* ===== MAIN ===== */
        .main-container{padding:2rem 0}
        .page-header{text-align:center;margin-bottom:2rem;padding:0 1rem}
        .page-title{font-size:2.5rem;font-weight:700;color:var(--primary-blue);margin-bottom:.5rem;text-shadow:0 2px 4px rgba(0,0,0,.1)}
        .page-subtitle{font-size:1.1rem;color:var(--dark-gray);font-weight:400}

        /* ===== ACTION BAR ===== */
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

        /* ===== TABLE ===== */
        .table-container{background:#fff;border-radius:var(--border-radius);box-shadow:var(--shadow);overflow:hidden;margin-bottom:2rem}
        .table-header{background:linear-gradient(135deg,var(--primary-blue) 0%,var(--secondary-blue) 100%);color:#fff;padding:1rem 1.5rem;text-align:center}
        .table-header h3{margin:0;font-size:1.3rem;font-weight:600;display:flex;align-items:center;justify-content:center;gap:.5rem}
        .data-table{width:100%;border-collapse:collapse;font-size:.9rem}
        .data-table thead{background:var(--light-gray)}
        .data-table th,.data-table td{padding:15px 12px;text-align:left;border-bottom:1px solid rgba(0,0,0,.1)}
        .data-table th{font-weight:600;color:var(--primary-blue);letter-spacing:.3px;font-size:.85rem}
        .data-table tbody tr{transition:var(--transition)}
        .data-table tbody tr:hover{background:rgba(0,31,91,.03)}

        /* ===== BADGES / BUTTONS ===== */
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

        /* ===== REVIEW PANEL ===== */
        .dean-review-container{background:var(--light-gray);padding:20px;border-radius:12px;border-left:4px solid var(--accent-blue);box-shadow:0 2px 8px rgba(0,0,0,.05)}
        .evaluator-comment-section{background:rgba(74,144,226,.1);padding:15px;border-radius:8px;border-left:4px solid var(--accent-blue);margin-bottom:20px}
        .evaluator-comment-header{color:var(--primary-blue);font-weight:600;font-size:.95rem;margin-bottom:10px;display:flex;align-items:center;gap:.4rem}
        .evaluator-comment-content{background:#fff;padding:15px;border-radius:8px;border-left:4px solid var(--accent-blue);color:var(--dark-gray);font-size:.9rem;line-height:1.5;max-height:120px;overflow-y:auto;box-shadow:inset 0 1px 3px rgba(0,0,0,.1)}
        .no-evaluator-comment{background:rgba(255,255,255,.7);padding:15px;border-radius:8px;border:2px dashed #ddd;color:var(--dark-gray);font-size:.85rem;font-style:italic;text-align:center;display:flex;align-items:center;justify-content:center;min-height:80px}
        .dean-review-two-column{display:flex;gap:20px;min-height:200px}
        .dean-column-left{flex:0 0 200px;display:flex;flex-direction:column}
        .dean-column-right{flex:1;display:flex;flex-direction:column;min-width:0}
        .column-header{font-size:.9rem;font-weight:600;color:var(--primary-blue);margin-bottom:12px;padding:6px 0;border-bottom:2px solid var(--accent-blue);display:flex;align-items:center;gap:6px}
        .status-dropdown{padding:12px 15px;border:2px solid var(--primary-blue);border-radius:8px;font-size:.95rem;transition:var(--transition);outline:none;width:100%;background:#fff}
        .status-dropdown:focus{border-color:var(--accent-blue);box-shadow:0 0 0 3px rgba(74,144,226,.1)}
        .comment-textarea{flex:1;min-height:140px;max-height:200px;resize:vertical;padding:15px;border:2px solid var(--primary-blue);border-radius:8px;font-size:.95rem;transition:var(--transition);outline:none;font-family:inherit;line-height:1.5;background:#fff;margin-bottom:12px;box-shadow:inset 0 1px 3px rgba(0,0,0,.1)}
        .comment-textarea:focus{border-color:var(--accent-blue);box-shadow:0 0 0 3px rgba(74,144,226,.15),inset 0 1px 3px rgba(0,0,0,.1);transform:translateY(-1px)}
        .comment-textarea::placeholder{color:#999;font-style:italic}
        .form-buttons{display:flex;gap:.8rem;flex-shrink:0}
        .save-btn{background:linear-gradient(135deg,var(--success-green) 0%,#20c997 100%);color:#fff;border:none;padding:12px 24px;border-radius:8px;font-size:.95rem;font-weight:600;cursor:pointer;transition:var(--transition);display:flex;align-items:center;gap:.4rem}
        .save-btn:hover{transform:translateY(-1px);box-shadow:var(--shadow)}
        .cancel-btn{background:var(--dark-gray);color:#fff;border:none;padding:12px 24px;border-radius:8px;font-size:.95rem;font-weight:600;cursor:pointer;transition:var(--transition);display:flex;align-items:center;gap:.4rem}
        .cancel-btn:hover{background:#5a6268;transform:translateY(-1px)}

        /* ===== APPROVED DISPLAY ===== */
        .approved-action-cell{text-align:center;color:var(--dark-gray);font-style:italic;padding:1rem}
        .comment-display{margin-top:12px;padding:15px;background:#fff;border-radius:8px;font-size:.9rem;border-left:4px solid var(--success-green);text-align:left;line-height:1.5;max-height:150px;overflow-y:auto;box-shadow:inset 0 1px 3px rgba(0,0,0,.1)}
        .comment-display strong{color:var(--primary-blue)}

        /* ===== MISC ===== */
        .delete-btn{background:var(--danger-red);color:#fff;border:none;padding:8px 16px;border-radius:6px;font-size:.8rem;font-weight:600;cursor:pointer;transition:var(--transition);display:inline-flex;align-items:center;gap:.3rem}
        .delete-btn:hover{background:#c82333;transform:translateY(-1px);box-shadow:var(--shadow)}
        .custom-modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.6);backdrop-filter:blur(5px);z-index:1060;justify-content:center;align-items:center;padding:1rem;overflow-y:auto}
        .modal-content{background:#fff;border-radius:var(--border-radius);box-shadow:0 20px 60px rgba(0,0,0,.3);width:100%;max-width:600px;max-height:90vh;overflow:hidden;animation:modalSlideIn .3s ease-out;position:relative}
        .modal-content.large{max-width:800px}
        .modal-content.small{max-width:400px}
        @keyframes modalSlideIn{from{transform:translateY(-50px);opacity:0}to{transform:translateY(0);opacity:1}}
        .modal-header{background:linear-gradient(135deg,var(--primary-blue) 0%,var(--secondary-blue) 100%);color:#fff;padding:1.5rem 2rem;border-bottom:none;position:relative}
        .modal-header.danger{background:linear-gradient(135deg,var(--danger-red) 0%,#c82333 100%)}
        .modal-title{font-size:1.4rem;font-weight:600;margin:0;display:flex;align-items:center;gap:.5rem}
        .close-modal{position:absolute;top:15px;right:20px;background:none;border:none;color:#fff;font-size:24px;cursor:pointer;transition:var(--transition);width:35px;height:35px;display:flex;align-items:center;justify-content:center;border-radius:50%}
        .close-modal:hover{background:rgba(255,255,255,.2);transform:rotate(90deg)}
        .modal-body{padding:2rem;max-height:60vh;overflow-y:auto}
        .modal-body.text-center{text-align:center}
        .modal-footer{padding:1.5rem 2rem;background:var(--light-gray);border-top:1px solid rgba(0,0,0,.1);display:flex;justify-content:flex-end;gap:1rem}
        .modal-btn{padding:12px 24px;border-radius:8px;font-weight:500;cursor:pointer;transition:var(--transition);border:none;font-size:1rem}
        .modal-btn.secondary{background:var(--dark-gray);color:#fff}
        .modal-btn.danger{background:var(--danger-red);color:#fff}
        .modal-btn:hover{transform:translateY(-2px);box-shadow:var(--shadow)}
        .empty-state{text-align:center;padding:3rem 2rem;color:var(--dark-gray)}
        .empty-state i{font-size:4rem;color:var(--primary-blue);margin-bottom:1rem;opacity:.6}
        .empty-state h4{margin-bottom:.5rem;color:var(--primary-blue)}
        .instructor-name{color:var(--primary-blue);font-weight:600}
        .datetime-info{font-size:.85rem;color:var(--dark-gray);line-height:1.3}
        .datetime-info .date{font-weight:600;color:var(--primary-blue)}
        .datetime-info .time{color:var(--dark-gray)}

        /* ===== FLASH / TOAST ALERTS ===== */
        .flash-alert{
            position:fixed;top:90px;right:20px;display:flex;align-items:center;gap:.6rem;padding:12px 16px;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,.15);
            z-index:2001;opacity:0;transform:translateY(-10px);transition:opacity .25s ease, transform var(--transition), box-shadow var(--transition), background-color var(--transition);max-width:460px;
        }
        .flash-alert.show{opacity:1;transform:translateY(0)}
        .flash-alert i{font-size:1.1rem}
        .flash-alert .message{flex:1}
        .flash-alert .close{background:transparent;border:0;color:inherit;cursor:pointer;width:32px;height:32px;border-radius:50%;display:grid;place-items:center;font-size:18px;transition:var(--transition)}
        .flash-alert .close:hover{background:rgba(255,255,255,.2);transform:rotate(90deg)}
        .flash-alert.success{background:linear-gradient(135deg,var(--success-green) 0%,#20c997 100%);color:#fff}
        .flash-alert.danger{background:linear-gradient(135deg,var(--danger-red) 0%,#c82333 100%);color:#fff}

        /* ===== FORM SAVING INDICATOR ===== */
        .saving-indicator{display:none;color:var(--primary-blue);font-weight:600;margin-top:8px}

        /* ===== RESPONSIVE ===== */
        @media (max-width:768px){
            .page-title{font-size:2rem}
            .action-bar{flex-direction:column;align-items:stretch}
            .search-form{justify-content:stretch}
            .search-input{width:100%;min-width:auto}
            .data-table{font-size:.8rem}
            .data-table th,.data-table td{padding:10px 8px}
            .modal-content{margin:1rem;max-width:calc(100% - 2rem)}
            .modal-body{padding:1.5rem}
            .action-links{flex-direction:column;align-items:flex-start}
            .toggle-buttons{width:100%;justify-content:center}
            .dean-review-container{padding:15px}
            .dean-review-two-column{flex-direction:column;gap:15px;min-height:auto}
            .dean-column-left{flex:none}
            .dean-column-right{flex:none}
            .comment-textarea{min-height:100px}
            .form-buttons{flex-direction:column}
            .save-btn,.cancel-btn{width:100%;justify-content:center}
            .flash-alert{top:76px;left:12px;right:12px;max-width:none}
        }
        @media (max-width:480px){
            .page-title{font-size:1.7rem}
            .action-bar{padding:1rem}
            .modal-body{padding:1rem}
            .modal-footer{padding:1rem;flex-direction:column}
            .modal-btn{width:100%}
            .dean-review-container{padding:12px}
            .comment-textarea{min-height:80px}
        }
        @media (max-width:992px){
            .table-container{overflow-x:auto}
            .data-table{min-width:1200px}
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <div class="logo">
            <img src="{{ asset('logo.png') }}" alt="CED Logo">
            <span style="color:#fff;">CED's Academic Resources Management</span>
        </div>
        <button class="navbar-toggler d-lg-none" type="button" onclick="openSidebar()"><i class="fas fa-bars"></i></button>

        <div class="nav-links d-none d-lg-flex">
            <a href="{{ route('dean.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
            <a href="{{ route('dean.research') }}"><i class="fas fa-microscope me-2"></i>Research</a>
            <a href="{{ route('dean.syllabus') }}"><i class="fas fa-book me-2"></i>Syllabus</a>
            <a href="{{ route('dean.exam') }}" class="active"><i class="fas fa-clipboard-list me-2"></i>Exam Bank</a>

            <!-- Profile link with user's name under the avatar -->
            <a href="{{ route('account.settings') }}" class="profile-section-nav">
                @if(Auth::user()->profile_picture)
                    <img src="{{ asset('profile_pictures/' . Auth::user()->profile_picture) }}" alt="Profile Picture" class="profile-img">
                @else
                    <i class="fas fa-user-circle" style="font-size:30px;"></i>
                @endif
                <span class="profile-name-nav">{{ Auth::user()->name }}</span>
            </a>
        </div>
    </div>
</nav>

<!-- MOBILE SIDEBAR -->
<div id="mobileSidebar" class="mobile-sidebar">
    <a href="javascript:void(0)" class="closebtn" onclick="closeSidebar()"><i class="fas fa-times"></i></a>
    <div class="profile-section">
        @if(Auth::user()->profile_picture)
            <img src="{{ asset('profile_pictures/' . Auth::user()->profile_picture) }}" alt="Profile Picture">
        @else
            <img src="{{ asset('images/default-user.png') }}" alt="Default User Icon">
        @endif
        <div style="color:#fff;font-weight:600;margin-top:10px;">{{ Auth::user()->name }}</div>
        <span class="role-badge">{{ strtoupper(Auth::user()->role) }}</span>
    </div>

    <a href="{{ route('dean.dashboard') }}" onclick="closeSidebar()"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
    <a href="{{ route('dean.research') }}" onclick="closeSidebar()"><i class="fas fa-microscope me-2"></i>Research</a>
    <a href="{{ route('dean.syllabus') }}" onclick="closeSidebar()"><i class="fas fa-book me-2"></i>Syllabus</a>
    <a href="{{ route('dean.exam') }}" class="active"  onclick="closeSidebar()"><i class="fas fa-clipboard-list me-2"></i>Exam Bank</a>
    <a href="{{ route('account.settings') }}" onclick="closeSidebar()"><i class="fas fa-user me-2"></i>View Profile</a>
    <a href="{{ route('dean.settings.edit') }}" onclick="closeSidebar()"><i class="fas fa-user-edit me-2"></i>Edit Profile</a>
    <a href="{{ route('dean.generate.research') }}" onclick="closeSidebar()"><i class="fas fa-flask me-2"></i>Generate Research</a>
    <a href="{{ route('dean.generate.syllabus') }}" onclick="closeSidebar()"><i class="fas fa-file-alt me-2"></i>Generate Syllabus</a>
    <a href="{{ route('dean.generate.exam') }}" onclick="closeSidebar()"><i class="fas fa-tasks me-2"></i>Generate Exam</a>
    <a href="{{ route('dean.accounts.index') }}" onclick="closeSidebar()"><i class="fas fa-user-lock me-2"></i>Disable Accounts</a>
    <div class="logout-section">
        <button type="button" class="logout-btn" onclick="showLogoutModal()"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
    </div>
</div>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="modal-overlay" onclick="closeModalOnOverlay(event)">
    <div class="logout-modal">
        <div class="modal-headers">
            <i class="fas fa-exclamation-triangle"></i>
            <div class="modal-headers-content">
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
<form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
    @csrf
</form>

<!-- MAIN -->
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
            <h1 class="page-title">Exam Review</h1>
            <p class="page-subtitle">Review and manage faculty exam submissions</p>
        </div>

        <!-- ACTION BAR -->
        <div class="action-bar">
            <div class="toggle-buttons">
                <button class="toggle-btn" id="pendingBtn" onclick="showPendingExams()"><i class="fas fa-clock"></i>Pending Exams</button>
                <button class="toggle-btn" id="approvedBtn" onclick="showApprovedExams()"><i class="fas fa-check-circle"></i>Approved Exams</button>
            </div>

            <form class="search-form" action="{{ route('dean.exam') }}" method="GET">
                <input type="hidden" name="view" id="searchView" value="{{ request('view', 'pending') }}">
                <input type="text" name="search" class="search-input" placeholder="Search exams..." value="{{ request('search') }}">
                <button type="submit" class="search-btn"><i class="fas fa-search me-1"></i>Search</button>
                <button type="button" class="clear-btn" onclick="clearSearch()"><i class="fas fa-times me-1"></i>Clear</button>
            </form>
        </div>

        <!-- TABLE -->
        <div class="table-container">
            <div class="table-header">
                <h3 id="tableTitle"><i class="fas fa-clock me-2"></i>Pending Exam Submissions</h3>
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
                            <th><i class="fas fa-file me-1"></i>File</th>
                            <th><i class="fas fa-info-circle me-1"></i>Status</th>
                            <th id="actionHeader"><i class="fas fa-cog me-1"></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="examTableBody">
                        @forelse ($exams as $exam)
                            <tr class="exam-row"
                                data-status="{{ $exam->status }}"
                                data-search-text="{{ strtolower($exam->exam_type . ' ' . $exam->course_code . ' ' . $exam->course_title . ' ' . $exam->instructor . ' ' . $exam->campus . ' ' . $exam->college . ' ' . $exam->semester . ' ' . $exam->academic_year) }}">
                                <td><strong>{{ $exam->exam_id }}</strong></td>
                                <td><span class="badge bg-info text-dark">{{ $exam->exam_type }}</span></td>
                                <td><span class="badge bg-primary">{{ $exam->course_code }}</span></td>
                                <td><strong>{{ $exam->course_title }}</strong></td>
                                <td>{{ $exam->semester }}</td>
                                <td>{{ $exam->academic_year }}</td>
                                <td>{{ $exam->campus }}</td>
                                <td>{{ $exam->college }}</td>
                                <td><span class="instructor-name">{{ $exam->instructor }}</span></td>
                                <td>
                                    <div class="datetime-info">
                                        <div class="date">{{ $exam->created_at->setTimezone('Asia/Manila')->format('M d, Y') }}</div>
                                        <div class="time">{{ $exam->created_at->setTimezone('Asia/Manila')->format('h:i A') }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-links">
                                        @if ($exam->status === 'Approved')
                                            <a href="{{ route('dean.exam.view', $exam->exam_id) }}" target="_blank" class="action-btn view"><i class="fas fa-eye"></i>View</a>
                                            <a href="{{ route('dean.exam.download', $exam->exam_id) }}" class="action-btn download"><i class="fas fa-download"></i>Download</a>
                                            <button type="button" class="action-btn delete"
                                                    onclick="confirmDelete({{ $exam->exam_id }}, '{{ addslashes($exam->exam_type . ' - ' . $exam->course_code . ' - ' . $exam->course_title) }}')">
                                                <i class="fas fa-trash"></i>Delete
                                            </button>
                                        @else
                                            <a href="{{ route('dean.exam.view', $exam->exam_id) }}" target="_blank" class="action-btn view"><i class="fas fa-eye"></i>View</a>
                                        @endif
                                    </div>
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
                                <td class="action-cell">
                                    @if ($exam->status !== 'Approved')
                                        <div class="dean-review-container">
                                            <div class="evaluator-comment-section">
                                                <div class="evaluator-comment-header">
                                                    <i class="fas fa-user-graduate"></i>Evaluator's Comment:
                                                </div>
                                                @if($exam->evaluator_comment)
                                                    <div class="evaluator-comment-content">
                                                        {{ $exam->evaluator_comment }}
                                                    </div>
                                                @else
                                                    <div class="no-evaluator-comment">
                                                        <i class="fas fa-comment-slash me-1"></i>No evaluator comment yet
                                                    </div>
                                                @endif
                                            </div>

                                            <form action="{{ route('dean.exam.update', $exam->exam_id) }}" method="POST" class="js-dean-review-form">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="view" value="{{ request('view', 'pending') }}">

                                                <div class="dean-review-two-column">
                                                    <div class="dean-column-left">
                                                        <div class="column-header"><i class="fas fa-tasks"></i>Update Status</div>
                                                        <select name="status" class="status-dropdown" required>
                                                            <option value="Pending"  {{ $exam->status == 'Pending'  ? 'selected' : '' }}>Pending Review</option>
                                                            <option value="Approved" {{ $exam->status == 'Approved' ? 'selected' : '' }}>Approve Exam</option>
                                                            <option value="Returned" {{ $exam->status == 'Returned' ? 'selected' : '' }}>Return for Revision</option>
                                                        </select>
                                                    </div>

                                                    <div class="dean-column-right">
                                                        <div class="column-header"><i class="fas fa-comment"></i>Dean's Comment (Will be sent to Faculty)</div>
                                                        <textarea name="dean_comment" class="comment-textarea" placeholder="Add your detailed review comments here as the Dean... (optional but recommended for returned exams)">{{ $exam->dean_comment }}</textarea>
                                                        <div class="form-buttons">
                                                            <button type="submit" class="save-btn"><i class="fas fa-save"></i>Save Changes</button>
                                                            <button type="reset" class="cancel-btn"><i class="fas fa-undo"></i>Reset Form</button>
                                                        </div>
                                                        <div class="saving-indicator" aria-live="polite" role="status">
                                                            <i class="fas fa-spinner fa-spin me-1"></i>
                                                            Saving your comment...
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    @else
                                        <div class="approved-action-cell">
                                            <i class="fas fa-check-circle me-1"></i>Exam Approved
                                            @if($exam->evaluator_comment)
                                                <div class="comment-display"><strong>Evaluator's Comment:</strong> {{ $exam->evaluator_comment }}</div>
                                            @endif
                                            @if($exam->dean_comment)
                                                <div class="comment-display"><strong>Dean's Comment:</strong> {{ $exam->dean_comment }}</div>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyRow">
                                <td colspan="13">
                                    <div class="empty-state">
                                        <i class="fas fa-clipboard-list"></i>
                                        <h4 id="emptyTitle">No Exam Submissions Found</h4>
                                        <p id="emptyMessage">There are no exam submissions to review at this time.</p>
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

<!-- DELETE MODAL -->
<div id="deleteModal" class="custom-modal">
    <div class="modal-content small">
        <div class="modal-header danger">
            <h3 class="modal-title"><i class="fas fa-exclamation-triangle"></i>Confirm Delete</h3>
            <button class="close-modal" onclick="closeDeleteModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body text-center">
            <div style="margin-bottom:1.5rem;">
                <i class="fas fa-trash-alt" style="font-size:3rem;color:var(--danger-red);margin-bottom:1rem;"></i>
                <h4 style="color:var(--primary-blue);margin-bottom:1rem;">Delete Exam Submission</h4>
                <p style="color:var(--dark-gray);line-height:1.5;">Are you sure you want to delete this exam submission? This action cannot be undone.</p>
                <div style="background:var(--light-gray);padding:1rem;border-radius:8px;margin:1rem 0;border-left:4px solid var(--danger-red);">
                    <strong id="deleteExamTitle" style="color:var(--primary-blue);">Exam Title</strong>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-btn secondary" onclick="closeDeleteModal()"><i class="fas fa-times me-1"></i>Cancel</button>
            <form id="deleteForm" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="modal-btn danger"><i class="fas fa-trash me-1"></i>Delete Exam</button>
            </form>
        </div>
    </div>
</div>

<script>
let currentView = '{{ request("view", "pending") }}';

function openSidebar(){
    const s = document.getElementById("mobileSidebar");
    s.style.width = window.innerWidth <= 480 ? "min(260px, 90vw)" : "min(280px, 85vw)";
    s.classList.add('open');
    document.body.style.overflow='hidden';
}
function closeSidebar(){
    const s = document.getElementById("mobileSidebar");
    s.style.width="0";
    s.classList.remove('open');
    document.body.style.overflow='auto';
}

function confirmDelete(examId, examTitle){
    document.getElementById("deleteExamTitle").textContent = examTitle;
    document.getElementById("deleteForm").action = `/dean/exam/${examId}`;
    document.getElementById("deleteModal").style.display = "flex";
    document.body.style.overflow = 'hidden';
}
function closeDeleteModal(){document.getElementById("deleteModal").style.display="none";document.body.style.overflow='auto'}

function clearSearch(){
    const v = document.getElementById('searchView').value;
    window.location.href = "{{ route('dean.exam') }}?view=" + v;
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
    if(closeBtn){
        closeBtn.addEventListener('click', remove);
    }

    setTimeout(remove, delayMs || 2500);
}

/* ===== LOGOUT MODAL FUNCTIONS ===== */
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
    if(event.target.id === 'logoutModal'){ closeLogoutModal(); }
}
function confirmLogout(){
    document.getElementById('logoutForm').submit();
}

function showPendingExams(){
    currentView='pending';
    document.getElementById('searchView').value='pending';
    document.getElementById('pendingBtn').classList.add('active');
    document.getElementById('approvedBtn').classList.remove('active');
    document.getElementById('tableTitle').innerHTML='<i class="fas fa-clock me-2"></i>Pending Exam Submissions';
    document.getElementById('actionHeader').innerHTML='<i class="fas fa-cog me-1"></i>Actions';
    filterExamsByStatus(['Pending','Returned']); updateEmptyState('pending');
}
function showApprovedExams(){
    currentView='approved';
    document.getElementById('searchView').value='approved';
    document.getElementById('approvedBtn').classList.add('active');
    document.getElementById('pendingBtn').classList.remove('active');
    document.getElementById('tableTitle').innerHTML='<i class="fas fa-check-circle me-2"></i>Approved Exam Submissions';
    document.getElementById('actionHeader').innerHTML='<i class="fas fa-info-circle me-1"></i>Details';
    filterExamsByStatus(['Approved']); updateEmptyState('approved');
}
function filterExamsByStatus(allowed){
    const rows=document.querySelectorAll('.exam-row'); let visible=0;
    rows.forEach(r=>{const s=r.getAttribute('data-status'); if(allowed.includes(s)){r.style.display='';visible++}else{r.style.display='none'}});
    const emptyRow=document.getElementById('emptyRow'); if(emptyRow){emptyRow.style.display=visible===0?'':'none'}
}
function updateEmptyState(view){
    const t=document.getElementById('emptyTitle'); const m=document.getElementById('emptyMessage');
    if(!t||!m) return;
    if(view==='approved'){t.textContent='No Approved Exams Found'; m.textContent='There are no approved exam submissions to display at this time.';}
    else {t.textContent='No Pending Exams Found'; m.textContent='There are no pending exam submissions to review at this time.';}
}
function autoResizeTextarea(textarea){textarea.style.height='auto';textarea.style.height=Math.min(textarea.scrollHeight,200)+'px';}

document.addEventListener('DOMContentLoaded',function(){
    const urlParams=new URLSearchParams(window.location.search); const view=urlParams.get('view')||'pending';
    if(view==='approved'){showApprovedExams()} else {showPendingExams()}

    // Init auto-dismiss flashes
    initFlashAutoHide('flashSuccess', 2500);
    initFlashAutoHide('flashError', 3500);

    document.querySelectorAll('.comment-textarea').forEach(textarea=>{
        autoResizeTextarea(textarea);
        textarea.addEventListener('input',function(){autoResizeTextarea(this)});
        textarea.addEventListener('paste',function(){setTimeout(()=>autoResizeTextarea(this),0)});
    });

    document.getElementById('deleteModal').addEventListener('click',function(e){ if(e.target===this){ closeDeleteModal(); } });

    document.addEventListener('keydown',function(e){
        if(e.key==='Escape'){
            closeDeleteModal();
            closeLogoutModal();
            closeSidebar();
            ['flashSuccess','flashError'].forEach(id=>{
                const el=document.getElementById(id);
                if(el){ el.classList.remove('show'); setTimeout(()=>{ if(el.parentNode){ el.parentNode.removeChild(el); } },200); }
            });
        }
    });

    let resizeTimeout;
    window.addEventListener('resize',function(){
        clearTimeout(resizeTimeout);
        resizeTimeout=setTimeout(function(){ if(window.innerWidth>=992){ closeSidebar(); } },250);
    });

    // Submit handler with spinner + inline saving indicator (consistent)
    document.querySelectorAll('form.js-dean-review-form').forEach(form=>{
        form.addEventListener('submit',function(e){
            const status=this.querySelector('select[name="status"]').value;
            const comment=(this.querySelector('textarea[name="dean_comment"]')?.value||'').trim();

            if(status==='Returned' && !comment){
                e.preventDefault();
                alert('Please add a comment explaining why this exam is being returned.');
                this.querySelector('textarea[name="dean_comment"]').focus();
                return false;
            }

            const submitBtn=this.querySelector('.save-btn');
            const resetBtn=this.querySelector('.cancel-btn');
            if(submitBtn){
                submitBtn.innerHTML='<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
                submitBtn.disabled=true;
            }
            if(resetBtn){ resetBtn.disabled=true; }

            const savingIndicator=this.querySelector('.saving-indicator');
            if(savingIndicator){ savingIndicator.style.display='inline-flex'; }
        });
    });

    // Delete loading state (consistent UX)
    const deleteForm=document.getElementById('deleteForm');
    if(deleteForm){
        deleteForm.addEventListener('submit',function(){
            const submitBtn=this.querySelector('button[type="submit"]');
            if(submitBtn){
                submitBtn.innerHTML='<i class="fas fa-spinner fa-spin me-1"></i>Deleting...';
                submitBtn.disabled=true;
            }
        });
    }

    // Live search
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performClientSideSearch, 300);
        });
    }
});

function performClientSideSearch(){
    const searchTerm=document.querySelector('.search-input').value.toLowerCase();
    const rows=document.querySelectorAll('.exam-row');
    let visibleCount=0;

    rows.forEach(row=>{
        const searchText=row.getAttribute('data-search-text');
        const status=row.getAttribute('data-status');
        let shouldShow=false;

        if(currentView==='approved' && status==='Approved'){ shouldShow=searchTerm===''||searchText.includes(searchTerm); }
        else if(currentView==='pending' && (status==='Pending'||status==='Returned')){ shouldShow=searchTerm===''||searchText.includes(searchTerm); }

        row.style.display=shouldShow?'':'none';
        if(shouldShow) visibleCount++;
    });

    const emptyRow=document.getElementById('emptyRow');
    if(emptyRow){ emptyRow.style.display=visibleCount===0?'':'none'; }
}
</script>

<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>