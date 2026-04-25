<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
            <i class="fa-solid fa-store me-2" style="color: var(--color-primary);"></i>
            {{ app()->getLocale() == 'ar' ? 'لوحة تحكم المورد' : 'Supplier Dashboard' }}
        </h2>
    </x-slot>

    <style>
        .sup-wrapper {
            max-width: 1280px;
            margin: 0 auto;
            padding: 32px 16px;
            direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            display: flex;
            align-items: center;
            gap: 16px;
            border-inline-start: 4px solid transparent;
            transition: all 0.3s;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
        .stat-card.blue   { border-inline-start-color: var(--color-primary); }
        .stat-card.green  { border-inline-start-color: #10b981; }
        .stat-card.purple { border-inline-start-color: #8b5cf6; }
        .stat-icon { width: 54px; height: 54px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
        .stat-info h3 { font-size: 28px; font-weight: 900; color: #111827; margin: 0; }
        .stat-info p  { font-size: 13px; color: #6b7280; margin: 4px 0 0; }

        .section-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            margin-bottom: 28px;
        }
        .section-title {
            font-size: 16px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f3f4f6;
        }
        .dash-table { width: 100%; border-collapse: collapse; }
        .dash-table th {
            padding: 12px 16px;
            font-size: 12px;
            font-weight: 700;
            color: #6b7280;
            border-bottom: 2px solid #f3f4f6;
            text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};
            text-transform: uppercase;
            background: #fafafa;
        }
        .dash-table td {
            padding: 12px 16px;
            font-size: 14px;
            color: #374151;
            border-bottom: 1px solid #f9fafb;
            text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};
            vertical-align: middle;
        }
        .dash-table tr:hover td { background: var(--color-primary-light); }
        .badge-done { background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge-pending { background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .empty-state { text-align: center; padding: 40px; color: #9ca3af; }
        .empty-state i { font-size: 40px; margin-bottom: 12px; color: #d1d5db; }
    </style>

    <div class="sup-wrapper">

        {{-- Stats --}}
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon" style="background: var(--color-primary-light);">
                    <i class="fa-solid fa-boxes-stacked" style="color: var(--color-primary);"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalProducts }}</h3>
                    <p>{{ app()->getLocale() == 'ar' ? 'عدد المنتجات' : 'Total Products' }}</p>
                </div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon" style="background:#d1fae5;">
                    <i class="fa-solid fa-money-bill-wave" style="color:#059669;"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ number_format($totalRevenue, 2) }} ₪</h3>
                    <p>{{ app()->getLocale() == 'ar' ? 'إجمالي المبيعات' : 'Total Revenue' }}</p>
                </div>
            </div>
            <div class="stat-card purple">
                <div class="stat-icon" style="background:#ede9fe;">
                    <i class="fa-solid fa-cubes" style="color:#7c3aed;"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalSold }}</h3>
                    <p>{{ app()->getLocale() == 'ar' ? 'إجمالي الكميات المباعة' : 'Total Units Sold' }}</p>
                </div>
            </div>
        </div>

        {{-- Orders Table --}}
        <div class="section-card">
            <div class="section-title">
                <i class="fa-solid fa-cart-shopping" style="color: var(--color-primary);"></i>
                {{ app()->getLocale() == 'ar' ? 'الطلبات الواردة على منتجاتي' : 'Orders for My Products' }}
            </div>

            @if($orderItems->isEmpty())
                <div class="empty-state">
                    <i class="fa-solid fa-box-open"></i>
                    <p>{{ app()->getLocale() == 'ar' ? 'لا يوجد طلبات على منتجاتك بعد' : 'No orders for your products yet' }}</p>
                </div>
            @else
                <div style="overflow-x:auto;">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>{{ app()->getLocale() == 'ar' ? 'رقم الطلب' : 'Order #' }}</th>
                                <th>{{ app()->getLocale() == 'ar' ? 'العميل' : 'Customer' }}</th>
                                <th>{{ app()->getLocale() == 'ar' ? 'المنتج' : 'Product' }}</th>
                                <th>{{ app()->getLocale() == 'ar' ? 'الكمية' : 'Qty' }}</th>
                                <th>{{ app()->getLocale() == 'ar' ? 'السعر' : 'Price' }}</th>
                                <th>{{ app()->getLocale() == 'ar' ? 'الإجمالي' : 'Total' }}</th>
                                <th>{{ app()->getLocale() == 'ar' ? 'الحالة' : 'Status' }}</th>
                                <th>{{ app()->getLocale() == 'ar' ? 'التاريخ' : 'Date' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orderItems as $item)
                            <tr>
                                <td><strong>#{{ $item->order->id }}</strong></td>
                                <td>
                                    <div style="font-weight:700;">{{ $item->order->user->name ?? '-' }}</div>
                                    <div style="font-size:12px; color:#6b7280;">{{ $item->order->user->email ?? '-' }}</div>
                                </td>
                                <td>
                                    <div style="font-weight:600; color: var(--color-primary);">{{ $item->product->name ?? '-' }}</div>
                                </td>
                                <td><strong>{{ $item->quantity }}</strong></td>
                                <td>{{ number_format($item->price, 2) }} ₪</td>
                                <td style="color:#059669; font-weight:800;">
                                    {{ number_format($item->price * $item->quantity, 2) }} ₪
                                </td>
                                <td>
                                    <span class="{{ $item->order->status === 'completed' ? 'badge-done' : 'badge-pending' }}">
                                        {{ $item->order->status === 'completed'
                                            ? (app()->getLocale() == 'ar' ? 'مكتمل' : 'Completed')
                                            : (app()->getLocale() == 'ar' ? 'قيد الانتظار' : 'Pending') }}
                                    </span>
                                </td>
                                <td style="color:#6b7280; font-size:13px;">
                                    {{ $item->order->created_at->format('Y/m/d') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
