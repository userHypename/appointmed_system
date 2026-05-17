<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h1 class="page-title">User Management</h1>
                <p class="page-subtitle">Manage all registered accounts in the system</p>
            </div>
            <div>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary-modern">
                    <i class="bi bi-person-plus me-2"></i>Add New User
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="alert alert-success border-0 rounded-3 fade-in-up" role="alert" 
         style="background: linear-gradient(135deg, #e6f4ef 0%, #d4e8df 100%); border-left: 4px solid var(--success);">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill text-success fs-5"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger border-0 rounded-3 fade-in-up" role="alert"
         style="background: linear-gradient(135deg, #fef0ef 0%, #fde4e2 100%); border-left: 4px solid var(--danger);">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-circle-fill text-danger fs-5"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif

    {{-- Search & Filter Bar --}}
    <div class="card-modern mb-4">
        <div class="p-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label-modern">Search</label>
                    <div class="position-relative">
                        <i class="bi bi-search position-absolute text-muted" 
                           style="left: 16px; top: 50%; transform: translateY(-50%); font-size: 0.9rem;"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control-modern w-100" 
                               style="padding-left: 42px;"
                               placeholder="Search by name or email...">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label-modern">Filter by Role</label>
                    <select name="role" class="form-select-modern w-100">
                        <option value="">All Roles</option>
                        <option value="admin" {{ request('role')==='admin' ? 'selected' : '' }}>Admin</option>
                        <option value="doctor" {{ request('role')==='doctor' ? 'selected' : '' }}>Doctor</option>
                        <option value="patient" {{ request('role')==='patient' ? 'selected' : '' }}>Patient</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-modern flex-grow-1">
                            <i class="bi bi-funnel me-2"></i>Apply Filters
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-modern">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @php
    $allUsersQuery = \App\Models\User::with(['admin', 'patient', 'doctor', 'contact', 'address']);
    if (request('search')) {
        $allUsersQuery->where(function($q) {
            $q->where('email', 'like', '%' . request('search') . '%')
              ->orWhereHas('admin', function($sub) {
                  $sub->where('first_name', 'like', '%' . request('search') . '%')
                      ->orWhere('last_name', 'like', '%' . request('search') . '%');
              })
              ->orWhereHas('doctor', function($sub) {
                  $sub->where('first_name', 'like', '%' . request('search') . '%')
                      ->orWhere('last_name', 'like', '%' . request('search') . '%');
              })
              ->orWhereHas('patient', function($sub) {
                  $sub->where('first_name', 'like', '%' . request('search') . '%')
                      ->orWhere('last_name', 'like', '%' . request('search') . '%');
              });
        });
    }
    if (request('role')) {
        $allUsersQuery->where('role', request('role'));
    }
    $allUsers = $allUsersQuery->orderBy('created_at', 'desc')->get();
    $admins = $allUsers->where('role', 'admin');
    $doctors = $allUsers->where('role', 'doctor');
    $patients = $allUsers->where('role', 'patient');
    @endphp

    {{-- Role Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card text-center p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="stat-icon mx-auto" style="width: 40px; height: 40px; background: rgba(15, 92, 142, 0.1);">
                        <i class="bi bi-shield-fill text-primary"></i>
                    </div>
                    <span class="badge-modern bg-primary-light text-primary">Admins</span>
                </div>
                <h3 class="fw-bold mt-2 mb-0 text-primary">{{ $admins->count() }}</h3>
                <small class="text-muted">Administrators</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card text-center p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="stat-icon mx-auto" style="width: 40px; height: 40px; background: rgba(52, 152, 219, 0.1);">
                        <i class="bi bi-person-badge-fill text-info"></i>
                    </div>
                    <span class="badge-modern bg-info-light text-info">Doctors</span>
                </div>
                <h3 class="fw-bold mt-2 mb-0 text-info">{{ $doctors->count() }}</h3>
                <small class="text-muted">Medical Staff</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card text-center p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="stat-icon mx-auto" style="width: 40px; height: 40px; background: rgba(46, 125, 94, 0.1);">
                        <i class="bi bi-person-heart-fill text-success"></i>
                    </div>
                    <span class="badge-modern bg-success-light text-success">Patients</span>
                </div>
                <h3 class="fw-bold mt-2 mb-0 text-success">{{ $patients->count() }}</h3>
                <small class="text-muted">Total Patients</small>
            </div>
        </div>
    </div>

    {{-- Admins Section --}}
    @if($admins->isNotEmpty() || !request('role') || request('role') === 'admin')
    <div class="card-modern mb-4">
        <div class="card-header-modern">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: var(--primary-light);">
                    <i class="bi bi-shield-fill text-primary"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0">Administrators</h5>
                    <small class="text-muted">System administrators with full access</small>
                </div>
            </div>
        </div>
        <div class="p-0">
            @if($admins->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-shield-slash fs-1 d-block mb-2 opacity-25"></i>
                <p class="mb-0">No administrators found.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Registered</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins->values() as $i => $user)
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-circle bg-primary text-white">
                                        {{ strtoupper(substr($user->email, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $user->admin?->first_name }} {{ $user->admin?->last_name }}</div>
                                        <div class="small text-muted">ID: {{ $user->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="small text-muted">{{ $user->email }}</span>
                            </td>
                            <td>
                                <span class="small text-muted">{{ $user->contact->contact_number ?? '—' }}</span>
                            </td>
                            <td>
                                <span class="small text-muted">{{ $user->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary rounded-circle px-2 py-1" 
                                            type="button" data-bs-toggle="dropdown" style="width: 32px; height: 32px;">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('admin.users.show', $user) }}">
                                                <i class="bi bi-eye me-2 text-primary"></i> View Profile
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('admin.users.edit', $user) }}">
                                                <i class="bi bi-pencil me-2 text-warning"></i> Edit User
                                            </a>
                                        </li>
                                        @if(Auth::id() !== $user->id)
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('Delete this user? This action cannot be undone.')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="dropdown-item py-2 text-danger">
                                                    <i class="bi bi-trash me-2"></i> Delete User
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                    </ul>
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
    @endif

    {{-- Doctors Section --}}
    @if($doctors->isNotEmpty() || !request('role') || request('role') === 'doctor')
    <div class="card-modern mb-4">
        <div class="card-header-modern">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: var(--info-light);">
                    <i class="bi bi-person-badge-fill text-info"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0">Medical Staff</h5>
                    <small class="text-muted">Doctors and healthcare providers</small>
                </div>
            </div>
        </div>
        <div class="p-0">
            @if($doctors->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-person-badge-slash fs-1 d-block mb-2 opacity-25"></i>
                <p class="mb-0">No doctors found.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Doctor</th>
                            <th>Email</th>
                            <th>Specialty</th>
                            <th>Services</th>
                            <th>Registered</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($doctors->values() as $i => $user)
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-circle bg-info text-white">
                                        {{ strtoupper(substr($user->email, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Dr. {{ $user->doctor?->first_name }} {{ $user->doctor?->last_name }}</div>
                                        <div class="small text-muted">ID: {{ $user->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="small text-muted">{{ $user->email }}</span>
                            </td>
                            <td>
                                <span class="badge-modern bg-info-light text-info">{{ $user->doctor?->specialty ?? 'General Practice' }}</span>
                            </td>
                            <td>
                                @php $svcCount = $user->doctor?->services?->count() ?? 0; @endphp
                                @if($svcCount > 0)
                                <span class="badge-modern bg-primary-light text-primary">
                                    {{ $svcCount }} service{{ $svcCount > 1 ? 's' : '' }}
                                </span>
                                @else
                                <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="small text-muted">{{ $user->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary rounded-circle px-2 py-1" 
                                            type="button" data-bs-toggle="dropdown" style="width: 32px; height: 32px;">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('admin.users.show', $user) }}">
                                                <i class="bi bi-eye me-2 text-primary"></i> View Profile
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('admin.users.edit', $user) }}">
                                                <i class="bi bi-pencil me-2 text-warning"></i> Edit User
                                            </a>
                                        </li>
                                        @if(Auth::id() !== $user->id)
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('Delete this user? This action cannot be undone.')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="dropdown-item py-2 text-danger">
                                                    <i class="bi bi-trash me-2"></i> Delete User
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                    </ul>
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
    @endif

    {{-- Patients Section --}}
    @if($patients->isNotEmpty() || !request('role') || request('role') === 'patient')
    <div class="card-modern">
        <div class="card-header-modern">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: var(--success-light);">
                    <i class="bi bi-person-heart-fill text-success"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0">Patients</h5>
                    <small class="text-muted">Registered patients in the system</small>
                </div>
            </div>
        </div>
        <div class="p-0">
            @if($patients->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-people-slash fs-1 d-block mb-2 opacity-25"></i>
                <p class="mb-0">No patients found.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Blood Type</th>
                            <th>Registered</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($patients->values() as $i => $user)
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-circle bg-success text-white">
                                        {{ strtoupper(substr($user->email, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $user->patient?->first_name }} {{ $user->patient?->last_name }}</div>
                                        <div class="small text-muted">ID: {{ $user->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="small text-muted">{{ $user->email }}</span>
                            </td>
                            <td>
                                <span class="small text-muted">{{ $user->contact->contact_number ?? '—' }}</span>
                            </td>
                            <td>
                                @if($user->patient?->blood_type)
                                <span class="badge-modern bg-danger-light text-danger">
                                    <i class="bi bi-droplet-fill me-1"></i>{{ $user->patient->blood_type }}
                                </span>
                                @else
                                <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="small text-muted">{{ $user->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary rounded-circle px-2 py-1" 
                                            type="button" data-bs-toggle="dropdown" style="width: 32px; height: 32px;">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('admin.users.show', $user) }}">
                                                <i class="bi bi-eye me-2 text-primary"></i> View Profile
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('admin.users.edit', $user) }}">
                                                <i class="bi bi-pencil me-2 text-warning"></i> Edit User
                                            </a>
                                        </li>
                                        @if(Auth::id() !== $user->id)
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('Delete this user? This action cannot be undone.')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="dropdown-item py-2 text-danger">
                                                    <i class="bi bi-trash me-2"></i> Delete User
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                    </ul>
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
    @endif
</x-app-layout>

<style>
    .avatar-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    
    .bg-primary-light { background: rgba(15, 92, 142, 0.1); }
    .bg-info-light { background: rgba(52, 152, 219, 0.1); }
    .bg-success-light { background: rgba(46, 125, 94, 0.1); }
    .bg-danger-light { background: rgba(199, 62, 58, 0.1); }
    
    .text-primary { color: var(--primary) !important; }
    .text-info { color: var(--info) !important; }
    .text-success { color: var(--success) !important; }
    .text-danger { color: var(--danger) !important; }
</style>s