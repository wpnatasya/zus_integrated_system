<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Transaction | ZUS Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #F8F7F2;
            font-family: Arial, sans-serif;
            color: #00205B;
        }

        .sidebar {
            background: #00205B;
            min-height: 100vh;
            padding: 28px 18px;
            color: white;
        }

        .sidebar h4 {
            font-weight: 800;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #DADDDC;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #00205B;
            color: white;
        }

        .main-content {
            padding: 35px;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 28px;
            box-shadow: 0 4px 15px rgba(23,20,91,0.05);
        }

        .btn-purple {
            background: #00205B;
            color: white;
            border: none;
        }

        .btn-purple:hover {
            background: #00205B;
            color: white;
        }

        .form-label {
            font-weight: 600;
        }

        .product-row {
            background: #F0EFE9;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 12px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/zus-theme.css') }}">
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar">
            <h4>ZUS COFFEE</h4>

            <a href="{{ url('/admin/dashboard') }}">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>

            <a href="{{ route('admin.users.index') }}">
                <i class="bi bi-people me-2"></i> User Management
            </a>

            <a href="{{ route('admin.outlets.index') }}">
                <i class="bi bi-shop me-2"></i> Outlet Management
            </a>

            <a href="{{ route('admin.challenges.index') }}">
                <i class="bi bi-trophy me-2"></i> Challenge Management
            </a>

            <a href="{{ route('admin.rewards.index') }}">
                <i class="bi bi-gift me-2"></i> Reward Management
            </a>

            <a href="{{ route('admin.maintenance.index') }}">
                <i class="bi bi-tools me-2"></i> Maintenance Reports
            </a>

            <a href="{{ route('admin.transactions.index') }}" class="active">
                <i class="bi bi-receipt me-2"></i> Transaction Management
            </a>

            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button class="btn btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 main-content">

            <div class="mb-4">
                <a href="{{ route('admin.transactions.index') }}"
                   class="text-decoration-none">
                    <i class="bi bi-arrow-left"></i> Back to Transactions
                </a>

                <h2 class="fw-bold mt-3">Record New Transaction</h2>

                <p class="text-muted">
                    Enter customer purchase details below.
                </p>
            </div>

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

            <div class="content-card">

                <form action="{{ route('admin.transactions.store') }}"
                      method="POST">
                    @csrf

                    <h5 class="fw-bold mb-3">Purchase Information</h5>

                    <div class="row mb-4">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Customer</label>

                            <select name="user_id" class="form-select" required>
                                <option value="">Choose Customer</option>

                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ old('user_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->email }})
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Outlet</label>

                            <select name="outlet_id" class="form-select" required>
                                <option value="">Choose Outlet</option>

                                @foreach($outlets as $outlet)
                                    <option value="{{ $outlet->id }}"
                                        {{ old('outlet_id') == $outlet->id ? 'selected' : '' }}>
                                        {{ $outlet->outlet_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                    </div>

                    <hr>

                    <h5 class="fw-bold mb-3">Purchased Products</h5>

                    <div id="product-container">

                        <div class="product-row row align-items-end">

                            <div class="col-md-7 mb-2">
                                <label class="form-label">Product</label>

                                <select name="products[0][product_id]"
                                        class="form-select"
                                        required>
                                    <option value="">Choose Product</option>

                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->product_name }} - RM {{ number_format($product->price, 2) }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="col-md-3 mb-2">
                                <label class="form-label">Quantity</label>

                                <input type="number"
                                       name="products[0][quantity]"
                                       class="form-control"
                                       min="1"
                                       value="1"
                                       required>
                            </div>

                            <div class="col-md-2 mb-2">
                                <button type="button"
                                        class="btn btn-outline-danger w-100 remove-product"
                                        disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                        </div>

                    </div>

                    <button type="button"
                            id="add-product"
                            class="btn btn-outline-primary mt-2">
                        <i class="bi bi-plus-lg me-1"></i> Add Another Product
                    </button>

                    <hr class="my-4">

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        The system automatically calculates the total purchase amount,
                        awards 1 point per RM1 spent (rounded down), and updates
                        eligible purchase challenges.
                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.transactions.index') }}"
                           class="btn btn-light">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-purple px-4">
                            <i class="bi bi-check-circle me-1"></i>
                            Record Transaction
                        </button>

                    </div>

                </form>

            </div>

        </main>
    </div>
</div>

<script>
    let productIndex = 1;

    document.getElementById('add-product').addEventListener('click', function () {

        const container = document.getElementById('product-container');

        const row = document.createElement('div');

        row.className = 'product-row row align-items-end';

        row.innerHTML = `
            <div class="col-md-7 mb-2">
                <label class="form-label">Product</label>

                <select name="products[${productIndex}][product_id]"
                        class="form-select"
                        required>
                    <option value="">Choose Product</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ addslashes($product->product_name) }} - RM {{ number_format($product->price, 2) }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-3 mb-2">
                <label class="form-label">Quantity</label>

                <input type="number"
                       name="products[${productIndex}][quantity]"
                       class="form-control"
                       min="1"
                       value="1"
                       required>
            </div>

            <div class="col-md-2 mb-2">
                <button type="button"
                        class="btn btn-outline-danger w-100 remove-product">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;

        container.appendChild(row);

        productIndex++;

        updateRemoveButtons();
    });

    document.getElementById('product-container').addEventListener('click', function (event) {

        const button = event.target.closest('.remove-product');

        if (!button) return;

        button.closest('.product-row').remove();

        updateRemoveButtons();
    });

    function updateRemoveButtons() {
        const rows = document.querySelectorAll('.product-row');

        rows.forEach((row) => {
            const button = row.querySelector('.remove-product');
            button.disabled = rows.length === 1;
        });
    }
</script>

</body>
</html>
