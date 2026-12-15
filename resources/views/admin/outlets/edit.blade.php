<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Outlet | ZUS Integrated System</title>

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
            max-width: 900px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .form-label {
            font-weight: 600;
            color: #00205B;
        }

        .form-control, .form-select {
            padding: 11px;
            border-radius: 8px;
        }

        .btn-primary {
            background: #00205B;
            border-color: #00205B;
        }

        .btn-primary:hover {
            background: #001638;
            border-color: #001638;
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

        <a href="{{ route('admin.outlets.index') }}" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left"></i> Back to Outlets
        </a>
    </div>

    <div class="content">

        <div class="mb-4">
            <h3 class="fw-bold">Edit Outlet</h3>
            <p class="text-muted">Update the information for {{ $outlet->outlet_name }}.</p>
        </div>

        <div class="form-card">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.outlets.update', $outlet) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Outlet Name *</label>
                        <input type="text" name="outlet_name" class="form-control"
                               value="{{ old('outlet_name', $outlet->outlet_name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Outlet Code *</label>
                        <input type="text" name="outlet_code" class="form-control"
                               value="{{ old('outlet_code', $outlet->outlet_code) }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Full Address *</label>
                        <textarea name="address" class="form-control" rows="3" required>{{ old('address', $outlet->address) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">City *</label>
                        <input type="text" name="city" class="form-control"
                               value="{{ old('city', $outlet->city) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">State *</label>
                        <input type="text" name="state" class="form-control"
                               value="{{ old('state', $outlet->state) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $outlet->phone) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Outlet Status *</label>
                        <select name="status" class="form-select" required>
                            <option value="active" {{ old('status', $outlet->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $outlet->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.outlets.index') }}" class="btn btn-light">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save"></i> Update Outlet
                    </button>
                </div>

            </form>

        </div>
    </div>

</body>
</html>
