@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Tổng quan vận hành và phân tích hệ thống FoodHub')

@section('content')
<style>
    .dash-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }
    .uiverse-kpi-card {
        position: relative;
        background: #ffffff;
        border: 1px solid rgba(148, 163, 184, 0.22);
        border-radius: 22px;
        padding: 20px 22px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        overflow: hidden;
    }
    .uiverse-kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--kpi-accent, #3b82f6);
        opacity: 0.9;
    }
    .uiverse-kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
        border-color: rgba(148, 163, 184, 0.4);
    }
    .kpi-top-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }
    .kpi-title {
        font-size: 0.88rem;
        font-weight: 600;
        color: #64748b;
        margin: 0;
    }
    .kpi-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .kpi-value {
        font-size: 2.15rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
        margin-bottom: 10px;
    }
    .kpi-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }
    .kpi-desc {
        font-size: 0.82rem;
        color: #64748b;
        margin: 0;
    }
    .kpi-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Main Analytics + Workflow Grid */
    .dash-main-grid {
        display: grid;
        grid-template-columns: 1.65fr 1fr;
        gap: 20px;
        margin-bottom: 22px;
    }
    .lucian-panel {
        background: #ffffff;
        border: 1px solid rgba(148, 163, 184, 0.22);
        border-radius: 24px;
        padding: 22px 24px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.04);
    }
    .panel-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }
    .panel-head h5 {
        margin: 0;
        font-size: 1.06rem;
        font-weight: 700;
        color: #0f172a;
    }
    .panel-head p {
        margin: 4px 0 0;
        font-size: 0.86rem;
        color: #64748b;
    }

    /* Uiverse Segmented Control */
    .uiverse-segmented {
        display: inline-flex;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        gap: 2px;
    }
    .uiverse-segmented button {
        border: 0;
        background: transparent;
        color: #64748b;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 9px;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .uiverse-segmented button.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }

    /* Chart Summary Strip */
    .chart-metrics-strip {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }
    .chart-metric-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 10px 14px;
    }
    .chart-metric-item span {
        display: block;
        font-size: 0.76rem;
        color: #64748b;
        font-weight: 600;
    }
    .chart-metric-item strong {
        font-size: 1.15rem;
        color: #0f172a;
        font-variant-numeric: tabular-nums;
    }

    /* SVG Interactive Chart */
    .svg-chart-wrap {
        position: relative;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 18px 16px 12px;
    }
    .svg-chart-wrap svg {
        width: 100%;
        height: 210px;
        display: block;
        overflow: visible;
    }
    .chart-tooltip {
        position: absolute;
        pointer-events: none;
        background: #0f172a;
        color: #f8fafc;
        padding: 7px 11px;
        border-radius: 10px;
        font-size: 0.78rem;
        font-weight: 600;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.25);
        opacity: 0;
        transform: translate(-50%, -115%);
        transition: opacity 0.15s ease;
        white-space: nowrap;
        z-index: 10;
    }
    .chart-tooltip.visible {
        opacity: 1;
    }

    /* Pending Shop Item */
    .pending-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #f8fafc;
        margin-bottom: 12px;
        transition: border-color 0.18s ease, background 0.18s ease;
    }
    .pending-item:last-child { margin-bottom: 0; }
    .pending-item:hover {
        border-color: #cbd5e1;
        background: #ffffff;
    }
    .pending-avatar {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .pending-info {
        min-width: 0;
        flex: 1;
    }
    .pending-info strong {
        display: block;
        font-size: 0.93rem;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .pending-info small {
        display: block;
        color: #64748b;
        font-size: 0.8rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .btn-tactile {
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 6px 11px;
        cursor: pointer;
        transition: transform 0.14s ease, box-shadow 0.14s ease;
    }
    .btn-tactile:hover {
        transform: translateY(-1px);
    }

    /* Filter Pills & Export CTA */
    .filter-pills {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .filter-pill-btn {
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        border-radius: 999px;
        padding: 6px 13px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .filter-pill-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .filter-pill-btn.active {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }

    .uiverse-export-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 9px 16px;
        font-size: 0.85rem;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.22);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .uiverse-export-btn:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(5, 150, 105, 0.3);
    }

    .status-pill-dot {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
    }
    .status-pill-dot::before {
        content: '';
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    @media (max-width: 1180px) {
        .dash-main-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 575.98px) {
        .dash-kpi-grid { grid-template-columns: 1fr; }
        .chart-metrics-strip { grid-template-columns: 1fr; }
    }
</style>

@php
    $orderDelta = $todayOrders - $yesterdayOrders;
    $trendTotal = array_sum($orderTrend);
    $trendAvg = count($orderTrend) > 0 ? round($trendTotal / count($orderTrend), 1) : 0;
    $trendPeak = count($orderTrend) > 0 ? max($orderTrend) : 0;
@endphp

{{-- Top KPI Bento Grid --}}
<div class="dash-kpi-grid">
    <div class="uiverse-kpi-card" style="--kpi-accent: linear-gradient(90deg, #3b82f6, #6366f1);">
        <div class="kpi-top-row">
            <h6 class="kpi-title">Tổng cửa hàng</h6>
            <span class="kpi-icon-box" style="background: #eff6ff; color: #2563eb;">
                <i class="fas fa-store"></i>
            </span>
        </div>
        <div class="kpi-value">{{ number_format($shopCount) }}</div>
        <div class="kpi-footer">
            <p class="kpi-desc">Shop trên hệ thống</p>
            <span class="kpi-pill" style="background: #dbeafe; color: #1d4ed8;">
                <i class="fas fa-arrow-up"></i> +{{ $newShopsThisWeek }} tuần này
            </span>
        </div>
    </div>

    <div class="uiverse-kpi-card" style="--kpi-accent: linear-gradient(90deg, #10b981, #14b8a6);">
        <div class="kpi-top-row">
            <h6 class="kpi-title">Người dùng</h6>
            <span class="kpi-icon-box" style="background: #ecfdf5; color: #059669;">
                <i class="fas fa-users"></i>
            </span>
        </div>
        <div class="kpi-value">{{ number_format($userCount) }}</div>
        <div class="kpi-footer">
            <p class="kpi-desc">Tài khoản đã đăng ký</p>
            <span class="kpi-pill" style="background: #dcfce7; color: #15803d;">
                +{{ $newUsersToday }} hôm nay
            </span>
        </div>
    </div>

    <div class="uiverse-kpi-card" style="--kpi-accent: linear-gradient(90deg, #f97316, #fb923c);">
        <div class="kpi-top-row">
            <h6 class="kpi-title">Đơn hôm nay</h6>
            <span class="kpi-icon-box" style="background: #fff7ed; color: #ea580c;">
                <i class="fas fa-receipt"></i>
            </span>
        </div>
        <div class="kpi-value">{{ number_format($todayOrders) }}</div>
        <div class="kpi-footer">
            <p class="kpi-desc">Doanh thu: {{ number_format($todayRevenue, 0, ',', '.') }}đ</p>
            <span class="kpi-pill" style="background: {{ $orderDelta >= 0 ? '#fff7ed' : '#fef2f2' }}; color: {{ $orderDelta >= 0 ? '#c2410c' : '#b91c1c' }};">
                {{ $orderDelta >= 0 ? '+' . $orderDelta : $orderDelta }} so với hôm qua
            </span>
        </div>
    </div>

    <div class="uiverse-kpi-card" style="--kpi-accent: linear-gradient(90deg, #ef4444, #f43f5e);">
        <div class="kpi-top-row">
            <h6 class="kpi-title">Shop chờ duyệt</h6>
            <span class="kpi-icon-box" style="background: #fef2f2; color: #dc2626;">
                <i class="fas fa-clock"></i>
            </span>
        </div>
        <div class="kpi-value">{{ number_format($pendingShopCount) }}</div>
        <div class="kpi-footer">
            <p class="kpi-desc">Hồ sơ đang đợi kiểm tra</p>
            @if($pendingShopCount > 0)
                <span class="kpi-pill" style="background: #fee2e2; color: #991b1b;">Cần xử lý</span>
            @else
                <span class="kpi-pill" style="background: #dcfce7; color: #166534;">Đã duyệt hết</span>
            @endif
        </div>
    </div>
</div>

{{-- Analytics Chart + Pending Shops Workflow --}}
<div class="dash-main-grid">
    <div class="lucian-panel">
        <div class="panel-head">
            <div>
                <h5>Đơn hàng 7 ngày gần nhất</h5>
                <p>Theo dõi xu hướng đặt món và biến động theo ngày.</p>
            </div>
            <div class="uiverse-segmented" role="group" aria-label="Chế độ biểu đồ">
                <button type="button" class="active" data-chart-mode="line">
                    <i class="fas fa-chart-area me-1"></i> Đường
                </button>
                <button type="button" data-chart-mode="bar">
                    <i class="fas fa-chart-column me-1"></i> Cột
                </button>
            </div>
        </div>

        <div class="chart-metrics-strip">
            <div class="chart-metric-item">
                <span>Tổng đơn 7 ngày</span>
                <strong>{{ number_format($trendTotal) }}</strong>
            </div>
            <div class="chart-metric-item">
                <span>Trung bình / ngày</span>
                <strong>{{ $trendAvg }}</strong>
            </div>
            <div class="chart-metric-item">
                <span>Ngày cao điểm</span>
                <strong>{{ number_format($trendPeak) }} đơn</strong>
            </div>
        </div>

        <div class="svg-chart-wrap" id="orderChartContainer">
            <div class="chart-tooltip" id="orderChartTooltip"></div>
            <svg id="orderTrendSvg" viewBox="0 0 640 220" preserveAspectRatio="none" aria-label="Biểu đồ đơn hàng 7 ngày gần nhất"></svg>
        </div>
    </div>

    <div class="lucian-panel d-flex flex-column">
        <div class="panel-head">
            <div>
                <h5>Shop chờ duyệt</h5>
                <p>Xét duyệt nhanh cửa hàng mới đăng ký.</p>
            </div>
            <a href="{{ route('admin.shops.pending') }}" class="btn btn-sm btn-outline-primary fw-semibold" style="border-radius: 10px;">
                Xem tất cả
            </a>
        </div>

        <div class="flex-grow-1">
            @forelse($pendingShops as $shop)
                <div class="pending-item">
                    @php
                        $pendingLogo = $shop->logo ?? null;
                        $pendingAddress = !empty($shop->address) ? $shop->address : 'Chưa cập nhật địa chỉ';
                    @endphp
                    @if($pendingLogo && file_exists(storage_path('app/public/' . $pendingLogo)))
                        <img src="{{ asset('storage/' . $pendingLogo) }}" alt="{{ $shop->name }}" class="pending-avatar">
                    @else
                        <div class="pending-avatar d-flex align-items-center justify-content-center" style="background:#fff4f1;color:#f97316;font-size:1.1rem;">
                            <i class="fas fa-store"></i>
                        </div>
                    @endif
                    <div class="pending-info">
                        <strong>{{ $shop->name }}</strong>
                        <small>{{ Str::limit($pendingAddress, 42) }}</small>
                    </div>
                    <div class="d-flex gap-1 flex-shrink-0">
                        <form action="{{ route('admin.shops.approve', $shop->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success btn-tactile rounded-pill" title="Duyệt shop" aria-label="Duyệt shop">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                        <form action="{{ route('admin.shops.reject', $shop->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-tactile rounded-pill" title="Từ chối" aria-label="Từ chối">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-check-circle fa-2x mb-2 text-success opacity-75"></i>
                    <p class="mb-0 small">Không có shop nào đang chờ duyệt.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Recent Orders Table --}}
<div class="lucian-panel">
    <div class="panel-head">
        <div>
            <h5>Đơn hàng gần nhất</h5>
            <p>Theo dõi trạng thái xử lý và xuất báo cáo nhanh.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="filter-pills" id="dashboardOrderFilters">
                <button type="button" class="filter-pill-btn active" data-status-filter="all">Tất cả</button>
                <button type="button" class="filter-pill-btn" data-status-filter="pending">Chờ xử lý</button>
                <button type="button" class="filter-pill-btn" data-status-filter="processing">Đang xử lý</button>
                <button type="button" class="filter-pill-btn" data-status-filter="completed">Hoàn thành</button>
                <button type="button" class="filter-pill-btn" data-status-filter="cancelled">Đã hủy</button>
            </div>
            <a href="{{ route('admin.orders.export') }}"
               class="uiverse-export-btn"
               data-export-confirm
               data-export-scope="tất cả đơn hàng trên hệ thống">
                <i class="fas fa-file-excel"></i> Xuất Excel
            </a>
        </div>
    </div>

    <div class="table-responsive table-admin">
        <table class="table mb-0" id="dashboardOrdersTable">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Shop</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Thời gian</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestOrders as $order)
                    @php
                        $filterGroup = 'processing';
                        $pillStyle = 'background:#fef3c7;color:#92400e;';
                        $statusLabel = ucfirst($order->status);

                        if (in_array($order->status, ['delivered', 'completed'])) {
                            $filterGroup = 'completed';
                            $pillStyle = 'background:#dcfce7;color:#166534;';
                            $statusLabel = $order->status === 'completed' ? 'Hoàn thành' : 'Đã giao';
                        } elseif ($order->status === 'cancelled') {
                            $filterGroup = 'cancelled';
                            $pillStyle = 'background:#fee2e2;color:#991b1b;';
                            $statusLabel = 'Đã hủy';
                        } elseif ($order->status === 'pending') {
                            $filterGroup = 'pending';
                            $pillStyle = 'background:#dbeafe;color:#1d4ed8;';
                            $statusLabel = 'Chờ xác nhận';
                        } elseif ($order->status === 'confirmed') {
                            $statusLabel = 'Đã xác nhận';
                        } elseif ($order->status === 'preparing') {
                            $statusLabel = 'Đang chuẩn bị';
                        } elseif ($order->status === 'delivering') {
                            $statusLabel = 'Đang giao';
                        }
                    @endphp
                    <tr data-order-status="{{ $filterGroup }}">
                        <td class="fw-bold text-dark">#{{ $order->order_code }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->shop_name }}</td>
                        <td class="fw-semibold" style="font-variant-numeric: tabular-nums;">{{ number_format($order->total, 0, ',', '.') }}đ</td>
                        <td>
                            <span class="status-pill-dot" style="{{ $pillStyle }}">{{ $statusLabel }}</span>
                        </td>
                        <td class="text-muted">{{ \Illuminate\Support\Carbon::parse($order->created_at)->format('d/m H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 10px;">
                                Chi tiết
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Chưa có đơn hàng nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span id="dashboardOrderCountText">Hiển thị {{ $latestOrders->count() }} đơn gần nhất (tổng {{ number_format($orderCount) }} đơn)</span>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-dark fw-semibold" style="border-radius: 10px;">
            Xem tất cả đơn hàng <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const trendData = @json($orderTrend);
        const trendLabels = @json($trendLabels);
        const trendDates = @json($trendDates);

        const svg = document.getElementById('orderTrendSvg');
        const tooltip = document.getElementById('orderChartTooltip');
        const container = document.getElementById('orderChartContainer');
        const modeButtons = document.querySelectorAll('[data-chart-mode]');

        let currentMode = 'line';

        function showTooltip(xPct, yPx, text) {
            tooltip.textContent = text;
            tooltip.style.left = `${xPct}%`;
            tooltip.style.top = `${yPx}px`;
            tooltip.classList.add('visible');
        }

        function hideTooltip() {
            tooltip.classList.remove('visible');
        }

        function renderChart(mode) {
            if (!svg) return;
            const W = 640;
            const H = 220;
            const padLeft = 36;
            const padRight = 24;
            const padTop = 20;
            const padBottom = 34;
            const plotW = W - padLeft - padRight;
            const plotH = H - padTop - padBottom;
            const maxVal = Math.max(...trendData, 1);

            let html = `
                <defs>
                    <linearGradient id="foodhubAreaGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#f97316" stop-opacity="0.28"/>
                        <stop offset="100%" stop-color="#f97316" stop-opacity="0.01"/>
                    </linearGradient>
                    <linearGradient id="foodhubBarGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#f97316"/>
                        <stop offset="100%" stop-color="#ef4444"/>
                    </linearGradient>
                </defs>
            `;

            // Horizontal gridlines (4 levels)
            for (let i = 0; i <= 3; i++) {
                const y = padTop + (plotH / 3) * i;
                const val = Math.round(maxVal - (maxVal / 3) * i);
                html += `<line x1="${padLeft}" y1="${y}" x2="${W - padRight}" y2="${y}" stroke="#e2e8f0" stroke-dasharray="4 4" stroke-width="1"/>`;
                html += `<text x="${padLeft - 8}" y="${y + 4}" text-anchor="end" font-size="11" fill="#94a3b8">${val}</text>`;
            }

            const count = trendData.length;
            const points = trendData.map((val, idx) => {
                const x = count > 1 ? padLeft + (plotW / (count - 1)) * idx : padLeft + plotW / 2;
                const y = padTop + plotH - (val / maxVal) * plotH;
                return { x, y, val, label: trendLabels[idx], date: trendDates[idx] };
            });

            if (mode === 'line') {
                const linePath = points.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x.toFixed(1)} ${p.y.toFixed(1)}`).join(' ');
                const areaPath = `${linePath} L ${points[points.length - 1].x.toFixed(1)} ${padTop + plotH} L ${points[0].x.toFixed(1)} ${padTop + plotH} Z`;
                html += `<path d="${areaPath}" fill="url(#foodhubAreaGrad)"/>`;
                html += `<path d="${linePath}" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>`;

                points.forEach((p, idx) => {
                    html += `
                        <circle cx="${p.x}" cy="${p.y}" r="5.5" fill="#ffffff" stroke="#ef4444" stroke-width="3"
                                class="chart-hit" data-idx="${idx}" style="cursor:pointer;"/>
                        <circle cx="${p.x}" cy="${p.y}" r="14" fill="transparent"
                                class="chart-hit" data-idx="${idx}" style="cursor:pointer;"/>
                    `;
                });
            } else {
                const barSlot = plotW / count;
                const barW = Math.min(38, barSlot * 0.56);
                points.forEach((p, idx) => {
                    const bx = padLeft + barSlot * idx + (barSlot - barW) / 2;
                    const bh = Math.max(4, (p.val / maxVal) * plotH);
                    const by = padTop + plotH - bh;
                    html += `
                        <rect x="${bx}" y="${by}" width="${barW}" height="${bh}" rx="8" fill="url(#foodhubBarGrad)"
                              class="chart-hit" data-idx="${idx}" style="cursor:pointer; opacity: 0.92;"/>
                    `;
                });
            }

            // X-axis labels
            points.forEach((p, idx) => {
                const lx = mode === 'bar'
                    ? padLeft + (plotW / count) * idx + (plotW / count) / 2
                    : p.x;
                html += `<text x="${lx}" y="${H - 8}" text-anchor="middle" font-size="11.5" font-weight="600" fill="#64748b">${p.label} (${p.date})</text>`;
            });

            svg.innerHTML = html;

            svg.querySelectorAll('.chart-hit').forEach(el => {
                el.addEventListener('mouseenter', function () {
                    const idx = Number(this.getAttribute('data-idx'));
                    const p = points[idx];
                    const xPct = (p.x / W) * 100;
                    const rect = container.getBoundingClientRect();
                    const yPx = (p.y / H) * (rect.height - 30) + 18;
                    showTooltip(xPct, yPx, `${p.label} (${p.date}): ${p.val} đơn`);
                });
                el.addEventListener('mouseleave', hideTooltip);
            });
        }

        modeButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                modeButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                currentMode = this.getAttribute('data-chart-mode');
                renderChart(currentMode);
            });
        });

        renderChart(currentMode);

        // Quick status filter + global search on Recent Orders
        const filterButtons = document.querySelectorAll('#dashboardOrderFilters [data-status-filter]');
        const tableRows = document.querySelectorAll('#dashboardOrdersTable tbody tr[data-order-status]');
        const searchInput = document.getElementById('adminGlobalSearch');
        let activeFilter = 'all';

        function applyOrderFilters() {
            const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
            tableRows.forEach(row => {
                const status = row.getAttribute('data-order-status');
                const matchesStatus = activeFilter === 'all' || status === activeFilter;
                const matchesSearch = !q || row.textContent.toLowerCase().includes(q);
                row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
            });
        }

        filterButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                filterButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                activeFilter = this.getAttribute('data-status-filter');
                applyOrderFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyOrderFilters);
        }
    });
</script>
@endsection
