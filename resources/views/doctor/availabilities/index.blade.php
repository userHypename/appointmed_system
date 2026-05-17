<x-app-layout>

    <x-slot name="header">
        <div class="availability-header">
            <div class="header-section">
                <div class="header-icon-container">
                    <i class="bi bi-calendar-week"></i>
                </div>
                <div>
                    <h1 class="header-title">My Availability</h1>
                    <p class="header-description">Manage your consultation hours and time slots</p>
                </div>
            </div>
            <button type="button" class="btn-primary-outline" data-bs-toggle="modal" data-bs-target="#addSlotModal">
                <i class="bi bi-plus-circle"></i>
                <span>Add Time Slot</span>
            </button>
        </div>
    </x-slot>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="alert-modern alert-success-modern" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
        <button type="button" class="alert-close" data-bs-dismiss="alert">×</button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert-modern alert-error-modern" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span>{{ session('error') }}</span>
        <button type="button" class="alert-close" data-bs-dismiss="alert">×</button>
    </div>
    @endif

    @if(session('_add_error'))
    <div class="alert-modern alert-error-modern" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span><strong>Add Slot Failed:</strong> {{ session('_add_error') }}</span>
        <button type="button" class="alert-close" data-bs-dismiss="alert">×</button>
    </div>
    @endif

    @if(session('_edit_error'))
    <div class="alert-modern alert-error-modern" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span><strong>Update Slot Failed:</strong> {{ session('_edit_error') }}</span>
        <button type="button" class="alert-close" data-bs-dismiss="alert">×</button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert-modern alert-error-modern" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span>{{ $errors->first() }}</span>
        <button type="button" class="alert-close" data-bs-dismiss="alert">×</button>
    </div>
    @endif

    {{-- Stats Cards --}}
    <div class="stats-container">
        <div class="stat-item stat-total">
            <div class="stat-icon">
                <i class="bi bi-calendar3"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $availabilities->total() }}</span>
                <span class="stat-label">Total Slots</span>
            </div>
            <div class="stat-badge">All Time</div>
        </div>

        <div class="stat-item stat-upcoming">
            <div class="stat-icon">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $upcomingCount }}</span>
                <span class="stat-label">Upcoming Slots</span>
            </div>
            <div class="stat-badge">Future</div>
        </div>

        <div class="stat-item stat-today">
            <div class="stat-icon">
                <i class="bi bi-calendar-day"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $todayCount }}</span>
                <span class="stat-label">Today's Slots</span>
            </div>
            <div class="stat-badge">Active</div>
        </div>

        <div class="stat-item stat-past">
            <div class="stat-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $pastCount }}</span>
                <span class="stat-label">Past Slots</span>
            </div>
            <div class="stat-badge">Archived</div>
        </div>
    </div>

    {{-- Availability Table --}}
    <div class="table-container">
        <div class="table-header">
            <div>
                <h3 class="table-title">Scheduled Time Slots</h3>
                <p class="table-subtitle">Manage your availability for patient appointments</p>
            </div>
            <div class="table-info">
                <i class="bi bi-database"></i>
                <span>{{ $availabilities->total() }} slots total</span>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="availability-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Day</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($availabilities as $slot)
                    @php
                    $start = \Carbon\Carbon::parse($slot->start_time);
                    $end = \Carbon\Carbon::parse($slot->end_time);
                    $duration = $start->diffInMinutes($end);
                    $hours = intdiv($duration, 60);
                    $mins = $duration % 60;
                    $durationLabel = ($hours > 0 ? $hours . 'h ' : '') . ($mins > 0 ? $mins . 'm' : '');
                    @endphp
                    <tr>
                        <td class="col-index">
                            {{ ($availabilities->currentPage() - 1) * $availabilities->perPage() + $loop->iteration }}
                        </td>
                        <td class="col-date">
                            <strong>{{ \Carbon\Carbon::parse($slot->available_date)->format('d M Y') }}</strong>
                        </td>
                        <td class="col-day">
                            {{ \Carbon\Carbon::parse($slot->available_date)->format('l') }}
                        </td>
                        <td class="col-time">
                            <i class="bi bi-clock"></i> {{ $start->format('h:i A') }}
                        </td>
                        <td class="col-time">
                            <i class="bi bi-clock"></i> {{ $end->format('h:i A') }}
                        </td>
                        <td class="col-duration">
                            <span class="duration-badge">
                                <i class="bi bi-hourglass-split"></i> {{ $durationLabel }}
                            </span>
                        </td>
                        <td class="col-status">
                            @php $availDate = \Carbon\Carbon::parse($slot->available_date); @endphp
                            @if($availDate->isPast() && !$availDate->isToday())
                            <span class="status-badge status-past">Past</span>
                            @elseif($availDate->isToday())
                            <span class="status-badge status-today">Today</span>
                            @else
                            <span class="status-badge status-upcoming">Upcoming</span>
                            @endif
                        </td>
                        <td class="col-actions">
                            <div class="action-menu">
                                <button type="button" class="action-trigger" onclick="openEditModal(
                                    {{ $slot->id }},
                                    '{{ \Carbon\Carbon::parse($slot->available_date)->format('Y-m-d') }}',
                                    '{{ $start->format('H:i') }}',
                                    '{{ $end->format('H:i') }}'
                                )">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form method="POST" action="{{ route('doctor.availabilities.destroy', $slot) }}"
                                    onsubmit="return confirm('Delete this time slot?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-trigger action-delete">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            <div class="empty-state-content">
                                <i class="bi bi-calendar-x"></i>
                                <h4>No time slots added</h4>
                                <p>Click "Add Time Slot" to set your availability for patient appointments.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($availabilities, 'hasPages') && $availabilities->hasPages())
        <div class="pagination-container">
            <div class="pagination-info">
                Showing {{ $availabilities->firstItem() }} to {{ $availabilities->lastItem() }}
                of {{ $availabilities->total() }} slots
            </div>
            <div class="pagination-links">
                {{ $availabilities->links() }}
            </div>
        </div>
        @endif
    </div>

    {{-- ── Add Slot Modal (ORIGINAL WORKING CODE - PRESERVED) ── --}}
    <div class="modal fade" id="addSlotModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h6 class="modal-title fw-bold">
                        <i class="bi bi-calendar-plus me-2 text-primary"></i> Add Time Slot
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pb-4 pt-3">

                    @if(session('_add_error'))
                    <div class="alert alert-danger rounded-3 border-0 mb-3 py-2">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        {{ session('_add_error') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('doctor.availabilities.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Available Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="available_date" value="{{ old('available_date') }}"
                                min="{{ now()->format('Y-m-d') }}"
                                class="form-control @error('available_date') is-invalid @enderror" required>
                            @error('available_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label fw-semibold">
                                    Start Time <span class="text-danger">*</span>
                                </label>
                                <input type="time" name="start_time" value="{{ old('start_time') }}"
                                    class="form-control @error('start_time') is-invalid @enderror" required>
                                @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">
                                    End Time <span class="text-danger">*</span>
                                </label>
                                <input type="time" name="end_time" value="{{ old('end_time') }}"
                                    class="form-control @error('end_time') is-invalid @enderror" required>
                                @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 rounded-3">
                                <i class="bi bi-plus-lg me-1"></i> Add Slot
                            </button>
                            <button type="button" class="btn btn-outline-secondary px-4 rounded-3"
                                data-bs-dismiss="modal">
                                Cancel
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Edit Slot Modal (ORIGINAL WORKING CODE - PRESERVED) ── --}}
    <div class="modal fade" id="editSlotModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h6 class="modal-title fw-bold">
                        <i class="bi bi-calendar-check me-2 text-warning"></i> Edit Time Slot
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pb-4 pt-3">

                    @if(session('_edit_error'))
                    <div class="alert alert-danger rounded-3 border-0 mb-3 py-2">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        {{ session('_edit_error') }}
                    </div>
                    @endif

                    <form method="POST" id="editSlotForm" action="">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Available Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="edit_available_date" name="available_date" class="form-control"
                                required>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label fw-semibold">
                                    Start Time <span class="text-danger">*</span>
                                </label>
                                <input type="time" id="edit_start_time" name="start_time" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">
                                    End Time <span class="text-danger">*</span>
                                </label>
                                <input type="time" id="edit_end_time" name="end_time" class="form-control" required>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning px-4 rounded-3">
                                <i class="bi bi-check-lg me-1"></i> Update Slot
                            </button>
                            <button type="button" class="btn btn-outline-secondary px-4 rounded-3"
                                data-bs-dismiss="modal">
                                Cancel
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openEditModal(id, date, startTime, endTime) {
            document.getElementById('editSlotForm').action = "{{ url('doctor/availabilities') }}/" + id;
            document.getElementById('edit_available_date').value = date;
            document.getElementById('edit_start_time').value     = startTime;
            document.getElementById('edit_end_time').value       = endTime;
            new bootstrap.Modal(document.getElementById('editSlotModal')).show();
        }

        // ── Re-open the correct modal on error ──
        @if(session('_edit_slot_id'))
            openEditModal(
                {{ session('_edit_slot_id') }},
                '{{ session('_edit_date') }}',
                '{{ session('_edit_start') }}',
                '{{ session('_edit_end') }}'
            );
        @elseif(session('_add_error') || old('available_date'))
            new bootstrap.Modal(document.getElementById('addSlotModal')).show();
        @endif
    </script>

    <style>
        /* ====== MODERN UI STYLES (Visual Only) ====== */
        
        /* Header */
        .availability-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-section {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-icon-container {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #1e6b48 0%, #145c3e 100%);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-icon-container i {
            font-size: 28px;
            color: white;
        }

        .header-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a2c3e;
            margin: 0 0 6px 0;
        }

        .header-description {
            font-size: 0.85rem;
            color: #6c7a8a;
            margin: 0;
        }

        .btn-primary-outline {
            background: transparent;
            border: 2px solid #1e6b48;
            color: #1e6b48;
            padding: 10px 24px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-primary-outline:hover {
            background: #1e6b48;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 107, 72, 0.2);
        }

        /* Alerts */
        .alert-modern {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            position: relative;
        }

        .alert-success-modern {
            background: #e8f5ee;
            border-left: 4px solid #1e6b48;
            color: #145c3e;
        }

        .alert-error-modern {
            background: #fef0ef;
            border-left: 4px solid #dc2626;
            color: #b91c1c;
        }

        .alert-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            margin-left: auto;
            color: inherit;
            opacity: 0.6;
        }

        .alert-close:hover { opacity: 1; }

        /* Stats Container */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-item {
            background: white;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            cursor: pointer;
        }

        .stat-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-total .stat-icon { background: #e8f4fd; color: #0f5c8e; }
        .stat-upcoming .stat-icon { background: #e8f5ee; color: #1e6b48; }
        .stat-today .stat-icon { background: #fef6e6; color: #e6a017; }
        .stat-past .stat-icon { background: #f1f5f9; color: #6c7a8a; }

        .stat-info {
            flex: 1;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: #1a2c3e;
            line-height: 1;
            margin-bottom: 4px;
            display: block;
        }

        .stat-label {
            font-size: 0.75rem;
            color: #6c7a8a;
            font-weight: 500;
        }

        .stat-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            font-size: 0.65rem;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
        }

        .stat-total .stat-badge { background: #e8f4fd; color: #0f5c8e; }
        .stat-upcoming .stat-badge { background: #e8f5ee; color: #1e6b48; }
        .stat-today .stat-badge { background: #fef6e6; color: #e6a017; }
        .stat-past .stat-badge { background: #f1f5f9; color: #6c7a8a; }

        /* Table Container */
        .table-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .table-header {
            padding: 24px 28px 0 28px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
        }

        .table-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a2c3e;
            margin: 0 0 4px 0;
        }

        .table-subtitle {
            font-size: 0.75rem;
            color: #6c7a8a;
            margin: 0;
        }

        .table-info {
            display: flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.75rem;
            color: #1e6b48;
            font-weight: 500;
        }

        .table-wrapper {
            overflow-x: auto;
            padding: 0 20px 20px 20px;
        }

        .availability-table {
            width: 100%;
            border-collapse: collapse;
        }

        .availability-table thead th {
            text-align: left;
            padding: 16px 12px;
            background: #f8fafc;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c7a8a;
            border-bottom: 2px solid #e2e8f0;
        }

        .availability-table tbody td {
            padding: 16px 12px;
            border-bottom: 1px solid #eef2f6;
            font-size: 0.85rem;
            color: #1a2c3e;
        }

        .availability-table tbody tr:hover {
            background: #f8fafc;
        }

        .col-index {
            font-weight: 600;
            color: #1e6b48;
            width: 50px;
        }

        .col-date strong {
            font-weight: 600;
            color: #1a2c3e;
        }

        .col-day {
            color: #6c7a8a;
        }

        .col-time i {
            margin-right: 6px;
            color: #1e6b48;
            font-size: 0.75rem;
        }

        .duration-badge {
            background: #e8f4fd;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
            color: #0f5c8e;
        }

        .duration-badge i {
            margin-right: 4px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .status-upcoming {
            background: #e8f5ee;
            color: #1e6b48;
        }

        .status-today {
            background: #fef6e6;
            color: #e6a017;
        }

        .status-past {
            background: #f1f5f9;
            color: #6c7a8a;
        }

        .action-menu {
            display: flex;
            gap: 8px;
        }

        .action-trigger {
            background: transparent;
            border: none;
            padding: 8px;
            border-radius: 8px;
            cursor: pointer;
            color: #6c7a8a;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .action-trigger:hover {
            background: #e8f5ee;
            color: #1e6b48;
        }

        .action-delete:hover {
            background: #fef0ef;
            color: #dc2626;
        }

        /* Pagination */
        .pagination-container {
            padding: 20px 28px;
            border-top: 1px solid #eef2f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .pagination-info {
            font-size: 0.75rem;
            color: #6c7a8a;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state-content i {
            font-size: 48px;
            color: #cbd5e1;
            margin-bottom: 16px;
            display: block;
        }

        .empty-state-content h4 {
            font-size: 1rem;
            font-weight: 600;
            color: #1a2c3e;
            margin-bottom: 8px;
        }

        .empty-state-content p {
            font-size: 0.8rem;
            color: #6c7a8a;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .availability-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .stats-container {
                grid-template-columns: 1fr;
            }
            .modal-body {
                padding: 1rem;
            }
        }
    </style>

</x-app-layout>