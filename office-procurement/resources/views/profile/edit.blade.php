<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
            <i class="fa-solid fa-user me-2 text-blue-600"></i>
            {{ app()->getLocale() == 'ar' ? 'الملف الشخصي' : 'Profile' }}
        </h2>
    </x-slot>

    <style>
        * { box-sizing: border-box; }
        .profile-wrapper {
            max-width: 900px;
            margin: 0 auto;
            padding: 32px 16px;
            direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
        }

        /* Hero Banner */
        .profile-hero {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            border-radius: 20px;
            padding: 32px;
            display: flex;
            align-items: center;
            gap: 24px;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
        }
        .profile-hero::before {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
            top: -100px; right: -80px;
        }
        .profile-avatar {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px; color: white;
            border: 3px solid rgba(255,255,255,0.2);
            flex-shrink: 0;
        }
        .profile-hero-info h2 {
            font-size: 24px; font-weight: 900; color: white; margin: 0 0 4px;
        }
        .profile-hero-info p {
            font-size: 14px; color: rgba(255,255,255,0.6); margin: 0;
            display: flex; align-items: center; gap: 6px;
        }

        /* Section Card */
        .profile-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            overflow: hidden;
            margin-bottom: 24px;
        }
        .profile-card-header {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            padding: 18px 28px;
            display: flex; align-items: center; gap: 12px;
        }
        .profile-card-header-icon {
            width: 38px; height: 38px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; color: white;
        }
        .profile-card-header h3 { font-size: 15px; font-weight: 800; color: white; margin: 0; }
        .profile-card-header p  { font-size: 12px; color: rgba(255,255,255,0.6); margin: 2px 0 0; }
        .profile-card-body { padding: 28px; }

        /* Form Elements */
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-size: 13px; font-weight: 700; color: #374151;
            margin-bottom: 6px;
            display: flex; align-items: center; gap: 6px;
        }
        .form-label i { color: #1d4ed8; font-size: 12px; }
        .form-input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            background: #f9fafb;
            color: #111827;
            outline: none;
            transition: all 0.2s;
        }
        .form-input:focus {
            border-color: #1d4ed8;
            background: white;
            box-shadow: 0 0 0 3px rgba(29,78,216,0.1);
        }
        .field-error {
            font-size: 12px; color: #ef4444;
            display: flex; align-items: center; gap: 4px;
            margin-top: 4px;
        }

        /* Buttons */
        .btn-save {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 11px 28px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            color: white; border: none; border-radius: 10px;
            font-size: 14px; font-weight: 700; cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 3px 10px rgba(30,64,175,0.3);
        }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(30,64,175,0.4); }

        .btn-danger {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 11px 28px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white; border: none; border-radius: 10px;
            font-size: 14px; font-weight: 700; cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 3px 10px rgba(239,68,68,0.3);
        }
        .btn-danger:hover { transform: translateY(-2px); }

        .btn-cancel {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 11px 24px;
            background: white; color: #374151;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px; font-size: 14px; font-weight: 600;
            cursor: pointer; transition: all 0.2s; text-decoration: none;
        }
        .btn-cancel:hover { background: #f3f4f6; }

        /* Alert */
        .alert-success {
            background: #d1fae5; color: #065f46;
            padding: 12px 18px; border-radius: 10px;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
            font-size: 14px; font-weight: 600;
            border: 1px solid #a7f3d0;
        }

        /* Delete Warning */
        .delete-warning {
            background: #fef3c7; border: 1px solid #fde68a;
            border-radius: 12px; padding: 14px 18px;
            margin-bottom: 20px;
            display: flex; align-items: flex-start; gap: 10px;
            font-size: 13px; color: #92400e;
        }

        /* Modal */
        @keyframes popIn {
            from { transform: scale(0.8); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }
    </style>

    <div class="profile-wrapper">

        {{-- Hero --}}
        <div class="profile-hero">
            <div class="profile-avatar">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="profile-hero-info">
                <h2>{{ Auth::user()->name }}</h2>
                <p><i class="fa-solid fa-envelope"></i> {{ Auth::user()->email }}</p>
            </div>
        </div>

        {{-- Update Profile Info --}}
        <div class="profile-card">
            <div class="profile-card-header">
                <div class="profile-card-header-icon">
                    <i class="fa-solid fa-user-pen"></i>
                </div>
                <div>
                    <h3>{{ app()->getLocale() == 'ar' ? 'تعديل المعلومات الشخصية' : 'Update Profile Information' }}</h3>
                    <p>{{ app()->getLocale() == 'ar' ? 'عدّل اسمك وبريدك الإلكتروني' : 'Update your name and email address' }}</p>
                </div>
            </div>
            <div class="profile-card-body">
                @if(session('status') === 'profile-updated')
                    <div class="alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ app()->getLocale() == 'ar' ? 'تم تحديث الملف الشخصي بنجاح!' : 'Profile updated successfully!' }}
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('patch')

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fa-solid fa-user"></i>
                            {{ app()->getLocale() == 'ar' ? 'الاسم' : 'Name' }}
                        </label>
                        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                            class="form-input" required>
                        @error('name')
                            <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fa-solid fa-envelope"></i>
                            {{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني' : 'Email' }}
                        </label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                            class="form-input" required>
                        @error('email')
                            <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div style="display:flex; gap:12px; margin-top:24px; padding-top:20px; border-top:2px solid #f3f4f6;">
                        <button type="submit" class="btn-save">
                            <i class="fa-solid fa-floppy-disk"></i>
                            {{ app()->getLocale() == 'ar' ? 'حفظ التغييرات' : 'Save Changes' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Update Password --}}
        <div class="profile-card">
            <div class="profile-card-header">
                <div class="profile-card-header-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div>
                    <h3>{{ app()->getLocale() == 'ar' ? 'تغيير كلمة المرور' : 'Update Password' }}</h3>
                    <p>{{ app()->getLocale() == 'ar' ? 'تأكد من استخدام كلمة مرور قوية' : 'Use a strong and secure password' }}</p>
                </div>
            </div>
            <div class="profile-card-body">
                @if(session('status') === 'password-updated')
                    <div class="alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ app()->getLocale() == 'ar' ? 'تم تغيير كلمة المرور بنجاح!' : 'Password updated successfully!' }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf @method('put')

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fa-solid fa-lock"></i>
                            {{ app()->getLocale() == 'ar' ? 'كلمة المرور الحالية' : 'Current Password' }}
                        </label>
                        <input type="password" name="current_password" class="form-input" required>
                        @error('current_password')
                            <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fa-solid fa-key"></i>
                            {{ app()->getLocale() == 'ar' ? 'كلمة المرور الجديدة' : 'New Password' }}
                        </label>
                        <input type="password" name="password" class="form-input" required>
                        @error('password')
                            <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fa-solid fa-key"></i>
                            {{ app()->getLocale() == 'ar' ? 'تأكيد كلمة المرور' : 'Confirm Password' }}
                        </label>
                        <input type="password" name="password_confirmation" class="form-input" required>
                        @error('password_confirmation')
                            <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div style="display:flex; gap:12px; margin-top:24px; padding-top:20px; border-top:2px solid #f3f4f6;">
                        <button type="submit" class="btn-save">
                            <i class="fa-solid fa-lock"></i>
                            {{ app()->getLocale() == 'ar' ? 'تحديث كلمة المرور' : 'Update Password' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Delete Account --}}
        <div class="profile-card">
            <div class="profile-card-header" style="background: linear-gradient(135deg, #7f1d1d, #ef4444);">
                <div class="profile-card-header-icon">
                    <i class="fa-solid fa-trash"></i>
                </div>
                <div>
                    <h3>{{ app()->getLocale() == 'ar' ? 'حذف الحساب' : 'Delete Account' }}</h3>
                    <p>{{ app()->getLocale() == 'ar' ? 'هذا الإجراء لا يمكن التراجع عنه' : 'This action cannot be undone' }}</p>
                </div>
            </div>
            <div class="profile-card-body">
                <div class="delete-warning">
                    <i class="fa-solid fa-triangle-exclamation" style="color:#d97706; margin-top:2px;"></i>
                    <span>
                        {{ app()->getLocale() == 'ar'
                            ? 'بعد حذف حسابك، سيتم حذف جميع بياناتك نهائياً. تأكد من تنزيل أي معلومات تريد الاحتفاظ بها قبل المتابعة.'
                            : 'Once your account is deleted, all data will be permanently removed. Please download any information you wish to keep before proceeding.' }}
                    </span>
                </div>

                <button onclick="document.getElementById('deleteModal').style.display='flex'" class="btn-danger">
                    <i class="fa-solid fa-trash"></i>
                    {{ app()->getLocale() == 'ar' ? 'حذف حسابي' : 'Delete My Account' }}
                </button>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div id="deleteModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:white; border-radius:20px; padding:32px; width:400px; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.3); animation:popIn 0.3s ease; direction:{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};">
            <div style="width:64px; height:64px; background:#fee2e2; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                <i class="fa-solid fa-trash" style="font-size:26px; color:#ef4444;"></i>
            </div>
            <h3 style="font-size:20px; font-weight:800; color:#111827; margin-bottom:8px;">
                {{ app()->getLocale() == 'ar' ? 'هل أنت متأكد؟' : 'Are you sure?' }}
            </h3>
            <p style="color:#6b7280; font-size:14px; margin-bottom:24px;">
                {{ app()->getLocale() == 'ar' ? 'سيتم حذف حسابك نهائياً ولا يمكن التراجع.' : 'Your account will be permanently deleted.' }}
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf @method('delete')
                <div class="form-group">
                    <input type="password" name="password" class="form-input"
                        placeholder="{{ app()->getLocale() == 'ar' ? 'أدخل كلمة المرور للتأكيد' : 'Enter password to confirm' }}"
                        required>
                    @error('password', 'userDeletion')
                        <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>
                <div style="display:flex; gap:12px; justify-content:center; margin-top:16px;">
                    <button type="button" onclick="document.getElementById('deleteModal').style.display='none'"
                        class="btn-cancel">
                        <i class="fa-solid fa-xmark"></i>
                        {{ app()->getLocale() == 'ar' ? 'إلغاء' : 'Cancel' }}
                    </button>
                    <button type="submit" class="btn-danger">
                        <i class="fa-solid fa-trash"></i>
                        {{ app()->getLocale() == 'ar' ? 'نعم، احذف' : 'Yes, Delete' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>
