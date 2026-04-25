<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
            <i class="fa-solid fa-plus me-2 text-blue-600"></i> {{ __('messages.add_product_title') }}
        </h2>
    </x-slot>

    <style>
        * { box-sizing: border-box; }
        .form-wrapper { max-width: 860px; margin: 0 auto; padding: 32px 16px; direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .page-title { font-size: 22px; font-weight: 900; color: #111827; display: flex; align-items: center; gap: 10px; }
        .page-title i { color: #1d4ed8; }
        .page-subtitle { font-size: 13px; color: #6b7280; margin-top: 4px; }
        .btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; background: white; color: #374151; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; transition: all 0.2s; border: 1.5px solid #e5e7eb; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
        .btn-back:hover { background: #f3f4f6; border-color: #d1d5db; }
        .form-card { background: white; border-radius: 20px; box-shadow: 0 2px 16px rgba(0,0,0,0.08); overflow: hidden; }
        .form-card-header { background: linear-gradient(135deg, #0f172a, #1e3a8a); padding: 20px 28px; display: flex; align-items: center; gap: 12px; }
        .form-card-header-icon { width: 42px; height: 42px; background: rgba(255,255,255,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; color: white; }
        .form-card-header h3 { font-size: 16px; font-weight: 800; color: white; }
        .form-card-header p { font-size: 12px; color: rgba(255,255,255,0.6); margin-top: 2px; }
        .form-card-body { padding: 32px 28px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        @media (max-width: 640px) { .form-grid { grid-template-columns: 1fr; } }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-label { font-size: 13px; font-weight: 700; color: #374151; display: flex; align-items: center; gap: 6px; }
        .form-label i { color: #1d4ed8; font-size: 12px; }
        .form-label .required { color: #ef4444; margin-right: 2px; }
        .form-input { padding: 11px 14px; border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; transition: all 0.2s; background: #f9fafb; color: #111827; width: 100%; }
        .form-input:focus { border-color: #1d4ed8; background: white; box-shadow: 0 0 0 3px rgba(29,78,216,0.1); }
        .form-select { padding: 11px 14px; border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; transition: all 0.2s; background: #f9fafb; color: #111827; width: 100%; cursor: pointer; }
        .form-select:focus { border-color: #1d4ed8; background: white; box-shadow: 0 0 0 3px rgba(29,78,216,0.1); }
        .form-textarea { padding: 11px 14px; border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; transition: all 0.2s; background: #f9fafb; color: #111827; width: 100%; resize: vertical; min-height: 100px; font-family: inherit; }
        .form-textarea:focus { border-color: #1d4ed8; background: white; box-shadow: 0 0 0 3px rgba(29,78,216,0.1); }
        .image-section { background: #f8faff; border-radius: 14px; padding: 20px; border: 1.5px dashed #bfdbfe; margin-bottom: 20px; }
        .image-section-title { font-size: 13px; font-weight: 700; color: #374151; display: flex; align-items: center; gap: 6px; margin-bottom: 14px; }
        .image-section-title i { color: #1d4ed8; }
        .image-upload-area { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 32px; border: 2px dashed #bfdbfe; border-radius: 12px; background: white; cursor: pointer; transition: all 0.2s; text-align: center; }
        .image-upload-area:hover { border-color: #1d4ed8; background: #eff6ff; }
        .image-upload-area i { font-size: 36px; color: #93c5fd; margin-bottom: 10px; }
        .image-upload-area h4 { font-size: 14px; font-weight: 700; color: #374151; margin-bottom: 4px; }
        .image-upload-area p { font-size: 12px; color: #9ca3af; }
        .image-upload-area span { color: #1d4ed8; font-weight: 600; }
        .file-input { display: none; }
        .image-preview-wrapper { display: flex; align-items: center; gap: 16px; margin-top: 14px; display: none; }
        .image-preview { width: 70px; height: 70px; border-radius: 10px; object-fit: cover; border: 2px solid #bfdbfe; }
        .file-name { font-size: 13px; color: #1d4ed8; font-weight: 600; display: flex; align-items: center; gap: 6px; }
        .success-box { background: #d1fae5; color: #065f46; padding: 12px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; }
        .errors-box { background: #fee2e2; border: 1px solid #fecaca; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; }
        .errors-box ul { list-style: none; display: flex; flex-direction: column; gap: 4px; }
        .errors-box li { font-size: 13px; color: #b91c1c; display: flex; align-items: center; gap: 6px; }
        .field-error { font-size: 12px; color: #ef4444; display: flex; align-items: center; gap: 4px; }
        .form-actions { display: flex; gap: 12px; padding-top: 24px; border-top: 2px solid #f3f4f6; flex-wrap: wrap; }
        .btn-save { display: inline-flex; align-items: center; gap: 8px; padding: 12px 32px; background: linear-gradient(135deg, #1e40af, #3b82f6); color: white; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 3px 10px rgba(30,64,175,0.3); }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(30,64,175,0.4); }
        .btn-cancel { display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: white; color: #374151; border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.2s; }
        .btn-cancel:hover { background: #f3f4f6; }
    </style>

    <div class="form-wrapper">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <div class="page-title">
                    <i class="fa-solid fa-plus"></i> {{ __('messages.add_product_title') }}
                </div>
                <div class="page-subtitle">{{ __('messages.add_product_subtitle') }}</div>
            </div>
            <a href="{{ route('products.index') }}" class="btn-back">
                <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i> {{ __('messages.back_to_products') }}
            </a>
        </div>

        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-icon">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h3>{{ __('messages.new_product') }}</h3>
                    <p>{{ __('messages.add_product_desc') }}</p>
                </div>
            </div>

            <div class="form-card-body">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Success --}}
                    @if(session('success'))
                        <div class="success-box alert-success">
                            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                        </div>
                    @endif

                    {{-- Errors --}}
                    @if($errors->any())
                        <div class="errors-box">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li><i class="fa-solid fa-circle-exclamation"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-grid">
                        {{-- Name AR --}}
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-box"></i> {{ __('messages.product_name') }} <span class="required">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="form-input" placeholder="{{ __('messages.product_name_ph') }}" required>
                            @error('name')
                                <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Name EN --}}
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-box"></i> {{ __('messages.product_name_en') }}
                            </label>
                            <input type="text" name="name_en" value="{{ old('name_en') }}"
                                class="form-input" placeholder="e.g. A4 Paper, Ballpoint Pens...">
                            @error('name_en')
                                <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Category --}}
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-tag"></i> {{ __('messages.category') }} <span class="required">*</span>
                            </label>
                            <select name="category_id" class="form-select" required>
                                <option value="" disabled selected>{{ __('messages.choose_category') }}</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                <i class="fa-solid fa-coins"></i> {{ __('messages.price') }} <span class="required">*</span>
                            </label>
                            <input type="number" step="1" name="price" value="{{ old('price') }}"
                                class="form-input" placeholder="0" min="0" required>
                            @error('price')
                                <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Stock --}}
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-cubes"></i> {{ __('messages.stock') }} <span class="required">*</span>
                            </label>
                            <input type="number" name="stock_quantity" value="{{ old('stock_quantity') }}"
                                class="form-input" placeholder="0" min="0" required>
                            @error('stock_quantity')
                                <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="form-group full">
                            <label class="form-label">
                                <i class="fa-solid fa-align-right"></i> {{ __('messages.description') }}
                            </label>
                            <textarea name="description" class="form-textarea"
                                placeholder="{{ __('messages.description_ph') }}">{{ old('description') }}</textarea>
                            @error('description')
                                <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Image Upload --}}
                    <div class="image-section">
                        <div class="image-section-title">
                            <i class="fa-solid fa-image"></i> {{ __('messages.product_image') }}
                        </div>
                        <label for="imageInput">
                            <div class="image-upload-area" id="uploadArea">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <h4>{{ __('messages.upload_hint') }} <span>{{ __('messages.browse_files') }}</span></h4>
                                <p>{{ __('messages.upload_types') }}</p>
                            </div>
                        </label>
                        <input type="file" name="image" id="imageInput" class="file-input" accept="image/*">
                        <div class="image-preview-wrapper" id="previewWrapper">
                            <img id="imgPreview" class="image-preview" src="" alt="">
                            <div class="file-name" id="fileName"></div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="form-actions">
                        <button type="submit" class="btn-save">
                            <i class="fa-solid fa-floppy-disk"></i> {{ __('messages.save_product') }}
                        </button>
                        <a href="{{ route('products.index') }}" class="btn-cancel">
                            <i class="fa-solid fa-xmark"></i> {{ __('messages.cancel') }}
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

            var reader = new FileReader();
            reader.onload = function(ev) {
                document.getElementById('imgPreview').src = ev.target.result;
                document.getElementById('fileName').innerHTML = '<i class="fa-solid fa-file-image me-1"></i>' + file.name;
                document.getElementById('previewWrapper').style.display = 'flex';
                document.getElementById('uploadArea').style.borderColor = '#1d4ed8';
                document.getElementById('uploadArea').style.background = '#eff6ff';
            };
            reader.readAsDataURL(file);
        });
    </script>

</x-app-layout>
