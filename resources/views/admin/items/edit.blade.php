<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supply Item</title>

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

    <div class="container d-flex justify-content-center align-items-start" style="min-height: 100vh;">
        <div class="card shadow p-4 mt-5" style="max-width: 500px; width: 100%;">

            <h1 class="fs-4 fw-bold mb-3">Edit Supply Item</h1>

            <form action="{{ url('/admin/items/update/' . $item->itemID) }}" method="post">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Item Name</label>
                    <input type="text" 
                           name="itemName" 
                           class="form-control" 
                           value="{{ $item->itemName }}" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" 
                           name="category" 
                           class="form-control" 
                           value="{{ $item->category }}" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" 
                           name="quantity" 
                           class="form-control" 
                           value="{{ $item->quantity }}" 
                           min="1" 
                           required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Update Item</button>
            </form>

            <a href="{{ url('/admin/items') }}" class="mt-3 d-inline-block text-decoration-none">
                ← Back to Items
            </a>

        </div>
    </div>

</body>
</html>
