<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create User | ZUS Coffee Management System</title>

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

        .brand {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .main-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 5px 25px rgba(0, 32, 91, 0.07);
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            border-bottom: 1px solid #DADDDC;
            padding-bottom: 15px;
            margin-bottom: 22px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control,
        .form-select {
            min-height: 48px;
            border-radius: 9px;
            border: 1px solid #DADDDC;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #00205B;
            box-shadow: 0 0 0 3px rgba(0, 32, 91, 0.1);
        }

        .btn-zus {
            background: #00205B;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-zus:hover {
            background: #00205B;
            color: white;
        }

        .information-box {
            background: #E9EEF5;
            border-radius: 10px;
            padding: 16px;
            font-size: 14px;
        }

        .icon-box {
            width: 55px;
            height: 55px;
            background: #E9EEF5;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            color: #00205B;
        }

        footer {
            text-align: center;
            color: #777;
            font-size: 12px;
            padding: 25px;
        }

        @media (max-width: 576px) {
            .form-card {
                padding: 22px;
            }

            .topbar {
                padding: 18px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

    <header class="topbar">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <div class="brand">ZUS COFFEE</div>
                <small>Integrated Management System</small>
            </div>

            <div>
                <i class="bi bi-shield-check me-2"></i>
                Administrator
            </div>
        </div>
    </header>

    <main class="main-container">

        <a href="{{ route('admin.users.index') }}"
           class="btn btn-light border mb-4">
            <i class="bi bi-arrow-left me-2"></i>
            Back to User Management
        </a>

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="icon-box">
                <i class="bi bi-person-plus"></i>
            </div>

            <div>
                <h2 class="fw-bold mb-1">Create New User</h2>
                <p class="text-muted mb-0">
                    Register a new account in the system.
                </p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">

            <form action="{{ route('admin.users.store') }}"
                  method="POST">

                @csrf

                <div class="section-title">
                    <i class="bi bi-person-vcard me-2"></i>
                    Personal Information
                </div>

                <div class="row g-4 mb-4">

                    <div class="col-md-6">
                        <label for="name" class="form-label">
                            Full Name *
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Enter full name"
                               maxlength="255"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">
                            Email Address *
                        </label>

                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="Enter email address"
                               maxlength="255"
                               required>
                    </div>

                </div>

                <div class="section-title">
                    <i class="bi bi-lock me-2"></i>
                    Account Security
                </div>

                <div class="row g-4 mb-4">

                    <div class="col-md-6">
                        <label for="password" class="form-label">
                            Password *
                        </label>

                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               placeholder="Minimum 8 characters"
                               autocomplete="new-password"
                               minlength="8"
                               required>

                        <small class="text-muted">
                            Password must contain at least 8 characters.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">
                            Confirm Password *
                        </label>

                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Re-enter password"
                               autocomplete="new-password"
                               minlength="8"
                               required>
                    </div>

                </div>

                <div class="section-title">
                    <i class="bi bi-shield-check me-2"></i>
                    Role and Outlet Assignment
                </div>

                <div class="mb-4">

                    <label for="role" class="form-label">
                        User Role *
                    </label>

                    <select name="role"
                            id="role"
                            class="form-select"
                            required>

                        <option value="">Select user role</option>

                        <option value="customer"
                            @selected(old('role') === 'customer')>
                            Customer
                        </option>

                        <option value="branch_manager"
                            @selected(old('role') === 'branch_manager')>
                            Branch Manager
                        </option>

                        <option value="admin"
                            @selected(old('role') === 'admin')>
                            Administrator
                        </option>

                    </select>

                </div>

                <div class="mb-4" id="outletSection">

                    <label for="outlet_id" class="form-label">
                        Assigned Outlet *
                    </label>

                    <select name="outlet_id"
                            id="outlet_id"
                            class="form-select">

                        <option value="">Select an outlet</option>

                        @foreach ($outlets as $outlet)

                            <option value="{{ $outlet->id }}"
                                @selected(old('outlet_id') == $outlet->id)>

                                {{ $outlet->outlet_code }}
                                -
                                {{ $outlet->outlet_name }}

                            </option>

                        @endforeach

                    </select>

                    <small class="text-muted">
                        Branch managers must be assigned to an active outlet.
                    </small>

                </div>

                <div class="information-box mb-4">

                    <i class="bi bi-info-circle me-2"></i>

                    <strong>Account Permissions</strong>

                    <div id="roleDescription" class="mt-2">
                        Select a user role to view its permissions.
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2 flex-wrap">

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-light border px-4 py-2">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-zus">
                        <i class="bi bi-person-plus me-2"></i>
                        Create User
                    </button>

                </div>

            </form>

        </div>

    </main>

    <footer>
        ZUS Coffee Integrated Management System |
        Academic Project Prototype
    </footer>

    <script>
        const role = document.getElementById('role');
        const outletSection = document.getElementById('outletSection');
        const outletSelect = document.getElementById('outlet_id');
        const roleDescription = document.getElementById('roleDescription');

        function updateRole() {

            if (role.value === 'branch_manager') {

                outletSection.style.display = 'block';
                outletSelect.disabled = false;
                outletSelect.required = true;

                roleDescription.textContent =
                    'Branch managers can submit maintenance requests and track maintenance activities for their assigned outlet.';

            } else {

                outletSection.style.display = 'none';
                outletSelect.disabled = true;
                outletSelect.required = false;

                if (role.value === 'customer') {

                    roleDescription.textContent =
                        'Customers can participate in challenges, earn points, redeem rewards and view their purchase history.';

                } else if (role.value === 'admin') {

                    roleDescription.textContent =
                        'Administrators have access to user management, outlets, products, transactions, gamification, maintenance and reports.';

                } else {

                    roleDescription.textContent =
                        'Select a user role to view its permissions.';

                }
            }
        }

        role.addEventListener('change', updateRole);

        updateRole();
    </script>

</body>
</html>
