<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dental Clinic') — Group 9</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 270px;
            --primary: #174082; /* Deep Primary Blue from image */
            --primary-dark: #102e5e;
            --primary-light: #e0ecff; /* Light baby blue tint (.blue-10) */
            --accent: #2252a0; /* .blue-80 */
            --accent-glow: rgba(34,82,160,0.15);
            --success: #2252a0; /* Rich blue success indicators (no green) */
            --warning: #f59e0b;
            --danger: #f43f5e;
            --info: #38bdf8;

            /* Awwwards Aurora SaaS Palette - Ultra Bright Light Mode */
            --body-bg: #f8fafc;
            --surface: rgba(255, 255, 255, 0.75);
            --surface-border: rgba(202, 222, 252, 0.4);
            --surface-hover: rgba(255, 255, 255, 0.85);
            --card-bg: rgba(255, 255, 255, 0.75);
            --card-border: rgba(202, 222, 252, 0.4);
            --card-shadow: 0 10px 30px -10px rgba(23, 64, 130, 0.05), 0 1px 3px rgba(0,0,0,0.01);

            /* Frosted Translucent Baby Blue (#90D5FF / rgba(144,213,255)) Sidebar */
            --sidebar-bg: rgba(144, 213, 255, 0.35); /* #90D5FF baby blue with transparency */
            --sidebar-hover: rgba(255, 255, 255, 0.45);
            --sidebar-active: rgba(255, 255, 255, 0.75);
            --sidebar-text: #174082; /* High contrast deep blue text */

            --text-primary: #174082;
            --text-secondary: #356686;
            --text-muted: #8fa3c0;
            --text-heading: #174082;

            --input-bg: rgba(255, 255, 255, 0.8);
            --input-border: #cbd5e1;
            --input-focus-border: var(--primary);
            --input-focus-shadow: 0 0 0 3px rgba(23, 64, 130, 0.15);

            --radius: 12px;
            --radius-sm: 8px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            /* Aurora Radial Gradient Background - Very Light Mode */
            background: 
                radial-gradient(at 0% 0%, rgba(224, 236, 255, 0.65) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(202, 222, 252, 0.5) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(248, 250, 252, 0.95) 0px, transparent 50%),
                #f8fafc;
            background-attachment: fixed;
            font-size: .9rem;
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--sidebar-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            position: fixed;
            top: 0; left: 0;
            z-index: 200;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.5);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: visible !important;
        }

        .sidebar-brand {
            padding: 1.5rem 1.3rem 1.2rem;
            display: flex;
            align-items: center;
            gap: .85rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.4);
            height: 75px;
        }
        .sidebar-brand .brand-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: #fff;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(79,70,229,0.25);
        }
        .sidebar-brand .brand-text { color: #1e293b; font-weight: 700; font-size: 0.95rem; line-height: 1.2; letter-spacing: -0.01em; }
        .sidebar-brand .brand-sub  { color: #64748b; font-size: .72rem; font-weight: 400; }

        .sidebar-section {
            font-size: .67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: #475569;
            padding: 1.2rem 1.3rem .35rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .6rem 1.1rem;
            margin: .12rem .65rem;
            border-radius: 8px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: .86rem;
            font-weight: 600;
            transition: all .2s ease;
            position: relative;
        }
        .sidebar-link i { font-size: 1.05rem; width: 1.1rem; text-align: center; flex-shrink: 0; opacity: .8; color: #475569; }
        .sidebar-link:hover {
            background: var(--sidebar-hover);
            color: #0f172a;
            transform: translateX(2px);
        }
        .sidebar-link:hover i { opacity: 1; color: var(--primary); }
        .sidebar-link.active {
            background: var(--sidebar-active);
            color: #0f172a;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.05);
        }
        .sidebar-link.active i { opacity: 1; color: var(--primary); }
        .sidebar-link .badge-pill {
            margin-left: auto;
            background: var(--primary);
            color: #fff;
            font-size: .65rem;
            padding: .18rem .5rem;
            border-radius: 99px;
            font-weight: 600;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 1.1rem 1.3rem;
            border-top: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.2);
        }
        .sidebar-footer .user-name  { color: var(--text-primary); font-weight: 600; font-size: .85rem; }
        .sidebar-footer .user-role  {
            color: var(--text-muted);
            font-size: .72rem;
            margin-bottom: .65rem;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
        }
        .sidebar-footer .user-role::before {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--success);
            display: inline-block;
        }
        .sidebar-footer .btn-logout {
            display: flex; align-items: center; gap: .4rem;
            padding: .5rem .85rem;
            border-radius: 7px;
            background: rgba(244,63,94,0.06);
            border: 1px solid rgba(244,63,94,0.12);
            color: var(--danger);
            font-size: .82rem;
            cursor: pointer;
            width: 100%;
            justify-content: center;
            text-decoration: none;
            transition: all .2s ease;
            font-weight: 500;
        }
        .sidebar-footer .btn-logout:hover {
            background: rgba(244,63,94,.12);
            color: var(--danger);
            border-color: rgba(244,63,94,0.25);
        }

        /* ── TOP BAR HEADER (Frosted Glass) ── */
        #top-bar {
            height: 60px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--surface-border);
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        body.sidebar-collapsed #top-bar {
            left: 0;
        }

        /* ── MAIN CONTENT ── */
        main {
            margin-left: var(--sidebar-w);
            padding: calc(60px + 1.5rem) 2.25rem 2.25rem;
            min-height: 100vh;
            position: relative;
            z-index: 1;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ── COLLAPSIBLE STATE ── */
        body.sidebar-collapsed #sidebar {
            transform: translateX(-100%);
        }
        body.sidebar-collapsed main {
            margin-left: 0;
        }

        /* ── CARDS (Glassmorphism + Aurora Shadow) ── */
        .card {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--card-border);
            box-shadow: var(--card-shadow);
            border-radius: var(--radius);
            transition: transform .2s ease, box-shadow .2s ease, background-color .2s;
        }
        .card:hover {
            background: var(--surface-hover);
            box-shadow: 0 20px 40px -15px rgba(79, 70, 229, 0.1), 0 1px 3px rgba(0,0,0,0.02);
            transform: translateY(-1px);
        }
        .card-header {
            background: rgba(255, 255, 255, 0.4);
            border-bottom: 1px solid var(--card-border);
            color: var(--text-heading);
            font-weight: 600;
            font-size: .9rem;
            padding: .85rem 1.25rem;
        }
        .card-header-styled {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 600;
            font-size: .9rem;
            color: var(--text-heading);
            background: rgba(255, 255, 255, 0.4);
        }
        .card-footer {
            background: rgba(255, 255, 255, 0.4);
            border-top: 1px solid var(--card-border);
        }

        /* ── STAT CARDS ── */
        .stat-card {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--card-border);
            box-shadow: var(--card-shadow);
            border-radius: var(--radius);
            padding: 1.25rem 1.4rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform .2s ease, background-color .2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            background: var(--surface-hover);
            box-shadow: 0 15px 30px -10px rgba(79, 70, 229, 0.08);
        }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .stat-icon.blue   { background: #eff6ff; color: var(--primary); }
        .stat-icon.green  { background: #e0f2fe; color: var(--success); }
        .stat-icon.orange { background: #fffbeb; color: var(--warning); }
        .stat-icon.red    { background: #fef2f2; color: var(--danger); }
        .stat-icon.purple { background: #faf5ff; color: #8b5cf6; }
        .stat-value { font-size: 1.7rem; font-weight: 700; color: var(--text-primary); line-height: 1; }
        .stat-label { font-size: .76rem; color: var(--text-muted); margin-top: .2rem; }

        /* Dashboard stat cards */
        .card.text-center.p-3 {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            box-shadow: var(--card-shadow);
        }

        /* ── TABLES ── */
        .table { font-size: .86rem; color: var(--text-primary); }
        .table thead th {
            background: rgba(255, 255, 255, 0.5);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: .76rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            border-bottom: 1px solid var(--card-border);
            padding: .8rem 1rem;
        }
        .table tbody td {
            padding: .75rem 1rem;
            vertical-align: middle;
            border-color: rgba(226, 232, 240, 0.5);
            color: var(--text-primary);
        }
        .table tbody tr { transition: background .15s ease; }
        .table tbody tr:hover { background: rgba(255, 255, 255, 0.4) !important; }
        .table-hover > tbody > tr:hover > * { --bs-table-bg-state: rgba(255, 255, 255, 0.4); }

        /* ── BADGES ── */
        .badge { font-weight: 600; font-size: .72rem; padding: .35em .7em; border-radius: 6px; }
        .badge-scheduled  { background: #eff6ff; color: #1e40af; }
        .badge-completed  { background: #e0f2fe; color: #0369a1; }
        .badge-cancelled  { background: #fef2f2; color: #991b1b; }
        .badge-pending    { background: #fffbeb; color: #854d0e; }
        .badge-sent       { background: #e0f2fe; color: #0369a1; }
        .badge-failed     { background: #fef2f2; color: #991b1b; }

        /* Override Bootstrap badge bg colors */
        .badge.bg-primary   { background: #eff6ff !important; color: #1e40af !important; }
        .badge.bg-secondary { background: rgba(255, 255, 255, 0.6) !important; color: #475569 !important; }
        .badge.bg-success   { background: #e0f2fe !important; color: #0369a1 !important; }
        .badge.bg-danger    { background: #fef2f2 !important; color: #991b1b !important; }
        .badge.bg-warning   { background: #fffbeb !important; color: #854d0e !important; }
        .badge.bg-info      { background: #ecfeff !important; color: #0891b2 !important; }

        /* ── BUTTONS ── */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #6366f1);
            border: none;
            border-radius: var(--radius-sm);
            font-weight: 600;
            padding: .55rem 1.1rem;
            box-shadow: 0 4px 12px rgba(79,70,229,0.2);
            transition: all .2s ease;
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79,70,229,0.3);
        }
        .btn-outline-primary {
            border-radius: var(--radius-sm);
            font-weight: 600;
            color: var(--primary);
            border-color: var(--primary);
            transition: all .2s ease;
        }
        .btn-outline-primary:hover {
            background: var(--primary-light);
            border-color: var(--primary-dark);
            color: var(--primary-dark);
        }
        .btn-outline-secondary {
            color: var(--text-secondary);
            border-color: var(--card-border);
            background: rgba(255, 255, 255, 0.5);
            font-weight: 500;
        }
        .btn-outline-secondary:hover {
            background: rgba(255, 255, 255, 0.85);
            border-color: #cbd5e1;
            color: var(--text-primary);
        }
        .btn-outline-success {
            color: var(--success);
            border-color: var(--success);
            background: rgba(255, 255, 255, 0.5);
        }
        .btn-outline-success:hover {
            background: var(--primary-light);
            color: var(--primary-dark);
        }
        .btn-outline-danger {
            color: var(--danger);
            border-color: var(--danger);
            background: rgba(255, 255, 255, 0.5);
        }
        .btn-outline-danger:hover {
            background: #fef2f2;
            color: #991b1b;
        }
        .btn-sm { padding: .32rem .7rem; font-size: .8rem; border-radius: 6px; }

        /* ── FORMS ── */
        .form-control, .form-select {
            border-radius: var(--radius-sm);
            border: 1px solid var(--input-border);
            font-size: .88rem;
            padding: .55rem .9rem;
            background: var(--input-bg);
            color: var(--text-primary);
            transition: all .2s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--input-focus-border);
            box-shadow: var(--input-focus-shadow);
            background: #ffffff;
            color: var(--text-primary);
        }
        .form-control::placeholder { color: var(--text-muted); }
        .form-label { font-weight: 500; font-size: .84rem; color: var(--text-secondary); margin-bottom: .35rem; }
        .form-text { color: var(--text-muted); font-size: .78rem; }
        .input-group-text {
            background: #f8fafc;
            border-color: var(--input-border);
            color: var(--text-secondary);
        }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: .75rem;
            border-bottom: 1px solid var(--card-border);
            padding-bottom: 0.75rem;
        }
        .page-header h1 {
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-heading);
            letter-spacing: -0.01em;
        }
        .page-header p  { margin: 0; color: var(--text-muted); font-size: .84rem; }

        /* ── ALERTS ── */
        .alert {
            border-radius: var(--radius);
            border: none;
            font-size: .87rem;
        }
        .alert-success {
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid rgba(79,70,229,0.1);
        }
        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid rgba(239,68,68,0.1);
        }
        .alert-info {
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid rgba(79,70,229,0.1);
        }

        /* ── TEXT COLORS ── */
        .text-muted { color: var(--text-muted) !important; }
        .text-primary { color: var(--primary) !important; }
        .text-success { color: var(--success) !important; }
        .text-danger  { color: var(--danger) !important; }
        .text-warning { color: var(--warning) !important; }
        a { color: var(--primary); text-decoration: none; }
        a:hover { color: var(--primary-dark); text-decoration: underline; }

        /* ── BORDER ── */
        .border-bottom { border-color: var(--card-border) !important; }
        hr { border-color: var(--card-border); opacity: 0.75; }

        /* ── PAGINATION ── */
        .pagination .page-link {
            background: rgba(255, 255, 255, 0.4);
            border-color: var(--card-border);
            color: var(--text-secondary);
        }
        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }
        .pagination .page-link:hover {
            background: rgba(255, 255, 255, 0.8);
            color: var(--primary);
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(79,70,229,0.15); border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(79,70,229,0.3); }

        /* ── RESPONSIVE GRID & SIDEBAR BEHAVIOR ── */
        @media (min-width: 769px) {
            body.sidebar-collapsed #sidebar {
                transform: translateX(-100%);
            }
            body.sidebar-collapsed #top-bar {
                left: 0;
            }
            body.sidebar-collapsed main {
                margin-left: 0;
            }
        }

        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #top-bar {
                left: 0;
            }
            main {
                margin-left: 0;
                padding: calc(60px + 1rem) 1rem 1rem;
            }

            /* Mobile Sidebar Open (Slide-in drawer) */
            body.sidebar-mobile-open #sidebar {
                transform: translateX(0);
                box-shadow: 10px 0 30px rgba(15,23,42,0.15);
            }

            /* Backdrop dimmer overlay for mobile */
            .sidebar-backdrop {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(15, 23, 42, 0.35);
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
                z-index: 150;
            }
            body.sidebar-mobile-open .sidebar-backdrop {
                display: block;
            }
        }

        /* ── KEYFRAME ANIMATIONS ── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        main > * { animation: fadeInUp .3s ease both; }
    </style>
</head>
<body>

@auth
<div id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-tooth"></i></div>
        <div>
            <div class="brand-text">Dental Clinic</div>
            <div class="brand-sub">Group 9 — UET Peshawar</div>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; flex-grow: 1; overflow-y: auto; overflow-x: hidden; height: calc(100vh - 75px);">
        <nav class="mt-1 pb-2">
            @php
                $u = auth()->user();
                $isPatient = $u->isPatient();
                $isDentist = $u->isDentist();
                $isAdmin   = $u->isAdminStaff();
            @endphp

            <div class="sidebar-section">Main</div>
            <a href="{{ route('dashboard') }}" class="sidebar-link @if(request()->routeIs('dashboard')) active @endif">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('appointments.index') }}" class="sidebar-link @if(request()->routeIs('appointments.*')) active @endif">
                <i class="bi bi-calendar-check"></i> {{ $isPatient ? 'My Appointments' : 'Appointments' }}
            </a>

            @if($isPatient)
                <div class="sidebar-section">My Account</div>
                <a href="{{ route('invoices.index') }}" class="sidebar-link @if(request()->routeIs('invoices.*')) active @endif">
                    <i class="bi bi-receipt"></i> My Invoices
                </a>
                <a href="{{ route('medical-records.index') }}" class="sidebar-link @if(request()->routeIs('medical-records.*')) active @endif">
                    <i class="bi bi-file-medical"></i> My Records
                </a>
                <a href="{{ route('treatment-plans.index') }}" class="sidebar-link @if(request()->routeIs('treatment-plans.*')) active @endif">
                    <i class="bi bi-clipboard-check"></i> My Treatment Plans
                </a>
                <a href="{{ route('treatment-procedures.index') }}" class="sidebar-link @if(request()->routeIs('treatment-procedures.*')) active @endif">
                    <i class="bi bi-gear"></i> My Procedures
                </a>
                <a href="{{ route('prescriptions.index') }}" class="sidebar-link @if(request()->routeIs('prescriptions.*')) active @endif">
                    <i class="bi bi-capsule"></i> My Prescriptions
                </a>
            @endif

            @if($isDentist)
                <div class="sidebar-section">My Practice</div>
                <a href="{{ route('slots.index') }}" class="sidebar-link @if(request()->routeIs('slots.*')) active @endif">
                    <i class="bi bi-clock"></i> My Availability
                </a>
                <a href="{{ route('patients.index') }}" class="sidebar-link @if(request()->routeIs('patients.*')) active @endif">
                    <i class="bi bi-people"></i> Patients
                </a>
                <a href="{{ route('medical-records.index') }}" class="sidebar-link @if(request()->routeIs('medical-records.*')) active @endif">
                    <i class="bi bi-file-medical"></i> Medical Records
                </a>
                <a href="{{ route('treatment-plans.index') }}" class="sidebar-link @if(request()->routeIs('treatment-plans.*')) active @endif">
                    <i class="bi bi-clipboard-check"></i> Treatment Plans
                </a>
                <a href="{{ route('treatment-procedures.index') }}" class="sidebar-link @if(request()->routeIs('treatment-procedures.*')) active @endif">
                    <i class="bi bi-gear"></i> Treatment Procedures
                </a>
                <a href="{{ route('prescriptions.index') }}" class="sidebar-link @if(request()->routeIs('prescriptions.*')) active @endif">
                    <i class="bi bi-capsule"></i> Prescriptions
                </a>
            @endif

            @if($isAdmin)
                <div class="sidebar-section">Clinic Operations</div>
                <a href="{{ route('patients.index') }}" class="sidebar-link @if(request()->routeIs('patients.*')) active @endif">
                    <i class="bi bi-people"></i> Patients
                </a>
                <a href="{{ route('invoices.index') }}" class="sidebar-link @if(request()->routeIs('invoices.*')) active @endif">
                    <i class="bi bi-receipt"></i> Invoices &amp; Billing
                </a>
                <a href="{{ route('medical-records.index') }}" class="sidebar-link @if(request()->routeIs('medical-records.*')) active @endif">
                    <i class="bi bi-file-medical"></i> Medical Records
                </a>
                <a href="{{ route('treatment-plans.index') }}" class="sidebar-link @if(request()->routeIs('treatment-plans.*')) active @endif">
                    <i class="bi bi-clipboard-check"></i> Treatment Plans
                </a>
                <a href="{{ route('treatment-procedures.index') }}" class="sidebar-link @if(request()->routeIs('treatment-procedures.*')) active @endif">
                    <i class="bi bi-gear"></i> Treatment Procedures
                </a>
                <a href="{{ route('prescriptions.index') }}" class="sidebar-link @if(request()->routeIs('prescriptions.*')) active @endif">
                    <i class="bi bi-capsule"></i> Prescriptions
                </a>
                <a href="{{ route('reminders.index') }}" class="sidebar-link @if(request()->routeIs('reminders.*')) active @endif">
                    <i class="bi bi-bell"></i> Reminders
                </a>
                <a href="{{ route('reports.index') }}" class="sidebar-link @if(request()->routeIs('reports.*')) active @endif">
                    <i class="bi bi-bar-chart-line"></i> Reports
                </a>

                <div class="sidebar-section">Staff &amp; Scheduling</div>
                <a href="{{ route('dentists.index') }}" class="sidebar-link @if(request()->routeIs('dentists.*')) active @endif">
                    <i class="bi bi-person-badge"></i> Dentists
                </a>
                <a href="{{ route('admin-staff.index') }}" class="sidebar-link @if(request()->routeIs('admin-staff.*')) active @endif">
                    <i class="bi bi-person-gear"></i> Admin Staff
                </a>
                <a href="{{ route('slots.index') }}" class="sidebar-link @if(request()->routeIs('slots.*')) active @endif">
                    <i class="bi bi-clock"></i> Availability Slots
                </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="user-name"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->Username }}</div>
            <div class="user-role">{{ $isPatient ? 'Patient' : ($isDentist ? 'Dentist' : ($isAdmin ? 'Administrative Staff' : 'Staff')) }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Sign Out
                </button>
            </form>
        </div>
    </div>
</div>
@endauth

@auth
<div id="top-bar">
    <button class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-2" id="sidebarToggle" title="Toggle Sidebar">
        <i class="bi bi-list fs-5"></i>
        <span style="font-weight: 600; font-size: 0.85rem;">Menu</span>
    </button>
    <div class="ms-3 d-flex align-items-center">
        <span class="text-muted small mx-1">/</span>
        <span style="font-weight: 700; font-size: 0.92rem; color: var(--text-primary); letter-spacing: -0.01em;">@yield('title', 'Dashboard')</span>
    </div>
</div>
@endauth

<main @guest style="margin-left:0;padding-top:1.5rem;background:transparent;min-height:100vh" @endguest>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('sidebarToggle');
        const body = document.body;

        // Dynamic creation of mobile backdrop overlay
        if (!document.querySelector('.sidebar-backdrop')) {
            const backdrop = document.createElement('div');
            backdrop.className = 'sidebar-backdrop';
            document.body.appendChild(backdrop);
            
            // Closing mobile drawer on backdrop tap
            backdrop.addEventListener('click', function() {
                body.classList.remove('sidebar-mobile-open');
            });
        }

        if (toggleBtn) {
            // Restore desktop collapsed preference
            if (window.innerWidth > 768) {
                if (sessionStorage.getItem('sidebar-collapsed') === 'true') {
                    body.classList.add('sidebar-collapsed');
                }
            }

            toggleBtn.addEventListener('click', function() {
                if (window.innerWidth > 768) {
                    body.classList.toggle('sidebar-collapsed');
                    const isCollapsed = body.classList.contains('sidebar-collapsed');
                    sessionStorage.setItem('sidebar-collapsed', isCollapsed);
                } else {
                    body.classList.toggle('sidebar-mobile-open');
                }
            });
        }

        // Auto-close mobile drawer when selecting a navigation link
        const sidebarLinks = document.querySelectorAll('.sidebar-link');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                body.classList.remove('sidebar-mobile-open');
            });
        });
    });
</script>
@stack('scripts')
</body>
</html>
