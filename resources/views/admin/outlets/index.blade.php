<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outlet Management | ZUS Integrated System</title>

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
            padding: 20px 30px;
        }

        .content {
            padding: 35px;
        }

        .page-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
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
            background: #E9EEF5;
            color: #00205B;
            font-weight: 600;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .status-active {
            background: #DDF5E8;
            color: #18794E;
        }

        .status-inactive {
            background: #FCE8E8;
            color: #B42318;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .content {
                padding: 20px 12px;
            }

            .topbar {
                padding: 18px;
            }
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
            <h4 class="mb-1">ZUS Integrated Management System</h4>
            <small>Administrator Portal</small>
        </div></div>

        <a href="{{ url('/admin/dashboard') }}" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left"></i> Dashboard
        </a>
    </div>

    <div class="content">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h3 class="fw-bold mb-1">Outlet Management</h3>
                <p class="text-muted mb-0">View and manage registered ZUS Coffee outlets.</p>
            </div>

            <a href="{{ route('admin.outlets.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add New Outlet
            </a>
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

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="page-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Registered Outlets</h5>
                <span class="text-muted small">
                    Total: {{ $outlets->total() }} outlets
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Outlet Name</th>
                            <th>Outlet Code</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($outlets as $outlet)
                            <tr>
                                <td>{{ $outlets->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $outlet->outlet_name }}</td>
                                <td>{{ $outlet->outlet_code }}</td>
                                <td>{{ $outlet->city }}</td>
                                <td>{{ $outlet->state }}</td>
                                <td>{{ $outlet->phone ?? 'Not provided' }}</td>
                                <td>
                                    <span class="status-badge {{ $outlet->status === 'active' ? 'status-active' : 'status-inactive' }}">
                                        {{ ucfirst($outlet->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.outlets.edit', $outlet) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit outlet">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.outlets.destroy', $outlet) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this outlet?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete outlet">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    No outlets have been registered yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $outlets->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</body>
</html>
