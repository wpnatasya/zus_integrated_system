<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Reports | ZUS Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #F8F7F2;
            font-family: Arial, sans-serif;
            color: #00205B;
        }

        .topbar {
            background: #00205B;
            color: white;
            padding: 20px 35px;
        }

        .container-main {
            padding: 35px;
        }

        .page-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 32, 91, 0.06);
        }

        .btn-primary {
            background: #00205B;
            border-color: #00205B;
        }

        .btn-primary:hover {
            background: #001638;
            border-color: #001638;
        }

        .btn-outline-primary {
            color: #00205B;
            border-color: #00205B;
        }

        .btn-outline-primary:hover {
            background: #00205B;
            border-color: #00205B;
            color: white;
        }

        .table thead th {
            background: #E9EEF5;
            color: #00205B;
            font-size: 13px;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
        }

        .status {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .pending {
            background: #FFF3CD;
            color: #856404;
        }

        .approved {
            background: #D1ECF1;
            color: #0C5460;
        }

        .in_progress {
            background: #DCE5FF;
            color: #2446A0;
        }

        .resolved {
            background: #D4EDDA;
            color: #155724;
        }

        .filter-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        @media (max-width: 768px) {
            .container-main {
                padding: 18px;
            }

            .topbar {
                padding: 18px;
            }

            .page-card {
                padding: 18px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

<div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">

    <div class="management-brand">
<img src="{{ asset('images/zus-logo.png') }}"
     alt="ZUS Coffee Logo"
     class="management-brand-logo">
<div>
        <h4 class="mb-1 fw-bold">ZUS Coffee</h4>
        <small>Maintenance Report Management</small>
    </div></div>

    <a href="{{ url('/admin/dashboard') }}"
       class="btn btn-outline-light btn-sm">

        <i class="bi bi-arrow-left me-1"></i>
        Dashboard

    </a>

</div>

<div class="container-main">

    <!-- Page Heading and Archive Navigation -->

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>

            <h3 class="fw-bold">Maintenance Reports</h3>

            <p class="text-muted mb-0">
                View, monitor and manage maintenance requests
                submitted by branch managers.
            </p>

        </div>

        <a href="{{ route('admin.maintenance.archived') }}"
           class="btn btn-primary">

            <i class="bi bi-archive me-2"></i>
            Archived Reports

        </a>

    </div>

    <!-- Notifications -->

    @if(session('success'))

        <div class="alert alert-success">

            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger">

            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}

        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">
            Please check the submitted information.
        </div>

    @endif

    <div class="page-card">

        <!-- Search and Filters -->

        <form method="GET"
              action="{{ route('admin.maintenance.index') }}"
              class="row g-3 mb-4">

            <div class="col-md-5">

                <label for="search" class="filter-label">
                    Search Reports
                </label>

                <input
                    id="search"
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by title or description"
                    value="{{ request('search') }}"
                >

            </div>

            <div class="col-md-3">

                <label for="status" class="filter-label">
                    Status
                </label>

                <select id="status" name="status" class="form-select">

                    <option value="">All Statuses</option>

                    <option value="pending"
                        {{ request('status') == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="approved"
                        {{ request('status') == 'approved' ? 'selected' : '' }}>
                        Approved
                    </option>

                    <option value="in_progress"
                        {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                        In Progress
                    </option>

                    <option value="resolved"
                        {{ request('status') == 'resolved' ? 'selected' : '' }}>
                        Resolved
                    </option>

                </select>

            </div>

            <div class="col-md-2">

                <label for="priority" class="filter-label">
                    Priority
                </label>

                <select id="priority" name="priority" class="form-select">

                    <option value="">All Priorities</option>

                    <option value="low"
                        {{ request('priority') == 'low' ? 'selected' : '' }}>
                        Low
                    </option>

                    <option value="medium"
                        {{ request('priority') == 'medium' ? 'selected' : '' }}>
                        Medium
                    </option>

                    <option value="high"
                        {{ request('priority') == 'high' ? 'selected' : '' }}>
                        High
                    </option>

                    <option value="urgent"
                        {{ request('priority') == 'urgent' ? 'selected' : '' }}>
                        Urgent
                    </option>

                </select>

            </div>

            <div class="col-md-2 d-flex align-items-end gap-2">

                <button type="submit" class="btn btn-primary w-100">

                    <i class="bi bi-search me-1"></i>
                    Filter

                </button>

            </div>

            <div class="col-12">

                <a href="{{ route('admin.maintenance.index') }}"
                   class="text-decoration-none small">

                    Clear Filters

                </a>

            </div>

        </form>

        <!-- Maintenance Records -->

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <h5 class="fw-bold mb-0">
                Active Maintenance Records
            </h5>

            <span class="text-muted small">
                {{ $maintenanceRequests->total() }} matching reports
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Report Title</th>
                        <th>Outlet</th>
                        <th>Submitted By</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Date Submitted</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($maintenanceRequests as $report)

                        <tr>

                            <td>
                                {{ $maintenanceRequests->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $report->title }}
                            </td>

                            <td>
                                {{ $report->outlet->outlet_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $report->user->name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $report->category->category_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ ucfirst($report->priority) }}
                            </td>

                            <td>

                                <span class="status {{ $report->status }}">

                                    {{ ucwords(str_replace('_', ' ', $report->status)) }}

                                </span>

                            </td>

                            <td>

                                {{ $report->submitted_at?->format('d M Y') ?? $report->created_at?->format('d M Y') ?? 'N/A' }}

                            </td>

                            <td>

                                <a href="{{ route('admin.maintenance.show', $report) }}"
                                   class="btn btn-sm btn-outline-primary text-nowrap">

                                    <i class="bi bi-eye me-1"></i>
                                    View Details

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9"
                                class="text-center text-muted py-5">

                                <i class="bi bi-clipboard-x fs-2 d-block mb-2"></i>

                                No maintenance reports found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $maintenanceRequests->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>

</body>
</html>
