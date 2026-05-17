<x-app-layout>

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5 class="appt-page-title mb-0">Book Appointment</h5>
                <small class="appt-page-sub">Schedule a new appointment</small>
            </div>
            <a href="{{ route('patient.appointments.index') }}" class="appt-back-btn">
                <i class="bi bi-arrow-left me-1"></i> Back to Appointments
            </a>
        </div>
    </x-slot>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">

    <style>
        :root {
            --teal: #0a9396;
            --teal-light: #e0f4f4;
            --teal-mid: #94d2bd;
            --navy: #0d2136;
            --slate: #4a5568;
            --mist: #f0f4f8;
            --border: #dde3ec;
            --white: #ffffff;
            --accent: #ee9b00;
            --accent-light: #fff8e6;
            --danger: #e63946;
            --danger-light: #fdecea;
            --success: #2d6a4f;
            --success-light: #d8f3dc;
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --shadow-sm: 0 1px 4px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 24px rgba(0,0,0,0.08), 0 1px 4px rgba(0,0,0,0.04);
        }

        body { font-family: 'DM Sans', sans-serif; }

        .appt-page-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.5rem;
            color: var(--navy);
            letter-spacing: -0.01em;
        }
        .appt-page-sub { color: var(--slate); font-size: 0.82rem; }

        .appt-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--slate);
            text-decoration: none;
            border: 1.5px solid var(--border);
            border-radius: 50px;
            padding: 6px 16px;
            background: var(--white);
            transition: all 0.18s;
        }
        .appt-back-btn:hover { color: var(--teal); border-color: var(--teal); background: var(--teal-light); }

        /* ── Layout ── */
        .booking-wrap { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }
        @media (max-width: 900px) { .booking-wrap { grid-template-columns: 1fr; } }

        /* ── Card ── */
        .booking-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }
        .booking-card-header {
            background: linear-gradient(135deg, var(--teal) 0%, #0d7a7d 100%);
            padding: 24px 28px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .booking-card-header-icon {
            width: 44px; height: 44px;
            background: rgba(255,255,255,0.18);
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: #fff;
        }
        .booking-card-header h6 {
            font-family: 'DM Serif Display', serif;
            font-size: 1.1rem;
            color: #fff;
            margin: 0;
        }
        .booking-card-header span { color: rgba(255,255,255,0.7); font-size: 0.78rem; }
        .booking-card-body { padding: 28px; }

        /* ── Step indicator ── */
        .step-bar { display: flex; gap: 0; margin-bottom: 28px; }
        .step-item {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
        }
        .step-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0; top: 50%;
            transform: translateY(-50%);
            width: calc(100% - 36px);
            height: 2px;
            background: var(--border);
            margin-left: 36px;
            left: 36px;
            z-index: 0;
        }
        .step-num {
            width: 32px; height: 32px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.78rem; font-weight: 600;
            background: var(--mist);
            color: #aaa;
            border: 2px solid var(--border);
            z-index: 1;
            flex-shrink: 0;
            transition: all 0.2s;
        }
        .step-label { font-size: 0.72rem; font-weight: 500; color: #aaa; white-space: nowrap; }
        .step-item.active .step-num { background: var(--teal); color: #fff; border-color: var(--teal); }
        .step-item.active .step-label { color: var(--teal); }
        .step-item.done .step-num { background: var(--success-light); color: var(--success); border-color: var(--success); }
        .step-item.done .step-label { color: var(--success); }

        /* ── Form sections ── */
        .form-section { margin-bottom: 26px; }
        .form-section-label {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--teal);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .form-section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--teal-light);
        }
        .req { color: var(--danger); margin-left: 2px; }

        /* ── Inputs ── */
        .appt-input {
            width: 100%;
            padding: 11px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--white);
            color: var(--navy);
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }
        .appt-input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(10,147,150,0.12);
        }
        .appt-input.is-invalid { border-color: var(--danger); }

        /* ── Select2 ── */
        .select2-container .select2-selection--single {
            height: 46px !important;
            border: 1.5px solid var(--border) !important;
            border-radius: var(--radius-sm) !important;
            display: flex !important;
            align-items: center !important;
            font-family: 'DM Sans', sans-serif !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 46px !important;
            color: var(--navy) !important;
            font-size: 0.88rem !important;
            padding-left: 14px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 46px !important;
            right: 10px !important;
        }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: var(--teal) !important;
        }
        .select2-dropdown {
            border-radius: var(--radius-sm) !important;
            border: 1.5px solid var(--border) !important;
            box-shadow: var(--shadow-md) !important;
            font-family: 'DM Sans', sans-serif !important;
        }
        .select2-search--dropdown .select2-search__field {
            border-radius: 6px !important;
            border: 1.5px solid var(--border) !important;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 0.85rem !important;
        }
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: var(--teal) !important;
            box-shadow: 0 0 0 3px rgba(10,147,150,0.12) !important;
        }

        /* ── Date Cards ── */
        .date-scroller { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 6px; }
        .date-scroller::-webkit-scrollbar { height: 4px; }
        .date-scroller::-webkit-scrollbar-track { background: var(--mist); border-radius: 4px; }
        .date-scroller::-webkit-scrollbar-thumb { background: var(--teal-mid); border-radius: 4px; }

        .date-card {
            flex-shrink: 0;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-md);
            padding: 12px 14px;
            cursor: pointer;
            background: var(--white);
            text-align: center;
            min-width: 68px;
            transition: all 0.15s;
            user-select: none;
        }
        .date-card:hover { border-color: var(--teal); background: var(--teal-light); transform: translateY(-1px); }
        .date-card.selected {
            border-color: var(--teal);
            border-width: 2px;
            background: var(--teal);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(10,147,150,0.25);
        }
        .date-card .dc-day { font-size: 10px; font-weight: 600; color: var(--slate); text-transform: uppercase; letter-spacing: 0.06em; }
        .date-card .dc-num { font-family: 'DM Serif Display', serif; font-size: 1.6rem; color: var(--navy); line-height: 1.1; }
        .date-card .dc-month { font-size: 10px; color: var(--slate); margin-top: 1px; }
        .date-card.selected .dc-day, .date-card.selected .dc-month { color: rgba(255,255,255,0.75); }
        .date-card.selected .dc-num { color: #fff; }

        /* ── Slot Cards ── */
        .slot-grid { display: flex; flex-wrap: wrap; gap: 8px; }
        .slot-card {
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 9px 16px;
            cursor: pointer;
            background: var(--white);
            text-align: center;
            min-width: 110px;
            transition: all 0.15s;
            user-select: none;
        }
        .slot-card:hover:not(.booked) { border-color: var(--teal); background: var(--teal-light); }
        .slot-card.selected {
            border-color: var(--teal);
            border-width: 2px;
            background: var(--teal);
            box-shadow: 0 2px 8px rgba(10,147,150,0.22);
        }
        .slot-card .sc-start { font-size: 0.82rem; font-weight: 600; color: var(--navy); }
        .slot-card .sc-end { font-size: 0.7rem; color: var(--slate); margin-top: 2px; }
        .slot-card.selected .sc-start { color: #fff; }
        .slot-card.selected .sc-end { color: rgba(255,255,255,0.78); }
        .slot-card.booked {
            background: var(--mist);
            border-color: var(--border);
            cursor: not-allowed;
            opacity: 0.55;
        }
        .slot-card.booked .sc-start { color: #aaa; text-decoration: line-through; }
        .slot-card.booked .sc-end { color: #bbb; }

        /* ── Service details ── */
        .service-detail-box {
            background: var(--mist);
            border-radius: var(--radius-sm);
            padding: 12px 14px;
            border-left: 3px solid var(--teal);
            margin-top: 10px;
        }

        /* ── Info box ── */
        .info-box {
            background: var(--teal-light);
            border-left: 3px solid var(--teal);
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            font-size: 0.8rem;
            color: var(--teal);
            line-height: 1.6;
        }

        /* ── Alert ── */
        .appt-alert {
            background: var(--danger-light);
            border-left: 3px solid var(--danger);
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            color: var(--danger);
            font-size: 0.84rem;
            margin-bottom: 20px;
        }

        /* ── Summary sidebar ── */
        .summary-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            position: sticky;
            top: 20px;
        }
        .summary-header {
            background: var(--navy);
            padding: 18px 22px;
        }
        .summary-header h6 {
            font-family: 'DM Serif Display', serif;
            color: #fff;
            font-size: 1rem;
            margin: 0;
        }
        .summary-header span { color: rgba(255,255,255,0.5); font-size: 0.75rem; }
        .summary-body { padding: 18px 22px; }
        .summary-row {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 12px 0;
            border-bottom: 1px solid var(--mist);
        }
        .summary-row:last-child { border-bottom: none; }
        .summary-row .sr-label { font-size: 0.7rem; font-weight: 600; color: #aaa; text-transform: uppercase; letter-spacing: 0.06em; }
        .summary-row .sr-value { font-size: 0.88rem; font-weight: 500; color: var(--navy); }
        .summary-row .sr-empty { font-size: 0.82rem; color: #ccc; font-style: italic; }
        .summary-avatar {
            width: 42px; height: 42px;
            border-radius: 50%;
            background: var(--teal);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 0.85rem;
            flex-shrink: 0;
        }

        /* ── Buttons ── */
        .btn-book {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--teal);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            padding: 11px 24px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.18s;
            text-decoration: none;
        }
        .btn-book:hover { background: #088b8e; color: #fff; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(10,147,150,0.3); }
        .btn-cancel-appt {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: transparent;
            color: var(--slate);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 11px 20px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.18s;
            text-decoration: none;
        }
        .btn-cancel-appt:hover { border-color: var(--danger); color: var(--danger); }

        /* Loading/Empty states */
        .slot-loading { display: flex; align-items: center; gap: 8px; color: var(--slate); font-size: 0.82rem; padding: 8px 0; }
        .slot-empty { color: var(--danger); font-size: 0.82rem; padding: 6px 0; display: flex; align-items: center; gap: 6px; }
        .helper-text { font-size: 0.76rem; color: #aaa; margin-top: 6px; display: flex; align-items: center; gap: 4px; }
        .invalid-msg { color: var(--danger); font-size: 0.78rem; margin-top: 4px; }
    </style>

    <div class="booking-wrap">

        {{-- ── Main Form Card ── --}}
        <div class="booking-card">
            <div class="booking-card-header">
                <div class="booking-card-header-icon">
                    <i class="bi bi-calendar2-plus"></i>
                </div>
                <div>
                    <h6>New Appointment</h6>
                    <span>Fill in the details below to schedule</span>
                </div>
            </div>

            <div class="booking-card-body">

                @if($errors->any())
                <div class="appt-alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="{{ route('patient.appointments.store') }}" id="bookingForm">
                    @csrf

                    {{-- ── Step 1: Doctor ── --}}
                    <div class="form-section">
                        <div class="form-section-label"><i class="bi bi-person-badge"></i> Choose Doctor</div>
                        <select name="doctor_id" id="doctorSelect"
                            class="@error('doctor_id') is-invalid @enderror" style="width: 100%;" required>
                            <option value="">Search by name or specialty…</option>
                            @foreach($doctors as $d)
                            <option value="{{ $d->id }}"
                                data-specialty="{{ $d->specialty ?? 'General' }}"
                                data-services="{{ $d->services->toJson() }}"
                                {{ old('doctor_id') == $d->id ? 'selected' : '' }}>
                                Dr. {{ $d->first_name }} {{ $d->last_name }}
                                {{ $d->specialty ? '— ' . $d->specialty : '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('doctor_id')<div class="invalid-msg">{{ $message }}</div>@enderror
                        <div class="helper-text">
                            <i class="bi bi-info-circle"></i>
                            Only doctors with available slots are shown.
                            <a href="{{ route('patient.doctors.index') }}" style="color: var(--teal);">Browse all doctors</a>
                        </div>
                    </div>

                    {{-- ── Step 2: Service ── --}}
                    <div class="form-section" id="serviceSection" style="display:none;">
                        <div class="form-section-label"><i class="bi bi-clipboard2-pulse"></i> Service Type</div>
                        <select name="service_id" id="serviceSelect" class="appt-input @error('service_id') is-invalid @enderror">
                            <option value="">Select a service…</option>
                        </select>
                        @error('service_id')<div class="invalid-msg">{{ $message }}</div>@enderror
                        <div id="serviceDetails" class="service-detail-box" style="display:none;">
                            <div style="font-size:0.8rem; color: var(--slate);" id="serviceDescription"></div>
                            <span id="servicePrice" style="display:inline-block; margin-top:6px; background: var(--success-light); color: var(--success); font-size:0.75rem; font-weight:600; padding: 2px 10px; border-radius:50px;"></span>
                        </div>
                        <div id="noServicesMsg" class="helper-text" style="display:none;">
                            <i class="bi bi-info-circle"></i> This doctor hasn't listed specific services yet.
                        </div>
                    </div>

                    {{-- ── Step 3: Date ── --}}
                    <div class="form-section" id="dateSection" style="display:none;">
                        <div class="form-section-label"><i class="bi bi-calendar3"></i> Available Dates</div>
                        <div id="dateGrid" class="date-scroller"></div>
                        <input type="hidden" name="appointment_date" id="appointmentDate" value="{{ old('appointment_date') }}">
                        @error('appointment_date')<div class="invalid-msg">{{ $message }}</div>@enderror
                    </div>

                    {{-- ── Step 4: Time Slot ── --}}
                    <div class="form-section" id="slotSection" style="display:none;">
                        <div class="form-section-label"><i class="bi bi-clock"></i> Time Slot</div>
                        <input type="hidden" name="appointment_time" id="appointmentTime" value="{{ old('appointment_time') }}">
                        <div id="slotGrid" class="slot-grid"></div>
                        <div id="slotLoading" class="slot-loading" style="display:none;">
                            <span class="spinner-border spinner-border-sm" style="color: var(--teal);"></span> Loading available slots…
                        </div>
                        <div id="slotEmpty" class="slot-empty" style="display:none;">
                            <i class="bi bi-x-circle"></i> No available slots on this date. Please choose another.
                        </div>
                        @error('appointment_time')<div class="invalid-msg">{{ $message }}</div>@enderror
                    </div>

                    {{-- ── Step 5: Notes ── --}}
                    <div class="form-section" id="notesSection" style="display:none;">
                        <div class="form-section-label"><i class="bi bi-pencil-square"></i> Notes <span style="font-weight:400; text-transform:none; letter-spacing:0; font-size:0.7rem; color:#bbb;">(optional)</span></div>
                        <textarea name="notes" rows="3" class="appt-input @error('notes') is-invalid @enderror"
                            placeholder="Describe your symptoms or reason for visit…" style="resize:vertical;">{{ old('notes') }}</textarea>
                        @error('notes')<div class="invalid-msg">{{ $message }}</div>@enderror
                    </div>

                    {{-- Info box --}}
                    <div class="info-box mb-4">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Your appointment will be <strong>Pending</strong> until the doctor confirms it.
                        Slots marked <span style="text-decoration:line-through; color:#aaa;">like this</span> are already taken.
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" onclick="submitBooking()" class="btn-book">
                            <i class="bi bi-calendar-check"></i> Book Appointment
                        </button>
                        <a href="{{ route('patient.appointments.index') }}" class="btn-cancel-appt">Cancel</a>
                    </div>

                </form>
            </div>
        </div>

        {{-- ── Summary Sidebar ── --}}
        <div class="summary-card">
            <div class="summary-header">
                <h6>Booking Summary</h6>
                <span>Your selections at a glance</span>
            </div>
            <div class="summary-body">
                <div class="summary-row">
                    <div class="sr-label">Doctor</div>
                    <div id="sum-doctor">
                        <span class="sr-empty">Not selected</span>
                    </div>
                </div>
                <div class="summary-row">
                    <div class="sr-label">Specialty</div>
                    <div id="sum-specialty" class="sr-value"><span class="sr-empty">—</span></div>
                </div>
                <div class="summary-row">
                    <div class="sr-label">Service</div>
                    <div id="sum-service" class="sr-value"><span class="sr-empty">Not selected</span></div>
                </div>
                <div class="summary-row">
                    <div class="sr-label">Date</div>
                    <div id="sum-date" class="sr-value"><span class="sr-empty">Not selected</span></div>
                </div>
                <div class="summary-row">
                    <div class="sr-label">Time</div>
                    <div id="sum-time" class="sr-value"><span class="sr-empty">Not selected</span></div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        const SLOTS_URL = "{{ route('patient.appointments.slots') }}";

        const _today = new Date();
        const TODAY = [
            _today.getFullYear(),
            String(_today.getMonth() + 1).padStart(2, '0'),
            String(_today.getDate()).padStart(2, '0'),
        ].join('-');

        const DAY_NAMES   = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
        const MONTH_NAMES = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        const MONTH_FULL  = ['January','February','March','April','May','June','July','August','September','October','November','December'];

        const doctorData = {};
        @foreach($doctors as $d)
            doctorData[{{ $d->id }}] = {
                name       : "Dr. {{ $d->first_name }} {{ $d->last_name }}",
                specialty  : "{{ $d->specialty ?? 'General' }}",
                initials   : "{{ strtoupper(substr($d->first_name,0,1)) }}{{ strtoupper(substr($d->last_name,0,1)) }}",
                services   : {!! $d->services->toJson() !!},
                availDates : {!! json_encode($d->availableDatesWithSlots ?? []) !!},
            };
            console.log('Doctor {{ $d->id }} - {{ $d->first_name }} {{ $d->last_name }}');
            console.log('  availDates from PHP:', {!! json_encode($d->availableDatesWithSlots ?? []) !!});
        @endforeach

        // ── Select2 ──
        $(document).ready(function () {
            $('#doctorSelect').select2({
                placeholder: 'Search by name or specialty…',
                allowClear: true,
                width: '100%',
                templateResult: formatDoctor,
                templateSelection: formatDoctorSelected,
            });

            $('#doctorSelect').on('change', function () {
                const id = $(this).val();
                onDoctorChange(id ? parseInt(id) : null);
            });

            function formatDoctor(option) {
                if (!option.id) return option.text;
                const specialty = $(option.element).data('specialty');
                const parts = option.text.replace('Dr. ', '').split('—')[0].trim().split(' ');
                const initials = parts.map(n => n[0]).join('').substring(0, 2).toUpperCase();
                return $(`
                    <div style="display:flex;align-items:center;gap:10px;padding:4px 0;">
                        <div style="width:32px;height:32px;border-radius:50%;background:var(--teal);display:flex;align-items:center;justify-content:center;font-size:0.68rem;font-weight:700;color:#fff;flex-shrink:0;">
                            ${initials}
                        </div>
                        <div>
                            <div style="font-size:0.85rem;font-weight:500;color:var(--navy);">${option.text.split('—')[0].trim()}</div>
                            <div style="font-size:0.75rem;color:#aaa;">${specialty || 'General'}</div>
                        </div>
                    </div>
                `);
            }

            function formatDoctorSelected(option) { return option.text; }
        });

        // ── Doctor change ──
        function onDoctorChange(doctorId) {
            resetSlots();
            resetDateCards();
            document.getElementById('appointmentDate').value = '';
            document.getElementById('serviceSelect').innerHTML = '<option value="">Select a service…</option>';

            // Reset summary
            setSummary('sum-doctor', '<span class="sr-empty">Not selected</span>');
            setSummary('sum-specialty', '<span class="sr-empty">—</span>');
            setSummary('sum-service', '<span class="sr-empty">Not selected</span>');
            setSummary('sum-date', '<span class="sr-empty">Not selected</span>');
            setSummary('sum-time', '<span class="sr-empty">Not selected</span>');

            if (!doctorId) {
                hide('serviceSection'); hide('dateSection'); hide('slotSection'); hide('notesSection');
                return;
            }

            const data = doctorData[doctorId];
            console.log('Doctor changed to ID:', doctorId);
            console.log('Raw availDates from PHP:', data.availDates);
            console.log('Today is:', TODAY);

            // Summary: doctor
            setSummary('sum-doctor', `
                <div style="display:flex;align-items:center;gap:8px;">
                    <div class="summary-avatar">${data.initials}</div>
                    <div class="sr-value">${data.name}</div>
                </div>
            `);
            setSummary('sum-specialty', `<span class="sr-value">${data.specialty}</span>`);

            // ── Services ──
            show('serviceSection');
            const svc   = document.getElementById('serviceSelect');
            const noSvc = document.getElementById('noServicesMsg');
            const svcDetails = document.getElementById('serviceDetails');
            svcDetails.style.display = 'none';
            svc.innerHTML = '<option value="">Select a service…</option>';

            if (data.services.length === 0) {
                svc.style.display = 'none';
                noSvc.style.display = 'flex';
            } else {
                svc.style.display = '';
                noSvc.style.display = 'none';
                data.services.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value               = s.id;
                    opt.textContent         = s.name + (s.price ? ` — ₱${parseFloat(s.price).toFixed(2)}` : '');
                    opt.dataset.description = s.description || '';
                    opt.dataset.price       = s.price || '';
                    opt.dataset.name        = s.name;
                    svc.appendChild(opt);
                });
            }

            // ── Date Cards ──
            const dateGrid = document.getElementById('dateGrid');
            dateGrid.innerHTML = '';
            const futureDates = data.availDates.filter(date => date >= TODAY);

            console.log('Filtered futureDates:', futureDates);

            if (futureDates.length === 0) {
                dateGrid.innerHTML = '<small style="color:#aaa;">No upcoming dates available.</small>';
            } else {
                futureDates.forEach(dateStr => {
                    const dt   = new Date(dateStr + 'T00:00:00');
                    const card = document.createElement('div');
                    card.className    = 'date-card';
                    card.dataset.date = dateStr;
                    card.innerHTML = `
                        <div class="dc-day">${DAY_NAMES[dt.getDay()]}</div>
                        <div class="dc-num">${dt.getDate()}</div>
                        <div class="dc-month">${MONTH_NAMES[dt.getMonth()]}</div>`;
                    card.addEventListener('click', () => selectDate(card, dateStr, doctorId));
                    dateGrid.appendChild(card);
                });
            }

            show('dateSection');
            show('notesSection');
        }

        // ── Select date ──
        function selectDate(card, dateStr, doctorId) {
            if (dateStr < TODAY) { alert('Cannot select past dates.'); return; }
            document.querySelectorAll('.date-card').forEach(c => c.classList.remove('selected'));
            card.classList.add('selected');
            document.getElementById('appointmentDate').value = dateStr;

            // Update summary
            const dt = new Date(dateStr + 'T00:00:00');
            setSummary('sum-date', `<span class="sr-value">${DAY_NAMES[dt.getDay()]}, ${dt.getDate()} ${MONTH_FULL[dt.getMonth()]} ${dt.getFullYear()}</span>`);
            setSummary('sum-time', '<span class="sr-empty">Not selected</span>');

            resetSlots();
            show('slotSection');
            show('slotLoading');

            fetch(`${SLOTS_URL}?doctor_id=${doctorId}&date=${dateStr}`)
                .then(r => r.json())
                .then(data => {
                    hide('slotLoading');
                    const availableSlots = data.slots.filter(s => !s.booked);
                    if (availableSlots.length === 0) {
                        show('slotEmpty');
                        card.classList.remove('selected');
                        document.getElementById('appointmentDate').value = '';
                        setSummary('sum-date', '<span class="sr-empty">Not selected</span>');
                    } else {
                        renderSlots(data.slots);
                    }
                })
                .catch(() => {
                    hide('slotLoading');
                    show('slotEmpty');
                    card.classList.remove('selected');
                    document.getElementById('appointmentDate').value = '';
                    setSummary('sum-date', '<span class="sr-empty">Not selected</span>');
                });
        }

        // ── Service detail ──
        document.getElementById('serviceSelect').addEventListener('change', function () {
            const opt     = this.options[this.selectedIndex];
            const desc    = opt.dataset.description;
            const price   = opt.dataset.price;
            const name    = opt.dataset.name;
            const details = document.getElementById('serviceDetails');

            setSummary('sum-service', this.value
                ? `<span class="sr-value">${name || opt.text.split('—')[0].trim()}</span>`
                : '<span class="sr-empty">Not selected</span>');

            if (this.value && (desc || price)) {
                document.getElementById('serviceDescription').textContent = desc || '';
                document.getElementById('servicePrice').textContent = price ? `₱${parseFloat(price).toFixed(2)}` : '';
                document.getElementById('servicePrice').style.display = price ? 'inline-block' : 'none';
                details.style.display = 'block';
            } else {
                details.style.display = 'none';
            }
        });

        // ── Render slots ──
        function renderSlots(slots) {
            const grid = document.getElementById('slotGrid');
            grid.innerHTML = '';
            const available = slots.filter(s => !s.booked);
            if (available.length === 0) { show('slotEmpty'); return; }

            const oldTime = "{{ old('appointment_time') }}";
            slots.forEach(slot => {
                const parts = slot.label.split(' – ');
                const card  = document.createElement('div');
                card.className     = 'slot-card' + (slot.booked ? ' booked' : '');
                card.dataset.value = slot.value;
                card.innerHTML = `
                    <div class="sc-start">${parts[0] ?? slot.label}${parts[1] ? ' – ' + parts[1] : ''}</div>
                    <div class="sc-end">${slot.duration_label || 'Flexible duration'}</div>`;

                if (!slot.booked) {
                    card.addEventListener('click', () => selectSlot(card, slot.value, slot.label));
                    if (oldTime && slot.value === oldTime) selectSlot(card, slot.value, slot.label);
                }
                grid.appendChild(card);
            });
        }

        function selectSlot(card, value, label) {
            document.querySelectorAll('.slot-card').forEach(c => c.classList.remove('selected'));
            card.classList.add('selected');
            document.getElementById('appointmentTime').value = value;
            setSummary('sum-time', `<span class="sr-value">${label || value}</span>`);
        }

        // ── Helpers ──
        function resetSlots() {
            document.getElementById('slotGrid').innerHTML    = '';
            document.getElementById('appointmentTime').value = '';
            hide('slotSection'); hide('slotLoading'); hide('slotEmpty');
        }
        function resetDateCards() { document.getElementById('dateGrid').innerHTML = ''; }
        function show(id) { document.getElementById(id).style.display = ''; }
        function hide(id) { document.getElementById(id).style.display = 'none'; }
        function setSummary(id, html) { document.getElementById(id).innerHTML = html; }

        // ── Submit ──
        function submitBooking() {
            const doctorId = document.getElementById('doctorSelect').value;
            const date     = document.getElementById('appointmentDate').value;
            const time     = document.getElementById('appointmentTime').value;
            if (!doctorId) { alert('Please select a doctor.'); return; }
            if (!date)     { alert('Please select an appointment date.'); return; }
            if (date < TODAY) { alert('Cannot book past dates.'); return; }
            if (!time)     { alert('Please select a time slot.'); return; }
            document.getElementById('bookingForm').submit();
        }

        // ── Restore state ──
        window.addEventListener('load', function () {
            const params   = new URLSearchParams(window.location.search);
            const doctorId = "{{ old('doctor_id') }}" || params.get('doctor_id');
            const date     = "{{ old('appointment_date') }}" || params.get('appointment_date');
            const time     = "{{ old('appointment_time') }}" || params.get('appointment_time');

            if (!doctorId) return;
            $('#doctorSelect').val(doctorId).trigger('change');

            if (date && date >= TODAY) {
                setTimeout(() => {
                    const card = document.querySelector(`.date-card[data-date="${date}"]`);
                    if (card) {
                        card.click();
                        if (time) {
                            const waitForSlot = setInterval(() => {
                                const slotCard = document.querySelector(`.slot-card[data-value="${time}"]`);
                                if (slotCard && !slotCard.classList.contains('booked')) {
                                    slotCard.click();
                                    clearInterval(waitForSlot);
                                } else if (document.getElementById('slotLoading').style.display === 'none') {
                                    clearInterval(waitForSlot);
                                }
                            }, 100);
                        }
                    }
                }, 150);
            }
        });
    </script>

</x-app-layout>