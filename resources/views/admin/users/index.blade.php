<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | ZUS Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #F8F7F2;
            font-family: Arial, sans-serif;
            color: #00205B;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            overflow-y: auto;
            background: #00205B;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 38px;
            padding-left: 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #DADDDC;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #00205B;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        .page-title {
            font-weight: 700;
            font-size: 27px;
        }

        .content-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0, 32, 91, 0.05);
        }

        .table th {
            color: #68717C;
            font-size: 12px;
            text-transform: uppercase;
            background: #F0EFE9;
            padding: 15px;
        }

        .table td {
            padding: 16px 15px;
            vertical-align: middle;
            font-size: 14px;
        }

        .role-badge {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .customer {
            background: #E8F2FF;
            color: #2463A5;
        }

        .manager {
            background: #E9EEF5;
            color: #00205B;
        }

        .admin {
            background: #E5F5ED;
            color: #247A4D;
        }

        .search-box {
            max-width: 320px;
        }

        .btn-primary {
            background: #00205B;
            border-color: #00205B;
        }

        .btn-primary:hover {
            background: #00205B;
            border-color: #00205B;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand {
                font-size: 12px;
                padding: 0;
                text-align: center;
            }

            .sidebar a {
                justify-content: center;
                font-size: 0;
            }

            .sidebar a i {
                font-size: 18px;
            }

            .main-content {
                margin-left: 75px;
                padding: 20px 12px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

<div class="sidebar">
    <div class="brand">ZUS COFFEE</div>

    <a href="{{ url('/admin/dashboard') }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="{{ route('admin.users.index') }}" class="active">
        <i class="bi bi-people"></i> User Management
    </a>

    <a href="{{ route('admin.outlets.index') }}">
        <i class="bi bi-shop"></i> Outlet Management
    </a>

    <a href="{{ route('admin.challenges.index') }}">
        <i class="bi bi-trophy"></i> Challenge Management
    </a>

    <a href="{{ route('admin.rewards.index') }}">
        <i class="bi bi-gift"></i> Reward Management
    </a>

    <a href="{{ route('admin.maintenance.index') }}">
        <i class="bi bi-tools"></i> Maintenance Reports
    </a>

    <a href="{{ route('admin.products.index') }}">
        <i class="bi bi-cup-hot"></i> Product Management
    </a>

    <a href="{{ route('admin.transactions.index') }}">
        <i class="bi bi-receipt"></i> Transaction Management
    </a>

    <a href="{{ route('admin.reports.index') }}">
        <i class="bi bi-bar-chart"></i> Reports &amp; Analytics
    </a>

    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</div>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="page-title">User Management</h1>
            <p class="text-secondary mb-0">
                Manage registered customers, branch managers and administrators.
            </p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-2"></i> Create User
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1">Registered Users</h5>
                <small class="text-secondary">
                    Total matching users: {{ $users->total() }}
                </small>
            </div>

            <form action="{{ route('admin.users.index') }}" method="GET"
                  class="d-flex flex-wrap gap-2">

                <input
                    type="text"
                    name="search"
                    class="form-control search-box"
                    placeholder="Search name or email..."
                    value="{{ request('search') }}"
                >

                <select name="role" class="form-select" style="width: 160px;">
                    <option value="">All Roles</option>
                    <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>
                        Customer
                    </option>
                    <option value="branch_manager" {{ request('role') == 'branch_manager' ? 'selected' : '' }}>
                        Branch Manager
                    </option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>
                        Administrator
                    </option>
                </select>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Search
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email Address</th>
                        <th>Role</th>
                        <th>Assigned Outlet</th>
                        <th>Registered Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>
                            <td>#{{ $user->id }}</td>

                            <td class="fw-semibold">
                                {{ $user->name }}
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                @if($user->role == 'customer')
                                    <span class="role-badge customer">Customer</span>
                                @elseif($user->role == 'branch_manager')
                                    <span class="role-badge manager">Branch Manager</span>
                                @else
                                    <span class="role-badge admin">Administrator</span>
                                @endif
                            </td>

                            <td>
                                @if($user->outlet)
                                    <div class="fw-semibold">{{ $user->outlet->outlet_name }}</div>
                                    <small class="text-secondary">{{ $user->outlet->outlet_code }}</small>
                                @else
                                    <span class="text-secondary">Not assigned</span>
                                @endif
                            </td>

                            <td>
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td class="text-center">

                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                   class="btn btn-sm btn-outline-primary action-btn"
                                   title="Edit User">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.users.destroy', $user->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this user?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger action-btn"
                                            title="Delete User">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="bi bi-people fs-2 d-block mb-2"></i>
                                No users found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
