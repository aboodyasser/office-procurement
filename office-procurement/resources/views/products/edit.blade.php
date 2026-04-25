<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" dir="rtl">
            <i class="fa-solid fa-pen-to-square me-2 text-blue-600"></i> تعديل المنتج: {{ $product->name }}
        </h2>
    </x-slot>

    <style>
        * { box-sizing: border-box; }
        .form-wrapper { max-width: 860px; margin: 0 auto; padding: 32px 16px; direction: rtl; }

        /* ===== Page Header ===== */
        .page-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px; flex-wrap: wrap; gap: 12px;
        }
        .page-title { font-size: 22px; font-weight: 900; color: #111827; display: flex; align-items: center; gap: 10px; }
        .page-title i { color: #1d4ed8; }
        .page-subtitle { font-size: 13px; color: #6b7280; margin-top: 4px; }
        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 18px; background: white;
            color: #374151; border-radius: 10px; font-size: 13px; font-weight: 600;
            text-decoration: none; transition: all 0.2s;
            border: 1.5px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }
        .btn-back:hover { background: #f3f4f6; border-color: #d1d5db; }

        /* ===== Card ===== */
        .form-card {
            background: white; border-radius: 20px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.08); overflow: hidden;
        }
        .form-card-header {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            padding: 20px 28px; display: flex; align-items: center; gap: 12px;
        }
        .form-card-header-icon {
            width: 42px; height: 42px; background: rgba(255,255,255,0.15);
            border-radius: 12px; display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: white;
        }
        .form-card-header h3 { font-size: 16px; font-weight: 800; color: white; }
        .form-card-header p { font-size: 12px; color: rgba(255,255,255,0.6); margin-top: 2px; }
        .form-card-body { padding: 32px 28px; }

        /* ===== Form Fields ===== */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        @media (max-width: 640px) { .form-grid { grid-template-columns: 1fr; } }

        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }

        .form-label {
            font-size: 13px; font-weight: 700; color: #374151;
            display: flex; align-items: center; gap: 6px;
        }
        .form-label i { color: #1d4ed8; font-size: 12px; }

        .form-input {
            padding: 11px 14px; border: 1.5px solid #e5e7eb;
            border-radius: 10px; font-size: 14px; outline: none;
            transition: all 0.2s; background: #f9fafb; color: #111827;
            width: 100%;
        }
        .form-input:focus { border-color: #1d4ed8; background: white; box-shadow: 0 0 0 3px rgba(29,78,216,0.1); }

        .form-select {
            padding: 11px 14px; border: 1.5px solid #e5e7eb;
            border-radius: 10px; font-size: 14px; outline: none;
            transition: all 0.2s; background: #f9fafb; color: #111827;
            width: 100%; cursor: pointer;
        }
        .form-select:focus { border-color: #1d4ed8; background: white; box-shadow: 0 0 0 3px rgba(29,78,216,0.1); }

        /* ===== Image Upload ===== */
        .image-section {
            background: #f8faff; border-radius: 14px; padding: 20px;
            border: 1.5px dashed #bfdbfe; margin-bottom: 20px;
        }
        .image-section-title {
            font-size: 13px; font-weight: 700; color: #374151;
            display: flex; align-items: center; gap: 6px; margin-bottom: 14px;
        }
        .image-section-title i { color: #1d4ed8; }
        .image-preview-wrapper { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
        .image-preview {
            width: 80px; height: 80px; border-radius: 12px;
            object-fit: cover; border: 2px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); flex-shrink: 0;
        }
        .image-placeholder {
            width: 80px; height: 80px; border-radius: 12px;
            background: #f3f4f6; border: 2px dashed #d1d5db;
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; color: #9ca3af; font-size: 11px;
            gap: 4px; flex-shrink: 0;
        }
        .image-placeholder i { font-size: 22px; opacity: 0.4; }
        .file-input-wrapper { flex: 1; }
        .file-input-label {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 18px; background: white;
            border: 1.5px solid #bfdbfe; border-radius: 10px;
            font-size: 13px; font-weight: 600; color: #1d4ed8;
            cursor: pointer; transition: all 0.2s;
        }
        .file-input-label:hover { background: #eff6ff; border-color: #93c5fd; }
        .file-input { display: none; }
        .file-hint { font-size: 11px; color: #9ca3af; margin-top: 6px; display: flex; align-items: center; gap: 4px; }

        /* ===== Form Actions ===== */
        .form-actions {
            display: flex; gap: 12px; padding-top: 24px;
            border-top: 2px solid #f3f4f6; flex-wrap: wrap;
        }
        .btn-save {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 32px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            color: white; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 700; cursor: pointer;
            transition: all 0.2s; box-shadow: 0 3px 10px rgba(30,64,175,0.3);
        }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(30,64,175,0.4); }
        .btn-cancel {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 24px; background: white;
            color: #374151; border: 1.5px solid #e5e7eb;
            border-radius: 10px; font-size: 15px; font-weight: 600;
            text-decoration: none; transition: all 0.2s;
        }
        .btn-cancel:hover { background: #f3f4f6; }

        /* ===== Error ===== */
        .field-error { font-size: 12px; color: #ef4444; display: flex; align-items: center; gap: 4px; }
    </style>

    <div class="form-wrapper">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <div class="page-title">
                    <i class="fa-solid fa-pen-to-square"></i> تعديل المنتج
                </div>
                <div class="page-subtitle">قم بتعديل بيانات المنتج ثم احفظ التغييرات</div>
            </div>
            <a href="{{ route('products.index') }}" class="btn-back">
                <i class="fa-solid fa-arrow-right"></i> العودة للمنتجات
            </a>
        </div>

        <div class="form-card">
            {{-- Card Header --}}
            <div class="form-card-header">
                <div class="form-card-header-icon">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3>تعديل: {{ $product->name }}</h3>
                    <p>عدّل البيانات التي تريد تغييرها</p>
                </div>
            </div>

            {{-- Form --}}
            <div class="form-card-body">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="form-grid">
                        {{-- Name --}}
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-box"></i> اسم المنتج
                            </label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                                class="form-input" placeholder="مثال: ورق A4" required>
                            @error('name')
                                <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Category --}}
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-tag"></i> التصنيف
                            </label>
                            <select name="category_id" class="form-select" required>
                                <option value="">اختر تصنيفاً...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Price --}}
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-coins"></i> السعر (₪)
                            </label>
                            <input type="number" step="0.01" name="price"
                                value="{{ old('price', $product->price) }}"
                                class="form-input" placeholder="0.00" required>
                            @error('price')
                                <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Stock --}}
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-cubes"></i> الكمية المتوفرة
                            </label>
                            <input type="number" name="stock_quantity"
                                value="{{ old('stock_quantity', $product->stock_quantity) }}"
                                class="form-input" placeholder="0" required>
                            @error('stock_quantity')
                                <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Image Upload --}}
                    <div class="image-section">
                        <div class="image-section-title">
                            <i class="fa-solid fa-image"></i> صورة المنتج
                        </div>
                        <div class="image-preview-wrapper">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="image-preview" alt="{{ $product->name }}" id="imgPreview">
                            @else
                                <div class="image-placeholder" id="imgPlaceholder">
                                    <i class="fa-solid fa-image"></i>
                                    لا توجد
                                </div>
                            @endif
                            <div class="file-input-wrapper">
                                <label class="file-input-label" for="imageInput">
                                    <i class="fa-solid fa-upload"></i> اختر صورة جديدة
                                </label>
                                <input type="file" name="image" id="imageInput" class="file-input" accept="image/*">
                                <div class="file-hint">
                                    <i class="fa-solid fa-circle-info"></i>
                                    JPG, PNG, WEBP — بحد أقصى 2MB
                                </div>
                                <div id="fileName" style="font-size:12px; color:#1d4ed8; margin-top:6px; display:none;"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="form-actions">
                        <button type="submit" class="btn-save">
                            <i class="fa-solid fa-floppy-disk"></i> حفظ التعديلات
                        </button>
                        <a href="{{ route('products.index') }}" class="btn-cancel">
                            <i class="fa-solid fa-xmark"></i> إلغاء
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('imageInput').addEventListener('change', function(e) {
            var file = e.target.files[0];
            if (!file) return;

            document.getElementById('fileName').style.display = 'block';
            document.getElementById('fileName').innerHTML = '<i class="fa-solid fa-file-image me-1"></i>' + file.name;

            var reader = new FileReader();
            reader.onload = function(ev) {
                var preview = document.getElementById('imgPreview');
                var placeholder = document.getElementById('imgPlaceholder');

                if (preview) {
                    preview.src = ev.target.result;
                } else if (placeholder) {
                    placeholder.outerHTML = '<img src="' + ev.target.result + '" class="image-preview" id="imgPreview">';
                }
            };
            reader.readAsDataURL(file);
        });
    </script>

</x-app-layout>
