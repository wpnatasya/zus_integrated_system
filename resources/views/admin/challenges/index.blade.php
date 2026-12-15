<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Challenge Management | ZUS Coffee</title>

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
            padding: 18px 30px;
        }

        .main-content {
            padding: 35px;
        }

        .page-card {
            background: white;
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0, 32, 91, 0.06);
        }

        .btn-primary {
            background: #00205B;
            border-color: #00205B;
        }

        .btn-primary:hover {
            background: #00205B;
            border-color: #00205B;
        }

        .table thead th {
            background: #E9EEF5;
            color: #00205B;
            font-size: 13px;
            white-space: nowrap;
        }

        .table td {
            font-size: 14px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

    <nav class="topbar d-flex justify-content-between align-items-center">
        <a href="{{ url('/admin/dashboard') }}"
           class="text-white text-decoration-none fw-bold fs-5">
            ZUS COFFEE | ADMIN
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </nav>

    <main class="main-content container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Challenge Management</h2>
                <p class="text-muted mb-0">
                    Create and manage customer gamification challenges.
                </p>
            </div>

            <a href="{{ route('admin.challenges.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i> Add Challenge
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="page-card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Challenge</th>
                            <th>Type</th>
                            <th>Target</th>
                            <th>Points</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($challenges as $challenge)
                            <tr>
                                <td>{{ $challenges->firstItem() + $loop->index }}</td>
                                <td>
                                    <strong>{{ $challenge->title }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit($challenge->description, 55) }}
                                    </small>
                                </td>
                                <td>{{ ucfirst(str_replace('_', ' ', $challenge->challenge_type)) }}</td>
                                <td>{{ $challenge->target_value }}</td>
                                <td>{{ $challenge->points_reward }} pts</td>
                                <td>{{ $challenge->start_date ? \Carbon\Carbon::parse($challenge->start_date)->format('d M Y') : '—' }}</td>
                                <td>{{ $challenge->end_date ? \Carbon\Carbon::parse($challenge->end_date)->format('d M Y') : '—' }}</td>
                                <td>
                                    @if($challenge->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.challenges.edit', $challenge) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.challenges.destroy', $challenge) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this challenge?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5">
                                    <i class="bi bi-trophy fs-2 d-block mb-2"></i>
                                    No challenges have been created yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $challenges->links() }}
            </div>

            <a href="{{ url('/admin/dashboard') }}"
               class="btn btn-light border mt-3">
                <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>

    </main>

</body>
</html>