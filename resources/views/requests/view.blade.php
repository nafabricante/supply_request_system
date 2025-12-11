<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Details</title>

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
        <div class="card shadow p-4 mt-5" style="max-width: 600px; width: 100%;">

            <h1 class="fs-4 fw-bold mb-4">Request Details</h1>

            <div class="mb-3 p-3 bg-light border-start border-4 border-primary rounded">
                <strong>Request ID:</strong>
                <div>{{ '#' . $request->formID }}</div>
            </div>

            <div class="mb-3 p-3 bg-light border-start border-4 border-primary rounded">
                <strong>Requester:</strong>
                <div>{{ $request->requesterName }}</div>
            </div>

            <div class="mb-3 p-3 bg-light border-start border-4 border-primary rounded">
                <strong>Item:</strong>
                <div>{{ $request->itemName }}</div>
            </div>

            <div class="mb-3 p-3 bg-light border-start border-4 border-primary rounded">
                <strong>Quantity Requested:</strong>
                <div>{{ $request->quantity }}</div>
            </div>

            <div class="mb-3 p-3 bg-light border-start border-4 border-primary rounded">
                <strong>Available Stock:</strong>
                <div>{{ $request->availableStock }}</div>
            </div>

            <div class="mb-3 p-3 bg-light border-start border-4 border-primary rounded">
                <strong>Purpose:</strong>
                <div>{{ $request->purpose }}</div>
            </div>

            <div class="mb-3 p-3 bg-light border-start border-4 border-primary rounded">
                <strong>Status:</strong>
                @php
                    $statusClass = match(strtolower($request->request_status)) {
                        'pending' => 'bg-warning text-dark',
                        'approved' => 'bg-success',
                        'declined' => 'bg-danger',
                        'fulfilled' => 'bg-info text-dark',
                        default => 'bg-secondary text-white',
                    };
                @endphp
                <span class="badge {{ $statusClass }}">
                    {{ ucfirst($request->request_status) }}
                </span>
            </div>

            <div class="mb-3 p-3 bg-light border-start border-4 border-primary rounded">
                <strong>Requested Date:</strong>
                <div>{{ date('M d, Y H:i', strtotime($request->created_at)) }}</div>
            </div>

            <a href="{{ url('/requests') }}" class="btn btn-secondary mt-3">← Back to Requests</a>

        </div>
    </div>
</body>
</html>
