<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
            <i class="fa-solid fa-box me-2" style="color: var(--color-primary);"></i> {{ __('messages.my_orders_title') }}
        </h2>
    </x-slot>

    <style>
        * { box-sizing: border-box; }
        .orders-wrapper { max-width: 900px; margin: 0 auto; padding: 32px 16px; direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; flex-wrap: wrap; gap: 12px; }
        .page-title { font-size: 22px; font-weight: 900; color: #111827; display: flex; align-items: center; gap: 10px; }
        .page-title i { color: var(--color-primary); }
        .page-subtitle { font-size: 13px; color: #6b7280; margin-top: 4px; }
        .shop-link { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: var(--color-nav-gradient); color: white; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; transition: all 0.2s; box-shadow: 0 3px 10px var(--color-btn-shadow); }
        .shop-link:hover { transform: translateY(-2px); box-shadow: 0 6px 18px var(--color-btn-shadow-h); }
        .order-card { background: white; border-radius: 18px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); margin-bottom: 20px; overflow: hidden; transition: all 0.3s ease; border-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 4px solid #e5e7eb; }
        .order-card.pending { border-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}-color: #f59e0b; }
        .order-card.completed { border-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}-color: #10b981; }
        .order-card:hover { box-shadow: 0 10px 32px rgba(0,0,0,0.12); transform: translateY(-3px); }
        .order-header { padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f3f4f6; flex-wrap: wrap; gap: 12px; background: #fafafa; }
        .order-header-left { display: flex; flex-direction: column; gap: 4px; }
        .order-id { font-size: 16px; font-weight: 800; color: var(--color-primary); display: flex; align-items: center; gap: 6px; }
        .order-date { font-size: 12px; color: #9ca3af; display: flex; align-items: center; gap: 5px; }
        .order-header-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .order-total { font-size: 17px; font-weight: 900; color: #059669; }
        .badge { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-completed { background: #d1fae5; color: #065f46; }
        .order-items { padding: 16px 24px; display: flex; flex-direction: column; gap: 10px; }
        .order-item { display: flex; align-items: center; gap: 14px; background: #f8faff; border-radius: 12px; padding: 12px 16px; border: 1px solid #e8f0fe; transition: background 0.2s; }
        .order-item:hover { background: var(--color-primary-light); }
        .order-item-img { width: 52px; height: 52px; object-fit: cover; border-radius: 10px; background: #e5e7eb; flex-shrink: 0; border: 2px solid #e5e7eb; }
        .order-item-no-img { width: 52px; height: 52px; border-radius: 10px; background: #f3f4f6; flex-shrink: 0; display: flex; align-items: center; justify-content: center; color: #9ca3af; border: 2px solid #e5e7eb; }
        .order-item-info { flex: 1; }
        .order-item-name { font-size: 14px; font-weight: 700; color: #111827; }
        .order-item-meta { font-size: 12px; color: #6b7280; margin-top: 3px; display: flex; align-items: center; gap: 4px; }
        .order-item-price { font-size: 15px; font-weight: 800; color: #059669; white-space: nowrap; }
        .order-footer { padding: 12px 24px; background: #f8faff; border-top: 1px solid #e8f0fe; display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: #6b7280; }
        .order-items-count { display: flex; align-items: center; gap: 5px; }
        .empty-state { text-align: center; padding: 80px 20px; color: #9ca3af; background: white; border-radius: 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); }
        .empty-icon { width: 90px; height: 90px; background: var(--color-primary-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 36px; color: var(--color-primary); }
        .empty-state h3 { font-size: 20px; font-weight: 800; color: #111827; margin-bottom: 8px; }
        .empty-state p { font-size: 14px; color: #6b7280; margin-bottom: 24px; }
        .empty-btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: var(--color-nav-gradient); color: white; border-radius: 12px; font-weight: 700; font-size: 14px; text-decoration: none; transition: all 0.2s; box-shadow: 0 3px 10px var(--color-btn-shadow); }
        .empty-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 18px var(--color-btn-shadow-h); }
    </style>

    <div class="orders-wrapper">

        <div class="page-header">
            <div>
                <div class="page-title">
                    <i class="fa-solid fa-box"></i> {{ __('messages.my_orders_title') }}
                </div>
                <div class="page-subtitle">
                    @if(!$orders->isEmpty())
                        {{ str_replace(':count', $orders->count(), __('messages.you_have_orders')) }}
                    @else
                        {{ __('messages.no_orders_yet') }}
                    @endif
                </div>
            </div>
            <a href="{{ route('shop.index') }}" class="shop-link">
                <i class="fa-solid fa-store"></i> {{ __('messages.browse_shop') }}
            </a>
        </div>

        @if($orders->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h3>{{ __('messages.no_orders_title') }}</h3>
                <p>{{ __('messages.no_orders_desc') }}</p>
                <a href="{{ route('shop.index') }}" class="empty-btn">
                    <i class="fa-solid fa-store"></i> {{ __('messages.browse_shop_now') }}
                </a>
            </div>
        @else
            @foreach($orders as $order)
            <div class="order-card {{ $order->status === 'pending' ? 'pending' : 'completed' }}">
                <div class="order-header">
                    <div class="order-header-left">
                        <div class="order-id">
                            <i class="fa-solid fa-receipt"></i>
                            {{ str_replace(':id', $order->id, __('messages.order_number')) }}
                        </div>
                        <div class="order-date">
                            <i class="fa-regular fa-calendar"></i>
                            {{ $order->created_at->format('Y/m/d') }}
                            <span style="margin:0 4px;">•</span>
                            <i class="fa-regular fa-clock"></i>
                            {{ $order->created_at->format('h:i A') }}
                        </div>
                    </div>
                    <div class="order-header-right">
                        <span class="badge {{ $order->status === 'pending' ? 'badge-pending' : 'badge-completed' }}">
                            <i class="fa-solid {{ $order->status === 'pending' ? 'fa-clock' : 'fa-circle-check' }}"></i>
                            {{ $order->status === 'pending' ? __('messages.pending') : __('messages.completed') }}
                        </span>
                        <div class="order-total">{{ number_format($order->total, 2) }} ₪</div>
                    </div>
                </div>

                <div class="order-items">
                    @foreach($order->items as $item)
                    <div class="order-item">
                        @if($item->product && $item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" class="order-item-img" alt="{{ $item->product->name }}">
                        @else
                            <div class="order-item-no-img">
                                <i class="fa-solid fa-image" style="font-size:18px;"></i>
                            </div>
                        @endif
                        <div class="order-item-info">
                            <div class="order-item-name">
                                {{ $item->product->name ?? __('messages.deleted_product') }}
                            </div>
                            <div class="order-item-meta">
                                <i class="fa-solid fa-layer-group"></i>
                                {{ str_replace(':qty', $item->quantity, __('messages.quantity_label')) }}
                            </div>
                        </div>
                        <div class="order-item-price">
                            {{ number_format($item->price * $item->quantity, 2) }} ₪
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="order-footer">
                    <div class="order-items-count">
                        <i class="fa-solid fa-cubes"></i>
                        {{ str_replace(':count', $order->items->count(), __('messages.products_in_order')) }}
                    </div>
                    <div style="font-weight:700; color:#059669;">
                        <i class="fa-solid fa-coins me-1"></i>
                        {{ str_replace(':total', number_format($order->total, 2), __('messages.order_total')) }}
                    </div>
                </div>
            </div>
            @endforeach
        @endif

    </div>
</x-app-layout>
