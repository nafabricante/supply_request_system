<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supply Requests</title>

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
            @if($userRole === 'admin')
                <a class="nav-link" href="{{ url('/admin/items') }}">Manage Items</a>
                <a class="nav-link" href="{{ url('/admin/users') }}">Manage Users</a>
            @endif
            <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        </div>
    </div>
    </nav>

    <form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">@csrf</form>

        <h1 class="fw-bold mb-3">Supply Requests</h1>

        <!-- ALERTS -->
        @if (session('success'))
            <div class="alert alert-success py-2">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger py-2">{{ session('error') }}</div>
        @endif

        <!-- CREATE REQUEST BUTTON -->
        @if($userRole === 'requester')
            <a href="{{ url('/requests/create') }}" class="btn btn-primary mb-3">
                + Create New Request
            </a>
        @endif

        <!-- REQUESTS TABLE -->
        @if (empty($requests))
            <p>No requests found.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Request ID</th>
                            <th>Requester</th>
                            <th>Item</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th style="width: 240px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $request)
                            <tr>
                                <td>#{{ $request->formID }}</td>
                                <td>{{ $request->requesterName }}</td>
                                <td>{{ $request->itemName }}</td>
                                <td>{{ $request->quantity }}</td>
                                <td>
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
                                </td>
                                <td>{{ date('M d, Y', strtotime($request->created_at)) }}</td>
                                <td>
                                    <a href="{{ url('/requests/view/' . $request->formID) }}" class="btn btn-info btn-sm me-1 mb-1">View</a>

                                    @if($userRole === 'requester' && $request->request_status === 'pending')
                                        <form action="{{ url('/requests/cancel/' . $request->formID) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Cancel this request?')">Cancel</button>
                                        </form>
                                    @elseif($userRole === 'supplystaff' && $request->request_status === 'pending')
                                        <form action="{{ url('/requests/approve/' . $request->formID) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm mb-1">Approve</button>
                                        </form>
                                        <form action="{{ url('/requests/decline/' . $request->formID) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm mb-1">Decline</button>
                                        </form>
                                    @elseif($userRole === 'supplystaff' && $request->request_status === 'approved')
                                        <form action="{{ url('/requests/fulfill/' . $request->formID) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm mb-1">Fulfill</button>
                                        </form>
                                    @elseif($userRole === 'admin' && ($request->request_status === 'fulfilled' || $request->request_status === 'declined'))
                                        <form action="{{ url('/requests/delete/' . $request->formID) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Delete this fulfilled request?')">Delete</button>
                                        </form>
                                    @endif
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
