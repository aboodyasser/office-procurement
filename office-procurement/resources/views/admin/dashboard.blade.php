<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
            <i class="fa-solid fa-screwdriver-wrench me-2 text-blue-600"></i> {{ __('messages.admin_dashboard') }}
        </h2>
    </x-slot>

    <style>
        .dash-wrapper {
            max-width: 1280px;
            margin: 0 auto;
            padding: 32px 16px;
            direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
        }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; margin-bottom: 32px; }
        .stat-card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); display: flex; align-items: center; gap: 16px; transition: all 0.3s ease; border-inline-start: 4px solid transparent; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
        .stat-card.blue { border-inline-start-color: #3b82f6; }
        .stat-card.purple { border-inline-start-color: #8b5cf6; }
        .stat-card.yellow { border-inline-start-color: #f59e0b; }
        .stat-card.green { border-inline-start-color: #10b981; }
        .stat-info h3 { font-size: 28px; font-weight: 900; color: #111827; margin: 0; }
        .stat-info p { font-size: 13px; color: #6b7280; margin: 4px 0 0; }
        .section-title { font-size: 16px; font-weight: 800; color: #111827; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; padding-bottom: 12px; border-bottom: 2px solid #f3f4f6; }
        .dash-table { width: 100%; border-collapse: collapse; }
        .dash-table th { padding: 12px 16px; font-size: 12px; font-weight: 700; color: #6b7280; border-bottom: 2px solid #f3f4f6; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; text-transform: uppercase; }
        .dash-table td { padding: 12px 16px; font-size: 14px; color: #374151; border-bottom: 1px solid #f9fafb; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-done { background: #d1fae5; color: #065f46; }
        .badge-admin { background: #fee2e2; color: #991b1b; }
        .badge-supplier { background: #d1fae5; color: #065f46; }
        .badge-user { background: #f3f4f6; color: #374151; }
        .badge-norole { background: #fef3c7; color: #92400e; }
        .btn-primary { cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px; border: none; background: linear-gradient(135deg, #1e40af, #3b82f6); color: white; padding: 10px 24px; border-radius: 10px; font-weight: 700; }
        .btn-primary:hover { transform: translateY(-2px); }
        .cat-tag { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 8px 16px; font-size: 13px; font-weight: 600; color: #1e40af; display: inline-flex; align-items: center; gap: 8px; }
        .form-input { flex: 1; min-width: 200px; padding: 10px 16px; border: 1.5px solid #e5e7eb; border-radius: 10px; background: #f9fafb; font-size: 14px; outline: none; transition: all 0.2s; }
        .form-input:focus { border-color: #1d4ed8; background: white; box-shadow: 0 0 0 3px rgba(29,78,216,0.1); }
        @keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    </style>

    <div class="dash-wrapper">
        @if(session('success'))
            <div class="alert-success" style="background: #d1fae5; color: #065f46; padding: 12px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; border: 1px solid #a7f3d0;">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Stats --}}
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon" style="width:54px; height:54px; border-radius:14px; display:flex; align-items:center; justify-content:center; background:#dbeafe;">
                    <i class="fa-solid fa-users" style="color:#1d4ed8;"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalUsers }}</h3>
                    <p>{{ __('messages.total_users') }}</p>
                </div>
            </div>
            <div class="stat-card purple">
                <div class="stat-icon" style="width:54px; height:54px; border-radius:14px; display:flex; align-items:center; justify-content:center; background:#ede9fe;">
                    <i class="fa-solid fa-boxes-stacked" style="color:#7c3aed;"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalProducts }}</h3>
                    <p>{{ __('messages.total_products') }}</p>
                </div>
            </div>
            <div class="stat-card yellow">
                <div class="stat-icon" style="width:54px; height:54px; border-radius:14px; display:flex; align-items:center; justify-content:center; background:#fef3c7;">
                    <i class="fa-solid fa-cart-shopping" style="color:#d97706;"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalOrders }}</h3>
                    <p>{{ __('messages.total_orders') }}</p>
                </div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon" style="width:54px; height:54px; border-radius:14px; display:flex; align-items:center; justify-content:center; background:#d1fae5;">
                    <i class="fa-solid fa-money-bill-wave" style="color:#059669;"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ number_format($totalRevenue, 2) }} ₪</h3>
                    <p>{{ __('messages.total_revenue') }}</p>
                </div>
            </div>
        </div>

        {{-- Add Category --}}
        <div class="card" style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); margin-bottom: 28px;">
            <div class="section-title">
                <i class="fa-solid fa-plus"></i> {{ __('messages.add_category') }}
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                @csrf
                <input type="text" name="name_ar" placeholder="{{ __('messages.category_name_ar') }}" required class="form-input">
                <input type="text" name="name_en" placeholder="{{ __('messages.category_name_en') }}" class="form-input">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> {{ __('messages.save_category') }}
                </button>
            </form>
        </div>

        {{-- Categories List --}}
        <div class="card" style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); margin-bottom: 28px;">
            <div class="section-title">
                <i class="fa-solid fa-tags"></i> {{ __('messages.current_categories') }}
            </div>
            @if($categories->isEmpty())
                <p style="color:#9ca3af; text-align:center; padding:20px 0;">{{ __('messages.no_categories') }}</p>
            @else
                <div style="display:flex; flex-wrap:wrap; gap:10px;">
                    @foreach($categories as $cat)
                        <div class="cat-tag">
                            <i class="fa-solid fa-tag" style="font-size:12px;"></i>
                            {{ $cat->name }}
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" style="margin:0;" id="cat-form-{{ $cat->id }}">
                                @csrf @method('DELETE')
                                <button type="button" onclick="confirmCatDelete({{ $cat->id }}, '{{ $cat->name }}')" style="background:none; border:none; color:#ef4444; cursor:pointer;">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Users --}}
        <div class="card" style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); margin-bottom: 28px;">
            <div class="section-title">
                <i class="fa-solid fa-users"></i> {{ __('messages.users_list') }}
            </div>
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th># {{ __('messages.id') }}</th>
                            <th>{{ __('messages.customer') }}</th>
                            <th>{{ __('messages.email') }}</th>
                            <th>{{ __('messages.role') }}</th>
                            <th>{{ __('messages.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td><strong>#{{ $user->id }}</strong></td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @foreach($user->roles as $role)
                                    <span class="badge badge-{{ $role->name }}">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                                @if($user->roles->isEmpty())
                                    <span class="badge badge-norole">{{ __('messages.no_role') }}</span>
                                @endif
                            </td>
                            <td>
                                @if(!$user->hasRole('supplier') && !$user->hasRole('admin'))
                                    <form action="{{ route('admin.upgrade', $user->id) }}" method="POST" style="margin:0;">
                                        @csrf
                                        <button type="submit" style="padding: 6px 14px; border-radius: 8px; font-size: 12px; cursor:pointer; border:none; background:#3b82f6; color:white; display:inline-flex; align-items:center; gap:6px;">
                                            <i class="fa-solid fa-arrow-up"></i> {{ __('messages.upgrade_to_supplier') }}
                                        </button>
                                    </form>
                                @else
                                    <span style="color:#9ca3af; font-size:12px;">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Orders --}}
        <div class="card" style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); margin-bottom: 28px;">
            <div class="section-title">
                <i class="fa-solid fa-cart-shopping"></i> {{ __('messages.incoming_orders') }}
            </div>
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th># {{ __('messages.id') }}</th>
                            <th>{{ __('messages.customer') }}</th>
                            <th>{{ __('messages.email') }}</th>
                            <th>{{ __('messages.total') }}</th>
                            <th>{{ __('messages.status') }}</th>
                            <th>{{ __('messages.date') }}</th>
                            <th>{{ __('messages.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td><strong>{{ $order->user->name ?? __('messages.unknown') }}</strong></td>
                            <td>{{ $order->user->email ?? '-' }}</td>
                            <td style="color:#059669; font-weight:700;">{{ number_format($order->total, 2) }} ₪</td>
                            <td>
                                <span class="badge {{ $order->status === 'pending' ? 'badge-pending' : 'badge-done' }}">
                                    {{ $order->status === 'pending' ? __('messages.pending') : __('messages.completed') }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('Y/m/d') }}</td>
                            <td>
                                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" style="padding: 6px 14px; border-radius: 8px; font-size: 12px; cursor:pointer; border:none; {{ $order->status === 'pending' ? 'background:#10b981; color:white;' : 'background:#f3f4f6; color:#374151;' }}">
                                        {{ $order->status === 'pending' ? __('messages.confirm') : __('messages.rollback') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div id="catModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:white; border-radius:20px; padding:32px; width:360px; text-align:center; direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};">
            <h3 style="font-size:20px; font-weight:800;">{{ __('messages.delete_category_title') }}</h3>
            <p id="catModalText" style="color:#6b7280; margin: 15px 0;"></p>
            <div style="display:flex; gap:12px; justify-content:center;">
                <button onclick="closeCatModal()" style="padding:10px 20px; border-radius:10px; border:1px solid #ddd; background:white; cursor:pointer;">{{ __('messages.cancel') }}</button>
                <button onclick="submitCatDelete()" style="padding:10px 20px; border-radius:10px; background:#ef4444; color:white; border:none; cursor:pointer;">{{ __('messages.yes_delete') }}</button>
            </div>
        </div>
    </div>

    <script>
        var catDeleteId = null;
        var confirmDeleteText = '{{ __('messages.confirm_delete_text') }}';

        function confirmCatDelete(id, name) {
            catDeleteId = id;
            document.getElementById('catModalText').textContent = confirmDeleteText + ' "' + name + '"?';
            document.getElementById('catModal').style.display = 'flex';
        }
        function closeCatModal() { document.getElementById('catModal').style.display = 'none'; }
        function submitCatDelete() { if (catDeleteId) document.getElementById('cat-form-' + catDeleteId).submit(); }
    </script>
</x-app-layout>
