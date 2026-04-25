<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
            <i class="fa-solid fa-store me-2" style="color: var(--color-primary);"></i> {{ __('messages.store_title') }}
        </h2>
    </x-slot>

    <style>
        * { box-sizing: border-box; }
        .store-wrapper { max-width: 1280px; margin: 0 auto; padding: 32px 16px; direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}; }
        .filter-bar { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; background: white; border-radius: 16px; padding: 20px 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); margin-bottom: 24px; }
        .search-wrapper { flex: 1; min-width: 200px; position: relative; }
        .search-wrapper i { position: absolute; {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 14px; pointer-events: none; }
        .search-input { width: 100%; padding: {{ app()->getLocale() === 'ar' ? '10px 40px 10px 16px' : '10px 16px 10px 40px' }}; border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; transition: all 0.2s; background: #f9fafb; }
        .search-input:focus { border-color: var(--color-primary); background: white; box-shadow: 0 0 0 3px var(--color-primary-light); }
        .category-select { padding: 10px 16px; border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; background: #f9fafb; cursor: pointer; transition: all 0.2s; min-width: 160px; }
        .category-select:focus { border-color: var(--color-primary); background: white; }
        .filter-btn { padding: 10px 24px; background: var(--color-nav-gradient); color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 2px 8px var(--color-btn-shadow); display: inline-flex; align-items: center; gap: 8px; }
        .filter-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 14px var(--color-btn-shadow-h); }
        .clear-filter { display: inline-flex; align-items: center; gap: 6px; color: #6b7280; font-size: 13px; text-decoration: none; padding: 8px 12px; border-radius: 8px; transition: all 0.2s; border: 1px solid #e5e7eb; }
        .clear-filter:hover { background: #f3f4f6; color: #374151; }
        .stats-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .stats-bar-left { font-size: 14px; color: #6b7280; display: flex; align-items: center; gap: 6px; }
        .stats-bar-left strong { color: var(--color-primary); font-size: 16px; }
        .stats-bar-right { font-size: 13px; color: #9ca3af; display: flex; align-items: center; gap: 6px; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 24px; }
        .product-card { background: white; border-radius: 18px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); overflow: hidden; transition: all 0.3s ease; position: relative; display: flex; flex-direction: column; }
        .product-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(0,0,0,0.13); }
        .card-badge { position: absolute; top: 12px; {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 12px; background: var(--color-nav-gradient); color: white; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; z-index: 2; display: flex; align-items: center; gap: 4px; }
        .card-img-wrapper { width: 100%; height: 190px; overflow: hidden; background: #f3f4f6; display: flex; align-items: center; justify-content: center; }
        .card-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
        .product-card:hover .card-img-wrapper img { transform: scale(1.07); }
        .no-image-placeholder { color: #9ca3af; font-size: 13px; display: flex; flex-direction: column; align-items: center; gap: 8px; }
        .no-image-placeholder i { font-size: 36px; opacity: 0.3; }
        .card-body { padding: 16px; flex: 1; display: flex; flex-direction: column; gap: 8px; }
        .card-category { font-size: 11px; color: var(--color-primary); font-weight: 700; letter-spacing: 0.5px; display: flex; align-items: center; gap: 4px; text-transform: uppercase; }
        .card-name { font-size: 15px; font-weight: 700; color: #111827; line-height: 1.4; }
        .card-footer { display: flex; align-items: center; justify-content: space-between; margin-top: auto; padding-top: 12px; border-top: 1px solid #f3f4f6; }
        .card-price { font-size: 17px; font-weight: 900; color: #059669; }
        .card-price span { font-size: 12px; font-weight: 500; color: #6b7280; }
        .card-stock { font-size: 11px; color: #9ca3af; display: flex; align-items: center; gap: 4px; }
        .add-to-cart-btn { width: 100%; margin-top: 12px; padding: 10px; background: var(--color-nav-gradient); color: white; border: none; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s ease; box-shadow: 0 2px 8px var(--color-btn-shadow); display: flex; align-items: center; justify-content: center; gap: 8px; }
        .add-to-cart-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 14px var(--color-btn-shadow-h); }
        .add-to-cart-btn:active { transform: scale(0.97); }
        .cart-float { position: fixed; bottom: 32px; {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 32px; background: var(--color-nav-gradient); color: white; border: none; border-radius: 50px; padding: 14px 24px; font-size: 15px; font-weight: 700; cursor: pointer; box-shadow: 0 6px 24px var(--color-btn-shadow-h); display: flex; align-items: center; gap: 10px; transition: all 0.2s ease; z-index: 999; }
        .cart-float:hover { transform: translateY(-3px); box-shadow: 0 10px 30px var(--color-btn-shadow-h); }
        .cart-count { background: white; color: var(--color-primary); border-radius: 50%; width: 22px; height: 22px; font-size: 12px; font-weight: 900; display: flex; align-items: center; justify-content: center; }
        .cart-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 1000; display: none; }
        .cart-overlay.open { display: block; }
        .cart-drawer { position: fixed; top: 0; {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 0; width: 360px; height: 100%; background: white; z-index: 1001; box-shadow: 4px 0 24px rgba(0,0,0,0.15); display: flex; flex-direction: column; transform: translateX({{ app()->getLocale() === 'ar' ? '-100%' : '100%' }}); transition: transform 0.3s ease; direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}; }
        .cart-drawer.open { transform: translateX(0); }
        .cart-header { padding: 20px 24px; border-bottom: 1px solid #f3f4f6; display: flex; justify-content: space-between; align-items: center; background: var(--color-nav-gradient); }
        .cart-header h3 { font-size: 17px; font-weight: 800; color: white; display: flex; align-items: center; gap: 8px; }
        .cart-close { background: rgba(255,255,255,0.15); border: none; border-radius: 8px; width: 34px; height: 34px; cursor: pointer; color: white; display: flex; align-items: center; justify-content: center; transition: background 0.2s; font-size: 16px; }
        .cart-close:hover { background: rgba(255,255,255,0.25); }
        .cart-items { flex: 1; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 12px; }
        .cart-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: #9ca3af; gap: 12px; font-size: 14px; }
        .cart-empty i { font-size: 48px; opacity: 0.3; color: var(--color-primary); }
        .cart-item { display: flex; align-items: center; gap: 12px; background: #f8faff; border-radius: 12px; padding: 10px 12px; border: 1px solid #e8f0fe; }
        .cart-item-img { width: 52px; height: 52px; object-fit: cover; border-radius: 8px; background: #e5e7eb; flex-shrink: 0; }
        .cart-item-info { flex: 1; }
        .cart-item-name { font-size: 13px; font-weight: 700; color: #111827; }
        .cart-item-price { font-size: 13px; color: #059669; font-weight: 600; margin-top: 2px; }
        .cart-item-qty { display: flex; align-items: center; gap: 6px; margin-top: 6px; }
        .qty-btn { width: 24px; height: 24px; border-radius: 6px; border: 1.5px solid #e5e7eb; background: white; font-size: 15px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s; font-weight: bold; color: #374151; }
        .qty-btn:hover { background: var(--color-primary); color: white; border-color: var(--color-primary); }
        .qty-num { font-size: 13px; font-weight: 700; min-width: 20px; text-align: center; }
        .remove-item-btn { background: none; border: none; color: #ef4444; cursor: pointer; font-size: 15px; padding: 4px; border-radius: 6px; transition: background 0.15s; }
        .remove-item-btn:hover { background: #fee2e2; }
        .cart-footer { padding: 20px 24px; border-top: 1px solid #f3f4f6; }
        .cart-total { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .cart-total span { font-size: 15px; color: #6b7280; }
        .cart-total strong { font-size: 20px; font-weight: 900; color: #111827; }
        .checkout-btn { width: 100%; padding: 13px; border: none; border-radius: 12px; font-size: 15px; font-weight: 700; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .my-orders-link { display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: 10px; color: var(--color-primary); font-size: 13px; font-weight: 600; text-decoration: none; padding: 8px; border-radius: 8px; transition: background 0.2s; }
        .my-orders-link:hover { background: var(--color-primary-light); }
        .empty-state { text-align: center; padding: 60px 20px; color: #9ca3af; }
        .empty-state i { font-size: 64px; opacity: 0.2; color: var(--color-primary); display: block; margin-bottom: 16px; }
        .empty-state p { font-size: 16px; }
        .toast { position: fixed; bottom: 100px; left: 50%; transform: translateX(-50%) translateY(20px); background: #0f172a; color: white; padding: 12px 24px; border-radius: 50px; font-size: 14px; font-weight: 600; opacity: 0; transition: all 0.3s ease; z-index: 9999; pointer-events: none; display: flex; align-items: center; gap: 8px; }
        .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }
    </style>

    <div class="store-wrapper">
        <form method="GET" action="{{ route('shop.index') }}">
            <div class="filter-bar">
                <div class="search-wrapper">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" class="search-input"
                        placeholder="{{ __('messages.search_placeholder') }}"
                        value="{{ request('search') }}">
                </div>
                <select name="category" class="category-select">
                    <option value="">{{ __('messages.all_categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="filter-btn">
                    <i class="fa-solid fa-filter"></i> {{ __('messages.filter') }}
                </button>
                @if(request('search') || request('category'))
                    <a href="{{ route('shop.index') }}" class="clear-filter">
                        <i class="fa-solid fa-xmark"></i> {{ __('messages.clear_filter') }}
                    </a>
                @endif
            </div>
        </form>

        <div class="stats-bar">
            <div class="stats-bar-left">
                <i class="fa-solid fa-boxes-stacked" style="color: var(--color-primary);"></i>
                {{ __('messages.showing') }} <strong>{{ $products->count() }}</strong> {{ __('messages.products_count') }}
            </div>
            <div class="stats-bar-right">
                <i class="fa-solid fa-store"></i> {{ __('messages.our_store') }}
            </div>
        </div>

        @if($products->isEmpty())
            <div class="empty-state">
                <i class="fa-solid fa-box-open"></i>
                <p>{{ __('messages.no_products') }}</p>
            </div>
        @else
            <div class="products-grid">
                @foreach($products as $product)
                @php $imgUrl = $product->image ? asset('storage/' . $product->image) : ''; @endphp
                <div class="product-card">
                    <div class="card-badge">
                        <i class="fa-solid fa-tag" style="font-size:9px;"></i>
                        {{ $product->category->name }}
                    </div>
                    <div class="card-img-wrapper">
                        @if($product->image)
                            <img src="{{ $imgUrl }}" alt="{{ $product->name }}">
                        @else
                            <div class="no-image-placeholder">
                                <i class="fa-solid fa-image"></i>
                                {{ __('messages.no_image') }}
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="card-category">
                            <i class="fa-solid fa-tag" style="font-size:9px;"></i>
                            {{ $product->category->name }}
                        </div>
                        <div class="card-name">{{ $product->name }}</div>
                        <div class="card-footer">
                            <div class="card-price">{{ number_format($product->price, 2) }} <span>₪</span></div>
                            <div class="card-stock">
                                <i class="fa-solid fa-cubes"></i>
                                {{ $product->stock_quantity }}
                            </div>
                        </div>
                        <button class="add-to-cart-btn"
                            data-stock="{{ $product->stock_quantity }}"
                            onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $imgUrl }}', {{ $product->stock_quantity }})">
                            <i class="fa-solid fa-cart-plus"></i> {{ __('messages.add_to_cart') }}
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <button class="cart-float" onclick="toggleCart()">
        <i class="fa-solid fa-cart-shopping"></i> {{ __('messages.cart') }}
        <div class="cart-count" id="cartCount">0</div>
    </button>

    <div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>

    <div class="cart-drawer" id="cartDrawer">
        <div class="cart-header">
            <h3><i class="fa-solid fa-cart-shopping"></i> {{ __('messages.cart_title') }}</h3>
            <button class="cart-close" onclick="toggleCart()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="cart-items" id="cartItems">
            <div class="cart-empty">
                <i class="fa-solid fa-cart-shopping"></i>
                <p>{{ __('messages.cart_empty') }}</p>
            </div>
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>{{ __('messages.total') }}</span>
                <strong id="cartTotal">0.00 ₪</strong>
            </div>
            <button class="checkout-btn" id="checkoutBtn" onclick="checkout()" disabled>
                <i class="fa-solid fa-check"></i> {{ __('messages.checkout') }}
            </button>
            <a href="{{ route('orders.my') }}" class="my-orders-link">
                <i class="fa-solid fa-box"></i> {{ __('messages.my_orders') }}
            </a>
        </div>
    </div>

    <div class="toast" id="toast"></div>

    <script>
        var cart = {};
        var cartEmptyText = '{{ __('messages.cart_empty') }}';
        var addedText = '{{ __('messages.added_to_cart') }}';
        var sendingText = '{{ __('messages.sending') }}';
        var checkoutText = '{{ __('messages.checkout') }}';
        var successText = '{{ __('messages.order_success') }}';
        var errorText = '{{ __('messages.order_error') }}';

        document.addEventListener('DOMContentLoaded', function() {
            updateCheckoutBtn();
        });

        function addToCart(id, name, price, image, stock) {
            if (cart[id]) {
                if (cart[id].qty >= stock) {
                    showToast('وصلت للحد الأقصى المتاح!');
                    return;
                }
                cart[id].qty++;
            } else {
                cart[id] = { id: id, name: name, price: price, image: image, qty: 1, stock: stock };
            }
            renderCart();
            showToast(addedText + name);
        }

        function removeFromCart(id) {
            delete cart[id];
            renderCart();
        }

        function changeQty(id, delta) {
            if (!cart[id]) return;
            var newQty = cart[id].qty + delta;
            if (newQty > cart[id].stock) {
                showToast('وصلت للحد الأقصى المتاح!');
                return;
            }
            cart[id].qty = newQty;
            if (cart[id].qty <= 0) delete cart[id];
            renderCart();
        }

        function renderCart() {
            var items = Object.values(cart);
            var container = document.getElementById('cartItems');
            var countEl = document.getElementById('cartCount');
            var totalEl = document.getElementById('cartTotal');

            var totalQty = 0;
            var totalPrice = 0;
            for (var i = 0; i < items.length; i++) {
                totalQty += items[i].qty;
                totalPrice += items[i].price * items[i].qty;
            }

            countEl.textContent = totalQty;
            totalEl.textContent = totalPrice.toFixed(2) + ' ₪';

            if (items.length === 0) {
                container.innerHTML = '<div class="cart-empty"><i class="fa-solid fa-cart-shopping"></i><p>' + cartEmptyText + '</p></div>';
                updateCheckoutBtn();
                return;
            }

            var html = '';
            for (var j = 0; j < items.length; j++) {
                var item = items[j];
                var imgHtml = item.image
                    ? '<img src="' + item.image + '" class="cart-item-img" alt="' + item.name + '">'
                    : '<div class="cart-item-img" style="display:flex;align-items:center;justify-content:center;color:#9ca3af;"><i class="fa-solid fa-image"></i></div>';

                html += '<div class="cart-item">';
                html += imgHtml;
                html += '<div class="cart-item-info">';
                html += '<div class="cart-item-name">' + item.name + '</div>';
                html += '<div class="cart-item-price">' + (item.price * item.qty).toFixed(2) + ' ₪</div>';
                html += '<div class="cart-item-qty">';
                html += '<button class="qty-btn" onclick="changeQty(' + item.id + ', -1)">−</button>';
                html += '<span class="qty-num">' + item.qty + '</span>';
                html += '<button class="qty-btn" onclick="changeQty(' + item.id + ', 1)">+</button>';
                html += '</div>';
                html += '</div>';
                html += '<button class="remove-item-btn" onclick="removeFromCart(' + item.id + ')"><i class="fa-solid fa-trash"></i></button>';
                html += '</div>';
            }
            container.innerHTML = html;
            updateCheckoutBtn();
        }

        function toggleCart() {
            document.getElementById('cartDrawer').classList.toggle('open');
            document.getElementById('cartOverlay').classList.toggle('open');
        }

        function updateCheckoutBtn() {
            var btn = document.getElementById('checkoutBtn');
            var items = Object.values(cart);
            if (items.length === 0) {
                btn.disabled = true;
                btn.style.background = '#1f2937';
                btn.style.boxShadow = 'none';
                btn.style.cursor = 'not-allowed';
                btn.innerHTML = '<i class="fa-solid fa-check"></i> ' + checkoutText;
            } else {
                btn.disabled = false;
                btn.style.background = 'linear-gradient(135deg, #059669, #10b981)';
                btn.style.boxShadow = '0 3px 10px rgba(5,150,105,0.3)';
                btn.style.cursor = 'pointer';
            }
        }

        function checkout() {
            var items = Object.values(cart);
            if (items.length === 0) return;

            var btn = document.getElementById('checkoutBtn');
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> ' + sendingText;
            btn.disabled = true;

            fetch('{{ route("orders.store") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ items: items })
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data.success) {
                    cart = {};
                    renderCart();
                    toggleCart();
                    showToast(successText);
                } else {
                    showToast(errorText);
                    btn.innerHTML = '<i class="fa-solid fa-check"></i> ' + checkoutText;
                    btn.disabled = false;
                }
            })
            .catch(function() {
                showToast(errorText);
                btn.innerHTML = '<i class="fa-solid fa-check"></i> ' + checkoutText;
                btn.disabled = false;
            });
        }

        function showToast(msg) {
            var t = document.getElementById('toast');
            t.innerHTML = '<i class="fa-solid fa-circle-check"></i> ' + msg;
            t.classList.add('show');
            setTimeout(function() { t.classList.remove('show'); }, 2500);
        }
    </script>

</x-app-layout>
