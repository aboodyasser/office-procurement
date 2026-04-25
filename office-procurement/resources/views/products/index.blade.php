<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" dir="rtl">
            <i class="fa-solid fa-boxes-stacked me-2 text-blue-600"></i> {{ __('messages.my_products_title') }}
        </h2>
    </x-slot>

    <style>
        * { box-sizing: border-box; }
        .products-wrapper { max-width: 1280px; margin: 0 auto; padding: 32px 16px; direction: rtl; }

        /* ===== Header Bar ===== */
        .page-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px; flex-wrap: wrap; gap: 12px;
        }
        .page-title { font-size: 22px; font-weight: 900; color: #111827; display: flex; align-items: center; gap: 10px; }
        .page-title i { color: #1d4ed8; }
        .page-subtitle { font-size: 13px; color: #6b7280; margin-top: 4px; }
        .btn-add-product {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 22px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            color: white; border-radius: 10px; font-size: 14px; font-weight: 700;
            text-decoration: none; transition: all 0.2s;
            box-shadow: 0 3px 10px rgba(30,64,175,0.3);
        }
        .btn-add-product:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(30,64,175,0.4); }

        /* ===== Card ===== */
        .card {
            background: white; border-radius: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07); overflow: hidden;
        }

        /* ===== Alert ===== */
        .alert-success {
            background: #d1fae5; color: #065f46;
            padding: 12px 20px; border-radius: 10px;
            margin-bottom: 20px; font-weight: 600; font-size: 14px;
            display: flex; align-items: center; gap: 10px;
            border: 1px solid #a7f3d0;
        }

        /* ===== Table ===== */
        .products-table { width: 100%; border-collapse: collapse; }
        .products-table th {
            padding: 14px 20px; font-size: 12px; font-weight: 700;
            color: #6b7280; border-bottom: 2px solid #f3f4f6;
            text-align: right; text-transform: uppercase;
            letter-spacing: 0.5px; background: #fafafa;
        }
        .products-table td {
            padding: 14px 20px; font-size: 14px; color: #374151;
            border-bottom: 1px solid #f9fafb; text-align: right;
            vertical-align: middle;
        }
        .products-table tr:last-child td { border-bottom: none; }
        .products-table tr:hover td { background: #f8faff; }

        /* ===== Product Name Cell ===== */
        .product-name-cell { display: flex; align-items: center; gap: 12px; }
        .product-thumb {
            width: 44px; height: 44px; object-fit: cover;
            border-radius: 10px; border: 2px solid #e5e7eb; flex-shrink: 0;
        }
        .product-thumb-placeholder {
            width: 44px; height: 44px; border-radius: 10px;
            background: #f3f4f6; border: 2px solid #e5e7eb; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            color: #9ca3af; font-size: 16px;
        }
        .product-name { font-weight: 700; color: #111827; font-size: 14px; }

        /* ===== Category Badge ===== */
        .cat-badge {
            display: inline-flex; align-items: center; gap: 4px;
            background: #eff6ff; color: #1d4ed8;
            padding: 4px 10px; border-radius: 20px;
            font-size: 12px; font-weight: 600;
            border: 1px solid #bfdbfe;
        }

        /* ===== Price ===== */
        .price-cell { font-weight: 800; color: #059669; font-size: 15px; }

        /* ===== Stock ===== */
        .stock-cell { display: flex; align-items: center; gap: 6px; font-weight: 600; }
        .stock-cell.low { color: #ef4444; }
        .stock-cell.ok { color: #374151; }

        /* ===== Action Buttons ===== */
        .action-btns { display: flex; align-items: center; gap: 8px; }
        .btn-edit {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 14px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            color: white; font-size: 12px; font-weight: 700;
            border-radius: 8px; text-decoration: none;
            transition: all 0.2s; box-shadow: 0 2px 6px rgba(30,64,175,0.3);
        }
        .btn-edit:hover { transform: translateY(-2px) scale(1.03); box-shadow: 0 4px 12px rgba(30,64,175,0.4); }

        .btn-delete {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 14px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white; font-size: 12px; font-weight: 700;
            border-radius: 8px; border: none; cursor: pointer;
            transition: all 0.2s; box-shadow: 0 2px 6px rgba(239,68,68,0.3);
        }
        .btn-delete:hover { transform: translateY(-2px) scale(1.03); box-shadow: 0 4px 12px rgba(239,68,68,0.4); }

        /* ===== Empty State ===== */
        .empty-state {
            text-align: center; padding: 60px 20px; color: #9ca3af;
        }
        .empty-icon {
            width: 80px; height: 80px; background: #eff6ff;
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; margin: 0 auto 16px; font-size: 32px; color: #1d4ed8;
        }
        .empty-state h3 { font-size: 18px; font-weight: 800; color: #111827; margin-bottom: 8px; }
        .empty-state p { font-size: 14px; color: #6b7280; margin-bottom: 20px; }

        /* ===== Modal ===== */
        @keyframes popIn {
            from { transform: scale(0.8); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }
    </style>

    <div class="products-wrapper">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <div class="page-title">
                    <i class="fa-solid fa-boxes-stacked"></i> {{ __('messages.my_products_title') }}
                </div>
                <div class="page-subtitle">
                    {{ __('messages.manage_products_subtitle') }}
                </div>
            </div>
            <a href="{{ route('products.create') }}" class="btn-add-product">
                <i class="fa-solid fa-plus"></i> {{ __('messages.add_product') }}
            </a>
        </div>

        @if(session('success'))
            <div class="alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            @if($products->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h3>{{ __('messages.no_products_yet') }}</h3>
                    <p>{{ __('messages.no_products_yet_desc') }}</p>
                    <a href="{{ route('products.create') }}" class="btn-add-product" style="display:inline-flex;">
                        <i class="fa-solid fa-plus"></i> {{ __('messages.add_product') }}
                    </a>
                </div>
            @else
                <div style="overflow-x:auto;">
                    <table class="products-table" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
                        <thead>
                            <tr>
                                <th><i class="fa-solid fa-box me-1"></i> {{ __('messages.product_name') }}</th>
                                <th><i class="fa-solid fa-tag me-1"></i> {{ __('messages.category') }}</th>
                                <th><i class="fa-solid fa-coins me-1"></i> {{ __('messages.price') }}</th>
                                <th><i class="fa-solid fa-cubes me-1"></i> {{ __('messages.stock') }}</th>
                                <th><i class="fa-solid fa-gear me-1"></i> {{ __('messages.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>
                                    <div class="product-name-cell">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" class="product-thumb" alt="{{ $product->name }}">
                                        @else
                                            <div class="product-thumb-placeholder">
                                                <i class="fa-solid fa-image"></i>
                                            </div>
                                        @endif
                                        <span class="product-name">{{ $product->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="cat-badge">
                                        <i class="fa-solid fa-tag" style="font-size:10px;"></i>
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td>
                                    <span class="price-cell">{{ number_format($product->price, 2) }} ₪</span>
                                </td>
                                <td>
                                    <div class="stock-cell {{ $product->stock_quantity <= 5 ? 'low' : 'ok' }}">
                                        <i class="fa-solid {{ $product->stock_quantity <= 5 ? 'fa-triangle-exclamation' : 'fa-cubes' }}"></i>
                                        {{ $product->stock_quantity }}
                                        @if($product->stock_quantity <= 5)
                                            <span style="font-size:11px; color:#ef4444;">({{ __('messages.low_stock') }})</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn-edit">
                                            <i class="fa-solid fa-pen"></i> {{ __('messages.edit') }}
                                        </a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="m-0" id="delete-form-{{ $product->id }}">
                                            @csrf @method('DELETE')
                                            <button type="button" class="btn-delete" onclick="confirmDelete({{ $product->id }})">
                                                <i class="fa-solid fa-trash"></i> {{ __('messages.delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Delete Modal --}}
    <div id="deleteModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:white; border-radius:20px; padding:32px; width:380px; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.3); animation:popIn 0.3s ease; direction:rtl;">
            <div style="width:64px; height:64px; background:#fee2e2; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                <i class="fa-solid fa-trash" style="font-size:26px; color:#ef4444;"></i>
            </div>
            <h3 style="font-size:20px; font-weight:800; color:#111827; margin-bottom:8px;">{{ __('messages.delete_confirm_title') }}</h3>
            <p style="color:#6b7280; font-size:14px; margin-bottom:24px;">{{ __('messages.delete_product_msg') }}</p>
            <div style="display:flex; gap:12px; justify-content:center;">
                <button onclick="closeModal()"
                    style="padding:10px 28px; border-radius:10px; border:1.5px solid #e5e7eb; background:white; font-size:14px; font-weight:600; cursor:pointer; color:#374151; display:flex; align-items:center; gap:6px; transition:all 0.2s;"
                    onmouseover="this.style.background='#f3f4f6'"
                    onmouseout="this.style.background='white'">
                    <i class="fa-solid fa-xmark"></i> {{ __('messages.cancel') }}
                </button>
                <button onclick="submitDelete()"
                    style="padding:10px 28px; border-radius:10px; border:none; background:linear-gradient(135deg,#ef4444,#dc2626); color:white; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 3px 10px rgba(239,68,68,0.4); display:flex; align-items:center; gap:6px; transition:all 0.2s;"
                    onmouseover="this.style.transform='translateY(-2px)'"
                    onmouseout="this.style.transform='translateY(0)'">
                    <i class="fa-solid fa-trash"></i> {{ __('messages.yes_delete') }}
                </button>
            </div>
        </div>
    </div>

    <script>
        var deleteId = null;
        function confirmDelete(id) {
            deleteId = id;
            document.getElementById('deleteModal').style.display = 'flex';
        }
        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
            deleteId = null;
        }
        function submitDelete() {
            if (deleteId) {
                document.getElementById('delete-form-' + deleteId).submit();
            }
        }
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>

</x-app-layout>
