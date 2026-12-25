<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>E-Commerce Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
        }

        .section-card {
            border: none;
            border-radius: 12px;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                E-Commerce Admin
            </a>

            <span class="badge bg-success">
                Server Online
            </span>
        </div>
    </nav>

    <div class="container py-4">

        <h2 class="mb-4">Dashboard Overview</h2>

        <!-- Statistics -->
        <div class="row g-3 mb-4">

            <div class="col-md-3 col-6">
                <div class="card stat-card shadow-sm">
                    <div class="card-body">
                        <p class="text-muted">
                            Total Categories
                        </p>
                        <h2>{{ $statistics['categories'] }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="card stat-card shadow-sm">
                    <div class="card-body">
                        <p class="text-muted">
                            Total Products
                        </p>
                        <h2>{{ $statistics['products'] }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="card stat-card shadow-sm">
                    <div class="card-body">
                        <p class="text-muted">
                            Total Orders
                        </p>
                        <h2>{{ $statistics['orders'] }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="card stat-card shadow-sm">
                    <div class="card-body">
                        <p class="text-muted">
                            Total Revenue
                        </p>
                        <h2>
                            ₹{{ number_format(
                                $statistics['revenue'], 2
                            ) }}
                        </h2>
                    </div>
                </div>
            </div>

        </div>

        <!-- Categories -->
        <div class="card section-card shadow-sm mb-4">
            <div class="card-body">

                <h4 class="mb-3">Categories</h4>

                <div class="row g-3">

                    @foreach ($categories as $category)

                        <div class="col-md-4 col-lg">
                            <div class="border rounded p-3">
                                <h6>{{ $category->name }}</h6>

                                <span class="text-muted">
                                    {{ $category->products_count }}
                                    Products
                                </span>
                            </div>
                        </div>

                    @endforeach

                </div>

            </div>
        </div>

        <!-- Products -->
        <div class="card section-card shadow-sm mb-4">
            <div class="card-body">

                <h4 class="mb-3">Products</h4>

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($products as $product)

                                <tr>
                                    <td>{{ $product->id }}</td>

                                    <td>{{ $product->name }}</td>

                                    <td>
                                        {{ $product->category->name }}
                                    </td>

                                    <td>
                                        ₹{{ number_format(
                                            $product->price, 2
                                        ) }}
                                    </td>

                                    <td>{{ $product->stock }}</td>

                                    <td>
                                        @if ($product->is_active)
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center">
                                        No products found
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

        <!-- Orders -->
        <div class="card section-card shadow-sm mb-4">
            <div class="card-body">

                <h4 class="mb-3">Orders</h4>

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead class="table-dark">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Email</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($orders as $order)

                                @php
                                    $statusColor = match($order->status) {
                                        'pending' => 'warning',
                                        'confirmed' => 'primary',
                                        'shipped' => 'info',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp

                                <tr>
                                    <td>#{{ $order->id }}</td>

                                    <td>
                                        {{ $order->customer_name }}
                                    </td>

                                    <td>
                                        {{ $order->customer_email }}
                                    </td>

                                    <td>
                                        {{ $order->items->sum('quantity') }}
                                    </td>

                                    <td>
                                        ₹{{ number_format(
                                            $order->total_amount, 2
                                        ) }}
                                    </td>

                                    <td>
                                        <span class="badge bg-{{ $statusColor }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center">
                                        No orders found
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

        <!-- API Links -->
        <div class="card section-card shadow-sm mb-4">
            <div class="card-body">

                <h4 class="mb-3">API Endpoints</h4>

                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ url('/api/health') }}"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-outline-success">
                        Health Check
                    </a>

                    <a href="{{ url('/api/dashboard') }}"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-outline-primary">
                        Dashboard API
                    </a>

                    <a href="{{ url('/api/categories') }}"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-outline-primary">
                        Categories API
                    </a>

                    <a href="{{ url('/api/products') }}"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-outline-primary">
                        Products API
                    </a>

                    <a href="{{ url('/api/orders') }}"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-outline-primary">
                        Orders API
                    </a>

                </div>

            </div>
        </div>

        <footer class="text-center text-muted py-3">
            Laravel E-Commerce | cPanel Deployment Demo
        </footer>

    </div>

</body>

</html>
