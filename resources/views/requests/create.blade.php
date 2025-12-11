<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Supply Request</title>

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

            <h1 class="fs-4 fw-bold mb-3">Create Supply Request</h1>

            @if (session('error'))
                <div class="alert alert-danger py-2">{{ session('error') }}</div>
            @endif

            <form action="{{ url('/requests/store') }}" method="post">
                @csrf

                <!-- ITEM SELECT -->
                <div class="mb-3">
                    <label class="form-label">Select Item:</label>
                    <select name="itemID" class="form-select" required>
                        <option value="">-- Choose Item --</option>
                        @foreach($items as $item)
                            <option value="{{ $item->itemID }}">
                                {{ $item->itemName }} (Available: {{ $item->quantity }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- QUANTITY -->
                <div class="mb-3">
                    <label class="form-label">Quantity Required</label>
                    <input type="number" 
                           name="quantity" 
                           class="form-control" 
                           placeholder="Enter quantity" 
                           min="1" 
                           required>
                </div>

                <!-- PURPOSE -->
                <div class="mb-3">
                    <label class="form-label">Purpose of Request</label>
                    <textarea name="purpose" 
                              class="form-control" 
                              rows="4" 
                              placeholder="Explain purpose..." 
                              required></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Submit Request
                </button>
            </form>

            <a href="{{ url('/requests') }}" class="mt-3 d-inline-block text-decoration-none">
                ← Back to Requests
            </a>

        </div>
    </div>


</body>
</html>
