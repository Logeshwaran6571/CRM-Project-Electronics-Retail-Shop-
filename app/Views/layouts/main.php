<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'CRM' ?> | Electronics Shop</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <!-- amCharts 5 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts5/5.10.5/index.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts5/5.10.5/xy.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts5/5.10.5/percent.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/amcharts5/5.10.5/themes/Animated.js"></script>
    <style>
        /* Super Styled DataTables */
        .dataTables_wrapper .top { display: flex; justify-content: flex-end; margin-bottom: 0; }
        .dataTables_wrapper .bottom { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #f1f5f9; flex-wrap: wrap; gap: 1rem; padding-right: 80px; }
        
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 8px 15px;
            background: #f8fafc;
            outline: none;
            width: 250px;
            transition: all 0.2s;
        }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }
        
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 4px 28px 4px 12px;
            outline: none;
            margin: 0 8px;
            background-color: #f8fafc;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='C19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 14px;
            cursor: pointer;
            font-weight: 600;
            color: var(--text-main);
            min-width: 65px;
        }
        
        .dataTables_wrapper .dataTables_paginate { display: flex; gap: 5px; }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0 !important;
            width: 40px !important;
            height: 40px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 10px !important;
            border: 1px solid #e2e8f0 !important;
            margin: 0 !important;
            font-size: 0.85rem !important;
            font-weight: 700 !important;
            cursor: pointer !important;
            background: white !important;
            color: var(--text-main) !important;
            transition: all 0.2s;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary-gradient) !important;
            color: white !important;
            border: none !important;
            box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.3) !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) {
            background: #f1f5f9 !important;
            color: var(--primary) !important;
        }
        .dataTables_wrapper .dataTables_info { font-size: 0.85rem; color: var(--text-muted); font-weight: 600; }
        table.dataTable thead th { border-bottom: 2px solid #e2e8f0 !important; font-size: 0.75rem !important; text-transform: uppercase; letter-spacing: 0.5px; }
        table.dataTable td { border-bottom: 1px solid #f1f5f9 !important; padding: 0.6rem 0.75rem !important; }
        
        /* Remove Edge Native Password Revealer globally */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }

        /* ============================
           ACCORDION TABLE STYLES
        ============================*/
        table.acc-table thead th { border-bottom: 2px solid #e2e8f0; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); padding: 0.75rem 1rem; }
        table.acc-table { width: 100%; border-collapse: collapse; }
        tr.acc-row { cursor: pointer; transition: background 0.18s; }
        tr.acc-row:hover { background: #f8fafc; }
        tr.acc-row.is-open { background: rgba(99,102,241,0.05); }
        tr.acc-row td { padding: 0.85rem 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tr.acc-row.is-open td { border-bottom: none; }

        tr.acc-detail-row td { padding: 0; border-bottom: 1px solid #e2e8f0 !important; }
        .acc-detail-body { background: #fafbff; border-left: 3px solid var(--primary); padding: 1.25rem 1.5rem; display: none; animation: accSlide 0.22s ease; }
        .acc-detail-body.is-open { display: block; }
        @keyframes accSlide { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: translateY(0); } }

        .acc-detail-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1rem; }
        .acc-detail-item label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); font-weight: 700; display: block; margin-bottom: 3px; }
        .acc-detail-item span { font-size: 0.9rem; font-weight: 600; color: var(--text-main); }
        .acc-detail-actions { display: flex; gap: 8px; flex-wrap: wrap; padding-top: 0.75rem; border-top: 1px solid #e8edf5; margin-top: 0.5rem; }

        .acc-chevron { transition: transform 0.22s ease; display: inline-block; color: var(--text-muted); font-size: 0.75rem; }
        tr.acc-row.is-open .acc-chevron { transform: rotate(180deg); color: var(--primary); }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.4px; }

        /* Search Box Overrides */
        .search-box { position: relative !important; }
        .search-box .fa-search { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; }
        .search-box #search-input { padding-right: 35px !important; }
        .search-box .clear-search { 
            position: absolute !important; 
            right: 12px !important; 
            left: auto !important; 
            top: 50% !important; 
            transform: translateY(-50%) !important; 
            cursor: pointer; 
            color: #94a3b8; 
            font-size: 1rem; 
            z-index: 10; 
            transition: all 0.2s;
        }
        .search-box .clear-search:hover { color: var(--danger); transform: translateY(-50%) scale(1.1) !important; }


        /* COMMAND CENTER STYLES */
        #command-center-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px);
            z-index: 9999; display: none; align-items: center; justify-content: center;
        }
        .command-center {
            width: 600px; background: white; border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            overflow: hidden; animation: ccPopup 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        @keyframes ccPopup { from { opacity: 0; transform: scale(0.95) translateY(20px); } to { opacity: 1; transform: scale(1) translateY(0); } }
        .cc-search-box { padding: 20px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 15px; }
        .cc-search-box input { flex: 1; border: none; outline: none; font-size: 1.2rem; font-weight: 500; color: var(--text-main); }
        .cc-results { max-height: 400px; overflow-y: auto; padding: 10px; }
        .cc-section-label { font-size: 0.7rem; text-transform: uppercase; color: #94a3b8; font-weight: 800; padding: 10px 15px; letter-spacing: 1px; }
        .cc-item { 
            padding: 12px 15px; border-radius: 12px; cursor: pointer;
            display: flex; align-items: center; gap: 12px; transition: all 0.2s;
            text-decoration: none; color: inherit;
        }
        .cc-item:hover, .cc-item.active { background: rgba(99, 102, 241, 0.08); transform: translateX(5px); }
        .cc-item i { width: 32px; height: 32px; border-radius: 8px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 0.9rem; }
        .cc-item .kbc { margin-left: auto; font-size: 0.7rem; background: #f1f5f9; padding: 2px 6px; border-radius: 4px; color: #64748b; font-weight: 700; border-bottom: 2px solid #e2e8f0; }
        .pulse-trigger { width: 35px; height: 35px; border-radius: 10px; background: var(--primary-gradient); color: white; display: flex; align-items: center; justify-content: center; cursor: pointer; position: relative; }
        .pulse-ring { border: 3px solid var(--primary); border-radius: 30px; height: 100%; width: 100%; position: absolute; animation: ccPulse 2s infinite; }
        @keyframes ccPulse { 0% { transform: scale(1); opacity: 0.8; } 100% { transform: scale(1.8); opacity: 0; } }

        /* GLOBAL POPUP BLUR (GLASSMORPHISM) */
        body:not(.swal2-toast-shown) .swal2-container.swal2-backdrop-show {
            backdrop-filter: blur(8px) !important;
            background: rgba(15, 23, 42, 0.5) !important;
        }

        /* HIGH-FIDELITY SCROLLBAR */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f8fafc; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; border: 2px solid #f8fafc; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary); }

        /* KINETIC ENTRANCE ANIMATIONS */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); filter: blur(5px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }
        .card, .glass-panel, .kpi-card { 
            animation: fadeInUp 0.5s cubic-bezier(0.2, 0.8, 0.2, 1) both; 
        }
        .kpi-card:nth-child(2) { animation-delay: 0.1s; }
        .kpi-card:nth-child(3) { animation-delay: 0.2s; }
        .kpi-card:nth-child(4) { animation-delay: 0.3s; }

        /* ORBITAL COMMAND HUB (FAB) */
        .fab-hub {
            position: fixed; bottom: 30px; right: 30px; z-index: 5000;
            display: flex; flex-direction: column-reverse; align-items: center; gap: 12px;
        }
        .fab-main {
            width: 60px; height: 60px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white; display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; cursor: pointer; box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .fab-main:hover { transform: scale(1.1) rotate(90deg); box-shadow: 0 15px 35px rgba(99, 102, 241, 0.6); }
        .fab-menu {
            display: none; flex-direction: column; gap: 10px;
            padding-bottom: 20px;
        }
        .fab-item {
            width: 48px; height: 48px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            display: flex; align-items: center; justify-content: center;
            color: var(--primary); font-size: 1.1rem; cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease; position: relative;
        }
        .fab-item:hover { transform: scale(1.2); border-color: var(--primary); background: white; }
        .fab-item::after {
            content: attr(data-label); position: absolute; right: 60px;
            background: rgba(15, 23, 42, 0.9); color: white; padding: 6px 12px;
            border-radius: 8px; font-size: 0.75rem; font-weight: 700;
            white-space: nowrap; visibility: hidden; opacity: 0;
            transition: 0.3s;
        }
        .fab-item:hover::after { visibility: visible; opacity: 1; transform: translateX(-5px); }

        .fab-hub.active .fab-menu { display: flex; animation: fabPop 0.4s both; }
        @keyframes fabPop {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Sidebar Accordion Styles */
        .nav-item-has-submenu { position: relative; }
        .nav-link.has-arrow { display: flex; align-items: center; justify-content: space-between; cursor: pointer; }
        .nav-link.has-arrow::after { content: '\f105'; font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 0.8rem; transition: transform 0.3s ease; }
        .nav-link.has-arrow.is-open::after { transform: rotate(90deg); }
        
        .submenu { 
            list-style: none; 
            padding-left: 32px; 
            max-height: 0; 
            overflow: hidden; 
            transition: max-height 0.3s ease-out; 
            margin-top: 2px;
        }
        .submenu.is-open { max-height: 500px; transition: max-height 0.5s ease-in; }
        .submenu-link { 
            display: block; 
            padding: 8px 12px; 
            font-size: 0.85rem; 
            color: var(--text-muted); 
            text-decoration: none; 
            border-radius: 8px; 
            transition: all 0.2s; 
            font-weight: 500;
            margin-bottom: 2px;
        }
        .submenu-link:hover { color: var(--primary); background: #f8fafc; padding-left: 18px; }
        .submenu-link.active { color: var(--primary); font-weight: 700; background: rgba(99, 102, 241, 0.05); }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- A. SIDEBAR NAVIGATION -->
        <aside class="sidebar">
            <a href="<?= base_url('dashboard') ?>" style="text-decoration: none; color: inherit;">
                <div class="logo-container" style="display: flex; align-items: center; gap: 12px; margin-bottom: 2.5rem;">
                    <img src="<?= base_url('images/logo.svg') ?>" alt="Logu CRM" style="width: 38px; height: 38px; border-radius: 8px; box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);">
                    <h2 class="logo-text" style="margin: 0; font-size: 1.45rem;">Logu CRM</h2>
                </div>
            </a>
            
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="<?= base_url('dashboard') ?>" class="nav-link <?= current_url() == base_url('dashboard') ? 'active' : '' ?>">
                        <i class="fas fa-shapes"></i> Dashboard
                    </a>
                </li>

                <!-- Customer Section -->
                <li class="nav-item nav-item-has-submenu">
                    <div class="nav-link has-arrow <?= (strpos(current_url(), 'leads') !== false || strpos(current_url(), 'followups') !== false) ? 'is-open' : '' ?>">
                        <span><i class="fas fa-user-group"></i> Customer</span>
                    </div>
                    <ul class="submenu <?= (strpos(current_url(), 'leads') !== false || strpos(current_url(), 'followups') !== false) ? 'is-open' : '' ?>">
                        <li><a href="<?= base_url('leads') ?>" class="submenu-link <?= strpos(current_url(), 'leads') !== false ? 'active' : '' ?>"><i class="fas fa-user-astronaut" style="width: 20px; font-size: 0.8rem;"></i> Leads</a></li>
                        <li><a href="<?= base_url('followups') ?>" class="submenu-link <?= strpos(current_url(), 'followups') !== false ? 'active' : '' ?>"><i class="fas fa-calendar-check" style="width: 20px; font-size: 0.8rem;"></i> Follow-Ups</a></li>
                    </ul>
                </li>

                <!-- Sales Section -->
                <li class="nav-item nav-item-has-submenu">
                    <div class="nav-link has-arrow <?= (strpos(current_url(), 'sales') !== false || strpos(current_url(), 'credits') !== false) ? 'is-open' : '' ?>">
                        <span><i class="fas fa-file-invoice-dollar"></i> Sales</span>
                    </div>
                    <ul class="submenu <?= (strpos(current_url(), 'sales') !== false || strpos(current_url(), 'credits') !== false) ? 'is-open' : '' ?>">
                        <li><a href="<?= base_url('sales') ?>" class="submenu-link <?= (strpos(current_url(), 'sales') !== false && strpos(current_url(), 'credits') === false) ? 'active' : '' ?>"><i class="fas fa-clock-rotate-left" style="width: 20px; font-size: 0.8rem;"></i> History</a></li>
                        <li><a href="<?= base_url('credits') ?>" class="submenu-link <?= strpos(current_url(), 'credits') !== false ? 'active' : '' ?>"><i class="fas fa-hand-holding-dollar" style="width: 20px; font-size: 0.8rem;"></i> Credit (Udhaar)</a></li>
                    </ul>
                </li>

                <!-- Inventory Section -->
                <li class="nav-item nav-item-has-submenu">
                    <div class="nav-link has-arrow <?= strpos(current_url(), 'inventory') !== false ? 'is-open' : '' ?>">
                        <span><i class="fas fa-cubes-stacked"></i> Inventory</span>
                    </div>
                    <ul class="submenu <?= strpos(current_url(), 'inventory') !== false ? 'is-open' : '' ?>">
                        <li><a href="<?= base_url('inventory') ?>?type=finished" class="submenu-link <?= (strpos(current_url(), 'inventory') !== false && service('request')->getGet('type') !== 'raw') ? 'active' : '' ?>"><i class="fas fa-box" style="width: 20px; font-size: 0.8rem;"></i> Finished Products</a></li>
                        <li><a href="<?= base_url('inventory') ?>?type=raw" class="submenu-link <?= (strpos(current_url(), 'inventory') !== false && service('request')->getGet('type') === 'raw') ? 'active' : '' ?>"><i class="fas fa-microchip" style="width: 20px; font-size: 0.8rem;"></i> Raw Materials</a></li>
                    </ul>
                </li>
                <?php if(session()->get('role') === 'admin'): ?>
                <hr style="margin: 1rem 0; border: none; border-top: 1px solid var(--border-color);">
                <li class="nav-item nav-item-has-submenu">
                    <div class="nav-link has-arrow <?= strpos(current_url(), 'reports') !== false ? 'is-open' : '' ?>">
                        <span><i class="fas fa-chart-line"></i> Reports</span>
                    </div>
                    <ul class="submenu <?= strpos(current_url(), 'reports') !== false ? 'is-open' : '' ?>">
                        <li><a href="<?= base_url('reports') ?>" class="submenu-link <?= (strpos(current_url(), 'reports') !== false && strpos(current_url(), 'reports/analytics') === false) ? 'active' : '' ?>"><i class="fas fa-file-invoice" style="width: 20px; font-size: 0.8rem;"></i> Business Reports</a></li>
                        <li><a href="<?= base_url('reports/analytics') ?>" class="submenu-link <?= strpos(current_url(), 'reports/analytics') !== false ? 'active' : '' ?>"><i class="fas fa-chart-pie" style="width: 20px; font-size: 0.8rem;"></i> Business Analytics</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('staff') ?>" class="nav-link <?= strpos(current_url(), 'staff') !== false ? 'active' : '' ?>">
                        <i class="fas fa-user-astronaut"></i> Users
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('settings') ?>" class="nav-link <?= strpos(current_url(), 'settings') !== false ? 'active' : '' ?>">
                        <i class="fas fa-gear"></i> Settings
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <div class="sidebar-footer">
                <a href="<?= base_url('logout') ?>" class="nav-link" style="color: var(--danger);">
                    <i class="fas fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </aside>

        <div class="main-wrapper">
            <!-- B. TOP HEADER -->
            <header class="top-header">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div class="menu-toggle" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </div>
                    <div class="header-title">
                        <h3 style="font-weight: 700; color: var(--text-main);"><?= $title ?? 'Dashboard' ?></h3>
                    </div>
                </div>

                <div class="header-actions">
                    <form action="<?= base_url('search') ?>" method="get" class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="q" id="search-input" placeholder="Search customer, invoice..." value="<?= $query ?? '' ?>">
                        <i class="fas fa-times-circle clear-search" id="clear-search"></i>
                    </form>
                    
                    <div class="notif-btn" style="position: relative; cursor: pointer;" id="notif-btn">
                        <i class="fas fa-bell" style="color: var(--text-muted); font-size: 1.2rem; transition: color 0.2s;"></i>
                        <span id="notif-badge" style="position: absolute; top: -5px; right: -5px; width: 8px; height: 8px; background: var(--danger); border-radius: 50%; display: none;"></span>
                    </div>
                    
                    <!-- Notification Dropdown -->
                    <div id="notif-dropdown" style="position: absolute; top: 60px; right: 120px; width: 320px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); z-index: 1000; display: none; border: 1px solid #e2e8f0;">
                        <div style="padding: 1rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                            <h4 style="margin: 0; font-weight: 700; font-size: 1rem;">Notifications</h4>
                            <button id="notif-close" style="background: none; border: none; cursor: pointer; color: var(--text-muted); font-size: 1.2rem;">×</button>
                        </div>
                        
                        <div id="notif-content" style="max-height: 400px; overflow-y: auto;">
                            <!-- Notification items will be loaded here -->
                        </div>
                    </div>

                    <div class="pulse-trigger" id="master-trigger" title="Command Center">
                        <div class="pulse-ring"></div>
                        <i class="fas fa-bolt"></i>
                    </div>

                    <a href="<?= base_url('profile') ?>" class="user-profile" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: inherit;">
                        <div style="text-align: right;">
                            <div style="font-size: 0.9rem; font-weight: 700;"><?= session()->get('name') ?></div>
                            <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: capitalize;"><?= session()->get('role') ?></div>
                        </div>
                        <?php 
                            $profilePic = session()->get('profile_pic');
                            $avatarUrl = $profilePic ? base_url('uploads/profiles/'.$profilePic) : 'https://ui-avatars.com/api/?name='.urlencode(session()->get('name')).'&background=6366f1&color=fff';
                        ?>
                        <img src="<?= $avatarUrl ?>" style="width: 40px; height: 40px; border-radius: 10px; object-fit: cover;">
                    </a>
                </div>
            </header>

            <!-- C. MAIN CONTENT AREA -->
            <main class="content-area">
                <?= $this->renderSection('content') ?>
            </main>

            <!-- 🛸 ORBITAL COMMAND HUB (FAB) -->
            <div class="fab-hub" id="fabHub">
                <div class="fab-main" onclick="toggleFab()"><i class="fas fa-plus"></i></div>
                <div class="fab-menu">
                    <a href="<?= base_url('sales/create') ?>" class="fab-item" data-label="New Sale / Billing"><i class="fas fa-file-invoice-dollar"></i></a>
                    <a href="<?= base_url('leads/create') ?>" class="fab-item" data-label="Register New Lead"><i class="fas fa-user-astronaut"></i></a>
                    <a href="<?= base_url('inventory') ?>" class="fab-item" data-label="Manage Inventory"><i class="fas fa-cubes-stacked"></i></a>
                    <a href="<?= base_url('credits') ?>" class="fab-item" data-label="View Credit Ledger"><i class="fas fa-hand-holding-dollar"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- SheetJS (Excel Export) -->
    <script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('.datatable').DataTable({
                "pageLength": 10,
                "language": {
                    "search": "",
                    "searchPlaceholder": "Search records...",
                    "paginate": {
                        "previous": "<i class='fas fa-chevron-left'></i>",
                        "next": "<i class='fas fa-chevron-right'></i>"
                    }
                },
                "dom": 'rt<"bottom"lip><"clear">', // Removed search filter (f) - using custom search instead
            });
        });

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        <?php if(session()->getFlashdata('success')): ?>
            Toast.fire({ icon: 'success', title: '<?= session()->getFlashdata('success') ?>' });
        <?php endif; ?>
        
        <?php if(session()->getFlashdata('error')): ?>
            Toast.fire({ icon: 'error', title: '<?= session()->getFlashdata('error') ?>' });
        <?php endif; ?>

        <?php if(session()->getFlashdata('msg')): ?>
            Toast.fire({ icon: 'info', title: '<?= session()->getFlashdata('msg') ?>' });
        <?php endif; ?>

        // Global Form Submission Interceptor
        $(document).on('submit', 'form:not(.search-box):not(#profile-form):not(.no-confirm)', function(e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: 'Confirm Action',
                text: "Do you want to save these changes?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Yes, proceed!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Global Delete / Critical Action Link Interceptor
        $(document).on('click', '.confirm-action', function(e) {
            e.preventDefault();
            const url = $(this).attr('href') || $(this).data('url');
            const msg = $(this).data('message') || "Are you sure you want to perform this action?";
            Swal.fire({
                title: 'Warning!',
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Yes, proceed'
            }).then((result) => {
                if (result.isConfirmed && url) {
                    window.location.href = url;
                }
            });
        });

        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // ============================
        // ACCORDION TABLE TOGGLE
        // ============================
        $(document).on('click', 'tr.acc-row', function() {
            const detailRow = $(this).next('tr.acc-detail-row');
            const detailBody = detailRow.find('.acc-detail-body');
            const isOpen = $(this).hasClass('is-open');

            // Close all others in the same table
            $(this).closest('table').find('tr.acc-row.is-open').not(this).each(function() {
                $(this).removeClass('is-open');
                $(this).next('tr.acc-detail-row').find('.acc-detail-body').removeClass('is-open');
            });

            if (isOpen) {
                $(this).removeClass('is-open');
                detailBody.removeClass('is-open');
            } else {
                $(this).addClass('is-open');
                detailBody.addClass('is-open');
            }
        });

        // Prevent action buttons inside accordion from triggering row toggle
        $(document).on('click', '.acc-detail-actions a, .acc-detail-actions button', function(e) {
            e.stopPropagation();
        });

        // ============================
        // DYNAMIC NOTIFICATIONS
        // ============================
        $(document).ready(function() {
            const notifBtn = document.getElementById('notif-btn');
            const notifDropdown = document.getElementById('notif-dropdown');
            const notifClose = document.getElementById('notif-close');
            const notifBadge = document.getElementById('notif-badge');
            const notifContent = document.getElementById('notif-content');

            // Track if dropdown is open
            let isDropdownOpen = false;

            // Fetch notifications via AJAX
            function loadNotifications() {
                $.ajax({
                    url: '<?= base_url("api/notifications") ?>',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        const notifications = response.notifications || [];
                        const totalCount = response.total_count || 0;

                        // Get dismissed notifications from localStorage
                        const dismissedNotifs = JSON.parse(localStorage.getItem('dismissedNotifications') || '[]');

                        // Filter out dismissed notifications
                        const visibleNotifications = notifications.filter(notif => !dismissedNotifs.includes(notif.id));

                        // Show/hide badge based on visible notifications
                        if (visibleNotifications.length > 0) {
                            notifBadge.style.display = 'block';
                        } else {
                            notifBadge.style.display = 'none';
                        }

                        // Only update dropdown content if it's open
                        if (isDropdownOpen) {
                            // Build notification HTML
                            let html = '';
                            if (visibleNotifications.length === 0) {
                                html = '<div style="padding: 2rem 1rem; text-align: center; color: var(--text-muted);">No notifications</div>';
                            } else {
                                visibleNotifications.forEach(notif => {
                                    let icon = 'fa-calendar-check';
                                    let color = '#3b82f6';
                                    
                                    if (notif.type === 'credit') {
                                        icon = 'fa-credit-card';
                                        color = '#ef4444';
                                    } else if (notif.type === 'stock') {
                                        icon = 'fa-exclamation-triangle';
                                        color = '#f59e0b';
                                    }
                                    
                                    html += `
                                        <div style="display: flex; padding: 1rem; border-bottom: 1px solid #f1f5f9; gap: 0.75rem; align-items: flex-start; hover: background 0.2s;" class="notif-item" data-notif-id="${notif.id}">
                                            <div style="width: 40px; height: 40px; border-radius: 50%; background: rgba(${color === '#3b82f6' ? '59,130,246' : color === '#ef4444' ? '239,68,68' : '245,158,11'}, 0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: ${color};">
                                                <i class="fas ${icon}" style="font-size: 1rem;"></i>
                                            </div>
                                            <div style="flex: 1; cursor: pointer;" onclick="window.location.href='${notif.url}'">
                                                <p style="margin: 0; font-weight: 600; font-size: 0.9rem; color: var(--text-main);">${notif.title}</p>
                                                <p style="margin: 3px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">${notif.description}</p>
                                                <p style="margin: 5px 0 0 0; font-size: 0.75rem; color: #94a3b8;">${notif.time_ago}</p>
                                            </div>
                                            <button class="notif-dismiss" style="background: none; border: none; color: #cbd5e1; cursor: pointer; font-size: 1.2rem; padding: 0; flex-shrink: 0; transition: color 0.2s;" onclick="dismissNotification('${notif.id}', event)">×</button>
                                        </div>
                                    `;
                                });
                            }

                            notifContent.innerHTML = html;
                        }
                    },
                    error: function() {
                        if (isDropdownOpen) {
                            notifContent.innerHTML = '<div style="padding: 2rem 1rem; text-align: center; color: var(--text-muted);">Error loading notifications</div>';
                        }
                    }
                });
            }

            // Function to dismiss notification
            window.dismissNotification = function(notifId, event) {
                event.stopPropagation();
                
                // Get dismissed notifications from localStorage
                let dismissedNotifs = JSON.parse(localStorage.getItem('dismissedNotifications') || '[]');
                
                // Add this notification to dismissed list
                if (!dismissedNotifs.includes(notifId)) {
                    dismissedNotifs.push(notifId);
                    localStorage.setItem('dismissedNotifications', JSON.stringify(dismissedNotifs));
                }
                
                // Hide the notification element
                const notifElement = document.querySelector(`[data-notif-id="${notifId}"]`);
                if (notifElement) {
                    notifElement.style.display = 'none';
                }
            };

            // Toggle dropdown
            notifBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                notifDropdown.style.display = notifDropdown.style.display === 'none' ? 'block' : 'none';
                if (notifDropdown.style.display === 'block') {
                    isDropdownOpen = true;
                    loadNotifications();
                } else {
                    isDropdownOpen = false;
                }
            });

            // Close dropdown
            notifClose.addEventListener('click', function(e) {
                e.stopPropagation();
                notifDropdown.style.display = 'none';
                isDropdownOpen = false;
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function() {
                notifDropdown.style.display = 'none';
                isDropdownOpen = false;
            });

            // Load notifications on page load
            loadNotifications();

            // Reload notifications every 10 seconds for real-time updates
            setInterval(loadNotifications, 10000);

            // ============================
            // SEARCH BOX CLEAR LOGIC
            // ============================
            const searchInput = document.getElementById('search-input');
            const clearBtn = document.getElementById('clear-search');

            function toggleClearBtn() {
                if (searchInput.value.length > 0) {
                    clearBtn.style.display = 'block';
                } else {
                    clearBtn.style.display = 'none';
                }
            }

            // Initial check
            toggleClearBtn();

            searchInput.addEventListener('input', toggleClearBtn);

            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                toggleClearBtn();
                searchInput.focus();
                
                // If we are on the search results page, we might want to redirect back to dashboard or previous page
                // But usually, clearing just clears the text for a new search.
            });
        });
    </script>
    
    <!-- COMMAND CENTER OVERLAY -->
    <div id="command-center-overlay">
        <div class="command-center">
            <div class="cc-search-box">
                <i class="fas fa-terminal" style="color: var(--primary);"></i>
                <input type="text" id="cc-input" placeholder="Type a command or search (e.g. 'sale', 'lead', 'stock')..." autocomplete="off">
            </div>
            <div class="cc-results" id="cc-results">
                <div class="cc-section-label">Quick Actions</div>
                <a href="<?= base_url('sales/create') ?>" class="cc-item">
                    <i class="fas fa-plus"></i>
                    <span>New Billing / Sale</span>
                    <span class="kbc">S</span>
                </a>
                <a href="<?= base_url('leads/create') ?>" class="cc-item">
                    <i class="fas fa-user-plus"></i>
                    <span>Add New Lead</span>
                    <span class="kbc">L</span>
                </a>
                <a href="<?= base_url('inventory') ?>" class="cc-item">
                    <i class="fas fa-boxes"></i>
                    <span>Update Inventory / Stock</span>
                    <span class="kbc">I</span>
                </a>
                <div class="cc-section-label">Navigation</div>
                <a href="<?= base_url('credits') ?>" class="cc-item">
                    <i class="fas fa-credit-card"></i>
                    <span>View Outstanding Payments</span>
                    <span class="kbc">U</span>
                </a>
                <a href="<?= base_url('reports') ?>" class="cc-item">
                    <i class="fas fa-chart-bar"></i>
                    <span>Business Reports</span>
                    <span class="kbc">R</span>
                </a>
                <a href="<?= base_url('reports/analytics') ?>" class="cc-item">
                    <i class="fas fa-chart-pie"></i>
                    <span>Business Analytics</span>
                </a>
            </div>
        </div>
    </div>

    <?= $this->renderSection('scripts') ?>

    <script>
        // ============================
        // OMNI-COMMAND CENTER LOGIC
        // ============================
        $(document).ready(function() {
            const ccOverlay = $('#command-center-overlay');
            const ccInput = $('#cc-input');
            const ccTrigger = $('#master-trigger');
            const ccItems = $('.cc-item');

            function toggleFab() {
                $('#fabHub').toggleClass('active');
            }

            // Mobile Sidebar Toggle Logic
            $(document).ready(function() {
                const $sidebar = $('.sidebar');
                const $overlay = $('#sidebarOverlay');
                const $toggle = $('#sidebarToggle');

                function openSidebar() {
                    $sidebar.addClass('active');
                    $overlay.addClass('active');
                }

                function closeSidebar() {
                    $sidebar.removeClass('active');
                    $overlay.removeClass('active');
                }

                $toggle.on('click', function(e) {
                    e.stopPropagation();
                    openSidebar();
                });

                $overlay.on('click', function() {
                    closeSidebar();
                });

                // Sidebar Accordion Logic
                $('.nav-link.has-arrow').on('click', function() {
                    const $submenu = $(this).next('.submenu');
                    $(this).toggleClass('is-open');
                    $submenu.toggleClass('is-open');
                });

                // Close sidebar on link click (mobile)
                $('.nav-link:not(.has-arrow), .submenu-link').on('click', function() {
                    if (window.innerWidth <= 1024) {
                        closeSidebar();
                    }
                });
            });

            function openCC() {
                ccOverlay.css('display', 'flex');
                ccInput.val('').focus();
            }

            function closeCC() {
                ccOverlay.hide();
            }

            // Trigger Click
            ccTrigger.on('click', openCC);

            // Keyboard Shortcuts
            $(document).on('keydown', function(e) {
                // Escape to close
                if (e.key === 'Escape') closeCC();
            });

            // Close on outside click
            ccOverlay.on('click', function(e) {
                if ($(e.target).attr('id') === 'command-center-overlay') closeCC();
            });

            // Live filtering for the Command Center
            ccInput.on('input', function() {
                const query = $(this).val().toLowerCase();
                ccItems.each(function() {
                    const text = $(this).find('span').text().toLowerCase();
                    if (text.includes(query)) $(this).show();
                    else $(this).hide();
                });
                
                // Hide section labels if no items visible
                $('.cc-section-label').each(function() {
                    const nextItems = $(this).nextUntil('.cc-section-label', '.cc-item:visible');
                    if (nextItems.length === 0) $(this).hide();
                    else $(this).show();
                });
            });

            // Handle item shortcuts when CC is open
            ccInput.on('keydown', function(e) {
                if (ccInput.val() === '') {
                    const key = e.key.toLowerCase();
                    if (key === 's') window.location.href = '<?= base_url('sales/create') ?>';
                    if (key === 'l') window.location.href = '<?= base_url('leads/create') ?>';
                    if (key === 'i') window.location.href = '<?= base_url('inventory') ?>';
                    if (key === 'u') window.location.href = '<?= base_url('credits') ?>';
                    if (key === 'r') window.location.href = '<?= base_url('reports') ?>';
                }
            });
        });
        // 🛸 FAB HUB LOGIC
        function toggleFab() { document.getElementById('fabHub').classList.toggle('active'); }
        $(document).click(function(e) { if (!$(e.target).closest('#fabHub').length) document.getElementById('fabHub').classList.remove('active'); });
    </script>
</body>
</html>
