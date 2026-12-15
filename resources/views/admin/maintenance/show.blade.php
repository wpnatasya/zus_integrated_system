<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Details | ZUS Coffee</title>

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
            max-width: 1100px;
            margin: auto;
        }

        .page-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 32, 91, 0.06);
            margin-bottom: 22px;
        }

        .btn-primary {
            background: #00205B;
            border-color: #00205B;
        }

        .btn-primary:hover {
            background: #001638;
            border-color: #001638;
        }

        .detail-label {
            color: #68717C;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: 600;
            margin-bottom: 20px;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .pending { background: #FFF3CD; color: #856404; }
        .approved { background: #D1ECF1; color: #0C5460; }
        .in_progress { background: #DCE5FF; color: #2446A0; }
        .resolved { background: #D4EDDA; color: #155724; }

        .report-image {
            max-width: 100%;
            max-height: 350px;
            border-radius: 10px;
            object-fit: contain;
        }

        @media (max-width: 768px) {
            .container-main { padding: 18px; }
            .topbar { padding: 18px; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

<div class="topbar d-flex justify-content-between align-items-center">
    <div class="management-brand">
<img src="{{ asset('images/zus-logo.png') }}"
     alt="ZUS Coffee Logo"
     class="management-brand-logo">
<div>
        <h4 class="mb-1 fw-bold">ZUS Coffee</h4>
        <small>Maintenance Report Management</small>
    </div></div>

    <a href="{{ route('admin.maintenance.index') }}" class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="container-main">

    <div class="mb-4">
        <h3 class="fw-bold">Maintenance Report Details</h3>
        <p class="text-muted mb-0">
            Review the submitted request and manage its progress.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="page-card">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
            <div>
                <h5 class="fw-bold mb-1">{{ $maintenanceRequest->title }}</h5>
                <small class="text-muted">
                    Report #{{ $maintenanceRequest->id }}
                </small>
            </div>

            <span class="status {{ $maintenanceRequest->status }}">
                {{ ucwords(str_replace('_', ' ', $maintenanceRequest->status)) }}
            </span>
        </div>

        <hr>

        <h6 class="fw-bold mb-4">Report Information</h6>

        <div class="row">
            <div class="col-md-6">
                <div class="detail-label">Submitted By</div>
                <div class="detail-value">
                    {{ $maintenanceRequest->user->name ?? 'N/A' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Outlet</div>
                <div class="detail-value">
                    {{ $maintenanceRequest->outlet->outlet_name ?? 'N/A' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Maintenance Category</div>
                <div class="detail-value">
                    {{ $maintenanceRequest->category->category_name ?? 'N/A' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Priority</div>
                <div class="detail-value">
                    {{ ucfirst($maintenanceRequest->priority) }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Date Submitted</div>
                <div class="detail-value">
                    {{ $maintenanceRequest->submitted_at?->format('d M Y, h:i A') ?? $maintenanceRequest->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                </div>
            </div>

            <div class="col-12">
                <div class="detail-label">Description</div>
                <div class="detail-value fw-normal">
                    {{ $maintenanceRequest->description }}
                </div>
            </div>
        </div>

        @if($maintenanceRequest->image)
            <hr>

            <h6 class="fw-bold mb-3">Uploaded Maintenance Photo</h6>

            <img
                src="{{ asset('storage/' . $maintenanceRequest->image) }}"
                alt="Maintenance report photo"
                class="report-image"
            >
        @endif

    </div>

    <div class="page-card">

        <h5 class="fw-bold mb-3">Update Maintenance Status</h5>

        <p class="text-muted small">
            Select the latest status and add remarks if necessary.
        </p>

        <form
            method="POST"
            action="{{ route('admin.maintenance.update', $maintenanceRequest) }}"
        >
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Report Status</label>

                <select name="status" class="form-select" required>
                    <option value="pending" {{ old('status', $maintenanceRequest->status) == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="approved" {{ old('status', $maintenanceRequest->status) == 'approved' ? 'selected' : '' }}>
                        Approved
                    </option>

                    <option value="in_progress" {{ old('status', $maintenanceRequest->status) == 'in_progress' ? 'selected' : '' }}>
                        In Progress
                    </option>

                    <option value="resolved" {{ old('status', $maintenanceRequest->status) == 'resolved' ? 'selected' : '' }}>
                        Resolved
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Administrative Remarks</label>

                <textarea
                    name="remarks"
                    class="form-control"
                    rows="4"
                    placeholder="Enter remarks or maintenance progress notes..."
                >{{ old('remarks') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Save Update
            </button>
        </form>

    </div>

    <div class="page-card">

        <h5 class="fw-bold mb-4">Maintenance Update History</h5>

        @forelse($maintenanceRequest->updates->sortByDesc('created_at') as $update)
            <div class="border rounded-3 p-3 mb-3">

                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <strong>
                        {{ ucwords(str_replace('_', ' ', $update->old_status ?? 'N/A')) }}
                        <i class="bi bi-arrow-right mx-1"></i>
                        {{ ucwords(str_replace('_', ' ', $update->new_status)) }}
                    </strong>

                    <small class="text-muted">
                        {{ $update->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </small>
                </div>

                <p class="small text-muted mt-2 mb-1">
                    Updated by: {{ $update->updatedBy->name ?? 'N/A' }}
                </p>

                @if($update->remarks)
                    <p class="mb-0 mt-2">{{ $update->remarks }}</p>
                @endif

            </div>
        @empty
            <p class="text-muted mb-0">
                No maintenance updates have been recorded yet.
            </p>
        @endforelse

    </div>

</div>

@if($maintenanceRequest->status === 'resolved')

    <div class="container mb-4">
        <div class="card border-0 shadow-sm p-4">

            <h5 class="fw-bold" style="color: #00205B;">
                <i class="bi bi-archive me-2"></i>
                Archive Maintenance Report
            </h5>

            <p class="text-muted">
                Archive this resolved maintenance report.
                You can restore it later from Archived Reports.
            </p>

            <form method="POST"
                  action="{{ route('admin.maintenance.destroy', $maintenanceRequest) }}"
                  onsubmit="return confirm('Are you sure you want to archive this report?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn"
                        style="background: #00205B; color: white;">

                    <i class="bi bi-archive me-2"></i>
                    Archive Report

                </button>

            </form>

        </div>
    </div>

@endif

</body>
</html>
