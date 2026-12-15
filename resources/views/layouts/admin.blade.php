<!DOCTYPE html>
<html lang="vi" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FoodHub Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --card-bg: #ffffff;
            --page-bg: #F4F2EE;
            --border: rgba(148,163,184,.18);
            --text-strong: #16151B;
            --ux-surface: #FFFFFF;
            --ux-surface-2: #F5F3EF;
            --ux-ink: #16151B;
            --ux-ink-2: #57535F;
            --ux-ink-3: #8E8A97;
            --ux-line: rgba(22,21,27,.09);
            --ux-line-2: rgba(22,21,27,.17);
            --ux-accent: #f97316;
            --ux-accent-ink: #FFFFFF;
            --ux-shadow: rgba(40,30,80,.10);
            --ux-shadow-strong: rgba(40,30,80,.24);
            --ux-ease: cubic-bezier(.2,.8,.2,1);
            --ux-spring: cubic-bezier(.34,1.45,.64,1);
        }
        body {
            min-height: 100vh;
            background: var(--page-bg);
            color: var(--text-strong);
            font-family: Inter, system-ui, -apple-system, sans-serif;
            margin: 0;
        }
        .admin-shell {
            display: flex;
            min-height: 100vh;
            align-items: stretch;
        }
        /* Lucian UX/UI Prompt #417 Collapsible Rail Sidebar */
        .u417-wrap {
            --ux-surface: #FFFFFF;
            --ux-surface-2: #F5F3EF;
            --ux-ink: #16151B;
            --ux-ink-2: #57535F;
            --ux-ink-3: #8E8A97;
            --ux-line: rgba(22,21,27,.09);
            --ux-line-2: rgba(22,21,27,.17);
            --ux-accent: #f97316;
            --ux-accent-ink: #FFFFFF;
            --ux-shadow: rgba(40,30,80,.10);
            --ux-shadow-strong: rgba(40,30,80,.24);
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 14px 0 14px 14px;
            flex-shrink: 0;
            z-index: 100;
        }
        .u417-sb {
            position: relative;
            width: 244px;
            height: 100%;
            display: flex;
            flex-direction: column;
            padding: 14px 10px;
            border-radius: 22px;
            background: var(--ux-surface);
            box-shadow: 0 0 0 1px var(--ux-line), 0 1px 2px var(--ux-shadow), 0 20px 40px -24px var(--ux-shadow-strong);
            transition: width .55s cubic-bezier(.3,1.3,.45,1);
        }
        .u417-wrap.is-rail .u417-sb {
            width: 68px;
        }
        .u417-hd {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 40px;
            padding-left: 8px;
            margin-bottom: 12px;
            flex-shrink: 0;
        }
        .u417-mk {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            flex: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #f97316, #ef4444);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.22), 0 4px 10px rgba(249,115,22,.25);
        }
        .u417-mk svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: #fff;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .u417-lb {
            white-space: nowrap;
            overflow: hidden;
            transition: opacity .28s var(--ux-ease) .1s, transform .4s var(--ux-ease) .08s;
        }
        .u417-wrap.is-rail .u417-lb {
            opacity: 0;
            transform: translateX(-8px);
            pointer-events: none;
            transition: opacity .14s, transform .22s;
        }
        .u417-hd b {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -.03em;
            color: var(--ux-ink);
        }
        .u417-hd b span {
            color: var(--ux-accent);
        }
        .u417-nav {
            position: relative;
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .u417-pl {
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 42px;
            border-radius: 12px;
            background: var(--ux-surface-2);
            box-shadow: inset 0 0 0 1px var(--ux-line);
            transform: translateY(var(--py, 0px));
            transition: transform .5s cubic-bezier(.3,1.45,.5,1);
            pointer-events: none;
        }
        .u417-it {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            height: 42px;
            padding: 0 10px 0 14px;
            border-radius: 12px;
            color: var(--ux-ink-3);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            transition: color .2s;
            cursor: pointer;
        }
        .u417-it:hover {
            color: var(--ux-ink);
        }
        .u417-it[aria-current="page"] {
            color: var(--ux-ink);
        }
        .u417-it svg {
            width: 19px;
            height: 19px;
            flex: none;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .4s var(--ux-spring), color .2s;
        }
        .u417-it[aria-current="page"] svg {
            color: var(--ux-accent);
        }
        .u417-it:active svg {
            transform: scale(.86);
        }
        .u417-it .u417-lb {
            flex: 1;
        }
        .u417-bd {
            position: absolute;
            right: 10px;
            top: 12px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 99px;
            background: var(--ux-accent);
            color: var(--ux-accent-ink);
            font-size: 10px;
            font-weight: 800;
            line-height: 18px;
            text-align: center;
            box-shadow: 0 0 0 2px var(--ux-surface);
        }
        .u417-wrap.is-rail .u417-bd {
            right: auto;
            left: 28px;
            top: 6px;
            min-width: 15px;
            height: 15px;
            padding: 0 4px;
            font-size: 9px;
            line-height: 15px;
        }
        .u417-it:focus-visible,
        .u417-tg:focus-visible {
            outline: 2px solid var(--ux-accent);
            outline-offset: 2px;
        }
        .u417-tg {
            position: absolute;
            right: -12px;
            top: 22px;
            z-index: 2;
            display: grid;
            place-items: center;
            width: 24px;
            height: 24px;
            border: 0;
            border-radius: 50%;
            background: var(--ux-surface);
            box-shadow: 0 0 0 1px var(--ux-line-2), 0 2px 6px -2px var(--ux-shadow-strong);
            color: var(--ux-ink-2);
            cursor: pointer;
            transition: transform .45s cubic-bezier(.3,1.6,.5,1), color .2s;
        }
        .u417-tg:hover {
            color: var(--ux-ink);
            transform: scale(1.12);
        }
        .u417-tg svg {
            width: 12px;
            height: 12px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .5s cubic-bezier(.3,1.6,.5,1);
        }
        .u417-wrap.is-rail .u417-tg svg {
            transform: rotate(180deg);
        }
        .u417-ft {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid var(--ux-line);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .u417-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 5px;
            overflow: hidden;
        }
        .u417-av {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 0.9rem;
            flex: none;
        }
        .u417-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            height: 38px;
            padding: 0 12px;
            border-radius: 11px;
            background: rgba(239,68,68,.08);
            border: 1px solid rgba(239,68,68,.2);
            color: #dc2626;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .18s ease, color .18s ease;
        }
        .u417-logout:hover {
            background: rgba(239,68,68,.15);
        }
        .u417-wrap.is-rail .u417-logout {
            padding: 0;
        }
        .u417-wrap.is-rail .u417-logout .u417-lb {
            display: none;
        }
        .admin-content {
            flex: 1;
            min-width: 0;
            padding: 24px 28px;
            overflow-x: hidden;
        }
        @media (prefers-reduced-motion: reduce) {
            .u417-sb, .u417-pl, .u417-lb, .u417-tg svg, *, *::before, *::after {
                transition-duration: 0.001ms !important;
                animation-duration: 0.001ms !important;
            }
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }
        .admin-breadcrumb {
            font-size: 0.95rem;
            color: #6b7280;
            margin-top: 6px;
        }
        .admin-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .admin-card {
            background: var(--card-bg);
            border-radius: 28px;
            border: 1px solid var(--border);
            box-shadow: 0 24px 60px rgba(15,23,42,.08);
            padding: 24px;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }
        .status-chip {
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
        }
        .status-active { background: #d1fae5; color: #047857; }
        .status-inactive { background: #fce7f3; color: #be123c; }
        .text-small { font-size: 0.95rem; color: #6b7280; }
        .table-admin {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
        }
        .table-admin th {
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 700;
        }
        .table-admin td,
        .table-admin th { vertical-align: middle; }
        .btn-primary-soft {
            background: rgba(220,38,38,.1);
            border: 1px solid rgba(220,38,38,.2);
            color: #dc2626;
        }
        .stat-card {
            background: #fff;
            border-radius: 28px;
            box-shadow: 0 26px 70px rgba(15,23,42,.08);
            border: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            flex-direction: column;
            min-height: 180px;
        }
        .stat-card.simple::after { display: none; }
        .stat-card-body {
            position: relative;
            z-index: 1;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }
        .stat-card h6 {
            margin-bottom: 12px;
            font-size: 0.95rem;
            font-weight: 700;
            color: #111827;
        }
        .stat-card strong {
            display: block;
            font-size: 2.6rem;
            color: #111827;
            margin-bottom: 10px;
        }
        .stat-card p {
            margin-bottom: 0;
            color: #6b7280;
            line-height: 1.6;
        }
        .stat-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 14px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
            white-space: nowrap;
        }
        .stat-label.green { background: #dcfce7; color: #166534; }
        .stat-label.blue { background: #dbeafe; color: #1d4ed8; }
        .stat-label.red { background: #fee2e2; color: #991b1b; }
        .stat-label.orange { background: #fff7ed; color: #c2410c; }
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.7fr 1fr;
            gap: 22px;
        }
        .chart-card,
        .pending-card,
        .orders-card {
            background: #fff;
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(15,23,42,.08);
            border: 1px solid var(--border);
        }
        .card-header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 22px;
        }
        .card-header-row h5 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
        }
        .card-header-row p {
            margin: 6px 0 0;
            color: #6b7280;
        }
        .card-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-outline-secondary {
            border-color: #e5e7eb;
            color: #374151;
            background: #fff;
            transition: background .2s ease, color .2s ease;
        }
        .btn-outline-secondary:hover {
            background: #f8fafc;
        }
        .btn-danger {
            background: #ef4444;
            border-color: #ef4444;
            color: #fff;
        }
        .small-button {
            border-radius: 999px;
            padding: 0.75rem 1rem;
            font-size: 0.88rem;
            font-weight: 700;
            border: 1px solid #e5e7eb;
            background: #fff;
            color: #1f2937;
            transition: all .2s ease;
        }
        .small-button:hover {
            background: #f8fafc;
            color: #111827;
        }
        .pending-shop {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px;
            border: 1px solid #e5e7eb;
            border-radius: 22px;
            margin-bottom: 14px;
            background: #f8fafc;
        }
        .pending-shop:last-child { margin-bottom: 0; }
        .pending-shop-img {
            width: 62px;
            height: 62px;
            border-radius: 18px;
            object-fit: cover;
            background: #e2e8f0;
        }
        .pending-shop-info strong {
            display: block;
            margin-bottom: 4px;
            font-size: 0.98rem;
        }
        .pending-shop-info small {
            color: #6b7280;
        }
        .pending-shop-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .table-admin thead th {
            border-bottom: 0;
            color: #6b7280;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
        .table-admin tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }
        .table-admin tbody tr:hover {
            background: #f8fafc;
        }
        .table-admin td {
            padding: 18px 14px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
        }
        .status-badge.complete { background: #dcfce7; color: #166534; }
        .status-badge.warning { background: #fef3c7; color: #92400e; }
        .status-badge.info { background: #dbeafe; color: #1d4ed8; }
        .status-badge.danger { background: #fee2e2; color: #991b1b; }
        .mini-chart {
            position: relative;
            min-height: 240px;
            background: #f8fafc;
            border-radius: 24px;
            padding: 28px 24px 22px;
            margin-top: 10px;
        }
        .trend-line {
            position: relative;
            width: 100%;
            height: 180px;
        }
        .trend-dot {
            position: absolute;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ef4444;
            border: 3px solid #fff;
            box-shadow: 0 14px 28px rgba(239,68,68,.18);
        }
        .trend-bar {
            position: absolute;
            height: 4px;
            background: linear-gradient(90deg, rgba(239,68,68,0.95), rgba(251,191,36,0.95));
            transform-origin: left center;
            border-radius: 999px;
        }
        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 18px;
            margin-top: 16px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 0.95rem;
        }
        .pagination-wrapper {
            display: flex;
            align-items: center;
        }
        .pagination {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .pagination .page-item {
            margin-left: 8px;
        }
        .pagination .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid #e5e7eb;
            color: #374151;
            text-decoration: none;
            background: #fff;
            transition: background .2s ease, border-color .2s ease;
        }
        .pagination .page-item.active .page-link {
            background: #ef4444;
            border-color: #ef4444;
            color: #fff;
        }
        .pagination .page-item.disabled .page-link {
            color: #9ca3af;
            border-color: #f3f4f6;
            cursor: not-allowed;
            background: #f8fafc;
        }
        @media (max-width: 1400px) {
            .card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 1199.98px) {
            .u417-wrap {
                width: 82px;
                padding: 12px 0 12px 12px;
            }
            .u417-wrap:not(.is-rail) .u417-sb {
                position: fixed;
                left: 12px;
                top: 12px;
                bottom: 12px;
                height: auto;
                z-index: 1050;
                box-shadow: 0 0 0 1px var(--ux-line), 0 24px 48px -12px rgba(15, 23, 42, 0.28);
            }
            .admin-content {
                padding: 18px 20px;
                overflow-x: hidden;
            }
            .admin-card, .table-responsive { overflow-x: auto; }
            .card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 575.98px) {
            .admin-content { padding: 12px; }
            .card-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="admin-shell">
        <div class="u417-wrap" id="adminSidebarWrap">
            <aside class="u417-sb" id="adminSidebar" aria-label="Điều hướng quản trị">
                <div class="u417-hd">
                    <span class="u417-mk" aria-hidden="true">
                        <svg viewBox="0 0 17 17">
                            <path d="M3.7 10.8a4.8 4.8 0 0 1 9.6 0"/>
                            <path d="M2.2 13.8h12.6"/>
                        </svg>
                    </span>
                    <b class="u417-lb">FoodHub<span>Admin</span></b>
                </div>

                <ul class="u417-nav" id="adminSidebarNav">
                    <li class="u417-pl" id="adminNavPill" aria-hidden="true"></li>
                    <li>
                        <a class="u417-it" href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif title="Dashboard">
                            <svg viewBox="0 0 18 18" aria-hidden="true"><path d="M3 8.2 9 3.2l6 5V15h-3.8v-3.8H6.8V15H3z"/></svg>
                            <span class="u417-lb">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a class="u417-it" href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif title="Quản lý Người dùng">
                            <svg viewBox="0 0 18 18" aria-hidden="true"><circle cx="7" cy="6.2" r="2.4"/><path d="M2.8 14.5c.4-2.3 2-3.7 4.2-3.7s3.8 1.4 4.2 3.7"/><circle cx="12.6" cy="6.8" r="1.8"/><path d="M12.4 11c1.6.2 2.7 1.3 3 3.2"/></svg>
                            <span class="u417-lb">Quản lý Người dùng</span>
                        </a>
                    </li>
                    <li>
                        <a class="u417-it" href="{{ route('admin.categories.index') }}" @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif title="Quản lý Danh mục">
                            <svg viewBox="0 0 18 18" aria-hidden="true"><rect x="2.8" y="3" width="5.2" height="5.2" rx="1.4"/><rect x="10" y="3" width="5.2" height="5.2" rx="1.4"/><rect x="2.8" y="10" width="5.2" height="5.2" rx="1.4"/><rect x="10" y="10" width="5.2" height="5.2" rx="1.4"/></svg>
                            <span class="u417-lb">Quản lý Danh mục</span>
                        </a>
                    </li>
                    <li>
                        <a class="u417-it" href="{{ route('admin.shops.index') }}" @if(request()->routeIs('admin.shops.*')) aria-current="page" @endif title="Quản lý Shop">
                            <svg viewBox="0 0 18 18" aria-hidden="true"><path d="M3 7.2 4.3 3.5h9.4L15 7.2a1.9 1.9 0 0 1-3.6.7 1.9 1.9 0 0 1-2.4.7 1.9 1.9 0 0 1-2.4-.7A1.9 1.9 0 0 1 3 7.2Z"/><path d="M4.2 8.8V15h9.6V8.8"/></svg>
                            <span class="u417-lb">Quản lý Shop</span>
                            @if(isset($pendingShopCount) && $pendingShopCount > 0)
                                <span class="u417-bd" aria-hidden="true">{{ $pendingShopCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a class="u417-it" href="{{ route('admin.orders.index') }}" @if(request()->routeIs('admin.orders.*')) aria-current="page" @endif title="Quản lý Đơn hàng">
                            <svg viewBox="0 0 18 18" aria-hidden="true"><path d="M4.2 2.8h9.6v12.4l-1.6-1.1-1.6 1.1-1.6-1.1-1.6 1.1-1.6-1.1-1.6 1.1z"/><path d="M6.6 6.5h4.8M6.6 9.5h4.8"/></svg>
                            <span class="u417-lb">Quản lý Đơn hàng</span>
                        </a>
                    </li>
                    <li>
                        <a class="u417-it"
                           href="{{ route('admin.orders.export') }}"
                           data-export-confirm
                           data-export-scope="toàn bộ đơn hàng trên hệ thống"
                           title="Xuất báo cáo Excel">
                            <svg viewBox="0 0 18 18" aria-hidden="true"><path d="M9 3v8.2M5.8 8.3 9 11.5l3.2-3.2"/><path d="M3.2 12.6v1.6a1 1 0 0 0 1 1h9.6a1 1 0 0 0 1-1v-1.6"/></svg>
                            <span class="u417-lb">Xuất báo cáo Excel</span>
                        </a>
                    </li>
                </ul>

                <button class="u417-tg" id="adminSidebarToggle" type="button" aria-expanded="true" aria-controls="adminSidebar" aria-label="Thu gọn thanh điều hướng">
                    <svg viewBox="0 0 12 12" aria-hidden="true"><path d="M7.5 2.5 4 6l3.5 3.5"/></svg>
                </button>

                <div class="u417-ft">
                    <div class="u417-user">
                        <div class="u417-av">{{ strtoupper(substr(Auth::user()->email, 0, 1)) }}</div>
                        <div class="u417-lb" style="min-width:0;">
                            <div style="font-weight:700;font-size:13px;color:var(--ux-ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ Auth::user()->name ?? 'Admin' }}</div>
                            <div style="font-size:11.5px;color:var(--ux-ink-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="u417-logout" title="Đăng xuất">
                            <svg viewBox="0 0 18 18" style="width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none;" aria-hidden="true">
                                <path d="M7 15H4.2a1.2 1.2 0 0 1-1.2-1.2V4.2A1.2 1.2 0 0 1 4.2 3H7"/><path d="M11.5 12.5 15 9l-3.5-3.5M15 9H7"/>
                            </svg>
                            <span class="u417-lb">Đăng xuất</span>
                        </button>
                    </form>
                </div>
            </aside>
        </div>

        <main class="admin-content">
            <header class="admin-header">
                <div>
                    <h2>@yield('page-title', 'Bảng điều khiển')</h2>
                    <div class="admin-breadcrumb">@yield('page-subtitle', 'Trang quản trị hệ thống')</div>
                </div>
                <div class="admin-actions">
                    <div class="input-group" style="max-width:320px; min-width:220px;">
                        <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius:999px 0 0 999px; padding-left: 14px;">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="search" id="adminGlobalSearch" class="form-control border-start-0" style="border-radius:0 999px 999px 0;" placeholder="Tìm kiếm shop, đơn hàng, người dùng...">
                    </div>
                </div>
            </header>

            @include('layouts.partials.toast')

            @yield('content')
        </main>
    </div>

    {{-- Modal xác nhận xuất file Excel (CSV) --}}
    <div class="modal fade" id="exportConfirmModal" tabindex="-1" aria-labelledby="exportConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 22px; overflow: hidden;">
                <div class="modal-body p-4 text-center">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                         style="width: 60px; height: 60px; border-radius: 18px; background: #ecfdf5; color: #059669; font-size: 1.6rem;">
                        <i class="fas fa-file-excel"></i>
                    </div>
                    <h5 class="fw-bold mb-2" id="exportConfirmModalLabel">Bạn có muốn xuất ra file Excel không?</h5>
                    <p class="text-muted mb-4" id="exportConfirmScopeText" style="font-size: 0.94rem; line-height: 1.55;">
                        Hệ thống sẽ tải xuống báo cáo danh sách đơn hàng dưới dạng file CSV tương thích Excel.
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-4 py-2 fw-semibold" data-bs-dismiss="modal" style="border-radius: 12px; border: 1px solid #e5e7eb;">
                            Hủy bỏ
                        </button>
                        <a href="#" id="exportConfirmProceedBtn" class="btn btn-success px-4 py-2 fw-semibold" style="border-radius: 12px;">
                            <i class="fas fa-download me-1"></i> Có, xuất Excel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('exportConfirmModal');
            const proceedBtn = document.getElementById('exportConfirmProceedBtn');
            const scopeTextEl = document.getElementById('exportConfirmScopeText');
            const exportModal = modalEl ? new bootstrap.Modal(modalEl) : null;

            document.addEventListener('click', function (e) {
                const trigger = e.target.closest('[data-export-confirm]');
                if (!trigger || !exportModal) return;

                e.preventDefault();
                const exportUrl = trigger.getAttribute('data-export-url') || trigger.getAttribute('href');
                if (!exportUrl || exportUrl === '#') return;

                const scope = trigger.getAttribute('data-export-scope');
                scopeTextEl.textContent = scope
                    ? `Hệ thống sẽ tải xuống file Excel (CSV) cho ${scope}.`
                    : 'Hệ thống sẽ tải xuống báo cáo danh sách đơn hàng dưới dạng file CSV tương thích Excel.';

                proceedBtn.setAttribute('href', exportUrl);
                exportModal.show();
            });

            if (proceedBtn && exportModal) {
                proceedBtn.addEventListener('click', function () {
                    setTimeout(function () {
                        exportModal.hide();
                    }, 200);
                });
            }

            // Lucian #417 Collapsible Rail Sidebar + Sliding Pill
            const sbWrap = document.getElementById('adminSidebarWrap');
            const sbToggle = document.getElementById('adminSidebarToggle');
            const sbPill = document.getElementById('adminNavPill');
            const sbItems = Array.from(document.querySelectorAll('#adminSidebarNav .u417-it'));

            if (sbWrap && sbToggle && sbPill && sbItems.length) {
                const activeItem = sbItems.find(a => a.getAttribute('aria-current') === 'page') || sbItems[0];

                function positionPill(animate) {
                    if (!animate) sbPill.style.transition = 'none';
                    sbPill.style.setProperty('--py', activeItem.parentNode.offsetTop + 'px');
                    if (!animate) {
                        void sbPill.offsetWidth;
                        sbPill.style.transition = '';
                    }
                }

                function setRail(isRail, persist) {
                    sbWrap.classList.toggle('is-rail', isRail);
                    sbToggle.setAttribute('aria-expanded', String(!isRail));
                    sbToggle.setAttribute('aria-label', isRail ? 'Mở rộng thanh điều hướng' : 'Thu gọn thanh điều hướng');
                    if (persist) {
                        try { localStorage.setItem('foodhub_admin_rail', isRail ? '1' : '0'); } catch (_) {}
                    }
                }

                let savedRail = null;
                try { savedRail = localStorage.getItem('foodhub_admin_rail'); } catch (_) {}
                if (savedRail === '1' || (savedRail === null && window.innerWidth < 1024)) {
                    setRail(true, false);
                }

                positionPill(false);

                sbToggle.addEventListener('click', function () {
                    setRail(!sbWrap.classList.contains('is-rail'), true);
                });

                sbItems.forEach(function (item, idx) {
                    item.addEventListener('keydown', function (e) {
                        const targetIdx = e.key === 'ArrowDown' ? idx + 1 : e.key === 'ArrowUp' ? idx - 1 : null;
                        if (targetIdx === null || !sbItems[targetIdx]) return;
                        e.preventDefault();
                        sbItems[targetIdx].focus();
                    });
                });

                window.addEventListener('resize', function () {
                    positionPill(false);
                });
            }
        });
    </script>
</body>
</html>
