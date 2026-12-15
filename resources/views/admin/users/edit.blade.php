<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | ZUS Coffee</title>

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
            min-height: 100vh;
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

        .content-card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            max-width: 750px;
            box-shadow: 0 3px 15px rgba(0, 32, 91, 0.05);
        }

        .page-title {
            font-weight: 700;
            font-size: 27px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 8px;
        }

        .btn-primary {
            background: #00205B;
            border-color: #00205B;
        }

        .btn-primary:hover {
            background: #00205B;
            border-color: #00205B;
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

    <a href="#">
        <i class="bi bi-trophy"></i> Challenge Management
    </a>

    <a href="#">
        <i class="bi bi-gift"></i> Reward Management
    </a>

    <a href="#">
        <i class="bi bi-tools"></i> Maintenance Reports
    </a>

    <a href="#">
        <i class="bi bi-cup-hot"></i> Product Management
    </a>

    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</div>

<div class="main-content">

    <div class="mb-4">
        <h1 class="page-title">Edit User</h1>
        <p class="text-secondary">
            Update the registered user's information.
        </p>
    </div>

    <div class="content-card">

        <div class="d-flex align-items-center gap-3 mb-4">
            <i class="bi bi-person-circle fs-1" style="color:#00205B;"></i>

            <div>
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <small class="text-secondary">User ID: #{{ $user->id }}</small>
            </div>
        </div>

        <form action="{{ route('admin.users.update', $user->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">Full Name</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $user->name) }}"
                    required
                >

                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $user->email) }}"
                    required
                >

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Account Role</label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ ucfirst(str_replace('_', ' ', $user->role)) }}"
                    disabled
                >

                <small class="text-secondary">
                    User roles cannot be changed through this form.
                </small>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-outline-secondary px-4">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-circle"></i> Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
