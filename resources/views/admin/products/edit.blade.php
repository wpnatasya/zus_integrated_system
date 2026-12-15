<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | ZUS Coffee</title>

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
            padding: 30px;
            box-shadow: 0 4px 15px rgba(23,20,91,0.05);
            max-width: 850px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .btn-primary {
            background: #00205B;
            border-color: #00205B;
        }

        .btn-primary:hover {
            background: #00205B;
        }

        .product-image {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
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

            <div class="mb-4">
                <a href="{{ route('admin.products.index') }}"
                   class="text-decoration-none">
                    <i class="bi bi-arrow-left"></i> Back to Products
                </a>

                <h2 class="fw-bold mt-3">Edit Product</h2>

                <p class="text-muted">
                    Update the product information below.
                </p>
            </div>

            <div class="content-card">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please correct the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.products.update', $product->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text"
                               name="product_name"
                               class="form-control"
                               value="{{ old('product_name', $product->product_name) }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" required>
                            @foreach(['Coffee', 'Non-Coffee', 'Food', 'Pastry', 'Others'] as $category)
                                <option value="{{ $category }}"
                                    {{ old('category', $product->category) == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="3">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price (RM)</label>
                        <input type="number"
                               name="price"
                               class="form-control"
                               step="0.01"
                               min="0"
                               value="{{ old('price', $product->price) }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Product Image</label>

                        @if($product->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="product-image"
                                     alt="Current product image">
                            </div>
                        @else
                            <p class="text-muted">No image uploaded.</p>
                        @endif

                        <label class="form-label mt-2">Upload New Image</label>
                        <input type="file"
                               name="image"
                               class="form-control"
                               accept="image/*">

                        <small class="text-muted">
                            Leave empty to keep the current image.
                            Maximum file size: 5 MB.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Availability</label>
                        <select name="is_available" class="form-select" required>
                            <option value="1"
                                {{ old('is_available', (string) (int) $product->is_available) == '1' ? 'selected' : '' }}>
                                Available
                            </option>

                            <option value="0"
                                {{ old('is_available', (string) (int) $product->is_available) == '0' ? 'selected' : '' }}>
                                Unavailable
                            </option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-2"></i> Update Product
                        </button>

                        <a href="{{ route('admin.products.index') }}"
                           class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>

        </main>

    </div>
</div>

</body>
</html>