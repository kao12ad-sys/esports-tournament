<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta name="description" content="National Esports Tournament Admin" />
    <title><?= esc($title ?? 'Adminz') ?> | National Esports</title>
    <script src="<?= base_url('assets/frontend/js/theme-switch.js') ?>"></script>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet" />
    <link href="<?= base_url('templates/source/fonts/simple-line-icons/simple-line-icons.min.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('templates/source/fonts/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('templates/source/fonts/font-awesome/v6/css/all.css') ?>" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="<?= base_url('templates/source/fonts/material-design-icons/material-icon.css') ?>" rel="stylesheet" />

    <!-- Template CSS -->
    <link href="<?= base_url('templates/source/assets/plugins/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('templates/source/assets/plugins/material/material.min.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('templates/source/assets/css/material_style.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('templates/source/assets/css/pages/inbox.min.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('templates/source/assets/css/theme/theme_style.css') ?>" rel="stylesheet" id="rt_style_components" />
    <link href="<?= base_url('templates/source/assets/css/plugins.min.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('templates/source/assets/css/theme/style.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('templates/source/assets/css/responsive.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('templates/source/assets/css/theme/theme-color.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('templates/source/assets/css/setting-panel.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('templates/source/css/dashboard1.css') ?>" rel="stylesheet" />
    <link rel="shortcut icon" href="<?= base_url('templates/source/assets/img/favicon.ico') ?>" />

    <style {csp-style-nonce}>
        /* ===== Hide unused setting panel ===== */
        .settingSidebar, .settingPanelToggle { display: none !important; }

        /* ===== Sidebar Active State ===== */
        .sidemenu > li.nav-item.active > a,
        .sidemenu > li.nav-item.active > a:hover {
            background: rgba(102, 115, 252, 0.12) !important;
            color: #6673fc !important;
            border-left: 3px solid #6673fc;
        }
        .sidemenu > li.nav-item.active > a svg,
        .sidemenu > li.nav-item.active > a i { color: #6673fc !important; }

        /* ===== Stat Cards ===== */
        .stat-card { border-radius: 10px; padding: 25px; color: #fff; position: relative; overflow: hidden; margin-bottom: 25px; transition: transform .25s; }
        .stat-card:hover { transform: translateY(-4px); }
        .stat-icon { position: absolute; right: 20px; top: 50%; transform: translateY(-50%); font-size: 40px; opacity: .25; }
        .stat-value { font-size: 28px; font-weight: 700; margin-bottom: 5px; color: #fff !important; }
        .stat-label { font-size: 14px; opacity: .88; color: rgba(255,255,255,.85) !important; }
        .bg-purple  { background: linear-gradient(135deg,#5b2d8e,#9b59b6) !important; }
        .bg-primary { background: linear-gradient(135deg,#1a6ec9,#4680ff) !important; }
        .bg-success { background: linear-gradient(135deg,#1a7a5e,#2ecc71) !important; }
        .bg-warning { background: linear-gradient(135deg,#c87f0a,#f39c12) !important; }
        .bg-danger  { background: linear-gradient(135deg,#a82232,#e74c3c) !important; }
        .bg-info    { background: linear-gradient(135deg,#1a7aa8,#3498db) !important; }

        /* ===== Status Pills ===== */
        .status-pill { display: inline-flex; align-items: center; border-radius: 999px; padding: 3px 10px; font-size: 12px; font-weight: 600; background: rgba(102,115,252,.1); color: #6673fc; border: 1px solid rgba(102,115,252,.3); }
        .status-pill.approved, .status-pill.open { background: rgba(46,204,113,.12); color: #27ae60; border-color: rgba(46,204,113,.3); }
        .status-pill.pending, .status-pill.draft { background: rgba(243,156,18,.14); color: #e67e22; border-color: rgba(243,156,18,.3); }
        .status-pill.rejected, .status-pill.closed { background: rgba(231,76,60,.12); color: #c0392b; border-color: rgba(231,76,60,.3); }

        /* ===== Theme Toggle ===== */
        #theme-switch { cursor: pointer; font-size: 16px; padding: 8px 12px; display: flex; align-items: center; }
    </style>
</head>
<body class="page-header-fixed sidemenu-closed-hidelogo page-content-white page-md header-white white-sidebar-color logo-white">

<div class="page-wrapper">

    <!-- ===== HEADER ===== -->
    <div class="page-header navbar navbar-fixed-top">
        <div class="page-header-inner">
            <div class="page-logo">
                <a href="<?= site_url('adminz') ?>">
                    <img class="logo-icon" src="<?= base_url('templates/source/assets/img/logo.png') ?>" alt="logo" height="35">
                    <span class="logo-default">ESPORTS</span>
                </a>
            </div>
            <ul class="nav navbar-nav navbar-left in">
                <li><a href="#" class="menu-toggler sidebar-toggler"><i data-feather="menu"></i></a></li>
            </ul>
            <form class="search-form-opened" action="<?= site_url('adminz/tournaments') ?>" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="ค้นหาข้อมูล..." name="q">
                    <span class="input-group-btn">
                        <button class="btn submit" type="submit"><i class="icon-magnifier"></i></button>
                    </span>
                </div>
            </form>
            <a class="menu-toggler responsive-toggler" data-bs-toggle="collapse" data-bs-target=".navbar-collapse"><span></span></a>
            <div class="top-menu">
                <ul class="nav navbar-nav pull-right">
                    <!-- Theme Toggle -->
                    <li>
                        <a href="#" id="theme-switch" title="Toggle Theme" aria-label="Toggle theme">
                            <i class="fas fa-moon" id="theme-icon"></i>
                        </a>
                    </li>
                    <li><a class="fullscreen-btn"><i data-feather="maximize"></i></a></li>
                    <!-- User Dropdown -->
                    <li class="dropdown dropdown-user">
                        <a class="dropdown-toggle" data-bs-toggle="dropdown">
                            <img alt="" class="img-circle" src="<?= base_url('templates/source/assets/img/dp.jpg') ?>" />
                            <span class="username username-hide-on-mobile"><?= esc(session('username') ?? 'Admin') ?></span>
                            <i class="fa fa-angle-down"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-default">
                            <li><a href="<?= site_url('/') ?>"><i class="icon-globe"></i> หน้าเว็บไซต์</a></li>
                            <li class="divider"></li>
                            <li><a href="<?= site_url('adminz/logout') ?>"><i class="icon-logout"></i> ออกจากระบบ</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- ===== END HEADER ===== -->

    <div class="page-container">

        <!-- ===== SIDEBAR ===== -->
        <div class="sidebar-container">
            <div class="sidemenu-container navbar-collapse collapse fixed-menu">
                <div class="left-sidemenu">
                    <ul class="sidemenu page-header-fixed slimscroll-style" data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200" style="padding-top:20px">
                        <li class="sidebar-toggler-wrapper hide"><div class="sidebar-toggler"><span></span></div></li>
                        <li class="sidebar-user-panel">
                            <div class="sidebar-user">
                                <div class="sidebar-user-picture"><img alt="image" src="<?= base_url('templates/source/assets/img/dp.jpg') ?>"></div>
                                <div class="sidebar-user-details">
                                    <div class="user-name"><?= esc(session('username') ?? 'Admin') ?></div>
                                    <div class="user-role">ผู้ดูแลระบบ</div>
                                </div>
                            </div>
                        </li>
                        <?php
                            $current_url = current_url();
                            $menuItems = [
                                ['url' => site_url('adminz'),                        'icon' => 'airplay',     'label' => 'Dashboard'],
                                ['url' => site_url('adminz/tournaments'),            'icon' => 'award',       'label' => 'จัดการการแข่งขัน'],
                                ['url' => site_url('adminz/tournaments/new'),        'icon' => 'plus-square', 'label' => 'เพิ่มการแข่งขัน'],
                                ['url' => site_url('adminz/teams'),                  'icon' => 'shield',      'label' => 'จัดการข้อมูลทีม'],
                                ['url' => site_url('adminz/registrations'),          'icon' => 'clipboard',   'label' => 'ผู้สมัครแข่งขัน'],
                                ['url' => site_url('adminz/schedules'),              'icon' => 'calendar',    'label' => 'ตารางแข่งขัน'],
                                ['url' => site_url('adminz/people?role=team_manager'), 'icon' => 'briefcase', 'label' => 'ผู้จัดการทีม'],
                                ['url' => site_url('adminz/people?role=athletes'),   'icon' => 'users',       'label' => 'นักกีฬา'],
                                ['url' => site_url('adminz/reports'),                'icon' => 'bar-chart-2', 'label' => 'รายงาน'],
                                ['url' => site_url('adminz/references'),             'icon' => 'settings',    'label' => 'ตั้งค่าตารางอ้างอิง'],
                            ];
                        ?>
                        <?php
                            $full_current_url = $current_url;
                            if (!empty($_SERVER['QUERY_STRING'])) {
                                $full_current_url .= '?' . $_SERVER['QUERY_STRING'];
                            }
                            
                            $bestMatchIndex = -1;
                            $maxMatchLength = 0;
                            foreach ($menuItems as $index => $item) {
                                // For the exact match of dashboard
                                if ($item['url'] === site_url('adminz') && $full_current_url !== site_url('adminz')) {
                                    continue;
                                }
                                
                                if (strpos($full_current_url, $item['url']) !== false) {
                                    if (strlen($item['url']) > $maxMatchLength) {
                                        $maxMatchLength = strlen($item['url']);
                                        $bestMatchIndex = $index;
                                    }
                                }
                            }
                        ?>
                        <?php foreach ($menuItems as $index => $item): ?>
                            <?php $active = ($index === $bestMatchIndex) ? 'active' : ''; ?>
                            <li class="nav-item <?= $active ?>">
                                <a href="<?= esc($item['url'], 'attr') ?>" class="nav-link">
                                    <i data-feather="<?= esc($item['icon'], 'attr') ?>"></i>
                                    <span class="title"><?= esc($item['label']) ?></span>
                                </a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>
        </div>
        <!-- ===== END SIDEBAR ===== -->

        <!-- ===== PAGE CONTENT ===== -->
        <div class="page-content-wrapper">
            <div class="page-content">
                <div class="page-bar">
                    <div class="page-title-breadcrumb">
                        <div class="pull-left"><div class="page-title"><?= esc($title ?? 'Dashboard') ?></div></div>
                        <ol class="breadcrumb page-breadcrumb pull-right">
                            <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="<?= site_url('adminz') ?>">Home</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                            <li class="active"><?= esc($title ?? 'Dashboard') ?></li>
                        </ol>
                    </div>
                </div>

                <?php if (session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif ?>

                <?php if (session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif ?>

                <?= $this->renderSection('content') ?>
            </div>
        </div>
        <!-- ===== END PAGE CONTENT ===== -->

    </div>

    <!-- ===== FOOTER ===== -->
    <div class="page-footer">
        <div class="page-footer-inner">2026 &copy; National Esports Tournament</div>
        <div class="scroll-to-top"><i class="icon-arrow-up"></i></div>
    </div>
    <!-- ===== END FOOTER ===== -->

</div>

<!-- Scripts -->
<script src="<?= base_url('templates/source/assets/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('templates/source/assets/plugins/popper/popper.js') ?>"></script>
<script src="<?= base_url('templates/source/assets/plugins/jquery-blockui/jquery.blockui.min.js') ?>"></script>
<script src="<?= base_url('templates/source/assets/plugins/jquery-slimscroll/jquery.slimscroll.js') ?>"></script>
<script src="<?= base_url('templates/source/assets/plugins/feather/feather.min.js') ?>"></script>
<script src="<?= base_url('templates/source/assets/plugins/bootstrap/js/bootstrap.min.js') ?>"></script>
<script src="<?= base_url('templates/source/assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js') ?>"></script>
<script src="<?= base_url('templates/source/assets/js/app.js') ?>"></script>
<script src="<?= base_url('templates/source/assets/js/layout.js') ?>"></script>
<script src="<?= base_url('templates/source/assets/plugins/material/material.min.js') ?>"></script>
<script src="<?= base_url('templates/source/assets/js/theme-color.js') ?>"></script>
<?php if (isset($scripts)): ?>
    <?= $scripts ?>
<?php endif ?>
<?= $this->renderSection('scripts') ?>
</body>
</html>
