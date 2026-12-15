<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management | ZUS Coffee</title>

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
            padding: 25px;
            box-shadow: 0 4px 15px rgba(23,20,91,0.05);
        }

        .btn-primary {
            background: #00205B;
            border-color: #00205B;
        }

        .btn-primary:hover {
            background: #00205B;
        }

        .table th {
            color: #68717C;
            font-size: 13px;
        }

        .table td {
            vertical-align: middle;
        }

        .product-image {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 9px;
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

            <a href="{{ route('admin.products.index') }}" class="active">
                <i class="bi bi-cup-hot me-2"></i> Product Management
            </a>

            <a href="{{ route('admin.transactions.index') }}">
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

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold">Product Management</h2>
                    <p class="text-muted mb-0">
                        Manage products available for customer purchases.
                    </p>
                </div>

                <a href="{{ route('admin.products.create') }}"
                   class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i> Add Product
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
                    Please check the form information and try again.
                </div>
            @endif

            <div class="content-card">

                <form method="GET" action="{{ route('admin.products.index') }}"
                      class="row g-3 mb-4">

                    <div class="col-md-5">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search product name..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-4">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>

                            @foreach($categories as $category)
                                <option value="{{ $category }}"
                                    {{ request('category') == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i> Search
                        </button>

                        <a href="{{ route('admin.products.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </form>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Availability</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($products as $product)

                                <tr>
                                    <td>
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 class="product-image"
                                                 alt="Product image">
                                        @else
                                            <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                                <i class="bi bi-cup-hot fs-4 text-secondary"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $product->product_name }}
                                    </td>

                                    <td>{{ $product->category }}</td>

                                    <td>
                                        RM {{ number_format($product->price, 2) }}
                                    </td>

                                    <td>
                                        @if($product->is_available)
                                            <span class="badge bg-success">Available</span>
                                        @else
                                            <span class="badge bg-secondary">Unavailable</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this product?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
                                        No products found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </main>

    </div>
</div>

</body>
</html>
