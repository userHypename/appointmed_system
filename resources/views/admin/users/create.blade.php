<x-app-layout>

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="cuf-header-icon">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Add New User</h5>
                    <small class="text-muted">Create a new account and profile</small>
                </div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="cuf-btn-back">
                <i class="bi bi-arrow-left"></i> Back to Users
            </a>
        </div>
    </x-slot>

    <style>
        /* Header icon */
        .cuf-header-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            background: #EFF6FF;
            color: #2563EB;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        /* Back button */
        .cuf-btn-back {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 16px;
            border-radius: 999px;
            border: 1px solid #E2E8F0;
            background: #fff;
            color: #475569;
            font-size: 0.85rem; font-weight: 500;
            text-decoration: none;
            transition: all .15s;
        }
        .cuf-btn-back:hover { background: #F1F5F9; color: #0F172A; border-color: #CBD5E1; }

        /* Card shell */
        .cuf-card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
            overflow: hidden;
        }

        /* Section strips */
        .cuf-section {
            padding: 28px 32px;
            border-bottom: 1px solid #E2E8F0;
        }
        .cuf-section:last-child { border-bottom: none; }

        .cuf-role-strip {
            padding: 22px 32px;
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
        }

        /* Section heading */
        .cuf-section-heading {
            display: flex; align-items: center; gap: 9px;
            margin-bottom: 20px;
        }
        .cuf-section-heading .cuf-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #2563EB;
            flex-shrink: 0;
        }
        .cuf-section-heading span {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #475569;
        }

        /* Role radio pills */
        .cuf-role-pills { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px; }
        .cuf-role-pill input[type="radio"] { display: none; }
        .cuf-role-pill label {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 20px;
            border: 1.5px solid #E2E8F0;
            border-radius: 10px;
            background: #fff;
            color: #475569;
            font-size: 0.88rem; font-weight: 500;
            cursor: pointer;
            transition: all .15s;
            user-select: none;
            margin: 0;
        }
        .cuf-role-pill label i { opacity: .55; font-size: 1rem; }
        .cuf-role-pill input:checked + label {
            border-color: #2563EB;
            background: #EFF6FF;
            color: #2563EB;
        }
        .cuf-role-pill input:checked + label i { opacity: 1; }
        .cuf-role-pill label:hover { border-color: #93C5FD; background: #EFF6FF; }

        /* Custom form label */
        .cuf-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 5px;
            letter-spacing: .02em;
        }
        .cuf-label .req { color: #EF4444; margin-left: 2px; }

        /* Override Bootstrap form-control and form-select */
        .cuf-wrap .form-control,
        .cuf-wrap .form-select {
            border: 1.5px solid #E2E8F0 !important;
            border-radius: 6px !important;
            padding: 9px 13px !important;
            font-size: 0.9rem !important;
            color: #0F172A !important;
            background-color: #fff !important;
            box-shadow: none !important;
            transition: border-color .15s, box-shadow .15s !important;
            height: auto !important;
        }
        .cuf-wrap .form-control:focus,
        .cuf-wrap .form-select:focus {
            border-color: #2563EB !important;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1) !important;
        }
        .cuf-wrap .form-control.is-invalid,
        .cuf-wrap .form-select.is-invalid {
            border-color: #EF4444 !important;
            background-color: #FEF2F2 !important;
        }
        .cuf-wrap .form-control::placeholder { color: #94A3B8; }

        /* Input group reskin */
        .cuf-wrap .input-group-text {
            background: #F1F5F9 !important;
            border: 1.5px solid #E2E8F0 !important;
            color: #475569 !important;
            font-size: 0.88rem !important;
            font-weight: 500;
            border-radius: 6px 0 0 6px !important;
        }
        .cuf-wrap .input-group .form-control:not(:first-child) {
            border-left: none !important;
            border-radius: 0 6px 6px 0 !important;
        }
        .cuf-wrap .input-group .form-control:only-child {
            border-radius: 6px !important;
        }
        /* suffix (cm/kg) */
        .cuf-wrap .input-group .input-group-text:last-child {
            border-radius: 0 6px 6px 0 !important;
            border-left: none !important;
        }
        .cuf-wrap .input-group .form-control:not(:last-child) {
            border-radius: 6px 0 0 6px !important;
            border-right: none !important;
        }

        /* Eye-toggle */
        .cuf-eye-btn {
            background: #F1F5F9;
            border: 1.5px solid #E2E8F0;
            border-left: none;
            border-radius: 0 6px 6px 0;
            padding: 0 12px;
            cursor: pointer;
            color: #94A3B8;
            line-height: 1;
            transition: color .15s;
        }
        .cuf-eye-btn:hover { color: #475569; }

        /* Service card */
        .cuf-service-card {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 12px;
        }
        .cuf-service-head {
            display: flex; align-items: center; justify-content: space-between;
            padding: 9px 14px;
            background: #F1F5F9;
            border-bottom: 1px solid #E2E8F0;
        }
        .cuf-service-head .lbl {
            font-size: 0.78rem; font-weight: 600; color: #475569;
            display: flex; align-items: center; gap: 6px;
        }
        .cuf-service-body { padding: 14px 14px 16px; }

        .cuf-btn-remove {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px;
            border: 1px solid #FCA5A5;
            border-radius: 6px;
            background: #FEF2F2;
            color: #DC2626;
            font-size: 0.75rem; font-weight: 500;
            cursor: pointer;
            transition: background .15s;
            line-height: 1.5;
        }
        .cuf-btn-remove:hover { background: #FEE2E2; }

        .cuf-services-empty {
            text-align: center;
            padding: 32px 0;
            color: #94A3B8;
        }
        .cuf-services-empty i { font-size: 1.8rem; display: block; margin-bottom: 8px; opacity: .35; }
        .cuf-services-empty small { font-size: 0.82rem; }

        .cuf-btn-add-service {
            display: flex; align-items: center; justify-content: center; gap: 7px;
            width: 100%;
            padding: 9px;
            border: 1.5px dashed #BFDBFE;
            border-radius: 8px;
            background: #EFF6FF;
            color: #2563EB;
            font-size: 0.85rem; font-weight: 600;
            cursor: pointer;
            margin-top: 4px;
            transition: border-style .1s, background .15s;
        }
        .cuf-btn-add-service:hover { border-style: solid; background: #DBEAFE; }

        /* Alert */
        .cuf-alert-error {
            display: flex; align-items: flex-start; gap: 9px;
            padding: 11px 15px;
            background: #FEF2F2;
            border: 1px solid #FCA5A5;
            border-radius: 8px;
            color: #B91C1C;
            font-size: 0.86rem;
        }

        /* Footer */
        .cuf-footer {
            padding: 20px 32px;
            background: #F8FAFC;
            border-top: 1px solid #E2E8F0;
            display: flex; align-items: center; gap: 10px;
        }
        .cuf-btn-submit {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 10px 26px;
            background: #2563EB;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem; font-weight: 600;
            cursor: pointer;
            transition: background .15s, transform .1s;
        }
        .cuf-btn-submit:hover  { background: #1D4ED8; }
        .cuf-btn-submit:active { transform: scale(.98); }

        .cuf-btn-cancel {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 10px 20px;
            background: transparent;
            color: #475569;
            border: 1.5px solid #E2E8F0;
            border-radius: 8px;
            font-size: 0.9rem; font-weight: 500;
            text-decoration: none;
            transition: all .15s;
        }
        .cuf-btn-cancel:hover { background: #F1F5F9; color: #0F172A; }
        /* ── Barangay Combobox ── */
        .cuf-combo-wrap {
            position: relative;
        }
        .cuf-combo-field {
            display: flex;
            align-items: center;
            border: 1.5px solid #E2E8F0;
            border-radius: 6px;
            background: #fff;
            padding: 0 12px;
            gap: 8px;
            transition: border-color .15s, box-shadow .15s;
        }
        .cuf-combo-wrap.open .cuf-combo-field,
        .cuf-combo-field:focus-within {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }
        .cuf-combo-wrap.is-invalid .cuf-combo-field {
            border-color: #EF4444;
            background: #FEF2F2;
        }
        .cuf-combo-icon {
            color: #94A3B8;
            font-size: 0.8rem;
            flex-shrink: 0;
        }
        .cuf-combo-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            font-size: 0.9rem;
            color: #0F172A;
            padding: 9px 0;
        }
        .cuf-combo-input::placeholder { color: #94A3B8; }
        .cuf-combo-chevron {
            color: #94A3B8;
            font-size: 0.75rem;
            flex-shrink: 0;
            transition: transform .2s;
        }
        .cuf-combo-wrap.open .cuf-combo-chevron { transform: rotate(180deg); }

        .cuf-combo-list {
            position: absolute;
            top: calc(100% + 4px);
            left: 0; right: 0;
            background: #fff;
            border: 1.5px solid #E2E8F0;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0,0,0,.08);
            max-height: 220px;
            overflow-y: auto;
            z-index: 999;
            margin: 0; padding: 4px 0;
            list-style: none;
        }
        .cuf-combo-list li {
            padding: 8px 14px;
            font-size: 0.88rem;
            color: #0F172A;
            cursor: pointer;
            transition: background .1s;
        }
        .cuf-combo-list li:hover,
        .cuf-combo-list li.active {
            background: #EFF6FF;
            color: #2563EB;
        }
        .cuf-combo-list li.no-results {
            color: #94A3B8;
            cursor: default;
            font-size: 0.82rem;
            text-align: center;
            padding: 12px;
        }
        .cuf-combo-list li.no-results:hover { background: transparent; color: #94A3B8; }

        /* ── Auto-fill fields (read-only) ── */
        .cuf-autofill-field { position: relative; }
        .cuf-autofill-field i {
            position: absolute;
            left: 11px; top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 0.8rem;
            pointer-events: none;
        }
        .cuf-autofill-field .form-control {
            padding-left: 30px !important;
            background: #F8FAFC !important;
            color: #475569 !important;
            cursor: default;
        }
        .cuf-autofill-field .form-control.filled {
            background: #F0FDF4 !important;
            color: #15803D !important;
            border-color: #BBF7D0 !important;
        }
    </style>

    <div class="row justify-content-center cuf-wrap">
        <div class="col-lg-9 col-xl-8">

            @if($errors->any())
            <div class="cuf-alert-error mb-3">
                <i class="bi bi-exclamation-triangle-fill" style="flex-shrink:0; margin-top:1px;"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <div class="cuf-card">
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    {{-- ── ROLE ── --}}
                    <div class="cuf-role-strip">
                        <label class="cuf-label">Account Role <span class="req">*</span></label>
                        <div class="cuf-role-pills">
                            <div class="cuf-role-pill">
                                <input type="radio" id="role_admin" name="role" value="admin"
                                    {{ old('role')==='admin' ? 'checked' : '' }}
                                    onchange="handleRoleChange(this.value)">
                                <label for="role_admin">
                                    <i class="bi bi-shield-check"></i> Admin
                                </label>
                            </div>
                            <div class="cuf-role-pill">
                                <input type="radio" id="role_patient" name="role" value="patient"
                                    {{ old('role')==='patient' ? 'checked' : '' }}
                                    onchange="handleRoleChange(this.value)">
                                <label for="role_patient">
                                    <i class="bi bi-person-heart"></i> Patient
                                </label>
                            </div>
                            <div class="cuf-role-pill">
                                <input type="radio" id="role_doctor" name="role" value="doctor"
                                    {{ old('role')==='doctor' ? 'checked' : '' }}
                                    onchange="handleRoleChange(this.value)">
                                <label for="role_doctor">
                                    <i class="bi bi-hospital"></i> Doctor
                                </label>
                            </div>
                        </div>
                        @error('role') <div class="invalid-feedback d-block mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- ── PERSONAL INFORMATION ── --}}
                    <div class="cuf-section">
                        <div class="cuf-section-heading">
                            <div class="cuf-dot"></div>
                            <span>Personal Information</span>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="cuf-label">First Name <span class="req">*</span></label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}"
                                    class="form-control @error('first_name') is-invalid @enderror"
                                    placeholder="Juan" required>
                                @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="cuf-label">Middle Name</label>
                                <input type="text" name="middle_name" value="{{ old('middle_name') }}"
                                    class="form-control @error('middle_name') is-invalid @enderror"
                                    placeholder="Optional">
                                @error('middle_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="cuf-label">Last Name <span class="req">*</span></label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}"
                                    class="form-control @error('last_name') is-invalid @enderror"
                                    placeholder="Dela Cruz" required>
                                @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="cuf-label">Gender <span class="req">*</span></label>
                                <select name="gender"
                                    class="form-select @error('gender') is-invalid @enderror" required>
                                    <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Select gender…</option>
                                    <option value="male"   {{ old('gender')==='male'   ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender')==='female' ? 'selected' : '' }}>Female</option>
                                    <option value="other"  {{ old('gender')==='other'  ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="cuf-label">Contact Number <span class="req">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="text" name="contact_number" value="{{ old('contact_number') }}"
                                        class="form-control @error('contact_number') is-invalid @enderror"
                                        placeholder="09XX XXX XXXX" required>
                                </div>
                                @error('contact_number') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- ── DOCTOR: SPECIALTY ── --}}
                    <div class="cuf-section" id="specialtyField"
                        style="{{ old('role') === 'doctor' ? '' : 'display:none;' }}">
                        <div class="cuf-section-heading">
                            <div class="cuf-dot"></div>
                            <span>Professional Details</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="cuf-label">Specialty <span class="req">*</span></label>
                                <input type="text" name="specialty" value="{{ old('specialty') }}"
                                    class="form-control @error('specialty') is-invalid @enderror"
                                    placeholder="e.g. Cardiology, Pediatrics, General Practice…">
                                @error('specialty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- ── DOCTOR: SERVICES ── --}}
                    <div class="cuf-section" id="servicesSection"
                        style="{{ old('role') === 'doctor' ? '' : 'display:none;' }}">
                        <div class="cuf-section-heading">
                            <div class="cuf-dot"></div>
                            <span>Services Offered</span>
                        </div>
                        <p class="text-muted mb-3" style="font-size:.82rem; margin-top:-12px; padding-left:16px;">
                            Add the services this doctor provides
                        </p>

                        @if($errors->has('services.*'))
                        <div class="cuf-alert-error mb-3">
                            <i class="bi bi-exclamation-triangle-fill" style="flex-shrink:0;"></i>
                            <span>Please check the service fields below.</span>
                        </div>
                        @endif

                        <div id="servicesContainer">
                            @if(old('services'))
                                @foreach(old('services') as $i => $svc)
                                <div class="cuf-service-card service-row">
                                    <div class="cuf-service-head">
                                        <span class="lbl">
                                            <i class="bi bi-clipboard2-pulse"></i>
                                            Service {{ $i + 1 }}
                                        </span>
                                        <button type="button" class="cuf-btn-remove"
                                            onclick="removeServiceRow(this)">
                                            <i class="bi bi-trash"></i> Remove
                                        </button>
                                    </div>
                                    <div class="cuf-service-body">
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <label class="cuf-label">Service Name <span class="req">*</span></label>
                                                <input type="text" name="services[{{ $i }}][name]"
                                                    value="{{ $svc['name'] ?? '' }}"
                                                    class="form-control @error('services.'.$i.'.name') is-invalid @enderror"
                                                    placeholder="e.g. General Consultation" required>
                                                @error('services.'.$i.'.name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="cuf-label">Price</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">₱</span>
                                                    <input type="number" name="services[{{ $i }}][price]"
                                                        value="{{ $svc['price'] ?? '' }}"
                                                        class="form-control @error('services.'.$i.'.price') is-invalid @enderror"
                                                        placeholder="0.00" step="0.01" min="0">
                                                </div>
                                                @error('services.'.$i.'.price')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="cuf-label">Description</label>
                                                <textarea name="services[{{ $i }}][description]"
                                                    class="form-control @error('services.'.$i.'.description') is-invalid @enderror"
                                                    rows="2" style="resize:vertical;"
                                                    placeholder="Brief description of this service…">{{ $svc['description'] ?? '' }}</textarea>
                                                @error('services.'.$i.'.description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div id="servicesPlaceholder" class="cuf-services-empty"
                                    style="{{ old('role') === 'doctor' ? 'display:none;' : '' }}">
                                    <i class="bi bi-clipboard2-pulse"></i>
                                    <small>No services added yet. Click <strong>Add Service</strong> to start.</small>
                                </div>
                            @endif
                        </div>

                        <button type="button" class="cuf-btn-add-service" onclick="addServiceRow()">
                            <i class="bi bi-plus-circle"></i> Add Service
                        </button>
                    </div>

                    {{-- ── PATIENT: MEDICAL INFO ── --}}
                    <div class="cuf-section" id="medicalFields"
                        style="{{ old('role') === 'patient' ? '' : 'display:none;' }}">
                        <div class="cuf-section-heading">
                            <div class="cuf-dot"></div>
                            <span>Medical Information</span>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="cuf-label">Birthdate</label>
                                <input type="date" name="birthdate" value="{{ old('birthdate') }}"
                                    max="{{ now()->subDay()->format('Y-m-d') }}"
                                    class="form-control @error('birthdate') is-invalid @enderror">
                                @error('birthdate') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="cuf-label">Blood Type</label>
                                <select name="blood_type"
                                    class="form-select @error('blood_type') is-invalid @enderror">
                                    <option value="">Select blood type…</option>
                                    @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bt)
                                    <option value="{{ $bt }}" {{ old('blood_type')===$bt ? 'selected' : '' }}>{{ $bt }}</option>
                                    @endforeach
                                </select>
                                @error('blood_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="cuf-label">Height</label>
                                <div class="input-group">
                                    <input type="number" name="height" value="{{ old('height') }}"
                                        step="0.01" min="1" max="300"
                                        class="form-control @error('height') is-invalid @enderror"
                                        placeholder="165.50">
                                    <span class="input-group-text">cm</span>
                                </div>
                                @error('height') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="cuf-label">Weight</label>
                                <div class="input-group">
                                    <input type="number" name="weight" value="{{ old('weight') }}"
                                        step="0.01" min="1" max="700"
                                        class="form-control @error('weight') is-invalid @enderror"
                                        placeholder="60.00">
                                    <span class="input-group-text">kg</span>
                                </div>
                                @error('weight') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- ── ADDRESS ── --}}
                    <div class="cuf-section">
                        <div class="cuf-section-heading">
                            <div class="cuf-dot"></div>
                            <span>Address</span>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label class="cuf-label">Street</label>
                                <input type="text" name="street" value="{{ old('street') }}"
                                    class="form-control @error('street') is-invalid @enderror"
                                    placeholder="House No. / Unit, Street Name">
                                @error('street') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Barangay combobox (searchable) --}}
                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label class="cuf-label">Barangay</label>
                                <div class="cuf-combo-wrap @error('barangay') is-invalid @enderror" id="barangayComboWrap">
                                    <div class="cuf-combo-field">
                                        <i class="bi bi-search cuf-combo-icon"></i>
                                        <input
                                            type="text"
                                            id="barangayInput"
                                            class="cuf-combo-input"
                                            placeholder="Type to search barangay…"
                                            autocomplete="off"
                                            value="{{ old('barangay') }}">
                                        <i class="bi bi-chevron-down cuf-combo-chevron" id="barangayChevron"></i>
                                    </div>
                                    <input type="hidden" name="barangay" id="barangayHidden" value="{{ old('barangay') }}">
                                    <ul class="cuf-combo-list" id="barangayList" style="display:none;"></ul>
                                </div>
                                @error('barangay') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- City & Province: auto-filled, read-only --}}
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="cuf-label">City / Municipality</label>
                                <div class="cuf-autofill-field">
                                    <i class="bi bi-building"></i>
                                    <input type="text" name="city" id="cityField"
                                        value="{{ old('city') }}"
                                        class="form-control @error('city') is-invalid @enderror"
                                        placeholder="Auto-filled" readonly>
                                </div>
                                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="cuf-label">Province</label>
                                <div class="cuf-autofill-field">
                                    <i class="bi bi-map"></i>
                                    <input type="text" name="province" id="provinceField"
                                        value="{{ old('province') }}"
                                        class="form-control @error('province') is-invalid @enderror"
                                        placeholder="Auto-filled" readonly>
                                </div>
                                @error('province') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="cuf-label">ZIP Code</label>
                                <input type="text" name="zip_code" value="{{ old('zip_code') }}"
                                    class="form-control @error('zip_code') is-invalid @enderror"
                                    placeholder="e.g. 8000">
                                @error('zip_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- ── ACCOUNT CREDENTIALS ── --}}
                    <div class="cuf-section">
                        <div class="cuf-section-heading">
                            <div class="cuf-dot"></div>
                            <span>Account Credentials</span>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label class="cuf-label">Email Address <span class="req">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="user@example.com" required autocomplete="off">
                                </div>
                                @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="cuf-label">Password <span class="req">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" id="passwordField"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Min. 8 characters" required autocomplete="new-password">
                                    <button type="button" class="cuf-eye-btn"
                                        onclick="togglePwd('passwordField','eyeIcon1')">
                                        <i class="bi bi-eye" id="eyeIcon1"></i>
                                    </button>
                                </div>
                                @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="cuf-label">Confirm Password <span class="req">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="password_confirmation" id="confirmField"
                                        class="form-control"
                                        placeholder="Repeat password" required autocomplete="new-password">
                                    <button type="button" class="cuf-eye-btn"
                                        onclick="togglePwd('confirmField','eyeIcon2')">
                                        <i class="bi bi-eye" id="eyeIcon2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── FOOTER ── --}}
                    <div class="cuf-footer">
                        <button type="submit" class="cuf-btn-submit">
                            <i class="bi bi-person-check-fill"></i> Create User
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="cuf-btn-cancel">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        let serviceIndex = {{ old('services') ? count(old('services')) : 0 }};

        function handleRoleChange(role) {
            document.getElementById('specialtyField').style.display  = role === 'doctor'  ? '' : 'none';
            document.getElementById('servicesSection').style.display = role === 'doctor'  ? '' : 'none';
            document.getElementById('medicalFields').style.display   = role === 'patient' ? '' : 'none';
        }

        function addServiceRow() {
            const placeholder = document.getElementById('servicesPlaceholder');
            if (placeholder) placeholder.style.display = 'none';

            const container = document.getElementById('servicesContainer');
            const idx       = serviceIndex++;
            const count     = container.querySelectorAll('.service-row').length + 1;

            const row = document.createElement('div');
            row.className = 'cuf-service-card service-row';

            row.innerHTML = `
                <div class="cuf-service-head">
                    <span class="lbl">
                        <i class="bi bi-clipboard2-pulse"></i>
                        Service ${count}
                    </span>
                    <button type="button" class="cuf-btn-remove" onclick="removeServiceRow(this)">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </div>
                <div class="cuf-service-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="cuf-label">Service Name <span class="req">*</span></label>
                            <input type="text"
                                name="services[${idx}][name]"
                                class="form-control"
                                placeholder="e.g. General Consultation"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="cuf-label">Price</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number"
                                    name="services[${idx}][price]"
                                    class="form-control"
                                    placeholder="0.00" step="0.01" min="0">
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="cuf-label">Description</label>
                            <textarea
                                name="services[${idx}][description]"
                                class="form-control"
                                rows="2" style="resize:vertical;"
                                placeholder="Brief description of this service…"></textarea>
                        </div>
                    </div>
                </div>
            `;

            container.appendChild(row);
        }

        function removeServiceRow(btn) {
            btn.closest('.service-row').remove();
            const remaining   = document.querySelectorAll('.service-row').length;
            const placeholder = document.getElementById('servicesPlaceholder');
            if (remaining === 0 && placeholder) placeholder.style.display = '';
        }

        function togglePwd(fieldId, iconId) {
            const f = document.getElementById(fieldId);
            const i = document.getElementById(iconId);
            if (f.type === 'password') {
                f.type = 'text';
                i.className = 'bi bi-eye-slash';
            } else {
                f.type = 'password';
                i.className = 'bi bi-eye';
            }
        }

        (function () {
            const radios = document.querySelectorAll('input[name="role"]');
            radios.forEach(r => { if (r.checked) handleRoleChange(r.value); });

            const checked = document.querySelector('input[name="role"]:checked');
            if (checked && checked.value === 'doctor' && document.querySelectorAll('.service-row').length === 0) {
                addServiceRow();
            }
        })();

        // ── Barangay Combobox ──
        const DAVAO_BARANGAYS = [
            { name: "Agdao",           city: "Davao City", province: "Davao del Sur" },
            { name: "Alejandra Navarro", city: "Davao City", province: "Davao del Sur" },
            { name: "Alfonso Angliongto Sr.", city: "Davao City", province: "Davao del Sur" },
            { name: "Angalan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Atan-Awe",        city: "Davao City", province: "Davao del Sur" },
            { name: "Baganihan",       city: "Davao City", province: "Davao del Sur" },
            { name: "Bago Aplaya",     city: "Davao City", province: "Davao del Sur" },
            { name: "Bago Gallera",    city: "Davao City", province: "Davao del Sur" },
            { name: "Bago Oshiro",     city: "Davao City", province: "Davao del Sur" },
            { name: "Baguio",          city: "Davao City", province: "Davao del Sur" },
            { name: "Balengaeng",      city: "Davao City", province: "Davao del Sur" },
            { name: "Baliok",          city: "Davao City", province: "Davao del Sur" },
            { name: "Bangkas Heights", city: "Davao City", province: "Davao del Sur" },
            { name: "Bantol",          city: "Davao City", province: "Davao del Sur" },
            { name: "Baracatan",       city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 1-A",    city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 2-A",    city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 3-A",    city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 4-A",    city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 5-A",    city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 6-A",    city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 7-A",    city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 8-A",    city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 9-A",    city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 10-A",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 11-B",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 12-B",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 13-B",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 14-B",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 15-B",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 16-B",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 17-B",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 18-B",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 19-B",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 20-B",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 21-C",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 22-C",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 23-C",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 24-C",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 25-C",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 26-C",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 27-C",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 28-C",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 29-C",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 30-C",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 31-D",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 32-D",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 33-D",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 34-D",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 35-D",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 36-D",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 37-D",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 38-D",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 39-D",   city: "Davao City", province: "Davao del Sur" },
            { name: "Barangay 40-D",   city: "Davao City", province: "Davao del Sur" },
            { name: "Biao-Escuela",    city: "Davao City", province: "Davao del Sur" },
            { name: "Biao-Guianga",    city: "Davao City", province: "Davao del Sur" },
            { name: "Biao-Joaquin",    city: "Davao City", province: "Davao del Sur" },
            { name: "Binugao",         city: "Davao City", province: "Davao del Sur" },
            { name: "Buda",            city: "Davao City", province: "Davao del Sur" },
            { name: "Buhangin",        city: "Davao City", province: "Davao del Sur" },
            { name: "Bunawan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Cabantian",       city: "Davao City", province: "Davao del Sur" },
            { name: "Cadalian",        city: "Davao City", province: "Davao del Sur" },
            { name: "Calinan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Callawa",         city: "Davao City", province: "Davao del Sur" },
            { name: "Catalunan Grande", city: "Davao City", province: "Davao del Sur" },
            { name: "Catalunan Pequeño", city: "Davao City", province: "Davao del Sur" },
            { name: "Catigan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Centro (San Juan)", city: "Davao City", province: "Davao del Sur" },
            { name: "Colosas",         city: "Davao City", province: "Davao del Sur" },
            { name: "Communal",        city: "Davao City", province: "Davao del Sur" },
            { name: "Crossing Bayabas", city: "Davao City", province: "Davao del Sur" },
            { name: "Dacudao",         city: "Davao City", province: "Davao del Sur" },
            { name: "Dalag",           city: "Davao City", province: "Davao del Sur" },
            { name: "Dalagdag",        city: "Davao City", province: "Davao del Sur" },
            { name: "Daliaon Plantation", city: "Davao City", province: "Davao del Sur" },
            { name: "Datu Salumay",    city: "Davao City", province: "Davao del Sur" },
            { name: "Dominga",         city: "Davao City", province: "Davao del Sur" },
            { name: "Dumoy",           city: "Davao City", province: "Davao del Sur" },
            { name: "Eden",            city: "Davao City", province: "Davao del Sur" },
            { name: "Fatima",          city: "Davao City", province: "Davao del Sur" },
            { name: "Gatungan",        city: "Davao City", province: "Davao del Sur" },
            { name: "Gov. Paciano Bangoy", city: "Davao City", province: "Davao del Sur" },
            { name: "Gov. Vicente Duterte", city: "Davao City", province: "Davao del Sur" },
            { name: "Gumalang",        city: "Davao City", province: "Davao del Sur" },
            { name: "Gumitan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Ilang",           city: "Davao City", province: "Davao del Sur" },
            { name: "Inayangan",       city: "Davao City", province: "Davao del Sur" },
            { name: "Indangan",        city: "Davao City", province: "Davao del Sur" },
            { name: "Khong Quan",      city: "Davao City", province: "Davao del Sur" },
            { name: "Lacson",          city: "Davao City", province: "Davao del Sur" },
            { name: "Lamanan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Lampianao",       city: "Davao City", province: "Davao del Sur" },
            { name: "Langub",          city: "Davao City", province: "Davao del Sur" },
            { name: "Lapu-lapu",       city: "Davao City", province: "Davao del Sur" },
            { name: "Leon Garcia Sr.", city: "Davao City", province: "Davao del Sur" },
            { name: "Lizada",          city: "Davao City", province: "Davao del Sur" },
            { name: "Los Amigos",      city: "Davao City", province: "Davao del Sur" },
            { name: "Lubogan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Lumiad",          city: "Davao City", province: "Davao del Sur" },
            { name: "Ma-a",            city: "Davao City", province: "Davao del Sur" },
            { name: "Mabuhay",         city: "Davao City", province: "Davao del Sur" },
            { name: "Magsaysay",       city: "Davao City", province: "Davao del Sur" },
            { name: "Magtuod",         city: "Davao City", province: "Davao del Sur" },
            { name: "Mahayag",         city: "Davao City", province: "Davao del Sur" },
            { name: "Malabog",         city: "Davao City", province: "Davao del Sur" },
            { name: "Malagamot",       city: "Davao City", province: "Davao del Sur" },
            { name: "Manambulan",      city: "Davao City", province: "Davao del Sur" },
            { name: "Mandug",          city: "Davao City", province: "Davao del Sur" },
            { name: "Manuel Guianga",  city: "Davao City", province: "Davao del Sur" },
            { name: "Mapula",          city: "Davao City", province: "Davao del Sur" },
            { name: "Marapangi",       city: "Davao City", province: "Davao del Sur" },
            { name: "Marilog",         city: "Davao City", province: "Davao del Sur" },
            { name: "Matina Aplaya",   city: "Davao City", province: "Davao del Sur" },
            { name: "Matina Crossing", city: "Davao City", province: "Davao del Sur" },
            { name: "Matina Pangi",    city: "Davao City", province: "Davao del Sur" },
            { name: "Megkawayan",      city: "Davao City", province: "Davao del Sur" },
            { name: "Mintal",          city: "Davao City", province: "Davao del Sur" },
            { name: "Mudiang",         city: "Davao City", province: "Davao del Sur" },
            { name: "Mulig",           city: "Davao City", province: "Davao del Sur" },
            { name: "New Carmen",      city: "Davao City", province: "Davao del Sur" },
            { name: "New Valencia",    city: "Davao City", province: "Davao del Sur" },
            { name: "Pampanga",        city: "Davao City", province: "Davao del Sur" },
            { name: "Panacan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Pañalum",         city: "Davao City", province: "Davao del Sur" },
            { name: "Pangyan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Paquibato",       city: "Davao City", province: "Davao del Sur" },
            { name: "Paradise Embak",  city: "Davao City", province: "Davao del Sur" },
            { name: "Riverside",       city: "Davao City", province: "Davao del Sur" },
            { name: "Salapawan",       city: "Davao City", province: "Davao del Sur" },
            { name: "Salaysay",        city: "Davao City", province: "Davao del Sur" },
            { name: "Saloy",           city: "Davao City", province: "Davao del Sur" },
            { name: "San Antonio",     city: "Davao City", province: "Davao del Sur" },
            { name: "San Isidro (Licanan)", city: "Davao City", province: "Davao del Sur" },
            { name: "Santo Niño",      city: "Davao City", province: "Davao del Sur" },
            { name: "Sasa",            city: "Davao City", province: "Davao del Sur" },
            { name: "Sibulan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Sirawan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Sirib",           city: "Davao City", province: "Davao del Sur" },
            { name: "Suawan (Tuli)",   city: "Davao City", province: "Davao del Sur" },
            { name: "Subasta",         city: "Davao City", province: "Davao del Sur" },
            { name: "Sumimao",         city: "Davao City", province: "Davao del Sur" },
            { name: "Tacunan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Tagakpan",        city: "Davao City", province: "Davao del Sur" },
            { name: "Tagluno",         city: "Davao City", province: "Davao del Sur" },
            { name: "Tagurano",        city: "Davao City", province: "Davao del Sur" },
            { name: "Talandang",       city: "Davao City", province: "Davao del Sur" },
            { name: "Talomo",          city: "Davao City", province: "Davao del Sur" },
            { name: "Talomo River",    city: "Davao City", province: "Davao del Sur" },
            { name: "Tamayong",        city: "Davao City", province: "Davao del Sur" },
            { name: "Tambobong",       city: "Davao City", province: "Davao del Sur" },
            { name: "Tamugan",         city: "Davao City", province: "Davao del Sur" },
            { name: "Tapak",           city: "Davao City", province: "Davao del Sur" },
            { name: "Tawan-tawan",     city: "Davao City", province: "Davao del Sur" },
            { name: "Tegina",          city: "Davao City", province: "Davao del Sur" },
            { name: "Tibuloy",         city: "Davao City", province: "Davao del Sur" },
            { name: "Tibungco",        city: "Davao City", province: "Davao del Sur" },
            { name: "Tigatto",         city: "Davao City", province: "Davao del Sur" },
            { name: "Toril",           city: "Davao City", province: "Davao del Sur" },
            { name: "Tugbok",          city: "Davao City", province: "Davao del Sur" },
            { name: "Tungkalan",       city: "Davao City", province: "Davao del Sur" },
            { name: "Ubalde",          city: "Davao City", province: "Davao del Sur" },
            { name: "Ulas",            city: "Davao City", province: "Davao del Sur" },
            { name: "Vicente Hizon Sr.", city: "Davao City", province: "Davao del Sur" },
            { name: "Waan",            city: "Davao City", province: "Davao del Sur" },
            { name: "Wangan",          city: "Davao City", province: "Davao del Sur" },
            { name: "Wilfredo Aquino", city: "Davao City", province: "Davao del Sur" },
            { name: "Wines",           city: "Davao City", province: "Davao del Sur" },
        ];

        // ── Barangay Combobox Logic ──
        document.addEventListener('DOMContentLoaded', function () {
            const input   = document.getElementById('barangayInput');
            const hidden  = document.getElementById('barangayHidden');
            const list    = document.getElementById('barangayList');
            const wrap    = document.getElementById('barangayComboWrap');
            const cityFld = document.getElementById('cityField');
            const provFld = document.getElementById('provinceField');

            if (!input) return; // guard: element must exist

            let activeIdx  = -1;
            let selectedBrgy = null; // track currently selected barangay object

            function renderList(items) {
                list.innerHTML = '';
                activeIdx = -1;

                if (items.length === 0) {
                    const li = document.createElement('li');
                    li.className   = 'no-results';
                    li.textContent = 'No barangay found';
                    list.appendChild(li);
                } else {
                    items.forEach(function (brgy) {
                        const li       = document.createElement('li');
                        li.textContent = brgy.name;
                        // use mousedown so it fires before the input's blur
                        li.addEventListener('mousedown', function (e) {
                            e.preventDefault(); // prevent input from losing focus before we set value
                            pickBarangay(brgy);
                        });
                        list.appendChild(li);
                    });
                }

                list.style.display = 'block';
                wrap.classList.add('open');
            }

            function closeList() {
                list.style.display = 'none';
                wrap.classList.remove('open');
                activeIdx = -1;
            }

            function pickBarangay(brgy) {
                selectedBrgy   = brgy;
                input.value    = brgy.name;
                hidden.value   = brgy.name;

                cityFld.value  = brgy.city;
                provFld.value  = brgy.province;
                cityFld.classList.add('filled');
                provFld.classList.add('filled');

                closeList();
            }

            function clearSelection() {
                selectedBrgy   = null;
                hidden.value   = '';
                cityFld.value  = '';
                provFld.value  = '';
                cityFld.classList.remove('filled');
                provFld.classList.remove('filled');
            }

            // ── Typing ──
            input.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();

                // clear autofill whenever user edits the text
                clearSelection();

                if (q.length === 0) {
                    closeList();
                    return;
                }

                const matches = DAVAO_BARANGAYS.filter(function (b) {
                    return b.name.toLowerCase().includes(q);
                });
                renderList(matches);
            });

            // ── Re-open on focus if text already typed ──
            input.addEventListener('focus', function () {
                const q = this.value.trim().toLowerCase();
                if (q.length > 0 && list.style.display === 'none') {
                    const matches = DAVAO_BARANGAYS.filter(function (b) {
                        return b.name.toLowerCase().includes(q);
                    });
                    renderList(matches);
                }
            });

            // ── Keyboard navigation ──
            input.addEventListener('keydown', function (e) {
                const items = list.querySelectorAll('li:not(.no-results)');
                const isOpen = list.style.display !== 'none';

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (!isOpen) {
                        // open with all items if nothing typed yet
                        const q = input.value.trim().toLowerCase();
                        const matches = q.length
                            ? DAVAO_BARANGAYS.filter(function (b) { return b.name.toLowerCase().includes(q); })
                            : DAVAO_BARANGAYS;
                        renderList(matches);
                        return;
                    }
                    activeIdx = Math.min(activeIdx + 1, items.length - 1);
                    items.forEach(function (li, i) { li.classList.toggle('active', i === activeIdx); });
                    if (items[activeIdx]) items[activeIdx].scrollIntoView({ block: 'nearest' });

                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeIdx = Math.max(activeIdx - 1, 0);
                    items.forEach(function (li, i) { li.classList.toggle('active', i === activeIdx); });
                    if (items[activeIdx]) items[activeIdx].scrollIntoView({ block: 'nearest' });

                } else if (e.key === 'Enter') {
                    if (isOpen && activeIdx >= 0 && items[activeIdx]) {
                        e.preventDefault();
                        // find the brgy object matching the highlighted item
                        const name = items[activeIdx].textContent;
                        const brgy = DAVAO_BARANGAYS.find(function (b) { return b.name === name; });
                        if (brgy) pickBarangay(brgy);
                    }

                } else if (e.key === 'Escape') {
                    closeList();
                    // restore the last confirmed selection text (or clear)
                    input.value = selectedBrgy ? selectedBrgy.name : '';
                }
            });

            // ── Close when clicking outside ──
            document.addEventListener('click', function (e) {
                if (!wrap.contains(e.target)) {
                    closeList();
                    // if user typed but never picked, clear so hidden stays in sync
                    if (!selectedBrgy) {
                        input.value   = '';
                        hidden.value  = '';
                    } else {
                        // snap visible text back to confirmed selection
                        input.value = selectedBrgy.name;
                    }
                }
            });

            // ── Restore old() / validation-error value on page load ──
            const savedVal = hidden.value.trim();
            if (savedVal) {
                const match = DAVAO_BARANGAYS.find(function (b) {
                    return b.name.toLowerCase() === savedVal.toLowerCase();
                });
                if (match) {
                    pickBarangay(match);
                } else {
                    // value doesn't match list — keep it as free text so it isn't lost
                    input.value = savedVal;
                }
            }
        });

    </script>

</x-app-layout>