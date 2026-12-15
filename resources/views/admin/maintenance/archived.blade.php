<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archived Maintenance Reports | ZUS Coffee</title>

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
            max-width: 1400px;
            margin: auto;
            padding: 35px;
        }

        .page-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 22px;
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

        .table thead th {
            background: #F8F7F2;
            color: #00205B;
            white-space: nowrap;
            font-size: 13px;
            padding: 15px;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            font-size: 14px;
        }

        .archive-badge {
            background: #E9EEF5;
            color: #00205B;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .info-panel {
            background: #E9EEF5;
            color: #00205B;
            border-radius: 10px;
            padding: 20px;
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
        }

        .empty-icon {
            font-size: 45px;
            color: #A5B9D4;
        }

        @media (max-width: 768px) {
            .container-main,
            .topbar,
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
        <h4 class="fw-bold mb-1">ZUS Coffee</h4>
        <small>Maintenance Report Management</small>
    </div></div>

    <a href="{{ route('admin.maintenance.index') }}"
       class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Maintenance
    </a>
</div>

<div class="container-main">

    <div class="mb-4">
        <h3 class="fw-bold">
            <i class="bi bi-archive me-2"></i>
            Archived Maintenance Reports
        </h3>

        <p class="text-muted mb-0">
            View and restore previously archived maintenance records.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="info-panel mb-4">
        <div class="d-flex align-items-start gap-3">

            <i class="bi bi-shield-check fs-3"></i>

            <div>
                <strong>Maintenance Record Preservation</strong>

                <p class="small mb-0 mt-1">
                    Archived maintenance reports remain stored in
                    the database together with their information,
                    uploaded photos and maintenance update history.
                    Administrators can restore these records when required.
                </p>
            </div>

        </div>
    </div>

    <div class="page-card">

        <h6 class="fw-bold mb-3">
            Search Archived Reports
        </h6>

        <form method="GET"
              action="{{ route('admin.maintenance.archived') }}">

            <div class="row g-3">

                <div class="col-md-8">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Search report title or description..."
                    >
                </div>

                <div class="col-md-2">
                    <button type="submit"
                            class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('admin.maintenance.archived') }}"
                       class="btn btn-light border w-100">
                        Reset
                    </a>
                </div>

            </div>

        </form>

    </div>

    <div class="page-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <h5 class="fw-bold mb-0">
                Archived Records
            </h5>

            <span class="text-muted small">
                {{ $maintenanceRequests->total() }} archived reports
            </span>

        </div>

        @if($maintenanceRequests->count() > 0)

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Report ID</th>
                            <th>Report Title</th>
                            <th>Outlet</th>
                            <th>Submitted By</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Archived Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($maintenanceRequests as $report)

                            <tr>

                                <td>#{{ $report->id }}</td>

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
                                    <span class="archive-badge">
                                        Archived
                                    </span>
                                </td>

                                <td>
                                    {{ $report->deleted_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                </td>

                                <td>

                                    <form method="POST"
                                          action="{{ route('admin.maintenance.restore', $report->id) }}"
                                          onsubmit="return confirm('Restore this maintenance report?');">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-outline-primary btn-sm text-nowrap">

                                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                                            Restore

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $maintenanceRequests->links() }}
            </div>

        @else

            <div class="empty-state">

                <i class="bi bi-archive empty-icon"></i>

                <h5 class="fw-bold mt-3">
                    No Archived Reports Found
                </h5>

                <p class="text-muted">

                    @if(request()->filled('search'))
                        No archived reports match your search.
                    @else
                        Archived maintenance reports will appear here.
                    @endif

                </p>

                <a href="{{ route('admin.maintenance.index') }}"
                   class="btn btn-primary">

                    <i class="bi bi-arrow-left me-1"></i>
                    Back to Maintenance Reports

                </a>

            </div>

        @endif

    </div>

</div>

</body>
</html>
