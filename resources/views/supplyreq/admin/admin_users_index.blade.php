<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Supply Request System</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="{{ url('/requests') }}">Requests</a>
            <a class="nav-link" href="{{ url('/admin/items') }}">Manage Items</a>
            <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        </div>
    </div>
</nav>
<form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">@csrf</form>
    <form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">@csrf</form>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h2 class="mb-0">User Management</h2>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <a href="{{ url('/admin/users/add') }}" class="btn btn-success mb-3">+ Add New User</a>
                
                @if (empty($users))
                    <div class="alert alert-info">No users found.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-primary">
                                <tr>
                                    <th>User ID</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>{{ $user->userid }}</td>
                                        <td>{{ $user->username }}</td>
                                        <td>
                                            @if($user->role === 'admin')
                                                <span class="badge bg-danger">Admin</span>
                                            @elseif($user->role === 'supplystaff')
                                                <span class="badge bg-warning text-dark">Supply Staff</span>
                                            @else
                                                <span class="badge bg-success">Requester</span>
                                            @endif
                                        </td>
                                        <td>{{ date('M d, Y', strtotime($user->created_at)) }}</td>
                                        <td>
                                            <a href="{{ url('/admin/users/edit/' . $user->userid) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ url('/admin/users/delete/' . $user->userid) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
   
</body>
</html>