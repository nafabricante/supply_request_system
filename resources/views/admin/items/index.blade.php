<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supply Items - Admin</title>

    <!-- Bootstrap 5.3.8 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
          crossorigin="anonymous">

    <!-- Bootstrap 5.3.8 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" 
            crossorigin="anonymous"></script>

</head>
<body class="bg-light">

    <div class="container py-4">

        <!-- NAVIGATION -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Supply Request System</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="{{ url('/requests') }}">Requests</a>
            <a class="nav-link" href="{{ url('/admin/users') }}">Manage Users</a>
            <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        </div>
    </div>
        </nav>
    <form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">@csrf</form>
        <h1 class="fw-bold mb-3">Supply Items Management</h1>

        <!-- ALERTS -->
        @if (session('success'))
            <div class="alert alert-success py-2">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger py-2">{{ session('error') }}</div>
        @endif

        <!-- ADD BUTTON -->
        <a href="{{ url('/admin/items/add') }}" class="btn btn-success mb-3">
            + Add New Item
        </a>

        <!-- ITEMS TABLE -->
        @if (empty($items))
            <p>No items found. <a href="{{ url('/admin/items/add') }}">Add one now</a></p>
        @else

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Item ID</th>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td>{{ $item->itemID }}</td>
                                <td>{{ $item->itemName }}</td>
                                <td>{{ $item->category }}</td>
                                <td>{{ $item->quantity }}</td>

                                <td>
                                    <a href="{{ url('/admin/items/edit/' . $item->itemID) }}" 
                                       class="btn btn-warning btn-sm me-2">
                                        Edit
                                    </a>

                                    <form action="{{ url('/admin/items/delete/' . $item->itemID) }}" 
                                          method="POST" 
                                          class="d-inline">
                                        @csrf
                                        <button type="submit" 
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @endif
    </div>
</body>
</html>
