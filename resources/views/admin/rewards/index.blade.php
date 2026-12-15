<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reward Management | ZUS Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background: #F8F7F2; font-family: Arial, sans-serif; }
        .topbar { background: #00205B; padding: 18px 35px; }
        .main-content { padding: 35px; }
        .page-title { color: #00205B; font-weight: 700; }
        .content-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }
        .btn-primary { background: #00205B; border-color: #00205B; }
        .btn-primary:hover { background: #001638; border-color: #001638; }
        .table thead th { background: #E9EEF5; color: #00205B; white-space: nowrap; }
        .status-active {
            background: #DDF5E5; color: #16733A;
            padding: 6px 12px; border-radius: 20px; font-size: 12px;
        }
        .status-inactive {
            background: #FCE4E4; color: #A52828;
            padding: 6px 12px; border-radius: 20px; font-size: 12px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

<nav class="topbar d-flex justify-content-between align-items-center">
    <a href="{{ url('/admin/dashboard') }}" class="text-white text-decoration-none fw-bold fs-5">
        ZUS COFFEE | ADMIN
    </a>

    <a href="{{ url('/admin/dashboard') }}" class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Dashboard
    </a>
</nav>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="page-title mb-1">Reward Management</h2>
            <p class="text-muted mb-0">Manage customer rewards and redemption points.</p>
        </div>

        <a href="{{ route('admin.rewards.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add New Reward
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">All Rewards</h5>
            <span class="text-muted small">Total: {{ $rewards->total() }} rewards</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Reward Name</th>
                        <th>Description</th>
                        <th>Points Required</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rewards as $reward)
                        <tr>
                            <td>{{ $loop->iteration + ($rewards->currentPage() - 1) * $rewards->perPage() }}</td>
                            <td class="fw-semibold">{{ $reward->reward_name }}</td>
                            <td>{{ $reward->description ?: 'No description' }}</td>
                            <td>{{ number_format($reward->points_required) }} points</td>
                            <td>{{ $reward->stock }}</td>
                            <td>
                                @if($reward->is_active)
                                    <span class="status-active">Active</span>
                                @else
                                    <span class="status-inactive">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.rewards.edit', $reward->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.rewards.destroy', $reward->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this reward?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-gift fs-2 d-block mb-2"></i>
                                No rewards have been added yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $rewards->links() }}</div>
    </div>

</div>
</body>
</html>
